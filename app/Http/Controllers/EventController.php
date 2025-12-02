<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\DB;

class EventController extends Controller
{
    public function getWarmupEvents()
    {
        return Event::all();
    }

    /**
     * Task 1: Return all events with their workshops (max 2 SQL queries)
     */
    public function getEventsWithWorkshops()
    {
        $events = Event::with('workshops')->get();
        return response()->json($events);
    }

    /**
     * Task 2: Return only future events (based on earliest workshop start time)
     * Max 3 SQL queries, all filtering in DB
     */
    public function getFutureEventsWithWorkshops()
    {
        $now = now();

        // Step 1: Get event IDs where the earliest workshop starts after now
        $futureEventIds = DB::table('workshops')
            ->select('event_id')
            ->groupBy('event_id')
            ->havingRaw('MIN(start) > ?', [$now])
            ->pluck('event_id');

        // Step 2: Load events + their workshops (2 queries: events + workshops)
        $events = Event::with('workshops')
            ->whereIn('id', $futureEventIds)
            ->get();

        return response()->json($events);
    }
}