<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_archive_shows_published_and_unpublished_projects(): void
    {
        $category = Category::create([
            'name_ar' => 'تصميم',
            'name_en' => 'Design',
            'slug' => 'design',
            'is_active' => true,
        ]);

        Project::create([
            'category_id' => $category->id,
            'title_ar' => 'مشروع منشور',
            'title_en' => 'Published project',
            'slug' => 'published-project',
            'status' => 'completed',
            'is_featured' => false,
            'is_published' => true,
        ]);

        Project::create([
            'category_id' => $category->id,
            'title_ar' => 'مسودة مشروع',
            'title_en' => 'Draft project',
            'slug' => 'draft-project',
            'status' => 'planned',
            'is_featured' => false,
            'is_published' => false,
        ]);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('مشروع منشور')
            ->assertSee('مسودة مشروع');
    }

    public function test_unpublished_project_details_are_public(): void
    {
        Project::create([
            'title_ar' => 'مسودة مشروع',
            'title_en' => 'Draft project',
            'slug' => 'draft-project',
            'status' => 'planned',
            'is_featured' => false,
            'is_published' => false,
        ]);

        $this->get('/projects/draft-project')
            ->assertOk()
            ->assertSee('مسودة مشروع');
    }
}
