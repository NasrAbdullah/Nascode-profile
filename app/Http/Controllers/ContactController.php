<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessageReceived;
use App\Models\Message;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class ContactController extends Controller
{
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'company_website' => ['prohibited'],
        ]);

        $contactMessage = Message::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'is_read' => false,
        ]);

        try {
            $receiver = config('mail.receiver');

            if (!is_string($receiver) || trim($receiver) === '') {
                throw new RuntimeException(
                    'Contact receiver email is not configured.'
                );
            }

            Mail::to($receiver)->send(
                new ContactMessageReceived($contactMessage)
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'sent',
                ], 200);
            }

            return redirect()
                ->back()
                ->with('contact_success', true)
                ->withFragment('contact-form');

        } catch (Throwable $exception) {
            Log::error('Contact notification email failed.', [
                'contact_message_id' => $contactMessage->id,
                'exception' => get_class($exception),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => 'saved_email_failed',
                ], 202);
            }

            return redirect()
                ->back()
                ->with('contact_saved_email_failed', true)
                ->withFragment('contact-form');
        }
    }
}
