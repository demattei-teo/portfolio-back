<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service' => ['required', Rule::in(Lead::SERVICES)],
            'email' => ['required', 'email', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'detail_idea' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf($this->input('service') === 'tengo una idea'),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'detail_system' => [
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf($this->input('service') === 'necesito un sistema'),
            ],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'detail_idea.required' => 'El detalle de la idea es obligatorio cuando el servicio es "tengo una idea".',
            'detail_system.required' => 'El detalle del sistema es obligatorio cuando el servicio es "necesito un sistema".',
            'service.in' => 'El servicio seleccionado no es valido.',
        ];
    }
}
