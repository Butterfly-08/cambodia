<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $min = (int) config('temple.donation.min_amount_inr', 51);
        $max = (int) config('temple.donation.max_amount_inr', 500000);

        return [
            'idempotency_key' => ['required', 'string', 'max:100'],
            'amount_inr' => ['required', 'numeric', "min:{$min}", "max:{$max}"],
            'donor_legal_name' => ['required', 'string', 'max:120'],
            'donor_email' => ['required', 'email', 'max:255'],
            'donor_phone' => ['nullable', 'string', 'max:30'],
            'donor_address' => ['nullable', 'string', 'max:500'],
            'donor_pan' => ['nullable', 'string', 'regex:/^[A-Za-z]{5}[0-9]{4}[A-Za-z]{1}$/'],
            'is_anonymous' => ['nullable', 'boolean'],
            'public_display_name' => ['nullable', 'string', 'max:120'],
            'sankalpa_name' => ['nullable', 'string', 'max:160'],
            'sankalpa_gotra' => ['nullable', 'string', 'max:100'],
            'policy_acknowledged' => ['accepted'],
            'marketing_opt_in' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'policy_acknowledged.accepted' => __('donations.policy_required'),
            'donor_pan.regex' => __('donations.invalid_pan'),
        ];
    }
}

