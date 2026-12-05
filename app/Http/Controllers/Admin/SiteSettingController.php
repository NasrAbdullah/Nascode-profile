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

        // Legacy profile fields
        'owner_name' => ['profile', 255],
        'owner_title' => ['profile', 255],
        'owner_bio' => ['profile', 3000],

        // Arabic profile
        'owner_name_ar' => ['profile', 255],
        'owner_title_ar' => ['profile', 255],
        'owner_bio_ar' => ['profile', 3000],

        // English profile
        'owner_name_en' => ['profile', 255],
        'owner_title_en' => ['profile', 255],
        'owner_bio_en' => ['profile', 3000],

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
            ->pluck('value', 'key')
            ->toArray();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $rules = [
            'settings' => ['required', 'array'],
        ];

        foreach (self::FIELDS as $key => [$group, $max]) {
            $rules["settings.{$key}"] = [
                'sometimes',
                'nullable',
                'string',
                "max:{$max}",
            ];
        }

        $rules['settings.default_language'] = [
            'sometimes',
            'nullable',
            'in:ar,en',
        ];

        $rules['settings.contact_email'] = [
            'sometimes',
            'nullable',
            'email',
            'max:255',
        ];

        $validated = $request->validate($rules);

        $values = $validated['settings'];

        DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                if (!array_key_exists($key, self::FIELDS)) {
                    continue;
                }

                [$group] = self::FIELDS[$key];

                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $value,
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
