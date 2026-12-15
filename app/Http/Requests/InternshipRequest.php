<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InternshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCompany() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:internship,part-time,full-time'],
            'duration' => ['nullable', 'string', 'max:255'],
            'stipend' => ['nullable', 'numeric', 'min:0'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string', 'max:1000'],
            'deadline' => ['nullable', 'date'],
        ];
    }
}
