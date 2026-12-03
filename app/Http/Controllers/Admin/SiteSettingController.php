<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteSettingController extends Controller
{
    private const FIELDS = [
        'site_name' => ['general', 255],
        'site_tagline' => ['general', 255],
        'site_description' => ['general', 2000],
        'default_language' => ['general', 10],

        'owner_name' => ['profile', 255],
        'owner_title' => ['profile', 255],
        'owner_bio' => ['profile', 3000],

        'contact_email' => ['contact', 255],
        'contact_phone' => ['contact', 50],
        'whatsapp_number' => ['contact', 50],
        'contact_location' => ['contact', 255],

        'seo_title' => ['seo', 255],
        'seo_description' => ['seo', 1000],
        'seo_keywords' => ['seo', 1000],

        'footer_text' => ['footer', 1000],
        'copyright_text' => ['footer', 255],
    ];

    public function index()
    {
        $settings = SiteSetting::query()
            ->get()
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [];

        foreach (self::FIELDS as $key => [$group, $max]) {
            $rules["settings.{$key}"] = [
                'nullable',
                'string',
                "max:{$max}",
            ];
        }

        $rules['settings.default_language'] = [
            'nullable',
            'in:ar,en',
        ];

        $rules['settings.contact_email'] = [
            'nullable',
            'email',
            'max:255',
        ];

        $validated = $request->validate($rules);

        $values = $validated['settings'] ?? [];

        DB::transaction(function () use ($values) {
            foreach (self::FIELDS as $key => [$group, $max]) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $values[$key] ?? null,
                        'group' => $group,
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Your website settings have been saved successfully.');
    }
}