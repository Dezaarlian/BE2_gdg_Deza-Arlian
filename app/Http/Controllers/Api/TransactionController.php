<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            // START TRANSACTION & LOCKING
            $result = DB::transaction(function () use ($request) {

                // 1. Kunci Row (User lain antre di sini)
                $event = Event::where('id', $request->event_id)->lockForUpdate()->first();

                // 2. Cek Stok
                if ($event->available_seats < $request->quantity) {
                    throw new \Exception("Tiket Habis!");
                }

                // 3. Update Stok
                $event->available_seats -= $request->quantity;
                $event->save();

                // 4. Buat Transaksi
                return Transaction::create([
                    'user_id' => $request->user()->id,
                    'event_id' => $event->id,
                    'quantity' => $request->quantity,
                    'total_price' => $event->price * $request->quantity,
                    'booking_code' => 'INV-' . strtoupper(Str::random(6)),
                    'status' => 'paid'
                ]);
            });

            return response()->json(['message' => 'Booking Success', 'data' => $result], 201);

        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 409);
        }
    }
}