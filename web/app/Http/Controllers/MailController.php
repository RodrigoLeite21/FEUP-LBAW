<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailModel;

class MailController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
        ]);

        $mailData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        Mail::to($validated['email'])->send(new MailModel($mailData));

        return redirect()->route('home')->with('status', 'Email sent successfully!');
    }
}

