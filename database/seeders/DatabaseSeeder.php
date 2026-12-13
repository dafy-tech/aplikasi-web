<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CourseCategory;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\ModuleContentType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\GameScore;
use App\Models\Module;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $password = Hash::make('Password123!');

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@edulearn.test'],
            ['name' => 'Admin DPTEI UNY', 'password' => $password, 'role' => UserRole::Admin],
        );

        $instructor1 = User::query()->updateOrCreate(
            ['email' => 'instructor@edulearn.test'],
            ['name' => 'Indra Hidayatulloh', 'password' => $password, 'role' => UserRole::Instructor],
        );

        $instructor2 = User::query()->updateOrCreate(
            ['email' => 'instructor2@edulearn.test'],
            ['name' => 'Muhammad Resa Arif', 'password' => $password, 'role' => UserRole::Instructor],
        );

        $student1 = User::query()->updateOrCreate(
            ['email' => 'student@edulearn.test'],
            ['name' => 'Dinta Ayu Febriyanti', 'password' => $password, 'role' => UserRole::Student],
        );

        $student2 = User::query()->updateOrCreate(
            ['email' => 'student2@edulearn.test'],
            ['name' => 'Raka Pratama', 'password' => $password, 'role' => UserRole::Student],
        );

        $courseGame = Course::query()->updateOrCreate(
            ['code' => 'INF-GMD01'],
            [
                'instructor_id' => $instructor1->id,
                'title' => 'Pengembangan Game Edukasi 2D & 3D',
                'slug' => 'pengembangan-game-edukasi-2d-3d',
                'description' => 'Merancang Game Design Document (GDD), mekanika game-based learning, aset UI interaktif, hingga build Unity/Construct dan pengujian pengguna.',
                'category' => CourseCategory::GameDev,
                'level' => CourseLevel::Intermediate,
                'status' => CourseStatus::Published,
                'duration_minutes' => 320,
            ],
        );

        $courseApi = Course::query()->updateOrCreate(
            ['code' => 'INF-API01'],
            [
                'instructor_id' => $instructor2->id,
                'title' => 'Perancangan dan Pengembangan Service API',
                'slug' => 'perancangan-dan-pengembangan-service-api',
                'description' => 'Membangun layanan RESTful API design-first dengan OpenAPI/Swagger, autentikasi JWT, RBAC, anti-BOLA, rate limiting, dan pengujian Postman.',
                'category' => CourseCategory::SoftwareEngineering,
                'level' => CourseLevel::Intermediate,
                'status' => CourseStatus::Published,
                'duration_minutes' => 280,
            ],
        );

        $courseMulmed = Course::query()->updateOrCreate(
            ['code' => 'INF-MUL01'],
            [
                'instructor_id' => $instructor1->id,
                'title' => 'Desain UI/UX & Media Pembelajaran Interaktif',
                'slug' => 'desain-ui-ux-media-pembelajaran-interaktif',
                'description' => 'Prinsip komunikasi visual, sistem tipografi, wireframe Figma, dan integrasi media interaktif berbasis web untuk produk edukasi.',
                'category' => CourseCategory::Multimedia,
                'level' => CourseLevel::Beginner,
                'status' => CourseStatus::Published,
                'duration_minutes' => 210,
            ],
        );

        Course::query()->updateOrCreate(
            ['code' => 'INF-DAT01'],
            [
                'instructor_id' => $instructor2->id,
                'title' => 'Data Mining & Visualisasi Dataset (Draft)',
                'slug' => 'data-mining-visualisasi-dataset-draft',
                'description' => 'Prapemrosesan dataset, klasifikasi, klastering, dan evaluasi model untuk analisis data terapan.',
                'category' => CourseCategory::DataScience,
                'level' => CourseLevel::Advanced,
                'status' => CourseStatus::Draft,
                'duration_minutes' => 300,
            ],
        );

        $modulesData = [
            [$courseGame->id, 1, 'Konsep Gamifikasi & Game-Based Learning', ModuleContentType::Article, 'Membedakan gamifikasi dan game-based learning dalam kurikulum modern.', 45, true],
            [$courseGame->id, 2, 'Menyusun Game Design Document (GDD)', ModuleContentType::Interactive, 'Template dan studi kasus GDD untuk proyek game edukasi.', 60, false],
            [$courseGame->id, 3, 'Prototyping dengan Unity & Construct', ModuleContentType::Video, 'Membangun scene, karakter, collider, dan UI kuis interaktif.', 90, false],
            [$courseApi->id, 1, 'Design-First OpenAPI 3.0 & Swagger', ModuleContentType::Article, 'Menyusun kontrak endpoint RESTful, schema JSON, dan status HTTP.', 50, true],
            [$courseApi->id, 2, 'Stateless JWT, RBAC & Anti-BOLA', ModuleContentType::Interactive, 'Implementasi token HS256, revocation blacklist, dan policy kepemilikan.', 75, false],
            [$courseApi->id, 3, 'Postman Mock Testing & Demo Day', ModuleContentType::Quiz, 'Menyusun positive/negative test cases dan koleksi pengujian otomatis.', 60, false],
            [$courseMulmed->id, 1, 'Hierarki Visual & Grid 4px', ModuleContentType::Article, 'Menata tata letak, kontras warna, dan tipografi antarmuka.', 45, true],
            [$courseMulmed->id, 2, 'Prototyping Interaktif di Figma', ModuleContentType::Interactive, 'Membangun alur interaksi web/mobile sebelum tahap implementasi.', 65, false],
        ];

        foreach ($modulesData as [$courseId, $order, $title, $type, $summary, $duration, $preview]) {
            Module::query()->updateOrCreate(
                ['course_id' => $courseId, 'order_index' => $order],
                [
                    'title' => $title,
                    'content_type' => $type,
                    'content_summary' => $summary,
                    'duration_minutes' => $duration,
                    'is_preview' => $preview,
                ],
            );
        }

        Enrollment::query()->updateOrCreate(
            ['user_id' => $student1->id, 'course_id' => $courseGame->id],
            ['status' => EnrollmentStatus::Active, 'progress_percent' => 65, 'enrolled_at' => now()->subDays(5)],
        );

        Enrollment::query()->updateOrCreate(
            ['user_id' => $student1->id, 'course_id' => $courseApi->id],
            ['status' => EnrollmentStatus::Completed, 'progress_percent' => 100, 'enrolled_at' => now()->subDays(12), 'completed_at' => now()->subDay()],
        );

        Enrollment::query()->updateOrCreate(
            ['user_id' => $student2->id, 'course_id' => $courseMulmed->id],
            ['status' => EnrollmentStatus::Active, 'progress_percent' => 40, 'enrolled_at' => now()->subDays(3)],
        );

        if (GameScore::query()->count() === 0) {
            GameScore::query()->create([
                'user_id' => $student1->id,
                'course_id' => $courseGame->id,
                'game_title' => 'Finding Treasure: Perakitan PC',
                'score' => 940,
                'max_score' => 1000,
                'completion_seconds' => 148,
                'played_at' => now()->subHours(6),
            ]);

            GameScore::query()->create([
                'user_id' => $student2->id,
                'course_id' => $courseGame->id,
                'game_title' => 'Finding Treasure: Perakitan PC',
                'score' => 860,
                'max_score' => 1000,
                'completion_seconds' => 192,
                'played_at' => now()->subHours(3),
            ]);

            GameScore::query()->create([
                'user_id' => $admin->id,
                'course_id' => $courseApi->id,
                'game_title' => 'HTTP Status Sprint',
                'score' => 980,
                'max_score' => 1000,
                'completion_seconds' => 95,
                'played_at' => now()->subHours(2),
            ]);
        }
    }
}
