<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        // A autorização de papel é feita no middleware, mas podemos reforçar aqui
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('admin');

        $rules = [
            'name' => 'string|max:255',
            'email' => 'email|unique:admins,email' . ($id ? ',' . $id : ''),
            'cpf' => 'string|unique:admins,cpf' . ($id ? ',' . $id : ''),
            'role' => 'in:super_admin,admin,operator',
            'permissions' => 'nullable|array',
            'active' => 'boolean',
        ];

        if ($this->isMethod('POST')) {
            $rules['name'] = 'required|' . $rules['name'];
            $rules['email'] = 'required|' . $rules['email'];
            $rules['password'] = 'required|string|min:6|confirmed';
            $rules['cpf'] = 'required|' . $rules['cpf'];
            $rules['role'] = 'required|' . $rules['role'];
        } else {
            $rules['password'] = 'nullable|string|min:6|confirmed';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Este e-mail já está em uso.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'role.in' => 'O papel selecionado é inválido.',
        ];
    }
}
