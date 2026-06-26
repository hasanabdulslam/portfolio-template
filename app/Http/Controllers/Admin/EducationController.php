<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index()
    {
        $education = Education::orderBy('sort_order')->get();
        return view('admin.education.index', compact('education'));
    }

    public function create()
    {
        return view('admin.education.create');
    }

    public function store(Request $request)
    {
        Education::create($this->validateData($request));
        return redirect()->route('admin.education.index')->with('status', 'Education created.');
    }

    public function edit(Education $education)
    {
        return view('admin.education.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $education->update($this->validateData($request));
        return redirect()->route('admin.education.index')->with('status', 'Education updated.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        return redirect()->route('admin.education.index')->with('status', 'Education deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'date_range' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'degree_en' => ['required', 'string', 'max:255'],
            'degree_ar' => ['nullable', 'string', 'max:255'],
            'degree_de' => ['nullable', 'string', 'max:255'],
            'degree_ckb' => ['nullable', 'string', 'max:255'],
            'degree_bad' => ['nullable', 'string', 'max:255'],
            'desc_en' => ['nullable', 'string'],
            'desc_ar' => ['nullable', 'string'],
            'desc_de' => ['nullable', 'string'],
            'desc_ckb' => ['nullable', 'string'],
            'desc_bad' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
