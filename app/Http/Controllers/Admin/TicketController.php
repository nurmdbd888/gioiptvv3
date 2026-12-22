<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Services\Notifier;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = Ticket::with('user', 'latestMessage')->latest('updated_at');
        if ($st = $request->query('status')) {
            $q->where('status', $st);
        }
        $tickets = $q->paginate(20)->withQueryString();
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('user', 'messages');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['message' => ['required', 'string', 'max:5000']]);

        $ticket->messages()->create(['sender_role' => 'admin', 'message' => $data['message']]);
        $ticket->update(['status' => $ticket->status === 'open' ? 'in_progress' : $ticket->status]);
        $ticket->touch();

        $mailed = Notifier::ticketReply($ticket, $data['message']);

        return back()->with('status', $mailed ? 'Reply sent and emailed to the customer.' : 'Reply saved (email could not be sent).');
    }

    public function status(Request $request, Ticket $ticket)
    {
        $data = $request->validate(['status' => ['required', 'in:open,in_progress,resolved,closed']]);
        $ticket->update($data);
        return back()->with('status', 'Status updated.');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.tickets.index')->with('status', 'Ticket deleted.');
    }
}
