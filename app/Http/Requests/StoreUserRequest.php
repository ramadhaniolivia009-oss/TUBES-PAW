<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'max:255',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'unique:users,email',
            ],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', Rule::in((array) config('moods_user.allowed_roles', ['customer', 'admin', 'kasir']))],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->email))]);
        }
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $internalRoles = (array) config('moods_user.internal_roles', ['admin', 'kasir']);
            $companyDomain = strtolower((string) config('moods_user.admin_company_domain', '@moodstation_cafe.com'));

            if (in_array($this->input('role'), $internalRoles, true) && !str_ends_with((string) $this->input('email'), $companyDomain)) {
                $validator->errors()->add('email', "Akun admin/kasir wajib memakai {$companyDomain}.");
            }
        });
    }
}