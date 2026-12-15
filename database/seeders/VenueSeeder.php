<?php

namespace Database\Seeders;

use App\Models\Court;
use App\Models\Venue;
use App\Models\VenueReview;
use App\Services\ReviewService;
use Illuminate\Database\Seeder;

/**
 * Data awal katalog venue (jadwal/ketersediaan TIDAK diseed: dihitung dari tabel bookings).
 * Aman dijalankan berulang (updateOrCreate berdasarkan slug).
 */
class VenueSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->venues() as $data) {
            $courts = $data['courts'];
            unset($data['courts']);

            $data['rules'] = $this->rulesFor($data['sport']);

            $venue = Venue::updateOrCreate(['slug' => $data['slug']], $data);

            $this->seedPhotos($venue);
            $this->seedDemoReviews($venue);
            app(ReviewService::class)->refreshVenueStats($venue);

            foreach ($courts as $court) {
                Court::updateOrCreate(
                    ['venue_id' => $venue->id, 'name' => $court['name']],
                    $court,
                );
            }
        }
    }

    /**
     * Aturan venue (contoh isi awal; pengelola dapat mengubahnya nanti).
     *
     * @return array<int, string>
     */
    private function rulesFor(string $sport): array
    {
        $specific = match ($sport) {
            'futsal', 'mini-soccer' => 'Gunakan sepatu futsal atau sepatu non-marking; sepatu sepak bola berpaku dilarang.',
            'badminton' => 'Gunakan sepatu indoor non-marking; raket dan shuttlecock dibawa sendiri.',
            'basket' => 'Gunakan sepatu basket indoor yang bersih dan non-marking.',
            default => 'Gunakan perlengkapan olahraga yang sesuai.',
        };

        return [
            $specific,
            'Datang 10 menit sebelum jadwal; keterlambatan tidak memperpanjang waktu sewa.',
            'Dilarang merokok dan membawa minuman beralkohol ke area lapangan.',
            'Pembatalan sebelum pembayaran gratis. Setelah dibayar, hubungi pengelola venue.',
            'Kerusakan fasilitas akibat kelalaian pemain menjadi tanggung jawab penyewa.',
        ];
    }

    /** Galeri: foto utama venue + foto kompleks. Pengelola dapat menambah foto lain nanti. */
    private function seedPhotos(Venue $venue): void
    {
        $venue->photos()->updateOrCreate(['path' => $venue->image], ['caption' => 'Lapangan utama', 'sort' => 0]);
        $venue->photos()->updateOrCreate(['path' => 'images/hero-arena.jpg'], ['caption' => 'Kompleks venue', 'sort' => 1]);
    }

    /** Ulasan CONTOH untuk pratinjau (hanya lokal/testing atau saat VENYOU_DEMO_DATA=true; tidak pernah di produksi). */
    private function seedDemoReviews(Venue $venue): void
    {
        if (! (app()->environment(['local', 'testing']) || config('venyou.demo_data'))) {
            return;
        }

        $samples = [
            ['Rizky A.', 5, 'Lapangan bersih, lantainya nyaman dan pencahayaan terang. Booking lewat web gampang, jadwalnya jelas.'],
            ['Nadia P.', 5, 'Pelayanan ramah dan fasilitasnya lengkap. Parkir luas, cocok untuk main rombongan.'],
            ['Fajar R.', 4, 'Kualitas lapangan bagus. Jam malam cepat penuh, jadi sebaiknya pesan jauh hari.'],
            ['Dewi S.', 4, 'Lokasi mudah dijangkau dan harganya sepadan. Toilet dan ruang ganti bersih.'],
        ];

        foreach ($samples as $i => [$name, $rating, $comment]) {
            VenueReview::updateOrCreate(
                ['venue_id' => $venue->id, 'reviewer_name' => $name],
                ['rating' => $rating, 'comment' => $comment, 'created_at' => now()->subDays(3 + $i * 5)],
            );
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function venues(): array
    {
        return [
            [
                'slug' => 'arena-futsal-sungkono-surabaya', 'name' => 'Arena Futsal Sungkono', 'sport' => 'futsal',
                'city' => 'Surabaya', 'area' => 'Dukuh Pakis',
                'address' => 'Jl. Mayjen Sungkono, Dukuh Pakis, Surabaya 60256',
                'latitude' => -7.2912638, 'longitude' => 112.7160395,
                'description' => 'Futsal indoor di kawasan Mayjen Sungkono dengan dua lapangan: interlock dan rumput sintetis. Cocok untuk latihan rutin maupun sparring sepulang kerja.',
                'image' => 'images/venue-futsal.jpg', 'open_hour' => 7, 'close_hour' => 23,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Parkir Luas', 'Loker Pribadi', 'Kantin', 'Toilet Bersih', 'WiFi Cepat', 'Musholla'],
                'courts' => [
                    ['name' => 'Lapangan 1 (Interlock Pro)', 'surface' => 'Interlock Vinyl 8mm (Standar BFA)', 'size' => '25 x 15 Meter', 'price_per_hour' => 90000],
                    ['name' => 'Lapangan 2 (Rumput Sintetis)', 'surface' => 'Rumput Sintetis Monofilament 5cm', 'size' => '26 x 16 Meter', 'price_per_hour' => 100000],
                ],
            ],
            [
                'slug' => 'gor-badminton-gayungan-surabaya', 'name' => 'GOR Badminton Gayungan', 'sport' => 'badminton',
                'city' => 'Surabaya', 'area' => 'Gayungan',
                'address' => 'Jl. Gayung Kebonsari, Gayungan, Surabaya 60233',
                'latitude' => -7.3288397, 'longitude' => 112.7203402,
                'description' => 'Dua lapangan bulu tangkis beralas karpet di dalam gedung, tidak terganggu angin, untuk latihan komunitas maupun main santai.',
                'image' => 'images/venue-badminton.jpg', 'open_hour' => 6, 'close_hour' => 23,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Karpet Standar BWF', 'Parkir Motor/Mobil', 'Kantin Minuman', 'Tribun Penonton', 'Musholla'],
                'courts' => [
                    ['name' => 'Court A (Taraflex Pro)', 'surface' => 'Karpet Taraflex BWF Approved', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 35000],
                    ['name' => 'Court B (Taraflex Pro)', 'surface' => 'Karpet Taraflex BWF Approved', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 40000],
                ],
            ],
            [
                'slug' => 'hoops-basketball-merr-surabaya', 'name' => 'Hoops Basketball MERR', 'sport' => 'basket',
                'city' => 'Surabaya', 'area' => 'Rungkut',
                'address' => 'Jl. Dr. Ir. H. Soekarno (MERR), Rungkut, Surabaya',
                'latitude' => -7.3210400, 'longitude' => 112.7812600,
                'description' => 'Satu lapangan basket penuh berlantai kayu di dalam ruangan, mudah dijangkau dari jalur MERR.',
                'image' => 'images/venue-basket.jpg', 'open_hour' => 8, 'close_hour' => 22,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Full AC Indoor', 'Papan Ring Hidrolik FIBA', 'Scoreboard Digital', 'Loker & Shower Air Panas', 'Parkir Mobil Luas'],
                'courts' => [
                    ['name' => 'Full Court Utama (Maple Wood)', 'surface' => 'Kayu Maple FIBA Grade 1', 'size' => '28 x 15 Meter', 'price_per_hour' => 100000],
                ],
            ],
            [
                'slug' => 'kenjeran-mini-soccer-surabaya', 'name' => 'Kenjeran Mini Soccer', 'sport' => 'mini-soccer',
                'city' => 'Surabaya', 'area' => 'Bulak',
                'address' => 'Jl. Kenjeran, Sukolilo Baru, Bulak, Surabaya 60113',
                'latitude' => -7.2521957, 'longitude' => 112.7932916,
                'description' => 'Lapangan mini soccer 7 lawan 7 dengan rumput sintetis dan lampu untuk main malam, dekat kawasan pantai Kenjeran.',
                'image' => 'images/venue-minisoccer.jpg', 'open_hour' => 6, 'close_hour' => 24,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Rumput Standar FIFA', 'Lampu Sorot Malam', 'Kafe & Resto Outdoor', 'Ruang Ganti Tim', 'Parkir Bus & Mobil'],
                'courts' => [
                    ['name' => 'Pitch A', 'surface' => 'Rumput Sintetis FIFA Quality Pro', 'size' => '50 x 30 Meter', 'price_per_hour' => 100000],
                ],
            ],
            [
                'slug' => 'rungkut-futsal-hall-surabaya', 'name' => 'Rungkut Futsal Hall', 'sport' => 'futsal',
                'city' => 'Surabaya', 'area' => 'Rungkut',
                'address' => 'Jl. Rungkut Madya, Rungkut Kidul, Surabaya 60295',
                'latitude' => -7.3317440, 'longitude' => 112.7846875,
                'description' => 'Lapangan futsal interlock dengan tarif ramah mahasiswa di kawasan Rungkut Madya.',
                'image' => 'images/venue-futsal.jpg', 'open_hour' => 8, 'close_hour' => 23,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Parkir Luas', 'Kantin Mahasiswa', 'Loker', 'Shower'],
                'courts' => [
                    ['name' => 'Lapangan 1', 'surface' => 'Vinyl Interlock', 'size' => '25 x 15 Meter', 'price_per_hour' => 75000],
                ],
            ],
            [
                'slug' => 'smash-badminton-jemursari-surabaya', 'name' => 'Smash Badminton Jemursari', 'sport' => 'badminton',
                'city' => 'Surabaya', 'area' => 'Tenggilis Mejoyo',
                'address' => 'Jl. Jemursari, Kendangsari, Tenggilis Mejoyo, Surabaya 60237',
                'latitude' => -7.3195075, 'longitude' => 112.7482410,
                'description' => 'Dua lapangan bulu tangkis beralas karpet dengan penerangan merata, di jalur Jemursari yang mudah dicapai.',
                'image' => 'images/venue-badminton.jpg', 'open_hour' => 7, 'close_hour' => 23,
                'rating' => 0, 'reviews_count' => 0,
                'facilities' => ['Karpet BWF', 'Parkir Mobil Luas', 'Toko Shuttlecock & Raket', 'Kantin', 'WiFi'],
                'courts' => [
                    ['name' => 'Court 1 (VIP Taraflex)', 'surface' => 'Karpet Taraflex Green Pro', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 45000],
                    ['name' => 'Court 2 (VIP Taraflex)', 'surface' => 'Karpet Taraflex Green Pro', 'size' => '13,4 x 6,1 Meter', 'price_per_hour' => 50000],
                ],
            ],
        ];
    }
}
