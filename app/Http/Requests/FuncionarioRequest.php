<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FuncionarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('funcionario');

        $rules = [
            'nome' => 'string|max:255',
            'cpf' => 'string|unique:funcionarios,cpf' . ($id ? ',' . $id : ''),
            'rg' => 'nullable|string',
            'data_nascimento' => 'date',
            'telefone' => 'string|max:20',
            'email' => 'nullable|email',
            'cargo' => 'nullable|string|max:255',
            'classificacao' => 'in:avulso,autonomo,clt',
            'endereco' => 'string',
            'numero' => 'string',
            'complemento' => 'nullable|string',
            'bairro' => 'string',
            'cidade' => 'string',
            'estado' => 'string|size:2',
            'cep' => 'string|max:9',
            'empresa_id' => 'nullable|exists:empresas,id',
            'observacoes' => 'nullable|string',
            'status' => 'in:ativo,inativo,desligado',
            'password' => 'nullable|string|min:6',
        ];

        if ($this->isMethod('POST')) {
            foreach (['nome', 'cpf', 'data_nascimento', 'telefone', 'endereco', 'numero', 'bairro', 'cidade', 'estado', 'cep', 'classificacao'] as $field) {
                $rules[$field] = 'required|' . ($rules[$field] ?? '');
            }
        }

        return $rules;
    }
}
