<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Response;
use Illuminate\Contracts\Validation\Rule as ValidationRuleContract;
class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'total_amount' => 'required|numeric|min:0',
                'status' => 'required|string|in:pending,processing,completed,cancelled'];
        
    }
        public function messages(): array
    {
        return [
            'customer_name.required' => 'Customer name is required.',
            'customer_phone.required' => 'Customer phone is required.',
            'total_amount.required' => 'Total amount is required.',
            'status.required' => 'Order status is required.'
        ];

        }
    }

