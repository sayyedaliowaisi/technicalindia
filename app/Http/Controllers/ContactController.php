<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\LeadNotification;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $lead = Lead::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'service' => $request->service,
            'message' => $request->message,
        ]);

        Mail::to('mohammadali786cbr@gmail.com')
            ->send(new LeadNotification($lead->toArray()));

        return back()->with(
            'success',
            'Message sent successfully!'
        );
    }
}