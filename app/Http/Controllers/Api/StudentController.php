<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 15), 100);

        $p = Student::query()
            ->when($request->filled('name'), fn ($q) => $q->where('name', 'like', '%' . $request->name . '%'))
            ->orderByDesc('id')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $p->items(),
            'message' => 'Liste des étudiants',
            'meta'    => [
                'total'        => $p->total(),
                'current_page' => $p->currentPage(),
                'last_page'    => $p->lastPage(),
                'per_page'     => $p->perPage(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:students,email',
            'phone'       => 'nullable|string|max:30',
            'enrolled_at' => 'nullable|date',
        ], ['email.unique' => "L'email est déjà utilisé."]);

        $data['enrolled_at'] = $data['enrolled_at'] ?? now();
        $student = Student::create($data);

        return response()->json([
            'success' => true,
            'data'    => $student->fresh(),
            'message' => 'Étudiant créé',
        ], 201);
    }

    public function show(Student $student)
    {
        return response()->json([
            'success' => true,
            'data'    => $student->load('enrollments'),
            'message' => "Détail de l'étudiant",
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'phone'       => 'nullable|string|max:30',
            'enrolled_at' => 'nullable|date',
        ], ['email.unique' => "L'email est déjà utilisé."]);

        $student->update($data);

        return response()->json([
            'success' => true,
            'data'    => $student->fresh(),
            'message' => 'Étudiant modifié',
        ]);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->noContent(); // 204
    }
}
