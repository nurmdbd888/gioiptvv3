<?php

namespace App\Http\Controllers;

use App\Models\AdminNotification;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = $request->user()->tickets()->with('latestMessage')->latest('updated_at')->get();
        return view('dashboard.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('dashboard.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $ticket = Ticket::create([
            'ticket_ref' => Ticket::makeRef(),
            'user_id' => $request->user()->id,
            'subject' => $data['subject'],
            'priority' => $data['priority'],
            'status' => 'open',
        ]);
        $ticket->messages()->create(['sender_role' => 'customer', 'message' => $data['message']]);

        AdminNotification::publish('New support ticket', $ticket->ticket_ref . ': ' . $ticket->subject, route('admin.tickets.show', $ticket));

        return redirect()->route('dashboard.tickets.show', $ticket)->with('status', 'Ticket created.');
    }

    public function show(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $ticket->load('messages');
        return view('dashboard.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === $request->user()->id, 403);
        $data = $request->validate(['message' => ['required', 'string', 'max:5000']]);

        $ticket->messages()->create(['sender_role' => 'customer', 'message' => $data['message']]);
        $ticket->update(['status' => 'open']);

        AdminNotification::publish('Customer replied', $ticket->ticket_ref . ': ' . $ticket->subject, route('admin.tickets.show', $ticket));

        return back();
    }
}
