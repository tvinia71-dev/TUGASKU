<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TugasKuFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_is_redirected_to_login_and_can_view_auth_pages(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('TugasKu');
        $this->get('/register')->assertStatus(200)->assertSee('Daftar Akun');
        $this->get('/forgot-password')->assertStatus(200)->assertSee('Reset Kata Sandi');
    }

    public function test_student_can_register_and_login_with_nim_or_email(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'nim' => '202699001',
            'email' => 'budi@kampus.ac.id',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'nim' => '202699001',
            'email' => 'budi@kampus.ac.id',
        ]);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Login with NIM
        $this->post('/login', [
            'login' => '202699001',
            'password' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout');

        // Login with email
        $this->post('/login', [
            'login' => 'budi@kampus.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_full_task_lifecycle_across_beranda_detail_edit_and_kalender(): void
    {
        $user = User::factory()->create([
            'nim' => '202688001',
        ]);
        $course = Course::first() ?? Course::create(['name' => 'Pemrograman Web']);

        $this->actingAs($user);

        // 04 - Tambah Tugas
        $this->get('/tasks/create')->assertStatus(200)->assertSee('Tambah Tugas');

        $this->post('/tasks', [
            'title' => 'Laporan Praktikum Jaringan',
            'course_id' => (string) $course->id,
            'due_date' => '2026-12-15',
            'due_time' => '23:59',
            'description' => 'Kumpulkan PDF hasil konfigurasi router.',
            'remind_h1' => '1',
            'steps' => ['Konfigurasi IP', 'Uji ping antar node', 'Buat laporan'],
        ])->assertRedirect('/');

        $task = Task::where('user_id', $user->id)->firstOrFail();

        // 03 - Beranda
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Tenggat terdekat')
            ->assertSee('Laporan Praktikum Jaringan')
            ->assertSee('Kamu punya 1 tugas belum selesai');

        // 05 - Detail Tugas & toggle step
        $this->get("/tasks/{$task->id}")
            ->assertStatus(200)
            ->assertSee('Laporan Praktikum Jaringan')
            ->assertSee('Konfigurasi IP')
            ->assertSee('Belum selesai');

        $step = $task->steps()->firstOrFail();
        $this->patchJson("/tasks/{$task->id}/steps/{$step->id}/toggle")
            ->assertStatus(200)
            ->assertJson(['ok' => true, 'is_completed' => true]);

        // Edit Tugas
        $this->get("/tasks/{$task->id}/edit")->assertStatus(200)->assertSee('Edit Tugas');
        $this->put("/tasks/{$task->id}", [
            'title' => 'Laporan Praktikum Jaringan Final',
            'course_id' => '__custom__',
            'custom_course' => 'Keamanan Jaringan',
            'due_date' => '2026-12-18',
            'due_time' => '21:00',
            'description' => 'Versi revisi final.',
            'steps' => ['Konfigurasi IP', 'Finalisasi PDF'],
            'step_ids' => [$step->id, ''],
        ])->assertRedirect("/tasks/{$task->id}");

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Laporan Praktikum Jaringan Final',
            'course_name' => 'Keamanan Jaringan',
        ]);

        // 06 - Kalender
        $this->get('/kalender?month=2026-12')
            ->assertStatus(200)
            ->assertSee('Desember 2026')
            ->assertSee('Laporan Praktikum Jaringan Final');

        $this->get('/kalender?month=2026-12&date=2026-12-18')
            ->assertStatus(200)
            ->assertSee('Laporan Praktikum Jaringan Final');

        // Toggle selesai & hapus
        $this->patch("/tasks/{$task->id}/toggle")->assertRedirect();
        $this->assertTrue($task->fresh()->is_completed);

        $this->delete("/tasks/{$task->id}")->assertRedirect('/');
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
