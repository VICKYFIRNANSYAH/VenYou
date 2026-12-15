<?php

namespace Tests\Feature;

use App\Services\VinsiaPayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

/** Kredensial sandbox dan production tidak boleh tertukar antar lingkungan. */
class VinsiaPayEnvironmentGuardTest extends TestCase
{
    private function useEnvironment(string $app, string $gateway): void
    {
        $this->app['env'] = $app;
        config([
            'vinsiapay.environment' => $gateway,
            'vinsiapay.server_key' => 'SERVER-KEY',
            'vinsiapay.client_key' => 'CLIENT-KEY',
            'vinsiapay.client_secret' => 'SECRET',
        ]);
    }

    public function test_matching_environments_are_accepted(): void
    {
        foreach ([['production', 'production'], ['staging', 'sandbox'], ['local', 'sandbox'], ['testing', 'sandbox']] as [$app, $gateway]) {
            $this->useEnvironment($app, $gateway);
            $this->assertNull(app(VinsiaPayService::class)->environmentMismatch(), "$app/$gateway");
            $this->assertTrue(app(VinsiaPayService::class)->isConfigured(), "$app/$gateway");
        }
    }

    public function test_production_app_with_sandbox_gateway_is_blocked(): void
    {
        $this->useEnvironment('production', 'sandbox');

        $this->assertNotNull(app(VinsiaPayService::class)->environmentMismatch());
        $this->assertFalse(app(VinsiaPayService::class)->isConfigured());
    }

    public function test_staging_app_with_production_gateway_is_blocked(): void
    {
        $this->useEnvironment('staging', 'production');

        $this->assertFalse(app(VinsiaPayService::class)->isConfigured());
    }

    public function test_mismatch_prevents_any_call_to_the_gateway(): void
    {
        Http::fake();
        $this->useEnvironment('staging', 'production');

        try {
            app(VinsiaPayService::class)->createTransaction('ORDER-1', 100000, ['name' => 'A']);
            $this->fail('Seharusnya melempar RuntimeException');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('diblokir', $e->getMessage());
        }

        Http::assertNothingSent();
        $this->assertNull(app(VinsiaPayService::class)->getStatus('ORDER-1'));
    }

    public function test_webhook_is_rejected_on_mismatch_even_with_valid_signature(): void
    {
        $this->useEnvironment('staging', 'production');

        $body = '{"order_id":"X"}';
        $timestamp = (string) time();
        $request = Request::create('/payment/webhook', 'POST', [], [], [], [], $body);
        $request->headers->set('X-Vinsia-Pay-Timestamp', $timestamp);
        $request->headers->set('X-Vinsia-Pay-Signature-V2', hash_hmac('sha256', $timestamp.'.'.$body, 'SECRET'));

        $this->assertFalse(app(VinsiaPayService::class)->verifyWebhook($request));

        $this->useEnvironment('staging', 'sandbox');
        $this->assertTrue(app(VinsiaPayService::class)->verifyWebhook($request));
    }

    public function test_simulasi_hanya_mengizinkan_sandbox_di_production(): void
    {
        $this->app['env'] = 'production';
        config(['vinsiapay.environment' => 'sandbox', 'vinsiapay.simulation' => true]);
        $this->assertNull(app(VinsiaPayService::class)->environmentMismatch());

        $this->app['env'] = 'staging';
        config(['vinsiapay.environment' => 'production']);
        $this->assertNotNull(app(VinsiaPayService::class)->environmentMismatch());
    }
}
