<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 compte de test (identifiants à indiquer dans le README)
        User::updateOrCreate(
            ['email' => 'admin@ecole.test'],
            ['name' => 'Admin Test', 'password' => Hash::make('password123')]
        );

        // 3 formateurs
        $formateurs = collect([
            ['name' => 'Rabe Soa',    'email' => 'rabe.soa@example.com',    'specialty' => 'Développement web'],
            ['name' => 'Rakoto Jean', 'email' => 'rakoto.jean@example.com', 'specialty' => 'Data science'],
            ['name' => 'Rasoa Marie', 'email' => 'rasoa.marie@example.com', 'specialty' => 'Réseaux et sécurité'],
        ])->map(fn ($d) => Instructor::updateOrCreate(['email' => $d['email']], $d));

        // 5 cours (2 sans description pour pouvoir tester la génération par IA)
        $cours = collect([
            ['title' => 'Laravel pour débutants', 'description' => 'Apprenez à créer une API REST complète avec Laravel.', 'price' => 50000, 'duration_hours' => 20, 'instructor_id' => $formateurs[0]->id],
            ['title' => 'Vue.js : interfaces modernes', 'description' => null, 'price' => 45000, 'duration_hours' => 16, 'instructor_id' => $formateurs[0]->id],
            ['title' => 'Python pour la data', 'description' => null, 'price' => 60000, 'duration_hours' => 24, 'instructor_id' => $formateurs[1]->id],
            ['title' => 'Introduction au machine learning', 'description' => "Les bases de l'apprentissage automatique avec des cas pratiques.", 'price' => 80000, 'duration_hours' => 30, 'instructor_id' => $formateurs[1]->id],
            ['title' => 'Sécurité des réseaux', 'description' => 'Protégez une infrastructure : pare-feu, chiffrement et audits.', 'price' => 70000, 'duration_hours' => 18, 'instructor_id' => $formateurs[2]->id],
        ])->map(fn ($d) => Course::updateOrCreate(['title' => $d['title']], $d));

        // 4 étudiants
        $etudiants = collect([
            ['name' => 'Andry Rakotoarison', 'email' => 'andry.rakoto@example.com',  'phone' => '0341100001', 'enrolled_at' => now()->subDays(30)],
            ['name' => 'Hanta Razafy',       'email' => 'hanta.razafy@example.com',  'phone' => '0341100002', 'enrolled_at' => now()->subDays(20)],
            ['name' => 'Tiana Randria',      'email' => 'tiana.randria@example.com', 'phone' => '0341100003', 'enrolled_at' => now()->subDays(10)],
            ['name' => 'Mamy Rasolofo',      'email' => 'mamy.rasolofo@example.com', 'phone' => null,         'enrolled_at' => now()->subDays(2)],
        ])->map(fn ($d) => Student::updateOrCreate(['email' => $d['email']], $d));

        // 6 inscriptions : [étudiant, cours, statut, paiement]
        $inscriptions = [
            [0, 0, 'completed', 'paid'],
            [0, 2, 'active',    'paid'],
            [1, 0, 'pending',   'unpaid'],
            [1, 1, 'active',    'paid'],
            [2, 3, 'pending',   'unpaid'],
            [3, 4, 'completed', 'paid'],
        ];

        foreach ($inscriptions as [$e, $c, $statut, $paiement]) {
            Enrollment::updateOrCreate(
                ['student_id' => $etudiants[$e]->id, 'course_id' => $cours[$c]->id],
                ['status' => $statut, 'payment_status' => $paiement]
            );
        }
    }
}
