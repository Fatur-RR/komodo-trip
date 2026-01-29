<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Payment;


class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payment = Payment::where('external_id', $request->external_id)->first();

        if (!$payment) return response()->json(['error' => 'Not found'], 404);

        if ($request->status === 'PAID') {
            $payment->update([
                'status' => 'PAID',
                'paid_at' => now(),
            ]);

            // Update booking payment status jika field payment_status ada di TripBooking
            if ($payment->booking) {
                $payment->booking->update([
                    'status' => 'PAID',
                ]);
            }
        } elseif ($request->status === 'FAILED' || $request->status === 'EXPIRED') {
            $payment->update([
                'status' => 'FAILED',
            ]);

            // Update booking payment status jika field payment_status ada di TripBooking
            if ($payment->booking) {
                $payment->booking->update([
                    'status' => 'FAILED',
                ]);
            }
        }

        return response()->json(['message' => 'OK']);
    }
}

