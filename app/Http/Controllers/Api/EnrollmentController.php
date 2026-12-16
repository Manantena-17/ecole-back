<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $request->validate([
            'status'         => 'nullable|in:pending,active,completed',
            'payment_status' => 'nullable|in:unpaid,paid',
        ]);

        $perPage = min($request->integer('per_page', 15), 100);

        $p = Enrollment::query()
            ->with(['student:id,name,email', 'course:id,title,price'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('payment_status'), fn ($q) => $q->where('payment_status', $request->payment_status))
            ->orderByDesc('id')
            ->paginate($perPage);

        return $this->paginated($p, 'Liste des inscriptions');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|integer|exists:students,id',
            'course_id'  => 'required|integer|exists:courses,id',
        ]);

        // 409 si l'étudiant est déjà inscrit à ce cours
        $exists = Enrollment::where('student_id', $data['student_id'])
            ->where('course_id', $data['course_id'])
            ->exists();

        if ($exists) {
            return $this->fail('Cet étudiant est déjà inscrit à ce cours.', 409);
        }

        $enrollment = Enrollment::create($data + [
                'status'         => 'pending',
                'payment_status' => 'unpaid',
            ]);

        return $this->ok(
            $enrollment->fresh()->load(['student:id,name,email', 'course:id,title,price']),
            'Inscription créée',
            201
        );
    }

    public function complete(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'completed']);

        return $this->ok(
            $enrollment->fresh()->load(['student:id,name,email', 'course:id,title,price']),
            'Inscription terminée'
        );
    }
}
