<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmpresaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('empresa');

        $rules = [
            'razao_social' => 'string|max:255',
            'nome_fantasia' => 'string|max:255',
            'cnpj' => 'string|unique:empresas,cnpj' . ($id ? ',' . $id : ''),
            'telefone' => 'string|max:20',
            'email' => 'email',
            'endereco' => 'string',
            'numero' => 'string',
            'bairro' => 'string',
            'cidade' => 'string',
            'estado' => 'string|size:2',
            'cep' => 'string|max:9',
            'status' => 'in:ativa,inativa,suspensa',
            'password' => 'nullable|string|min:6',
        ];

        if ($this->isMethod('POST')) {
            foreach (['razao_social', 'nome_fantasia', 'cnpj'] as $field) {
                $rules[$field] = 'required|' . $rules[$field];
            }
        }

        return $rules;
    }
}
