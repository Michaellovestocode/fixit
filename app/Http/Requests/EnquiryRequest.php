<?php

namespace App\Http\Requests;

use App\Support\Catalog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EnquiryRequest extends FormRequest
{
    /**
     * JSON only. The contact form posts JSON from JavaScript; a plain cross-site form post
     * cannot, which is what makes skipping CSRF tokens on this endpoint safe.
     */
    public function authorize(): bool
    {
        return $this->isJson();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $catalog = app(Catalog::class);

        return [
            'mode' => ['nullable', Rule::in(['enquiry', 'quote'])],
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[^\x00-\x1F\x7F]+$/u'],
            'email' => ['required', 'string', 'max:254', 'email'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^\+?[\d\s().-]{7,20}$/'],
            'service' => ['required', 'string', Rule::in($catalog->serviceValues())],
            'device_type' => ['nullable', 'required_if:service,computer-repair-it-support', Rule::in(['Laptop', 'Desktop computer', 'Other device'])],
            'device_model' => ['nullable', 'string', 'max:100', 'regex:/^[^\x00-\x1F\x7F]*$/u'],
            'message' => ['required', 'string', 'min:15', 'max:3000'],
            'budget' => ['nullable', 'string', Rule::in($catalog->budgetOptions())],
            'timeline' => ['nullable', 'string', Rule::in($catalog->timelineOptions())],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter your full name.',
            'name.min' => 'Enter your full name.',
            'name.max' => 'Enter your name using up to 100 characters.',
            'name.regex' => 'Enter your name using up to 100 characters.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Enter a valid email address, like name@example.com.',
            'email.max' => 'Enter a valid email address, like name@example.com.',
            'phone.regex' => 'Enter a valid phone number, including the country code if outside the US.',
            'phone.max' => 'Enter a valid phone number, including the country code if outside the US.',
            'service.required' => 'Choose the service you need.',
            'service.in' => 'Choose one of the listed services.',
            'device_type.required_if' => 'Choose the type of device you need help with.',
            'device_type.in' => 'Choose one of the listed device types.',
            'device_model.max' => 'Keep the make and model under 100 characters.',
            'device_model.regex' => 'Enter the make and model without control characters.',
            'message.required' => 'Tell us a little more about what you need (at least 15 characters).',
            'message.min' => 'Tell us a little more about what you need (at least 15 characters).',
            'message.max' => 'Keep your message under 3,000 characters.',
            'budget.in' => 'Choose one of the listed budget ranges.',
            'timeline.in' => 'Choose one of the listed timelines.',
        ];
    }

    /**
     * The validated enquiry in a fixed shape. Budget and timeline only apply to quote requests.
     *
     * @return array{mode: string, name: string, email: string, phone: string, service: string, device_type: string, device_model: string, message: string, budget: string, timeline: string}
     */
    public function enquiry(): array
    {
        $data = $this->validated();
        $quote = ($data['mode'] ?? 'enquiry') === 'quote';

        return [
            'mode' => $quote ? 'quote' : 'enquiry',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? '',
            'service' => $data['service'],
            'device_type' => $data['device_type'] ?? '',
            'device_model' => $data['device_model'] ?? '',
            'message' => $data['message'],
            'budget' => $quote ? ($data['budget'] ?? '') : '',
            'timeline' => $quote ? ($data['timeline'] ?? '') : '',
        ];
    }
}
