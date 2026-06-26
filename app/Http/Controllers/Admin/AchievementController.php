<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderBy('sort_order')->get();
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        Achievement::create($this->validateData($request));
        return redirect()->route('admin.achievements.index')->with('status', 'Achievement created.');
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $achievement->update($this->validateData($request));
        return redirect()->route('admin.achievements.index')->with('status', 'Achievement updated.');
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return redirect()->route('admin.achievements.index')->with('status', 'Achievement deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'text_en' => ['required', 'string'],
            'text_ar' => ['nullable', 'string'],
            'text_de' => ['nullable', 'string'],
            'text_ckb' => ['nullable', 'string'],
            'text_bad' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
