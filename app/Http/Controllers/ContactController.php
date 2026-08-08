<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        // Validate form inputs
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email',
            'phone'    => 'nullable|string',
            'category' => 'required|string',
            'subject'  => 'required|string|max:255',
            'message'  => 'required|string',
        ]);

        $adminEmail = 'kalharachamath300@gmail.com'; // Your admin email

        // Send email using Mail::raw
        Mail::raw(
            "Name: {$request->name}\n".
            "Email: {$request->email}\n".
            "Phone: {$request->phone}\n".
            "Category: {$request->category}\n".
            "Message: {$request->message}\n",
            function ($message) use ($request, $adminEmail) {
                $message->to($adminEmail)
                        ->subject('New Contact Us Message: ' . $request->subject)
                        ->from($request->email, $request->name);
            }
        );

        return back()->with('success', 'Message sent successfully!');
    }
}
