<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Ticket;

class ApiTicketController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        unset($data['image']);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('tickets', 'public');
        }

        $data['tracking_token'] = Str::random(40);

        $ticket = Ticket::create($data);

        return response()->json([
            'message' => 'Ticket created successfully',
            'id' => $ticket->id,
            'tracking_token' => $ticket->tracking_token,
        ], 201);
    }

    public function track(Request $request)
    {
        $request->validate([
            'tracking_token' => 'required|string|size:40',
        ]);

        $ticket = Ticket::where('tracking_token', $request->tracking_token)->first();

        if (!$ticket) {
            return response()->json([
                'message' => 'Ticket not found',
            ], 404);
        }

        return response()->json([
            'id' => $ticket->id,
            'subject' => $ticket->subject,
            'description' => $ticket->description,
            'status' => $ticket->status,
            'reply' => $ticket->reply,
        ]);
    }
}