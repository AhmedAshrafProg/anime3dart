<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;

class ContactController extends Controller
{
    // Display all messages
    public function index()
    {
        $contacts = Contact::latest()->paginate(10);

        $totalMessages = Contact::count();
        $unreadMessages = Contact::where('is_read', false)->count();

        return view('admin.contacts.index', compact(
            'contacts',
            'totalMessages',
            'unreadMessages'
        ));
    }

    // Display a single message
    public function show(Contact $contact)
    {
        $contact->update(['is_read' => true]);

        return view('admin.contacts.show', compact('contact'));
    }

    // Delete a message
    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()
            ->route('admin.contacts.index')
            ->with('success', 'Message deleted successfully!');
    }
}

