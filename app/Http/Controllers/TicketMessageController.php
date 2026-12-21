<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;

class TicketMessageController extends Controller
{
    public function store(Request $request, $ticketId)
    {
        if (!auth()->check()) {
            return redirect()->route('auth');
        }
        $ticket = Ticket::findOrFail($ticketId);
        if (auth()->user()->role != 2 && $ticket->user_id != auth()->id()) {
            abort(403);
        }
        if ($ticket->status == 'closed') {
            return back()->with('error', 'Обращение закрыто, отправка сообщений невозможна');
        }
        $request->validate([
            'message' => ['required', 'string'],
        ]);
        $msg = new TicketMessage();
        $msg->user_id = auth()->id();
        $msg->ticket_id = $ticket->id;
        $msg->message = $request->message;
        $msg->save();

        if (auth()->user()->role == 2) {
            NotificationController::notify($ticket->user_id, 'ticket', 'Администратор ответил на обращение «' . $ticket->subject . '»');
        }
        return back()->with('success', 'Сообщение отправлено');
    }
}
