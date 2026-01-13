<?php

namespace App\Http\Requests;

use App\Models\Vacancy;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVacancyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Vacancy::class) ||
               in_array($this->user()->role, ['hr', 'admin', 'company_admin']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['required', 'string'],
            'employment_type' => ['required', Rule::in(Vacancy::EMPLOYMENT_TYPES)],
            'status' => ['required', Rule::in(Vacancy::STATUSES)],
            'expiration_date' => ['nullable', 'date', 'after:today'],
        ];
    }
}
