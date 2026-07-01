<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use App\Models\Order; // sesuaikan dengan model order Anda

class XenditWebhookController extends Controller
{
    public function handle(Request $request)
    {
        // raw payload dan header verifikasi
        $payload = $request->getContent();
        $signature = $request->header('X-Callback-Signature') ?? $request->header('x-callback-signature');
        $token = $request->header('X-Callback-Token') ?? $request->header('x-callback-token');

        // ambil secret/token dari env atau config
        $secret = config('services.xendit.webhook_secret') ?? env('XENDIT_WEBHOOK_SECRET', 'xnd_public_development_TZok9Mm3H243g8_hLZq3zMYL8ZDBdE0AIDcnTnTDOBwk4ZY4euLm8w67VTPfPSOt');
        $expectedToken = config('services.xendit.webhook_token') ?? env('XENDIT_WEBHOOK_TOKEN', 'oevzAJULVm8uj6bZ6sCtZ9inV7GqXu3sWhWcXNxgphPEYZwx');

        // Verifikasi signature (jika header tersedia) atau token; ubah logika sesuai yang Xendit pakai di akun Anda
        if ($signature && $secret) {
            $expected = hash_hmac('sha256', $payload, $secret);
            if (!hash_equals($expected, $signature)) {
                Log::warning('Xendit webhook: invalid signature', ['signature' => $signature]);
                return response('Invalid signature', 401);
            }
        } elseif ($token && $expectedToken) {
            if (!hash_equals($expectedToken, $token)) {
                Log::warning('Xendit webhook: invalid token', ['token' => $token]);
                return response('Invalid token', 401);
            }
        } else {
            // Jika Anda ingin menerima tanpa verifikasi (tidak disarankan), sesuaikan di sini.
            Log::warning('Xendit webhook: no verification header present');
            return response('No verification header', 401);
        }

        // parsing payload JSON
        $data = $request->json()->all();
        Log::info('Xendit webhook received', $data);

        // Contoh penanganan umum:
        // - cari order berdasarkan external_id / merchant_ref / reference_id (ubah sesuai payload Xendit dan tabel Anda)
        $externalId = $data['external_id'] ?? $data['merchant_ref'] ?? $data['reference_id'] ?? null;

        if ($externalId) {
            $order = Order::where('external_id', $externalId)->first(); // sesuaikan kolom pencarian
            if ($order) {
                // contoh: jika status menunjukkan pembayaran berhasil
                $status = $data['status'] ?? $data['event'] ?? null;

                // Contoh penanganan, sesuaikan nilai status dengan payload Xendit sebenarnya
                if (in_array(strtolower($status), ['paid', 'paid_success', 'invoice.paid'])) {
                    $order->status = 'paid'; // atau method $order->markPaid()
                    $order->paid_at = now();
                    $order->save();
                    Log::info("Order marked paid: {$order->id}");
                } elseif (in_array(strtolower($status), ['failed', 'expired'])) {
                    $order->status = 'cancelled';
                    $order->save();
                    Log::info("Order marked cancelled: {$order->id}");
                }
                // tambahkan handling lain sesuai event (refund, unsettled, dll)
            } else {
                Log::warning('Xendit webhook: order not found for external_id', ['external_id' => $externalId]);
            }
        } else {
            Log::warning('Xendit webhook: no external id in payload', $data);
        }

        // Balas 200 agar Xendit menganggap callback sukses
        return response()->json(['status' => 'ok']);
    }
}