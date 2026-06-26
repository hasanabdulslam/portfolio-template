<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Achievement;
use App\Models\Language;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        $projects = Project::orderBy('sort_order')->get();
        $activities = Activity::orderByDesc('activity_date')->take(6)->get();
        $experiences = Experience::orderBy('sort_order')->get();
        $skills = Skill::orderBy('sort_order')->get();
        $education = Education::orderBy('sort_order')->get();
        $certifications = Certification::orderBy('sort_order')->get();
        $achievements = Achievement::orderBy('sort_order')->get();
        $languages = Language::orderBy('sort_order')->get();

        return view('home', compact('services', 'projects', 'activities', 'experiences', 'skills', 'education', 'certifications', 'achievements', 'languages'));
    }

    // عرض صفحة تفاصيل مشروع واحد
    public function showProject(Project $project)
    {
        $otherProjects = Project::where('id', '!=', $project->id)
            ->orderBy('sort_order')
            ->take(3)
            ->get();

        return view('projects.show', compact('project', 'otherProjects'));
    }
}