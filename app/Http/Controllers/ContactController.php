<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','min:2','max:100'],
            'email' => ['required','email','max:150'],
            'subject' => ['nullable','string','max:150'],
            'phone' => ['nullable','string','max:50'],
            'message' => ['required','string','min:10','max:5000'],
        ]);

        // Ici, vous pouvez envoyer un email ou enregistrer le message
        // mail / job / log, etc.

        return back()->with('success', 'Merci pour votre message. Nous vous répondrons sous 24h.');
    }
}
