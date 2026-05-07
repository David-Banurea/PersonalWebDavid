<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    /**
     * Show the homepage
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Show the projects page
     */
    public function projects()
    {
        return view('projects');
    }

    /**
     * Show the contact page
     */
    public function showContact()
    {
        return view('contact');
    }

    /**
     * Handle contact form submission
     */
    public function handleContact(Request $request)
    {
        // Validate the form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'category' => 'nullable|string|in:project,collaboration,feedback,other',
            'message' => 'required|string|min:10|max:5000',
            'budget' => 'nullable|string|in:under_1m,1m_5m,5m_10m,10m_plus',
            'agree' => 'required|accepted',
        ]);

        // In a real application, you would send this via email
        // For now, we'll just store it or send a simple response
        
        // Example: Send email (uncomment when email config is set up)
        // Mail::send('emails.contact', $validated, function ($message) use ($validated) {
        //     $message->to('david@example.com')
        //             ->replyTo($validated['email'])
        //             ->subject('New Contact Form Submission: ' . $validated['subject']);
        // });

        // Log the contact message (for demonstration)
        \Log::info('Contact form submitted:', $validated);

        // Redirect back with success message
        return back()->with('success', 'Thank you for your message! I will get back to you soon.');
    }
}
