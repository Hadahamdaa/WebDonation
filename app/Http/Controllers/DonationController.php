<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Xendit\Xendit;
use Xendit\Invoice;

class DonationController extends Controller
{
    public function __construct()
    {
        Xendit::setApiKey(config('services.xendit.secret_key'));
    }

    public function index()
    {
        $donations = Donation::orderBy('id', 'desc')->paginate(8);
        return view('welcome', compact('donations'));
    }

    public function create()
    {
        return view('donation');
    }

    public function store(Request $request)
    {
        $response = \DB::transaction(function() use($request) {
            // 1. Simpan ke Database
            $donation = Donation::create([
                'donation_code' => 'DON-' . time() . '-' . rand(100, 999),
                'donatur_name' => $request->donatur_name,
                'donatur_email' => $request->donatur_email,
                'donation_type' => $request->donation_type,
                'amount' => floatval($request->amount),
                'note' => $request->note,
            ]);

            // 2. Buat Invoice Xendit
            $params = [
                'external_id' => (string) $donation->id,
                'amount' => $donation->amount,
                'description' => 'Donation ' . $donation->donation_type,
                'payer_email' => $donation->donatur_email,
            ];

            $createInvoice = Invoice::create($params);

            // 3. Simpan Invoice URL ke kolom snap_token (biar tidak ubah DB)
            $donation->snap_token = $createInvoice['invoice_url'];
            $donation->save();

            return ['invoice_url' => $createInvoice['invoice_url']];
        });

        return response()->json($response);
    }

    public function notification(Request $request)
    {
        // Webhook Handler
        $data = $request->all();
        $status = $data['status'];
        $external_id = $data['external_id'];

        $donation = Donation::where('id', $external_id)->firstOrFail();

        if ($status == 'PAID') {
            $donation->setStatusSuccess();
        } elseif ($status == 'EXPIRED') {
            $donation->setStatusExpired();
        }

        return response()->json(['message' => 'success']);
    }
}