<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function sendMail(Request $request)
    {
        try{
            $validated = $request->validate([
                'name'=>'required|string',
                'email'=>'required|email',
                'subject'=>'required|string',
                'message'=>'required|string'
            ]);

            Mail::to('fanuelnashon517@gmail.com')->send(new ContactMail($validated));

            return redirect()->back()->with('success', 'Thank you for contacting us, We will get back to you soon!');
        }

        catch(\Exception $e)
        {
            Log::error('Mail sending failed: ' .$e->getMessage());

            return redirect()->back()->with('failure', 'Something went wrong, please refill the form');
        }
    }
}
