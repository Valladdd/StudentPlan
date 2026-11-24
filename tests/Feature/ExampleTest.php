<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_dashboard_requires_authentication(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk untuk melihat semua rencanamu');
        $this->get('/')->assertRedirect('/login');
    }

    public function test_student_can_register_and_open_their_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Nadia Mahasiswa',
            'email' => 'nadia@example.test',
            'password' => 'studentplan123',
            'password_confirmation' => 'studentplan123',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->get('/')->assertOk()->assertSee('Nadia Mahasiswa');
    }

    public function test_activity_is_saved_for_the_signed_in_student(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->post('/activities', [
            'title' => 'Kumpulkan laporan praktikum',
            'category' => 'Praktikum',
            'priority' => 'Tinggi',
            'starts_at' => '2026-12-01T09:00',
            'due_at' => '2026-12-02T23:59',
            'description' => 'Unggah ke LMS',
        ])->assertRedirect();

        $this->assertDatabaseHas('activities', [
            'user_id' => $user->id,
            'title' => 'Kumpulkan laporan praktikum',
            'category' => 'Praktikum',
        ]);
        $this->actingAs($user)->get('/')->assertOk()->assertSee('Kumpulkan laporan praktikum');
    }
}
