<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::orderBy('sort_order')->get();
        return view('admin.sections.index', compact('sections'));
    }

    /**
     * حفظ الإظهار/الإخفاء + الترتيب لكل الأقسام دفعة واحدة.
     */
    public function update(Request $request)
    {
        $visible = $request->input('visible', []); // مصفوفة keys المرئية
        $orders  = $request->input('order', []);    // key => رقم الترتيب

        foreach (Section::all() as $section) {
            $section->update([
                'is_visible' => in_array($section->key, $visible, true),
                'sort_order' => (int) ($orders[$section->key] ?? $section->sort_order),
            ]);
        }

        return redirect()->route('admin.sections.index')->with('status', 'Sections updated.');
    }
}
