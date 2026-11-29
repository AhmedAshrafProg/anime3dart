<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:5000',
        ]);

        Contact::create($validated);

        return redirect()
            ->route('contact.index')
            ->with('success', 'Your message has been sent successfully!');
    }
}
