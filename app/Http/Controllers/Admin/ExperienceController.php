<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    public function index()
    {
        $experiences = Experience::orderBy('sort_order')->get();
        return view('admin.experiences.index', compact('experiences'));
    }

    public function create()
    {
        return view('admin.experiences.create');
    }

    public function store(Request $request)
    {
        Experience::create($this->validateData($request));
        return redirect()->route('admin.experiences.index')->with('status', 'Experience created.');
    }

    public function edit(Experience $experience)
    {
        return view('admin.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($this->validateData($request));
        return redirect()->route('admin.experiences.index')->with('status', 'Experience updated.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();
        return redirect()->route('admin.experiences.index')->with('status', 'Experience deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'date_range' => ['required', 'string', 'max:255'],
            'org' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_de' => ['nullable', 'string', 'max:255'],
            'title_ckb' => ['nullable', 'string', 'max:255'],
            'title_bad' => ['nullable', 'string', 'max:255'],
            'desc_en' => ['required', 'string'],
            'desc_ar' => ['nullable', 'string'],
            'desc_de' => ['nullable', 'string'],
            'desc_ckb' => ['nullable', 'string'],
            'desc_bad' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}