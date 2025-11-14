<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index(Request $request)
    {
        $skills = Skill::query()
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->orderBy('name')
            ->get();

        return response()->json($skills);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:skills,name'],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $skill = Skill::create($data);

        return $this->respond($request, $skill, 'Skill created.', 201);
    }

    public function show(Skill $skill)
    {
        return response()->json($skill->load('jobs', 'applicants'));
    }

    public function update(Request $request, Skill $skill)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255', "unique:skills,name,{$skill->id}"],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $skill->update($data);

        return $this->respond($request, $skill, 'Skill updated.');
    }

    public function destroy(Request $request, Skill $skill)
    {
        $skill->delete();

        return $this->respond($request, [], 'Skill removed.');
    }
}
