<?php

namespace App\Http\Controllers;

use App\Http\Requests\Participant\RegisterParticipantRequest;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParticipantController extends Controller
{
    public function index(Event $event): JsonResponse
    {
        $participants = $event->participants()
            ->select('users.id', 'users.name', 'users.email')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Participants retrieved successfully',
            'data' => $participants,
        ]);
    }

    public function register(RegisterParticipantRequest $request, Event $event): JsonResponse
    {
        $user = $request->user();

        if ($event->user_id === $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Event organizer cannot register as a participant',
            ], 422);
        }

        if ($event->participants()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'You are already registered for this event',
            ], 422);
        }

        if ($event->isFull()) {
            return response()->json([
                'status' => false,
                'message' => 'This event has reached maximum participant capacity',
            ], 422);
        }

        $event->participants()->attach($user->id, ['registered_at' => now()]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully registered for the event',
            'data' => [
                'event_id' => $event->id,
                'user_id' => $user->id,
                'registered_at' => now()->toDateTimeString(),
            ],
        ], 201);
    }

    public function unregister(Request $request, Event $event): JsonResponse
    {
        $user = $request->user();

        if (! $event->participants()->where('user_id', $user->id)->exists()) {
            return response()->json([
                'status' => false,
                'message' => 'You are not registered for this event',
            ], 422);
        }

        $event->participants()->detach($user->id);

        return response()->json([
            'status' => true,
            'message' => 'Successfully unregistered from the event',
        ]);
    }

    public function myRegistrations(Request $request): JsonResponse
    {
        $events = $request->user()
            ->registeredEvents()
            ->with(['organizer:id,name,email'])
            ->withCount('participants')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Your registered events retrieved successfully',
            'data' => $events,
        ]);
    }
}
