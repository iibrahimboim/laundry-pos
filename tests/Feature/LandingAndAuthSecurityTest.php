<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class LandingAndAuthSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('login-ip:127.0.0.1');
    }

    public function test_landing_page_is_public_with_bento_grid_and_navbar_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Cek Status Cucian');
        $response->assertSee(route('tracking.index'), false);
        $response->assertSee('Login Staf');
        $response->assertSee(route('login'), false);
        $response->assertSee('Rp 5.000');
        $response->assertSee('Midtrans');
        $response->assertSee('Struk PDF');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_short_tracking_aliases_redirect_to_tracking(): void
    {
        $this->get('/lacak')->assertRedirect('/tracking');
        $this->get('/cek')->assertRedirect('/tracking');
    }

    public function test_login_page_has_back_to_landing_button_and_security_headers(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSee('Kembali ke Beranda');
        $response->assertSee(route('landing'), false);
        $response->assertSee('Area Khusus Admin &amp; Kasir', false);
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_login_honeypot_blocks_bot_and_logs_failed_attempt(): void
    {
        $email = 'bot.' . uniqid() . '@example.com';

        $response = $this->from('/login')->post('/login', [
            'email' => $email,
            'password' => 'rahasia123',
            'website' => 'https://spam-bot.example',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi salah.',
        ]);
        $this->assertGuest();

        $log = ActivityLog::where('activity', 'auth.login_failed')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString($email, $log->description);
        $this->assertStringNotContainsString('rahasia123', json_encode($log->toArray()));
    }

    public function test_login_rate_limits_after_five_failed_attempts_and_logs_lockout(): void
    {
        $email = 'target.' . uniqid() . '@example.com';
        $passwordAttempt = 'salah-banget-999';

        for ($i = 0; $i < 5; $i++) {
            $resp = $this->from('/login')->post('/login', [
                'email' => $email,
                'password' => $passwordAttempt,
            ]);
            $resp->assertRedirect('/login');
            $resp->assertSessionHasErrors([
                'email' => 'Email atau kata sandi salah.',
            ]);
        }

        $this->assertSame(5, ActivityLog::where('activity', 'auth.login_failed')->count());

        $locked = $this->from('/login')->post('/login', [
            'email' => $email,
            'password' => $passwordAttempt,
        ]);

        $locked->assertRedirect('/login');
        $locked->assertSessionHasErrors('email');
        $rawErrors = $locked->getSession()->get('errors');
        $errors = is_object($rawErrors) ? $rawErrors->get('email') : ($rawErrors['default']['email'] ?? []);
        $this->assertNotEmpty($errors);
        $this->assertStringContainsString('Terlalu banyak percobaan masuk', $errors[0]);
        $this->assertGuest();

        $lockedLog = ActivityLog::where('activity', 'auth.login_locked')->latest('id')->first();
        $this->assertNotNull($lockedLog);
        $this->assertStringContainsString($email, $lockedLog->description);

        $allLogsJson = json_encode(ActivityLog::all()->toArray());
        $this->assertStringNotContainsString($passwordAttempt, $allLogsJson);
    }

    public function test_login_blocks_non_staff_role(): void
    {
        $email = 'customer.' . uniqid() . '@example.com';
        User::create([
            'name' => 'Pelanggan Nyasar',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => 'customer',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => $email,
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi salah.',
        ]);
        $this->assertGuest();

        $log = ActivityLog::where('activity', 'auth.login_failed')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertStringContainsString($email, $log->description);
    }

    public function test_valid_staff_login_succeeds_and_clears_rate_limiter(): void
    {
        $email = 'kasir.' . uniqid() . '@example.com';
        $user = User::create([
            'name' => 'Kasir Utama',
            'email' => $email,
            'password' => bcrypt('password123'),
            'role' => 'cashier',
        ]);

        // 2x gagal sebelumnya
        $this->from('/login')->post('/login', ['email' => $email, 'password' => 'wrong1']);
        $this->from('/login')->post('/login', ['email' => $email, 'password' => 'wrong2']);

        $key = 'login:' . strtolower($email) . '|127.0.0.1';
        $this->assertSame(2, RateLimiter::attempts($key));

        // Login berhasil
        $response = $this->post('/login', [
            'email' => $email,
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(0, RateLimiter::attempts($key));
    }

    public function test_tracking_page_has_home_link_but_remains_isolated_from_login_and_pos(): void
    {
        $response = $this->get('/tracking');

        $response->assertOk();
        $response->assertSee('Beranda');
        $response->assertSee('href="' . route('landing') . '"', false);
        $response->assertDontSee('/login');
        $response->assertDontSee('/dashboard');
        $response->assertDontSee('/transactions');
        $response->assertDontSee('/customers');
        $response->assertDontSee('/clothing-types');
        $response->assertDontSee('/activity-logs');
        $response->assertDontSee('/register');
    }
}
