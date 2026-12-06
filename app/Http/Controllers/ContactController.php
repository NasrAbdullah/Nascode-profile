<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function show()
    {
        $settings = SiteSetting::query()
            ->pluck('value', 'key')
            ->toArray();

        $socialLinks = SocialLink::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.contact', compact(
            'settings',
            'socialLinks'
        ));
    }

    /**
     * Store a new contact message.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'company_website' => ['prohibited'],
        ]);

        Message::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        return redirect()
            ->back()
            ->with('contact_success', true);
    }
}
