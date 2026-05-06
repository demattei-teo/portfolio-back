<?php

namespace App\Http\Requests;

use App\Models\Lead;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $lead = $this->route('lead');
        $effectiveService = $this->input('service', $lead?->service);

        return [
            'service' => ['sometimes', 'required', Rule::in(Lead::SERVICES)],
            'email' => ['sometimes', 'required', 'email', 'max:255'],
            'description' => ['sometimes', 'required', 'string', 'max:1000'],
            'detail_idea' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf($effectiveService === 'tengo una idea'),
            ],
            'phone' => ['sometimes', 'required', 'string', 'max:30'],
            'detail_system' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
                Rule::requiredIf($effectiveService === 'necesito un sistema'),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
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
