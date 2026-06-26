<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use Illuminate\Http\Request;

class LanguageItemController extends Controller
{
    public function index()
    {
        $languages = Language::orderBy('sort_order')->get();
        return view('admin.languages.index', compact('languages'));
    }

    public function create()
    {
        return view('admin.languages.create');
    }

    public function store(Request $request)
    {
        Language::create($this->validateData($request));
        return redirect()->route('admin.languages.index')->with('status', 'Language created.');
    }

    public function edit(Language $language)
    {
        return view('admin.languages.edit', compact('language'));
    }

    public function update(Request $request, Language $language)
    {
        $language->update($this->validateData($request));
        return redirect()->route('admin.languages.index')->with('status', 'Language updated.');
    }

    public function destroy(Language $language)
    {
        $language->delete();
        return redirect()->route('admin.languages.index')->with('status', 'Language deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name_en' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'name_de' => ['nullable', 'string', 'max:255'],
            'name_ckb' => ['nullable', 'string', 'max:255'],
            'name_bad' => ['nullable', 'string', 'max:255'],
            'level_en' => ['required', 'string', 'max:255'],
            'level_ar' => ['nullable', 'string', 'max:255'],
            'level_de' => ['nullable', 'string', 'max:255'],
            'level_ckb' => ['nullable', 'string', 'max:255'],
            'level_bad' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
