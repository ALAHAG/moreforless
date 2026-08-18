<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $message = ContactMessage::create([
            ...$request->safe()->only(['name', 'email', 'message']),
            'ip_address' => $request->ip(),
        ]);

        if ($to = setting('contact.email')) {
            Mail::to($to)->send(new ContactMessageReceived($message));
        }

        return redirect()
            ->to(route('home').'#contact')
            ->with('status', 'Thanks for reaching out!')
            ->with('status_description', "We'll get back to you as soon as we can.");
    }
}
