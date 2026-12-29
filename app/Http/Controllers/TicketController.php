<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::all();

        return view('admin.index', compact('tickets'));
    }

    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);

        return view('admin.show', compact('ticket'));
    }

    public function image($id)
    {
        $ticket = Ticket::findOrFail($id);

        if (!$ticket->image_path || !Storage::disk('public')->exists($ticket->image_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($ticket->image_path);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'reply' => 'nullable|string|max:5000',
            'status' => 'required|in:open,in_progress,closed',
        ]);

        $ticket = Ticket::findOrFail($id);

        $ticket->update([
            'reply' => $request->reply,
            'status' => $request->status,
        ]);

        return back()->with('success', __('messages.updated'));
    }

    public function track(Request $request)
    {
        $request->validate([
            'tracking_token' => 'required|string|size:40',
        ]);

        $ticket = Ticket::where(
            'tracking_token',
            $request->tracking_token
        )->first();

        if (!$ticket) {
            return back()->withErrors([
                'tracking_token' => __('messages.invalid_token'),
            ]);
        }

        return view('tickets.track', compact('ticket'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('tickets', 'public');
        }

        $ticket = Ticket::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'subject' => $request->subject,
            'description' => $request->description,
            'image_path' => $imagePath,
            'tracking_token' => Str::random(40),
        ]);

        return redirect('/tickets/create')
            ->with('success', __('messages.success'))
            ->with('tracking_token', $ticket->tracking_token);
    }
}