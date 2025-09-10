<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:credit,debit',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255|unique:transactions,reference',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required' => 'The transaction type is required.',
            'type.in' => 'The transaction type must be either credit or debit.',
            'amount.required' => 'The transaction amount is required.',
            'amount.numeric' => 'The amount must be a valid number.',
            'amount.min' => 'The amount must be at least 0.01.',
            'description.string' => 'The description must be text.',
            'description.max' => 'The description may not be greater than 255 characters.',
            'reference.string' => 'The reference must be text.',
            'reference.max' => 'The reference may not be greater than 255 characters.',
            'reference.unique' => 'This reference already exists. Please provide a unique reference.',
        ];
    }
}
