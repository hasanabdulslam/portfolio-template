<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * تعريف كل الإعدادات النصية المجمّعة.
     * (الملفات: الصورة و CV تُعالَج بشكل منفصل أسفل، لأنها رفع ملفات)
     */
    public static function definitions(): array
    {
        return [
            'Branding' => [
                'site_logo' => ['label' => 'Logo text (e.g. ~/hasan)', 'type' => 'text', 'translatable' => false],
                'site_name' => ['label' => 'Full name (title & footer)', 'type' => 'text', 'translatable' => false],
            ],
            'Hero' => [
                'hero_role'      => ['label' => 'Role badge (top small text)', 'type' => 'text',     'translatable' => true],
                'hero_title'     => ['label' => 'Hero title',                 'type' => 'textarea', 'translatable' => true],
                'hero_subtitle'  => ['label' => 'Hero subtitle',              'type' => 'textarea', 'translatable' => true],
                'hero_availability' => ['label' => 'Availability bar',         'type' => 'text',     'translatable' => true],
            ],
            'About' => [
                'about_p1' => ['label' => 'About paragraph 1', 'type' => 'textarea', 'translatable' => true],
                'about_p2' => ['label' => 'About paragraph 2', 'type' => 'textarea', 'translatable' => true],
            ],
            'Contact & Social' => [
                'social_email'    => ['label' => 'Email',           'type' => 'text', 'translatable' => false],
                'social_phone'    => ['label' => 'Phone',           'type' => 'text', 'translatable' => false],
                'social_linkedin' => ['label' => 'LinkedIn URL',    'type' => 'text', 'translatable' => false],
                'social_github'   => ['label' => 'GitHub URL',      'type' => 'text', 'translatable' => false],
            ],
        ];
    }

    public function index()
    {
        $groups = static::definitions();
        return view('admin.settings.index', compact('groups'));
    }

    public function update(Request $request)
    {
        $locales = ['en', 'ar', 'de', 'ckb', 'bad'];

        // 1) حفظ كل الحقول النصية
        foreach (static::definitions() as $group => $items) {
            foreach ($items as $key => $meta) {
                if ($meta['translatable']) {
                    $data = [];
                    foreach ($locales as $loc) {
                        $data[$loc] = $request->input($key . '_' . $loc, '');
                    }
                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => json_encode($data, JSON_UNESCAPED_UNICODE), 'is_translatable' => true]
                    );
                } else {
                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => $request->input($key, ''), 'is_translatable' => false]
                    );
                }
            }
        }

        // 2) رفع الصورة الشخصية (اختياري)
        $request->validate([
            'profile_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'cv_file'       => ['nullable', 'mimes:pdf', 'max:8192'],
        ]);

        if ($request->hasFile('profile_image')) {
            $old = Setting::where('key', 'profile_image')->first();
            if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                Storage::disk('public')->delete($old->value);
            }
            $path = $request->file('profile_image')->store('site', 'public');
            Setting::updateOrCreate(['key' => 'profile_image'], ['value' => $path, 'is_translatable' => false]);
        }

        // 3) رفع ملف CV (اختياري)
        if ($request->hasFile('cv_file')) {
            $old = Setting::where('key', 'cv_file')->first();
            if ($old && $old->value && Storage::disk('public')->exists($old->value)) {
                Storage::disk('public')->delete($old->value);
            }
            $path = $request->file('cv_file')->store('site', 'public');
            Setting::updateOrCreate(['key' => 'cv_file'], ['value' => $path, 'is_translatable' => false]);
        }

        return redirect()->route('admin.settings.index')->with('status', 'Settings saved.');
    }
}
