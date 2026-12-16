<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Instructor;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $perPage = min($request->integer('per_page', 15), 100);
        $p = Instructor::orderByDesc('id')->paginate($perPage);

        return $this->paginated($p, 'Liste des formateurs');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:instructors,email',
            'specialty' => 'required|string|max:255',
        ], ['email.unique' => "L'email est déjà utilisé."]);

        $instructor = Instructor::create($data);

        return $this->ok($instructor->fresh(), 'Formateur créé', 201);
    }
}
