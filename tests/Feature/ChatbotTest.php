<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ChatbotMessage;
use App\Models\User;
use App\Models\Venue;
use App\Services\Chatbot\McpToolRegistry;
use Database\Seeders\VenueSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(VenueSeeder::class);
    }

    public function test_guest_cannot_see_or_access_chatbot(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('id="venyou-chatbot"', false);

        $this->getJson(route('chatbot.history'))->assertUnauthorized();
        $this->postJson(route('chatbot.send'), ['message' => 'Halo'])->assertUnauthorized();
        $this->postJson(route('chatbot.nearest'), ['location_query' => 'Ketintang'])->assertUnauthorized();
        $this->postJson(route('chatbot.book'), [])->assertUnauthorized();
        $this->deleteJson(route('chatbot.reset'))->assertUnauthorized();
    }

    public function test_authenticated_user_sees_floating_chatbot_launcher(): void
    {
        $user = User::factory()->create();

        config(['services.ai.api_key' => null, 'services.ai.base_url' => 'https://api.openai.com/v1']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('id="venyou-chatbot"', false)
            ->assertSee('id="chatbot-launcher"', false)
            ->assertSee('id="chatbot-status-badge"', false)
            ->assertSee('<span id="chatbot-status-text">Off</span>', false);

        config(['services.ai.api_key' => 'active-key']);

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('<span id="chatbot-status-text">On</span>', false);
    }

    public function test_chatbot_launcher_only_appears_on_home(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/')->assertOk()->assertSee('id="venyou-chatbot"', false);

        $venue = Venue::query()->where('is_active', true)->firstOrFail();

        foreach ([route('venues.index'), route('venues.show', $venue), '/faq'] as $url) {
            $this->get($url)->assertOk()->assertDontSee('id="venyou-chatbot"', false);
        }
    }

    public function test_openai_compatible_tool_calling_recommends_nearest_venue_and_prepares_booking(): void
    {
        config([
            'services.ai.provider' => 'auto',
            'services.ai.base_url' => 'http://127.0.0.1:20128/v1',
            'services.ai.api_key' => 'test-9router-key',
            'services.ai.model' => 'gpt-4o-mini',
        ]);

        $tomorrow = now()->addDay()->toDateString();
        $round = 0;

        Http::fake(function (HttpRequest $request) use (&$round, $tomorrow) {
            $round++;
            $this->assertSame('http://127.0.0.1:20128/v1/chat/completions', $request->url());
            $this->assertSame('Bearer test-9router-key', $request->header('Authorization')[0] ?? null);

            if ($round === 1) {
                return Http::response([
                    'choices' => [[
                        'message' => [
                            'role' => 'assistant',
                            'content' => null,
                            'tool_calls' => [
                                [
                                    'id' => 'call_nearest',
                                    'type' => 'function',
                                    'function' => [
                                        'name' => 'find_nearest_venues',
                                        'arguments' => json_encode([
                                            'latitude' => -7.2912,
                                            'longitude' => 112.7115,
                                            'sport' => 'futsal',
                                        ]),
                                    ],
                                ],
                                [
                                    'id' => 'call_prepare',
                                    'type' => 'function',
                                    'function' => [
                                        'name' => 'prepare_booking',
                                        'arguments' => json_encode([
                                            'venue_slug' => 'arena-futsal-sungkono-surabaya',
                                            'date' => $tomorrow,
                                            'start_hour' => 19,
                                            'duration' => 2,
                                        ]),
                                    ],
                                ],
                            ],
                        ],
                    ]],
                ]);
            }

            return Http::response([
                'choices' => [[
                    'message' => [
                        'role' => 'assistant',
                        'content' => 'Venue futsal terdekat adalah Arena Futsal Sungkono. Silakan lengkapi data diri di formulir di bawah ini untuk membuat pesanan.',
                    ],
                ]],
            ]);
        });

        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567890',
        ]);

        $response = $this->actingAs($user)->postJson(route('chatbot.send'), [
            'message' => 'Carikan futsal terdekat dan siapkan booking besok jam 19.00 selama 2 jam',
            'latitude' => -7.2912,
            'longitude' => 112.7115,
        ]);

        $response->assertOk()
            ->assertJsonPath('assistant_message.metadata.venues.0.slug', 'arena-futsal-sungkono-surabaya')
            ->assertJsonPath('assistant_message.metadata.booking_draft.venue_slug', 'arena-futsal-sungkono-surabaya')
            ->assertJsonPath('assistant_message.metadata.booking_draft.duration', 2)
            ->assertJsonPath('assistant_message.metadata.booking_draft.defaults.customer_email', 'budi@example.com');

        $this->assertDatabaseHas('chatbot_messages', [
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_TOOL,
            'tool_name' => 'find_nearest_venues',
        ]);
    }

    public function test_gemini_and_anthropic_adapters_work_via_auto_detection(): void
    {
        $user = User::factory()->create();

        // Uji Google Gemini
        config([
            'services.ai.provider' => 'auto',
            'services.ai.base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'services.ai.api_key' => 'gemini-key',
            'services.ai.model' => 'gemini-2.0-flash',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [[
                                'functionCall' => [
                                    'name' => 'search_venues',
                                    'args' => ['sport' => 'badminton', 'city' => 'Surabaya'],
                                ],
                            ]],
                        ],
                    ]],
                ])
                ->push([
                    'candidates' => [[
                        'content' => [
                            'parts' => [['text' => 'Rekomendasi badminton di Surabaya: GOR Badminton Gayungan.']],
                        ],
                    ]],
                ]),
        ]);

        $this->actingAs($user)
            ->postJson(route('chatbot.send'), ['message' => 'Cari badminton di Surabaya'])
            ->assertOk()
            ->assertJsonPath('assistant_message.metadata.venues.0.slug', 'gor-badminton-gayungan-surabaya');

        // Uji Anthropic Claude
        config([
            'services.ai.provider' => 'auto',
            'services.ai.base_url' => 'https://api.anthropic.com/v1',
            'services.ai.api_key' => 'anthropic-key',
            'services.ai.model' => 'claude-3-5-sonnet-latest',
        ]);

        Http::fake([
            'api.anthropic.com/*' => Http::response([
                'content' => [
                    ['type' => 'text', 'text' => 'Halo! Ada yang bisa dibantu?'],
                ],
            ]),
        ]);

        $this->actingAs($user)
            ->postJson(route('chatbot.send'), ['message' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('assistant_message.content', 'Halo! Ada yang bisa dibantu?');
    }

    public function test_booking_through_chatbot_validates_customer_data_and_saves_to_profile(): void
    {
        $user = User::factory()->create();
        $venue = Venue::where('slug', 'arena-futsal-sungkono-surabaya')->firstOrFail();
        $court = $venue->courts()->firstOrFail();
        $tomorrow = now()->addDay()->toDateString();

        // Tolak jika data diri tidak lengkap / tidak setuju S&K
        $this->actingAs($user)
            ->postJson(route('chatbot.book'), [
                'court_id' => $court->id,
                'date' => $tomorrow,
                'start_hour' => 19,
                'duration' => 1,
                'customer_name' => 'A',
                'customer_phone' => '123',
                'customer_email' => 'bukan-email',
                'agree' => 0,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['customer_name', 'customer_phone', 'customer_email', 'agree']);

        // Berhasil jika data diri lengkap & tervalidasi
        $res = $this->actingAs($user)
            ->postJson(route('chatbot.book'), [
                'court_id' => $court->id,
                'date' => $tomorrow,
                'start_hour' => 19,
                'duration' => 2,
                'customer_name' => 'Budi Santoso',
                'customer_phone' => '0812-3456-7890',
                'customer_email' => 'budi@example.com',
                'notes' => 'Bawa rompi sendiri',
                'agree' => 1,
            ]);

        $res->assertCreated()
            ->assertJsonPath('booking.venue_name', 'Arena Futsal Sungkono');

        $booking = Booking::where('user_id', $user->id)->first();
        $this->assertNotNull($booking);
        $this->assertSame('081234567890', $booking->customer_phone);
        $this->assertSame(180000, $booking->total_amount);

        // Pastikan pesanan tampil di halaman riwayat profil pengguna
        $this->actingAs($user)
            ->get(route('profile.edit', ['tab' => 'pesanan']))
            ->assertOk()
            ->assertSee($booking->code);
    }

    public function test_reset_archives_ui_history_while_prune_removes_after_30_days(): void
    {
        $user = User::factory()->create();

        $old = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_USER,
            'content' => 'Pesan lama 31 hari lalu',
        ]);
        ChatbotMessage::where('id', $old->id)->update(['created_at' => now()->subDays(31)]);

        $recent = ChatbotMessage::create([
            'user_id' => $user->id,
            'role' => ChatbotMessage::ROLE_USER,
            'content' => 'Pesan baru hari ini',
        ]);

        // Soft archive dari UI: tidak muncul di history, tapi tetap tersimpan di DB
        $this->actingAs($user)->deleteJson(route('chatbot.reset'))->assertOk();
        $this->actingAs($user)->getJson(route('chatbot.history'))
            ->assertOk()
            ->assertJsonCount(0, 'messages');

        $this->assertDatabaseHas('chatbot_messages', ['id' => $recent->id]);

        // Prune 30 hari hanya menghapus yang > 30 hari
        $this->artisan('chatbot:prune-messages', ['--days' => 30])->assertSuccessful();

        $this->assertDatabaseMissing('chatbot_messages', ['id' => $old->id]);
        $this->assertDatabaseHas('chatbot_messages', ['id' => $recent->id]);
    }

    public function test_nearest_endpoint_works_with_gps_and_area_fallback(): void
    {
        $user = User::factory()->create();

        // Via koordinat GPS (dekat Kenjeran Surabaya Utara)
        $this->actingAs($user)
            ->postJson(route('chatbot.nearest'), [
                'latitude' => -7.2465,
                'longitude' => 112.7963,
            ])
            ->assertOk()
            ->assertJsonPath('assistant_message.metadata.venues.0.slug', 'kenjeran-mini-soccer-surabaya');

        // Via patokan area manual tanpa GPS (UNESA Ketintang -> terdekat ke Gayungan)
        $this->actingAs($user)
            ->postJson(route('chatbot.nearest'), [
                'location_query' => 'UNESA Ketintang',
            ])
            ->assertOk()
            ->assertJsonPath('assistant_message.metadata.venues.0.slug', 'gor-badminton-gayungan-surabaya');
    }

    public function test_mcp_tools_read_real_database_availability_and_enforce_user_isolation(): void
    {
        /** @var McpToolRegistry $registry */
        $registry = app(McpToolRegistry::class);

        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $venue = Venue::where('slug', 'hoops-basketball-merr-surabaya')->firstOrFail();
        $court = $venue->courts()->firstOrFail();
        $tomorrow = now()->addDay()->toDateString();

        // Buat booking aktif milik User B pada jam 19:00-20:00
        Booking::create([
            'code' => 'VY-TEST-USERB',
            'user_id' => $userB->id,
            'court_id' => $court->id,
            'customer_name' => 'Pemain B',
            'customer_phone' => '081234567891',
            'customer_email' => 'b@example.com',
            'booking_date' => $tomorrow,
            'start_time' => '19:00:00',
            'end_time' => '20:00:00',
            'duration_hours' => 1,
            'total_amount' => 150000,
            'status' => Booking::STATUS_CONFIRMED,
        ]);

        // 1. get_venue_availability wajib mengecualikan jam 19 (sudah dibooking)
        $availability = $registry->execute('get_venue_availability', [
            'venue_slug' => 'hoops-basketball-merr-surabaya',
            'date' => $tomorrow,
            'duration' => 1,
        ], $userA);

        $availableHours = collect($availability['result']['courts'][0]['available_start_hours'])->pluck('hour')->all();
        $this->assertNotContains(19, $availableHours);
        $this->assertContains(18, $availableHours);

        // 2. prepare_booking menolak jam 19 yang sudah terisi (anti double-booking)
        $blocked = $registry->execute('prepare_booking', [
            'venue_slug' => 'hoops-basketball-merr-surabaya',
            'court_id' => $court->id,
            'date' => $tomorrow,
            'start_hour' => 19,
            'duration' => 1,
        ], $userA);

        $this->assertFalse($blocked['result']['available'] ?? true);

        // 3. get_my_recent_bookings milik User A tidak boleh menampilkan booking User B
        $userABookings = $registry->execute('get_my_recent_bookings', [], $userA);
        $this->assertSame(0, $userABookings['result']['count']);

        // 4. Venue nonaktif tidak boleh muncul di hasil MCP tool
        $venue->update(['is_active' => false]);
        $inactiveCheck = $registry->execute('get_venue_availability', [
            'venue_slug' => 'hoops-basketball-merr-surabaya',
            'date' => $tomorrow,
        ], $userA);
        $this->assertArrayHasKey('error', $inactiveCheck['result']);
    }

    public function test_empty_ai_model_auto_discovers_chat_model_from_endpoint(): void
    {
        config([
            'services.ai.provider' => 'auto',
            'services.ai.base_url' => 'http://43.157.210.218:20128/v1',
            'services.ai.api_key' => 'test-key',
            'services.ai.model' => '',
        ]);

        Http::fake([
            '43.157.210.218:20128/v1/models' => Http::response([
                'data' => [
                    ['id' => 'text-embedding-3-small'],
                    ['id' => 'gemini-2.5-flash'],
                ],
            ]),
            '43.157.210.218:20128/v1/chat/completions' => function (HttpRequest $request) {
                $this->assertSame('gemini-2.5-flash', $request['model']);
                $this->assertStringContainsString('VenYou Asistance', (string) ($request['messages'][0]['content'] ?? ''));

                return Http::response([
                    'choices' => [[
                        'message' => [
                            'role' => 'assistant',
                            'content' => 'Halo! Siap bantu cari venue.',
                        ],
                    ]],
                ]);
            },
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('chatbot.send'), ['message' => 'Halo'])
            ->assertOk()
            ->assertJsonPath('assistant_message.content', 'Halo! Siap bantu cari venue.');
    }

    public function test_history_returns_the_newest_messages_with_their_date(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 70; $i++) {
            ChatbotMessage::create(['user_id' => $user->id, 'role' => 'user', 'content' => "pesan {$i}"]);
        }

        $this->actingAs($user)->getJson(route('chatbot.history'))
            ->assertOk()
            ->assertJsonCount(60, 'messages')
            ->assertJsonPath('messages.0.content', 'pesan 11')
            ->assertJsonPath('messages.59.content', 'pesan 70')
            ->assertJsonPath('messages.59.created_date', now()->toDateString());
    }

    public function test_tools_reject_invalid_or_out_of_window_dates_instead_of_using_today(): void
    {
        $user = User::factory()->create();
        $registry = app(McpToolRegistry::class);
        $slug = 'arena-futsal-sungkono-surabaya';
        $badDates = [now()->addDays(30)->toDateString(), now()->subDay()->toDateString(), '2026-02-31', 'besok'];

        foreach ($badDates as $date) {
            foreach ([
                'search_venues' => ['date' => $date],
                'get_venue_availability' => ['venue_slug' => $slug, 'date' => $date],
                'prepare_booking' => ['venue_slug' => $slug, 'date' => $date, 'start_hour' => 19, 'duration' => 1],
            ] as $tool => $arguments) {
                $execution = $registry->execute($tool, $arguments, $user);

                $this->assertStringContainsString('Tanggal tidak valid', $execution['result']['error'] ?? '', "{$tool} {$date}");
                $this->assertSame([], $execution['ui']);
            }
        }

        $missing = $registry->execute('prepare_booking', ['venue_slug' => $slug, 'start_hour' => 19, 'duration' => 1], $user);
        $this->assertStringContainsString('Tanggal tidak valid', $missing['result']['error'] ?? '');

        $today = $registry->execute('get_venue_availability', ['venue_slug' => $slug], $user);
        $this->assertSame(now()->toDateString(), $today['result']['date']);
    }
}
