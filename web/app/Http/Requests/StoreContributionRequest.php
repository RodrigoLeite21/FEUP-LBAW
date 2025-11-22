<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\Campaign;
class StoreContributionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'campaign_id' => ['required', 'integer', 'exists:campaigns,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'is_anonymous' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {

            $campaignId = $this->campaign ?? $this->campaign_id;

            $campaign = Campaign::find($campaignId);
            if (!$campaign) {
                return;
            }

            if (Auth::check() && $campaign->managers()->where('user_id', Auth::id())->exists()) {
                $validator->errors()->add('amount', 'Managers cannot contribute to their own campaign.');
            }
        });
    }
}
