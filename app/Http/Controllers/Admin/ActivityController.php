<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::orderByDesc('activity_date')->get();
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Activity::create($data);

        return redirect()->route('admin.activities.index')->with('status', 'Activity posted.');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $this->validateData($request);
        $activity->update($data);

        return redirect()->route('admin.activities.index')->with('status', 'Activity updated.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('admin.activities.index')->with('status', 'Activity deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'title_de' => ['nullable', 'string', 'max:255'],
            'title_ckb' => ['nullable', 'string', 'max:255'],
            'title_bad' => ['nullable', 'string', 'max:255'],

            'body_en' => ['required', 'string'],
            'body_ar' => ['nullable', 'string'],
            'body_de' => ['nullable', 'string'],
            'body_ckb' => ['nullable', 'string'],
            'body_bad' => ['nullable', 'string'],

            'activity_date' => ['required', 'date'],
        ]);
    }
}
