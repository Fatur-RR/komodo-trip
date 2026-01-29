<?php

namespace App\Http\Controllers;

use App\Models\TripBooking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Xendit\Configuration;
use Xendit\Invoice\InvoiceApi;

class BookingPaymentController extends Controller
{
    public function pay($id)
    {
        $booking = TripBooking::with('tripable')->findOrFail($id);

        // Validasi tripable ada
        if (!$booking->tripable) {
            abort(404, 'Trip atau Charter tidak ditemukan');
        }

        // Ambil harga dari trip atau charter
        $pricePerPax = $booking->tripable->price;
        $amount = $booking->total_pax * $pricePerPax;

        // ✅ Jika include ticket
        if ($booking->include_ticket == 1) {
            $ticketPrice = $booking->tripable->ticket_price ?? 0;
            $amount += $booking->total_pax * $ticketPrice;
        }

        // Ambil nama trip
        $tripName = $booking->tripable->name ?? $booking->tripable->title ?? 'Trip';

        // Info ticket
        $ticketInfo = $booking->include_ticket == 1
            ? ' + Include Ticket'
            : ' (No Ticket)';

        // Description invoice
        $description = sprintf(
            'Booking %s | %d Pax%s | Code: %s',
            $tripName,
            $booking->total_pax,
            $ticketInfo,
            $booking->booking_code
        );



        // SET API KEY (WAJIB v7)
        Configuration::setXenditKey(config('services.xendit.secret_key'));

        // INIT INVOICE API
        $invoiceApi = new InvoiceApi();

        // CREATE INVOICE
        $externalId = 'BOOKING-' . $booking->id . '-' . time();
        $invoice = $invoiceApi->createInvoice([
            'external_id' => $externalId,
            'amount' => $amount,
            'payer_email' => $booking->email,
            'description' => $description,
        ]);

        // Insert ke table Payment
        Payment::create([
            'trip_booking_id' => $booking->id,
            'external_id'     => $externalId,
            'xendit_id'       => $invoice['id'],
            'amount'          => $amount,
            'status'          => 'PENDING',
            'invoice_url'     => $invoice['invoice_url'],
        ]);

        // Update booking (opsional, untuk backward compatibility)
        $booking->update([
            'payment_reference' => $invoice['id'],
            'payment_url'       => $invoice['invoice_url'],
            'payment_status'    => 'pending',
        ]);

        return redirect($invoice['invoice_url']);
    }
}
