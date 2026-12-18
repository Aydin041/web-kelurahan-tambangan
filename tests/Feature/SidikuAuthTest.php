<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidikuAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/masuk-pengelola-kkn15');
        $this->get('/admin/umkm')->assertRedirect('/masuk-pengelola-kkn15');
        $this->get('/admin/kategori')->assertRedirect('/masuk-pengelola-kkn15');
    }

    public function test_registration_route_does_not_exist(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
    }

    public function test_admin_can_login_and_access_dashboard(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('rahasia123'),
        ]);

        $response = $this->withSession(['login_captcha_answer' => 7])->post('/masuk-pengelola-kkn15', [
            'email' => $user->email,
            'password' => 'rahasia123',
            'captcha' => 7,
        ]);

        $response->assertRedirect('/dashboard');
        $this->actingAs($user)->get('/admin')->assertOk();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->withSession(['login_captcha_answer' => 7])->post('/masuk-pengelola-kkn15', [
                'email' => $user->email,
                'password' => 'salah',
                'captcha' => 7,
            ]);
        }

        $response = $this->withSession(['login_captcha_answer' => 7])->post('/masuk-pengelola-kkn15', [
            'email' => $user->email,
            'password' => 'salah',
            'captcha' => 7,
        ]);

        $response->assertSessionHasErrors('email');
    }
}
