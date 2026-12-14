<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Payment gateway abstraction.
 *
 * The demo gateway simulates a successful charge and returns a reference.
 * To go live, replace the charge() body with a Stripe/Pushpay API call and
 * keep the same return contract so donations and RSVPs continue to work.
 */
class PaymentGateway
{
    public function charge(float $amount, string $description, ?string $email = null): array
    {
        if ($amount <= 0) {
            return ['success' => false, 'reference' => null, 'message' => 'Amount must be greater than zero.'];
        }

        $reference = 'PAY-'.strtoupper(Str::random(10));

        return [
            'success' => true,
            'reference' => $reference,
            'message' => "Payment of MWK ".number_format($amount, 2)." confirmed ({$description}).",
        ];
    }
}
