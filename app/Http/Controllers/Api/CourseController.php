<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    use ApiResponse;

    private function rules(): array
    {
        return [
            'title'          => 'required|string|max:255',
            'description'    => 'nullable|string',
            'price'          => 'required|numeric|min:0',
            'duration_hours' => 'required|integer|min:1',
            'instructor_id'  => 'required|integer|exists:instructors,id',
        ];
    }

    public function index(Request $request)
    {
        $request->validate([
            'sort'      => 'nullable|in:price,title,duration_hours,created_at',
            'direction' => 'nullable|in:asc,desc',
        ]);

        $perPage = min($request->integer('per_page', 15), 100);

        $p = Course::query()
            ->with('instructor:id,name,specialty')
            ->when($request->filled('instructor_id'), fn ($q) => $q->where('instructor_id', $request->instructor_id))
            ->orderBy($request->input('sort', 'id'), $request->input('direction', 'asc'))
            ->paginate($perPage);

        return $this->paginated($p, 'Liste des cours');
    }

    public function store(Request $request)
    {
        $course = Course::create($request->validate($this->rules()));

        return $this->ok($course->fresh()->load('instructor'), 'Cours créé', 201);
    }

    public function show(Course $course)
    {
        $course->load('instructor')->loadCount('enrollments');

        return $this->ok($course, 'Détail du cours');
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->validate($this->rules()));

        return $this->ok($course->fresh()->load('instructor'), 'Cours modifié');
    }

    public function destroy(Course $course)
    {
        // BONUS : bloquer si des inscriptions actives existent
        if ($course->enrollments()->where('status', 'active')->exists()) {
            return $this->fail('Impossible de supprimer ce cours : des inscriptions actives existent.', 409);
        }

        $course->delete();

        return response()->noContent(); // 204
    }
}
