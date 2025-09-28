<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'payment_method' => 'required|string|in:credit_card,paypal',
            'simulate_success' => 'sometimes|boolean',
            'meta' => 'sometimes|array',
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'Supported methods: credit_card, paypal (extend via gateways).',
        ];
    }
}
