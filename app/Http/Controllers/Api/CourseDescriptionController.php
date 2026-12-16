<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AiUnavailableException;
use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Course;
use App\Services\AiDescriptionService;

class CourseDescriptionController extends Controller
{
    use ApiResponse;

    private function payload(Course $course, bool $generated): array
    {
        return [
            'course_id'   => $course->id,
            'description' => $course->description,
            'generated'   => $generated,
        ];
    }

    public function generate(Course $course, AiDescriptionService $ai)
    {
        // Description déjà présente : on la retourne sans rappeler l'IA
        if (filled($course->description)) {
            return $this->ok($this->payload($course, false), 'Description existante (aucun appel IA)');
        }

        try {
            $text = $ai->generate($course->load('instructor'));
        } catch (AiUnavailableException $e) {
            return $this->fail('Service IA indisponible : ' . $e->getMessage(), 503);
        }

        $course->update(['description' => $text]);

        return $this->ok($this->payload($course, true), 'Description générée');
    }

    public function show(Course $course)
    {
        if (blank($course->description)) {
            return $this->fail('Aucune description pour ce cours.', 404);
        }

        return $this->ok($this->payload($course, false), 'Description du cours');
    }
}
