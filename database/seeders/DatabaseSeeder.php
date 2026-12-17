<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $defaultCourses = [
            ['name' => 'Pemrograman Web', 'code' => 'IF201'],
            ['name' => 'Basis Data', 'code' => 'IF202'],
            ['name' => 'Algoritma & Struktur Data', 'code' => 'IF203'],
            ['name' => 'Rekayasa Perangkat Lunak', 'code' => 'IF301'],
            ['name' => 'Jaringan Komputer', 'code' => 'IF302'],
            ['name' => 'Interaksi Manusia & Komputer', 'code' => 'IF303'],
            ['name' => 'Kecerdasan Buatan', 'code' => 'IF401'],
        ];

        $courseModels = [];
        foreach ($defaultCourses as $course) {
            $courseModels[] = Course::firstOrCreate(
                ['user_id' => null, 'name' => $course['name']],
                ['code' => $course['code']]
            );
        }

        $demoUser = User::firstOrCreate(
            ['email' => 'mahasiswa@tugasku.id'],
            [
                'name' => 'Mahasiswa',
                'nim' => '202401001',
                'password' => Hash::make('password123'),
            ]
        );

        if ($demoUser->tasks()->count() === 0) {
            $tasks = [
                [
                    'course_id' => $courseModels[0]->id,
                    'course_name' => $courseModels[0]->name,
                    'title' => 'Laporan Praktikum Web',
                    'description' => 'Membuat laporan praktikum modul autentikasi dan CRUD Laravel, lengkap dengan screenshot tampilan serta link repositori.',
                    'due_date' => '2026-12-03',
                    'due_time' => '23:59',
                    'remind_h1' => true,
                    'steps' => [
                        ['title' => 'Siapkan struktur database & migrasi', 'is_completed' => true],
                        ['title' => 'Implementasi fitur login & daftar', 'is_completed' => false],
                        ['title' => 'Export laporan PDF dan kumpulkan', 'is_completed' => false],
                    ],
                ],
                [
                    'course_id' => $courseModels[1]->id,
                    'course_name' => $courseModels[1]->name,
                    'title' => 'Perancangan ERD & Normalisasi',
                    'description' => 'Buat diagram ERD sistem akademik dan lakukan normalisasi hingga 3NF dalam format PDF.',
                    'due_date' => '2026-12-07',
                    'due_time' => '23:59',
                    'remind_h1' => true,
                    'steps' => [
                        ['title' => 'Identifikasi entitas dan relasi', 'is_completed' => true],
                        ['title' => 'Normalisasi tabel 1NF sampai 3NF', 'is_completed' => false],
                    ],
                ],
                [
                    'course_id' => $courseModels[5]->id,
                    'course_name' => $courseModels[5]->name,
                    'title' => 'Wireframe Aplikasi Mobile',
                    'description' => 'Desain alur wireframe high-fidelity untuk aplikasi manajemen tugas mahasiswa beserta prototipe interaktif.',
                    'due_date' => '2026-12-10',
                    'due_time' => '23:59',
                    'remind_h1' => false,
                    'steps' => [
                        ['title' => 'Riset kebutuhan pengguna', 'is_completed' => true],
                        ['title' => 'Susun wireframe 6 layar utama', 'is_completed' => false],
                        ['title' => 'Review alur navigasi', 'is_completed' => false],
                    ],
                ],
            ];

            foreach ($tasks as $taskData) {
                $steps = $taskData['steps'];
                unset($taskData['steps']);

                $task = Task::create(array_merge($taskData, [
                    'user_id' => $demoUser->id,
                ]));

                foreach ($steps as $index => $step) {
                    $task->steps()->create([
                        'title' => $step['title'],
                        'is_completed' => $step['is_completed'],
                        'sort_order' => $index + 1,
                    ]);
                }
            }
        }
    }
}
