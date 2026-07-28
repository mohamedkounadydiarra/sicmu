<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\LigdicashTransaction;
use Illuminate\Support\Facades\Http;

class LigdicashController extends Controller
{
    public function initiate(Request $request, Order $order)
    {
        $transactionId = 'ORD-' . $order->id . '-' . now()->format('YmdHis');

        $items = [];
        $total = 0;
        foreach ($order->orderItems as $item) {
            $items[] = [
                 "name"        => $item->item_type == 'album' ? 'Album' : 'Song',
                    "price"       => (int) $item->price,
                    "quantity"    => $item->quantity ?? 1,
                    "unit_price"  => (int) $item->price,
                    "total_price" => (int) $item->price * ($item->quantity ?? 1),
            ];
            $total += (int) $item->price * ($item->quantity ?? 1);
        }

        $payload = [
            "commande" => [
                "invoice" => [
                    "items"              => $items,
                    "total_amount"       => $total,
                    "devise"             => "XOF",
                    "description"        => "Commande #" . $order->id,
                    "customer"           => "",
                    "customer_firstname" => auth()->user()->firstname ?? 'Client',
                    "customer_lastname"  => auth()->user()->lastname ?? '',
                    "customer_email"     => auth()->user()->email ?? '',
                ],
                "store" => [
                    "name"        => "Sicmu Store",
                    "website_url" => config('app.url'),
                ],
                "actions" => [
                    "cancel_url"   => route('payments.cancel.ligdicash'),
                    "return_url"   => route('payments.return.ligdicash'),
                    "callback_url" => route('payments.callback.ligdicash'),
                ],
                "custom_data" => [
                    "transaction_id" => $transactionId,
                ],
            ],
        ];

        $response = Http::withHeaders([
            'Apikey'        => env('LIGDICASH_API_KEY'),
            'Authorization' => 'Bearer ' . env('LIGDICASH_API_TOKEN'),
            'Accept'        => 'application/json',
            'Content-Type'  => 'application/json',
        ])->post('https://app.ligdicash.com/pay/v01/redirect/checkout-invoice/create', $payload);

        $data = $response->json();

        if (($data['response_code'] ?? '') !== '00') {
            return back()->with('error', 'Erreur LigdiCash : ' . ($data['response_text'] ?? 'Inconnue'));
        }

        LigdicashTransaction::create([
            'order_id'            => $order->id,
            'transaction_id'      => $transactionId,
            'items'               => $items,
            'total_amount'        => $total,
            'devise'              => 'XOF',
            'description'         => "Commande #" . $order->id,
            'customer'            => '',
            'customer_firstname'  => auth()->user()->firstname ?? 'Client',
            'customer_lastname'   => auth()->user()->lastname ?? '',
            'customer_email'      => auth()->user()->email ?? '',
            'store_name'          => 'Sicmu Store',
            'store_website_url'   => config('app.url'),
            'cancel_url'          => route('payments.cancel.ligdicash'),
            'return_url'          => route('payments.return.ligdicash'),
            'callback_url'        => route('payments.callback.ligdicash'),
            'token'               => $data['token'],
            'payment_url'         => $data['response_text'],
            'response_code'       => $data['response_code'],
            'response_text'       => $data['response_text'],
            'status'              => 'pending',
            'response_data'       => $data,
        ]);

        return redirect($data['response_text']);
    }




    //callback endpoint for LigdiCash

    public function callback(Request $request)
   {
    // Répondre 200 en premier (comme la doc)
    // Le traitement se fait après

    $payload = $request->all();

    // Extraire transaction_id depuis custom_data
    $transactionId = null;
    if (isset($payload['custom_data'])) {
        foreach ($payload['custom_data'] as $item) {
            if (($item['keyof_customdata'] ?? '') === 'transaction_id') {
                $transactionId = $item['valueof_customdata'] ?? null;
                break;
            }
        }
    }

    if ($transactionId) {
        // Récupérer la transaction stockée à l'étape 1
        $transaction = LigdicashTransaction::where('transaction_id', $transactionId)->first();

        if ($transaction && $transaction->token) {
            // Étape 4 — Vérifier avec confirm
            $this->verifyAndUpdateOrder($transaction);
        }
    }

    return response('OK', 200);
}

// verify and update order status
private function verifyAndUpdateOrder(LigdicashTransaction $transaction): void
{
    $response = Http::withHeaders([
        'Apikey'        => env('LIGDICASH_API_KEY'),
        'Authorization' => 'Bearer ' . env('LIGDICASH_API_TOKEN'),
        'Accept'        => 'application/json',
    ])->get('https://app.ligdicash.com/pay/v01/redirect/checkout-invoice/confirm', [
        'invoiceToken' => $transaction->token,
    ]);

    $status = $response->json();

    if (($status['status'] ?? '') === 'completed') {
        $transaction->update([
            'status'        => 'completed',
            'response_data' => $status,
        ]);

        $transaction->order->update([
            'status'       => 'paid',
            'payment_date' => now(),
        ]);
    }
}


// le return
public function return(Request $request)
{
    $transaction = LigdicashTransaction::whereHas('order', function ($q) {
        $q->where('user_id', auth()->id());
    })->where('status', 'pending')->latest()->first();

    if (!$transaction) {
        return redirect()->route('orders.index');
    }

    $this->verifyAndUpdateOrder($transaction);

    if ($transaction->status === 'completed') {
        return redirect()->route('orders.show', $transaction->order)
            ->with('success', 'Paiement confirmé !');
    }

    return redirect()->route('orders.show', $transaction->order)
        ->with('warning', 'Paiement en attente...');
}



}
