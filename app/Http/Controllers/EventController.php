<?php

namespace App\Http\Controllers;

use App\Http\Requests\Event\DestroyEventRequest;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * List all events.
     * GET /api/events
     */
    public function index(Request $request): JsonResponse
    {
        $events = Event::with(['organizer:id,name,email', 'participants:id,name,email'])
            ->withCount('participants')
            ->latest()
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Events retrieved successfully',
            'data' => $events,
        ]);
    }

    /**
     * Create a new event.
     * POST /api/events
     */
    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = $request->user()->events()->create($request->validated());
        $event->load('organizer:id,name,email');

        return response()->json([
            'status' => true,
            'message' => 'Event created successfully',
            'data' => $event,
        ], 201);
    }

    /**
     * Show a single event.
     * GET /api/events/{id}
     */
    public function show(Event $event): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Event retrieved successfully',
            'data' => $this->formatEvent($event),
        ]);
    }

    /**
     * Get event data for editing (same fields as show).
     * GET /api/events/{id}/edit
     */
    public function edit(Event $event): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => 'Event data for editing retrieved successfully',
            'data' => $this->formatEvent($event),
        ]);
    }

    /**
     * Update an event (owner only).
     * PUT/PATCH /api/events/{id}
     */
    public function update(UpdateEventRequest $request, Event $event): JsonResponse
    {
        $event->update($request->validated());

        return response()->json([
            'status' => true,
            'message' => 'Event updated successfully',
            'data' => $this->formatEvent($event),
        ]);
    }

    /**
     * Delete an event (owner only).
     * DELETE /api/events/{id}
     */
    public function destroy(DestroyEventRequest $request, Event $event): JsonResponse
    {
        $event->delete();

        return response()->json([
            'status' => true,
            'message' => 'Event deleted successfully',
        ]);
    }

    private function formatEvent(Event $event): Event
    {
        $event->load(['organizer:id,name,email', 'participants:id,name,email']);
        $event->loadCount('participants');

        return $event;
    }
}
