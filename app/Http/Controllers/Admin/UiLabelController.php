<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class UiLabelController extends Controller
{
    /**
     * تجميع تسميات الواجهة في مجموعات منطقية للعرض في الأدمن.
     */
    public static function groups(): array
    {
        return [
            'Navigation' => ['ui_nav_about','ui_nav_services','ui_nav_projects','ui_nav_experience','ui_nav_education','ui_nav_certifications','ui_nav_achievements','ui_nav_languages','ui_nav_activities','ui_nav_contact'],
            'Hero' => ['ui_role','ui_hero_cta_contact','ui_hero_cta_projects','ui_hero_cta_cv','ui_dev_badge'],
            'About' => ['ui_about_kicker','ui_about_title'],
            'Services' => ['ui_services_kicker','ui_services_title'],
            'Projects' => ['ui_projects_kicker','ui_projects_title','ui_projects_view','ui_projects_details','ui_github'],
            'Experience' => ['ui_experience_kicker','ui_experience_title'],
            'Education' => ['ui_education_kicker','ui_education_title'],
            'Certifications' => ['ui_certifications_kicker','ui_certifications_title','ui_certifications_view'],
            'Achievements' => ['ui_achievements_kicker','ui_achievements_title'],
            'Languages' => ['ui_languages_kicker','ui_languages_title'],
            'Activities' => ['ui_activities_kicker','ui_activities_title','ui_activities_empty'],
            'Contact form' => ['ui_contact_kicker','ui_contact_title','ui_contact_subtitle','ui_form_name','ui_form_email','ui_form_subject','ui_form_message','ui_form_send'],
            'Footer' => ['ui_footer_rights'],
        ];
    }

    public function index()
    {
        $groups = static::groups();
        return view('admin.ui_labels.index', compact('groups'));
    }

    public function update(Request $request)
    {
        $locales = ['en', 'ar', 'de', 'ckb', 'bad'];
        foreach (static::groups() as $group => $keys) {
            foreach ($keys as $key) {
                $data = [];
                foreach ($locales as $loc) {
                    $data[$loc] = $request->input($key . '_' . $loc, '');
                }
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => json_encode($data, JSON_UNESCAPED_UNICODE), 'is_translatable' => true]
                );
            }
        }
        return redirect()->route('admin.ui_labels.index')->with('status', 'UI labels saved.');
    }
}
