<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\ApiResponse;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use ApiResponse;

    public function pay(Enrollment $enrollment, WebhookController $webhook)
    {
        if ($enrollment->payment_status === 'paid') {
            return $this->fail('Cette inscription est déjà payée.', 409);
        }

        $enrollment->load('course');

        // 1. Le "fournisseur" fabrique l'événement
        $body = json_encode([
            'event' => 'payment.succeeded',
            'data'  => [
                'enrollment_id' => $enrollment->id,
                'amount'        => (int) round($enrollment->course->price),
                'currency'      => 'eur',
                'paid_at'       => now()->utc()->format('Y-m-d\TH:i:s\Z'),
            ],
        ]);

        // 2. Il le signe avec le secret partagé
        $signature = 'sha256=' . hash_hmac('sha256', $body, (string) config('services.webhook.secret'));

        // 3. Il l'envoie au webhook (appel interne, sans HTTP)
        $fake = Request::create('/api/v1/webhooks/payment', 'POST', [], [], [], [
            'CONTENT_TYPE'             => 'application/json',
            'HTTP_X_WEBHOOK_SIGNATURE' => $signature,
        ], $body);

        $response = $webhook->payment($fake);

        if ($response->getStatusCode() !== 200) {
            return $this->fail('Le paiement a échoué.', 502);
        }

        return $this->ok(
            $enrollment->fresh()->load(['student:id,name,email', 'course:id,title,price']),
            'Paiement effectué'
        );
    }
}
