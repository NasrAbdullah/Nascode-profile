<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Data\TechnologyTools;

class HomeController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::query()
            ->pluck('value', 'key')
            ->toArray();

        $services = Service::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $projects = Project::query()
            ->where('is_published', true)
            ->with(['category', 'skills'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $skills = Skill::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $tools = TechnologyTools::featured();

        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $socialLinks = SocialLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();


        return view('pages.home', compact(
            'settings',
            'services',
            'projects',
            'skills',
            'tools',
            'categories',
            'socialLinks',
        ));
    }
}