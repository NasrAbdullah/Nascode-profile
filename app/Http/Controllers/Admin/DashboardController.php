<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Message;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects' => Project::count(),
            'published_projects' => Project::where('is_published', true)->count(),
            'skills' => Skill::count(),
            'services' => Service::count(),
            'categories' => Category::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];

        $recentProjects = Project::with('category')
            ->latest()
            ->take(5)
            ->get();

        $recentMessages = Message::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentProjects',
            'recentMessages'
        ));
    }
}
