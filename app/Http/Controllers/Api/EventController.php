<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index() {
        return response()->json(['data' => Event::all()]);
    }

    public function store(Request $request) {
        $val = $request->validate([
            'title' => 'required',
            'event_date' => 'required|date',
            'capacity' => 'required|integer',
            'price' => 'required|numeric'
        ]);
        $val['available_seats'] = $val['capacity']; // Set stok awal
        $event = Event::create($val);
        return response()->json(['message' => 'Event Created', 'data' => $event], 201);
    }
}