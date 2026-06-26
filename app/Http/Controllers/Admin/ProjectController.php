<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;   // [1] نستورد Storage للتعامل مع الملفات

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('sort_order')->get();
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);

        // [2] إذا رفع المستخدم صورة، نخزّنها ونحفظ مسارها
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('projects', 'public');
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('status', 'Project created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validateData($request);

        // [3] إذا رفع صورة جديدة، نحذف القديمة (إن وُجدت) ونحفظ الجديدة
        if ($request->hasFile('image')) {
            if ($project->image && Storage::disk('public')->exists($project->image)) {
                Storage::disk('public')->delete($project->image);
            }
            $data['image'] = $request->file('image')->store('projects', 'public');
        } else {
            // [4] لم يرفع صورة جديدة؟ نُبقي الصورة القديمة كما هي
            unset($data['image']);
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        // [5] عند حذف المشروع، نحذف صورته أيضاً من التخزين
        if ($project->image && Storage::disk('public')->exists($project->image)) {
            Storage::disk('public')->delete($project->image);
        }

        $project->delete();
        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }

   private function validateData(Request $request): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_de' => ['nullable', 'string', 'max:255'],
            'title_ckb' => ['nullable', 'string', 'max:255'],
            'title_bad' => ['nullable', 'string', 'max:255'],

            'description_en' => ['required', 'string'],
            'description_ar' => ['nullable', 'string'],
            'description_de' => ['nullable', 'string'],
            'description_ckb' => ['nullable', 'string'],
            'description_bad' => ['nullable', 'string'],

            'tech_stack' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}