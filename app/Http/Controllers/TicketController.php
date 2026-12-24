<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $tickets = Ticket::where('user_id', auth()->id())->latest()->paginate(10);
        $orders = Order::where('customer_id', auth()->id())->orWhere('executor_id', auth()->id())->get();
        return view('pages.tickets', ['tickets' => $tickets, 'orders' => $orders]);
    }

    public function store(Request $request)
    {
        if (!auth()->check() || auth()->user()->is_blocked) {
            abort(403);
        }
        $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'order_id' => ['nullable', 'exists:orders,id'],
        ]);
        $ticket = new Ticket();
        $ticket->user_id = auth()->id();
        $ticket->order_id = $request->order_id;
        $ticket->subject = $request->subject;
        $ticket->description = $request->description;
        $ticket->status = 'new';
        $ticket->save();
        return redirect()->route('tickets.show', $ticket->id)->with('success', 'Обращение создано');
    }

    public function show($id)
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $ticket = Ticket::findOrFail($id);
        if (auth()->user()->role != 2 && $ticket->user_id != auth()->id()) {
            abort(403);
        }
        return view('pages.ticket_show', ['ticket' => $ticket]);
    }

    public function adminIndex(Request $request)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $query = Ticket::query();
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $tickets = $query->latest()->paginate(15)->withQueryString();
        return view('admin.tickets', ['tickets' => $tickets]);
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check() || auth()->user()->role != 2) {
            abort(403);
        }
        $request->validate([
            'status' => ['required', 'in:new,in_progress,waiting_user,resolved,closed'],
        ]);
        $ticket = Ticket::findOrFail($id);
        $ticket->status = $request->status;
        $ticket->save();
        NotificationController::notify($ticket->user_id, 'ticket', 'Статус вашего обращения «' . $ticket->subject . '» изменён');
        return back()->with('success', 'Статус обращения обновлён');
    }
}
