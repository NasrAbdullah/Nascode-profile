<?php

namespace App\Http\Controllers;

use App\Data\TechnologyTools;
use App\Models\Skill;

class SkillsController extends Controller
{
    public function index()
    {
        $skills = Skill::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $tools = TechnologyTools::all();

        $toolCategories = TechnologyTools::categories();

        return view('pages.skills.index', compact(
            'skills',
            'tools',
            'toolCategories'
        ));
    }
}
