<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events=Event::all();
           return response()->json([
            'status' => true,
            'message' => 'Events retrieved successfully',
            'data' => $events
        ], 200);
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'required|string',
            'event_date'=>'required',
        ]);
        $event= Event::create($request->all());

          return response()->json([
            'status' => true,
            'message' => 'Events Created successfully',
            'data' => $event
        ], 200);
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $event=Event::find($id);
        return response()->json([
            'status' => true,
            'message' => 'Events retrived successfully',
            'data' => $event
        ], 200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $event=Event::find($id);
        $event->name=$request->name;
        $event->description=$request->description;
        $event->event_date=$request->event_date;
        $event->save();

          return response()->json([
            'status' => true,
            'message' => 'Events Updated successfully',
            'data' => $event
        ], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event=Event::find($id);
        $event->destroy();
          return response()->json([
            'status' => true,
            'message' => 'Events Deletd successfully',
        ], 200);
    }
}
