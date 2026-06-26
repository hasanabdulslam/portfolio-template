<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        Service::create($data);

        return redirect()->route('admin.services.index')->with('status', 'Service created.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateData($request);
        $service->update($data);

        return redirect()->route('admin.services.index')->with('status', 'Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('status', 'Service deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            // الإنجليزية مطلوبة (الأساس)، والبقية اختيارية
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

            'icon' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }
}
