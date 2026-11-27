<?php

namespace App\Services\Payment\Adapters;

use App\Models\Platform\Shop;
use App\Models\Platform\SubscriptionPlan;
use App\Services\Payment\Contracts\PaymentGatewayInterface;
use App\Services\Payment\DTO\GatewayCallbackResult;
use Illuminate\Support\Str;

class PayHerePaymentGatewayAdapter implements PaymentGatewayInterface
{
    protected string $merchantId;
    protected string $secret;
    protected string $currency;
    protected bool $isSandbox;

    public function __construct(
        ?string $merchantId = null,
        ?string $secret = null,
        ?string $currency = null,
        ?bool $isSandbox = null
    ) {
        $this->merchantId = $merchantId ?? (string) config('payment.gateways.payhere.merchant_id', '');
        $this->secret = $secret ?? (string) config('payment.gateways.payhere.secret', '');
        $this->currency = $currency ?? (string) config('payment.currency', 'LKR');
        $this->isSandbox = $isSandbox ?? (bool) config('payment.gateways.payhere.is_sandbox', true);
    }

    public function getIdentifier(): string
    {
        return 'payhere';
    }

    public function initiateSubscriptionCheckout(
        Shop $shop,
        SubscriptionPlan $plan,
        string $billingCycle,
        string $returnUrl,
        string $cancelUrl,
        string $notifyUrl
    ): array {
        $amount = $billingCycle === 'annual' ? (float) $plan->annual_price : (float) $plan->monthly_price;
        $formattedAmount = number_format($amount, 2, '.', '');
        $orderId = sprintf('SUB-%d-%d-%s', $shop->id, now()->timestamp, strtoupper(Str::random(6)));

        $hash = strtoupper(
            md5(
                $this->merchantId
                . $orderId
                . $formattedAmount
                . $this->currency
                . strtoupper(md5($this->secret))
            )
        );

        $params = [
            'merchant_id' => $this->merchantId,
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'notify_url' => $notifyUrl,
            'order_id' => $orderId,
            'items' => "{$plan->name} ({$billingCycle}) - {$shop->name}",
            'currency' => $this->currency,
            'amount' => $formattedAmount,
            'first_name' => $shop->name,
            'last_name' => 'Owner',
            'email' => $shop->email ?: 'owner@shop.lk',
            'phone' => $shop->phone ?: '0770000000',
            'address' => $shop->address ?: 'Sri Lanka',
            'city' => 'Colombo',
            'country' => 'Sri Lanka',
            'hash' => $hash,
            'custom_1' => (string) $shop->id,
            'custom_2' => (string) $plan->id,
        ];

        $checkoutUrl = $this->isSandbox
            ? 'https://sandbox.payhere.lk/pay/checkout'
            : 'https://www.payhere.lk/pay/checkout';

        return [
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => $this->currency,
            'checkout_url' => $checkoutUrl,
            'params' => $params,
            'signature' => $hash,
        ];
    }

    public function generateSignature(array $params): string
    {
        $merchantId = (string) ($params['merchant_id'] ?? $this->merchantId);
        $orderId = (string) ($params['order_id'] ?? '');
        $amount = number_format((float) ($params['payhere_amount'] ?? $params['amount'] ?? 0), 2, '.', '');
        $currency = (string) ($params['payhere_currency'] ?? $params['currency'] ?? $this->currency);
        $statusCode = (string) ($params['status_code'] ?? '2');

        return strtoupper(
            md5(
                $merchantId
                . $orderId
                . $amount
                . $currency
                . $statusCode
                . strtoupper(md5($this->secret))
            )
        );
    }

    public function verifyCallbackSignature(array $payload): bool
    {
        $md5sig = $payload['md5sig'] ?? $payload['signature'] ?? null;
        if (! $md5sig || ! is_string($md5sig) || $this->secret === '') {
            return false;
        }

        $expected = $this->generateSignature($payload);

        return hash_equals($expected, strtoupper($md5sig));
    }

    public function parseCallback(array $payload): GatewayCallbackResult
    {
        $signatureValid = $this->verifyCallbackSignature($payload);

        $transactionId = (string) ($payload['payment_id'] ?? $payload['transaction_id'] ?? 'TXN-PH-' . strtoupper(Str::random(10)));
        $orderId = (string) ($payload['order_id'] ?? '');
        $amount = (float) ($payload['payhere_amount'] ?? $payload['amount'] ?? 0.0);
        $currency = (string) ($payload['payhere_currency'] ?? $payload['currency'] ?? $this->currency);
        $statusCode = (string) ($payload['status_code'] ?? '');

        $isSuccessful = $statusCode === '2';
        $status = $isSuccessful ? 'approved' : ($statusCode === '-1' ? 'cancelled' : 'failed');
        $failureReason = ! $isSuccessful
            ? ($payload['status_message'] ?? $payload['failure_reason'] ?? 'PayHere payment was not approved.')
            : null;

        return new GatewayCallbackResult(
            isSuccessful: $isSuccessful,
            transactionId: $transactionId,
            orderId: $orderId,
            amount: $amount,
            currency: $currency,
            status: $status,
            signatureValid: $signatureValid,
            failureReason: $failureReason,
            rawPayload: $payload
        );
    }
}
