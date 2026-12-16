<?php

namespace App\Http\Requests;

use App\Models\Experience;
use App\Models\Inquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpException;

class StoreInquiryRequest extends FormRequest
{
    public function authorize(): bool { return Inquiry::accepting(); }

    protected function failedAuthorization(): void
    {
        throw new HttpException(503, __('site.errors.inquiries_unavailable'));
    }

    protected function prepareForValidation(): void
    {
        $values = [];
        foreach (['name', 'email', 'phone', 'message'] as $field) {
            if (is_string($this->input($field))) {
                $values[$field] = trim($this->input($field));
            }
        }
        $this->merge($values);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'phone' => ['nullable', 'string', 'max:32'],
            'experience_id' => ['bail', 'nullable', 'integer', function ($attribute, $value, $fail): void {
                if (! Experience::published()->whereKey($value)->exists()) { $fail(__('validation.exists', ['attribute' => __('site.fields.experience_id')])); }
            }],
            'preferred_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:today'],
            'party_size' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'group_type' => ['required', Rule::in(['individual', 'group'])],
            'message' => ['nullable', 'string', 'max:2000'],
            'privacy_ack' => ['accepted'],
            'submission_token' => ['required', 'uuid'],
        ];
    }

    public function attributes(): array
    {
        return array_combine(array_keys($this->rules()), array_map(fn ($field) => __('site.fields.'.$field), array_keys($this->rules())));
    }
}
