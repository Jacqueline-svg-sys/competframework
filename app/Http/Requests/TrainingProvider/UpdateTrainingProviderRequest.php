<?php

namespace App\Http\Requests\TrainingProvider;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTrainingProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

   public function rules(): array
{
    return [
        'name'              => ['required', 'string', 'max:255'],
        'type'              => ['required', Rule::in(array_values(\App\Models\TrainingProvider::TYPES))],
        'area_of_expertise' => ['nullable', 'string', 'max:255'],
        'country'           => ['nullable', 'string', 'max:255'],
        'contact_person'    => ['nullable', 'string', 'max:255'],
        'email'             => ['nullable', 'email', 'max:255'],
        'phone'             => ['nullable', 'string', 'max:50'],
        'website'           => ['nullable', 'url', 'max:255'],
    ];
}
}