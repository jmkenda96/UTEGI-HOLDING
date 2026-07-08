<?php

namespace App\Http\Controllers;

use App\Mail\PartnerMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PartnerController extends Controller
{
    public function sendMail(Request $request)
    {

        try {

            $validated = $request->validate([
                'name'=>'required|string',
                'email'=>'required|email',
                'type'=>'required|string',
                'message'=>'required|string'
            ]);

            Mail::to('fanuelnashon1@gmail.com')->send(new PartnerMail($validated));

            return redirect()->back()->with('success', 'Thank you for contacting us, expect to hear from us soon');
        }

        catch(\Exception $e)
        {
            Log::error("Failed to send email. " . $e->getMessage());

            return redirect()->back()->with('failure', 'Something went wrong, please re-submit');
        }
    }
}
