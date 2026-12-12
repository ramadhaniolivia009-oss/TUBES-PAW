<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RegisterUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'max:255', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:25'],
            'role' => ['required', 'in:customer,admin'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $role = $this->input('role');
            $email = strtolower((string)$this->input('email'));
            $companyDomain = strtolower((string)config('moods_user.admin_company_domain', '@moodstation_cafe.com'));
            $forbiddenCustomerDomains = array_map(
                'strtolower',
                (array)config('moods_user.customer.forbidden_domains', [$companyDomain])
            );

            if ($role === 'admin' && !str_ends_with($email, $companyDomain)) {
                $validator->errors()->add(
                    'email',
                    "Registrasi POV admin wajib menggunakan email company ({$companyDomain})."
                );
            }

            if ($role === 'customer') {
                foreach ($forbiddenCustomerDomains as $blockedDomain) {
                    if ($blockedDomain !== '' && str_ends_with($email, $blockedDomain)) {
                        $validator->errors()->add(
                            'email',
                            "Email dengan domain {$blockedDomain} khusus admin dan tidak dapat dipakai register customer."
                        );
                        break;
                    }
                }
            }
        });
    }
}