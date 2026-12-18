<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class WebhookController extends Controller
{
    use ApiResponse;

    public function payment(Request $request)
    {
        // BLOC 1 : récupérer les ingrédients
        $secret    = config('services.webhook.secret');
        $signature = $request->header('X-Webhook-Signature');
        $rawBody   = $request->getContent(); // corps BRUT

        // BLOC 2 : vérifier la signature -> 401
        if (! $secret || ! $signature) {
            return $this->fail('Signature invalide', 401);
        }

        $expected = 'sha256=' . hash_hmac('sha256', $rawBody, $secret);

        if (! hash_equals($expected, $signature)) {
            return $this->fail('Signature invalide', 401);
        }

        // BLOC 3 : lire le contenu (seulement après la vérification)
        $payload = json_decode($rawBody, true);

        if (! is_array($payload) || ! isset($payload['event'])) {
            return $this->fail('Payload invalide', 422);
        }

        // BLOC 4 : appliquer l'événement
        if ($payload['event'] === 'payment.succeeded') {
            $enrollment = Enrollment::find($payload['data']['enrollment_id'] ?? null);

            if (! $enrollment) {
                return $this->fail('Inscription introuvable', 404);
            }

            $enrollment->update([
                'payment_status' => 'paid',
                'status'         => 'active',
            ]);
        }

        return response()->json(['success' => true, 'received' => true], 200);
    }
}
