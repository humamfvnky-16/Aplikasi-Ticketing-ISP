<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\Attachment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Ticket::with(['customer', 'assignedUser', 'creator']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->user()->role === 'technician') {
            $query->where('assigned_to', $request->user()->id);
        }

        return $query->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'title' => 'required|string',
            'description' => 'required|string',
            'problem_type' => 'required|string',
            'priority' => 'required|in:low,medium,high,urgent',
        ]);

        $ticket = Ticket::create([
            'customer_id' => $request->customer_id,
            'title' => $request->title,
            'description' => $request->description,
            'problem_type' => $request->problem_type,
            'priority' => $request->priority,
            'created_by' => $request->user()->id,
        ]);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'status' => 'open',
            'created_by' => $request->user()->id,
        ]);

        return response()->json($ticket->load(['customer', 'creator']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Ticket $ticket)
    {
        return $ticket->load(['customer', 'assignedUser', 'creator', 'logs.user', 'attachments.uploader']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'title' => 'sometimes|string',
            'description' => 'sometimes|string',
            'problem_type' => 'sometimes|string',
            'priority' => 'sometimes|in:low,medium,high,urgent',
        ]);

        $ticket->update($request->only(['title', 'description', 'problem_type', 'priority']));

        return response()->json($ticket);
    }

    public function assign(Request $request, Ticket $ticket)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $ticket->update(['assigned_to' => $request->assigned_to, 'status' => 'assigned']);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'status' => 'assigned',
            'created_by' => $request->user()->id,
        ]);

        return response()->json($ticket->load('assignedUser'));
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => 'required|in:open,assigned,on_the_way,on_site,resolved,closed',
            'note' => 'nullable|string',
        ]);

        $oldStatus = $ticket->status;
        $ticket->update(['status' => $request->status]);

        if ($request->status === 'closed') {
            $ticket->update(['closed_at' => now()]);
        }

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'status' => $request->status,
            'note' => $request->note,
            'created_by' => $request->user()->id,
        ]);

        return response()->json($ticket);
    }

    public function upload(Request $request, Ticket $ticket)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $request->file('file')->store('attachments', 'public');

        $attachment = Attachment::create([
            'ticket_id' => $ticket->id,
            'file_path' => $path,
            'uploaded_by' => $request->user()->id,
        ]);

        return response()->json($attachment, 201);
    }
}
