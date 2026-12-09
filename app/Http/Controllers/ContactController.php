<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        // Validate the submitted information
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:2000',
        ], [
            'name.required' => 'Please enter your full name.',
            'name.max' => 'Your name must not exceed 150 characters.',

            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Your email must not exceed 255 characters.',

            'message.required' => 'Please enter your message.',
            'message.min' => 'Your message must contain at least 10 characters.',
            'message.max' => 'Your message must not exceed 2000 characters.',
        ]);

        // Save the validated information
        ContactMessage::create($validated);

        // Redirect with a success notification
        return redirect()
            ->route('contact.create')
            ->with(
                'success',
                'Your message has been sent successfully. Thank you for contacting BraBunBon Boarding House!'
            );
    }
}