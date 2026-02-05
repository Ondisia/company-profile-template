<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Contact::create($validated);

        $locale = app()->getLocale();
        
        return redirect()->back()->with(
            'success',
            $locale === 'id' 
                ? 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.'
                : 'Your message has been sent successfully. We will contact you soon.'
        );
    }
}
