<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Empresa;
use App\Models\Funcionario;
use App\Models\Documento;
use App\Models\Chamado;
use App\Models\Alerta;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = Admin::create([
            'name' => 'Administrador Sorrimed',
            'email' => 'admin@sorrimed.com.br',
            'cpf' => '12345678901',
            'password' => Hash::make('admin123'),
        ]);

        // Create sample companies
        $empresas = [
            [
                'razao_social' => 'Sorrimed Saúde e Bem-Estar Ltda',
                'nome_fantasia' => 'Sorrimed',
                'cnpj' => '12345678000195',
                'telefone' => '(11) 3456-7890',
                'email' => 'contato@sorrimed.com.br',
                'endereco' => 'Rua das Clínicas',
                'numero' => '123',
                'complemento' => 'Sala 101',
                'bairro' => 'Centro',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '01234-567',
                'status' => 'ativa',
                'observacoes' => 'Matriz principal da rede Sorrimed',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'razao_social' => 'Clínica Vida Nova Ltda',
                'nome_fantasia' => 'Clínica Vida Nova',
                'cnpj' => '98765432000188',
                'telefone' => '(11) 2345-6789',
                'email' => 'contato@vidanova.com.br',
                'endereco' => 'Avenida Paulista',
                'numero' => '2000',
                'complemento' => 'Conjunto 45',
                'bairro' => 'Bela Vista',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '01310-100',
                'status' => 'ativa',
                'observacoes' => 'Clínica parceira com foco em medicina preventiva',
                'created_at' => now()->subMonths(2),
                'updated_at' => now()->subMonths(2),
            ],
            [
                'razao_social' => 'Laboratório Análise Rápida S/A',
                'nome_fantasia' => 'LabRápido',
                'cnpj' => '45678901000123',
                'telefone' => '(11) 8765-4321',
                'email' => 'lab@labrapido.com.br',
                'endereco' => 'Rua dos Laboratórios',
                'numero' => '500',
                'complemento' => '',
                'bairro' => 'Vila Mariana',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '04567-890',
                'status' => 'ativa',
                'observacoes' => 'Laboratório especializado em exames de imagem',
                'created_at' => now()->subMonths(4),
                'updated_at' => now()->subMonths(4),
            ],
        ];

        $createdEmpresas = [];
        foreach ($empresas as $empresaData) {
            $createdEmpresas[] = Empresa::create($empresaData);
        }

        // Create sample employees
        $funcionarios = [
            [
                'nome' => 'João da Silva',
                'cpf' => '12345678901',
                'rg' => 'MG-12.345.678',
                'data_nascimento' => '1985-03-15',
                'telefone' => '(11) 98765-4321',
                'email' => 'joao.silva@email.com',
                'cargo' => 'Médico Clínico',
                'classificacao' => 'clt',
                'endereco' => 'Rua das Flores',
                'numero' => '123',
                'complemento' => 'Apto 45',
                'bairro' => 'Jardins',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '01234-567',
                'empresa_id' => $createdEmpresas[0]->id,
                'observacoes' => 'Especialista em cardiologia',
                'status' => 'ativo',
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subMonths(1),
            ],
            [
                'nome' => 'Maria dos Santos',
                'cpf' => '98765432109',
                'rg' => 'SP-45.678.901',
                'data_nascimento' => '1990-07-22',
                'telefone' => '(11) 91234-5678',
                'email' => 'maria.santos@email.com',
                'cargo' => 'Enfermeira Chefe',
                'classificacao' => 'clt',
                'endereco' => 'Avenida das Nações',
                'numero' => '2000',
                'complemento' => 'Casa 2',
                'bairro' => 'Moema',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '04077-020',
                'empresa_id' => $createdEmpresas[0]->id,
                'observacoes' => 'Responsável pelo setor de enfermagem',
                'status' => 'ativo',
                'created_at' => now()->subMonths(8),
                'updated_at' => now()->subMonths(2),
            ],
            [
                'nome' => 'Pedro Henrique Costa',
                'cpf' => '45678901234',
                'rg' => 'RJ-78.901.234',
                'data_nascimento' => '1988-11-30',
                'telefone' => '(21) 99876-5432',
                'email' => 'pedro.costa@email.com',
                'cargo' => 'Técnico de Laboratório',
                'classificacao' => 'clt',
                'endereco' => 'Rua da Ciência',
                'numero' => '500',
                'complemento' => '',
                'bairro' => 'Centro',
                'cidade' => 'Rio de Janeiro',
                'estado' => 'RJ',
                'cep' => '20090-000',
                'empresa_id' => $createdEmpresas[2]->id,
                'observacoes' => 'Especialista em análises clínicas',
                'status' => 'ativo',
                'created_at' => now()->subMonths(3),
                'updated_at' => now(),
            ],
            [
                'nome' => 'Ana Carolina Ferreira',
                'cpf' => '34567890123',
                'rg' => 'SP-23.456.789',
                'data_nascimento' => '1992-05-18',
                'telefone' => '(11) 87654-3210',
                'email' => 'ana.ferreira@email.com',
                'cargo' => 'Médica Geral',
                'classificacao' => 'autonomo',
                'endereco' => 'Alameda dos Médicos',
                'numero' => '1500',
                'complemento' => 'Conjunto 200',
                'bairro' => 'Itaim Bibi',
                'cidade' => 'São Paulo',
                'estado' => 'SP',
                'cep' => '04082-000',
                'empresa_id' => $createdEmpresas[1]->id,
                'observacoes' => 'Médica autônoma contratada como prestadora',
                'status' => 'ativo',
                'created_at' => now()->subMonths(5),
                'updated_at' => now()->subMonths(1),
            ],
        ];

        $createdFuncionarios = [];
        foreach ($funcionarios as $funcionarioData) {
            $createdFuncionarios[] = Funcionario::create($funcionarioData);
        }

        // Create sample documents
        $documentos = [
            [
                'titulo' => 'CRM - Dr. João da Silva',
                'descricao' => 'Conselho Regional de Medicina válido até 2025',
                'categoria' => 'certificado',
                'data_emissao' => '2023-01-15',
                'data_validade' => '2025-12-31',
                'arquivo_path' => 'documentos/crm_joao_silva.pdf',
                'arquivo_nome' => 'CRM_Joao_Silva.pdf',
                'arquivo_tipo' => 'application/pdf',
                'arquivo_tamanho' => 2048576,
                'funcionario_id' => $createdFuncionarios[0]->id,
                'empresa_id' => $createdEmpresas[0]->id,
                'admin_id' => $admin->id,
                'status' => 'ativo',
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subMonths(1),
            ],
            [
                'titulo' => 'Certificado de Especialidade - Maria Santos',
                'descricao' => 'Certificado de especialização em enfermagem',
                'categoria' => 'certificado',
                'data_emissao' => '2022-06-20',
                'data_validade' => '2024-06-20',
                'arquivo_path' => 'documentos/certificado_maria.pdf',
                'arquivo_nome' => 'Certificado_Maria_Santos.pdf',
                'arquivo_tipo' => 'application/pdf',
                'arquivo_tamanho' => 1536789,
                'funcionario_id' => $createdFuncionarios[1]->id,
                'empresa_id' => $createdEmpresas[0]->id,
                'admin_id' => $admin->id,
                'status' => 'expirado',
                'created_at' => now()->subMonths(12),
                'updated_at' => now()->subMonths(6),
            ],
            [
                'titulo' => 'Exames Laboratoriais - Pedro Costa',
                'descricao' => 'Resultados de exames de rotina',
                'categoria' => 'exame',
                'data_emissao' => '2024-08-10',
                'data_validade' => '2024-11-10',
                'arquivo_path' => 'documentos/exames_pedro.pdf',
                'arquivo_nome' => 'Exames_Pedro_Costa.pdf',
                'arquivo_tipo' => 'application/pdf',
                'arquivo_tamanho' => 3072000,
                'funcionario_id' => $createdFuncionarios[2]->id,
                'empresa_id' => $createdEmpresas[2]->id,
                'admin_id' => $admin->id,
                'status' => 'ativo',
                'created_at' => now()->subMonths(2),
                'updated_at' => now()->subWeeks(1),
            ],
            [
                'titulo' => 'Contrato de Trabalho - Ana Ferreira',
                'descricao' => 'Contrato de prestação de serviços médicos',
                'categoria' => 'contrato',
                'data_emissao' => '2024-01-01',
                'data_validade' => '2024-12-31',
                'arquivo_path' => 'documentos/contrato_ana.pdf',
                'arquivo_nome' => 'Contrato_Ana_Ferreira.pdf',
                'arquivo_tipo' => 'application/pdf',
                'arquivo_tamanho' => 4096000,
                'funcionario_id' => $createdFuncionarios[3]->id,
                'empresa_id' => $createdEmpresas[1]->id,
                'admin_id' => $admin->id,
                'status' => 'ativo',
                'created_at' => now()->subMonths(8),
                'updated_at' => now()->subMonths(4),
            ],
        ];

        foreach ($documentos as $documentoData) {
            Documento::create($documentoData);
        }

        // Create sample tickets
        $chamados = [
            [
                'assunto' => 'Problema com acesso ao sistema',
                'descricao' => 'Não consigo acessar minha área de funcionário para baixar os documentos atualizados. Já tentei resetar a senha mas não funcionou.',
                'tipo' => 'problema_tecnico',
                'prioridade' => 'media',
                'protocolo' => 'CHM2026000001',
                'empresa_id' => $createdEmpresas[0]->id,
                'funcionario_id' => $createdFuncionarios[0]->id,
                'admin_responsavel_id' => $admin->id,
                'status' => 'resolvido',
                'resposta' => 'Senha resetada com sucesso. Usuário orientado a acessar com nova senha.',
                'created_at' => now()->subDays(5),
                'data_resposta' => now()->subDays(4),
                'data_fechamento' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ],
            [
                'assunto' => 'Solicitação de novo documento',
                'descricao' => 'Preciso adicionar meu certificado de residência médica ao sistema para validação em convênios.',
                'tipo' => 'solicitacao_documento',
                'prioridade' => 'baixa',
                'protocolo' => 'CHM2026000002',
                'empresa_id' => $createdEmpresas[1]->id,
                'funcionario_id' => $createdFuncionarios[3]->id,
                'admin_responsavel_id' => $admin->id,
                'status' => 'aberto',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'assunto' => 'Dúvida sobre validade de documentos',
                'descricao' => 'Gostaria de saber quais documentos estão vencendo nos próximos 30 dias para poder renovar a tempo.',
                'tipo' => 'duvida',
                'prioridade' => 'baixa',
                'protocolo' => 'CHM2026000003',
                'empresa_id' => $createdEmpresas[2]->id,
                'funcionario_id' => $createdFuncionarios[2]->id,
                'admin_responsavel_id' => $admin->id,
                'status' => 'em_andamento',
                'created_at' => now()->subDay(),
                'data_resposta' => now()->subHours(12),
                'updated_at' => now()->subHours(12),
            ],
        ];

        foreach ($chamados as $chamadoData) {
            Chamado::create($chamadoData);
        }

        // Create sample alerts
        $alertas = [
            [
                'titulo' => 'Documento expirado - Maria Santos',
                'descricao' => 'O certificado de especialização de Maria Santos expirou em junho de 2024. É necessário providenciar renovação urgente.',
                'tipo' => 'certificado_expirando',
                'prioridade' => 'alta',
                'data_alerta' => now()->subMonths(6)->toDateString(),
                'funcionario_id' => $createdFuncionarios[1]->id,
                'empresa_id' => $createdEmpresas[0]->id,
                'documento_id' => 2,
                'admin_responsavel_id' => $admin->id,
                'status' => 'pendente',
                'created_at' => now()->subMonths(6),
                'updated_at' => now()->subMonths(6),
            ],
            [
                'titulo' => 'Documento vencendo - João da Silva',
                'descricao' => 'O CRM do Dr. João da Silva vence em dezembro de 2024. Iniciar processo de renovação com 60 dias de antecedência.',
                'tipo' => 'documento_vencendo',
                'prioridade' => 'media',
                'data_alerta' => now()->addMonths(2)->toDateString(),
                'funcionario_id' => $createdFuncionarios[0]->id,
                'empresa_id' => $createdEmpresas[0]->id,
                'documento_id' => 1,
                'admin_responsavel_id' => $admin->id,
                'status' => 'pendente',
                'created_at' => now()->addMonths(2),
                'updated_at' => now()->addMonths(2),
            ],
            [
                'titulo' => 'Novo funcionário contratado',
                'descricao' => 'Ana Carolina Ferreira foi contratada como médica autônoma. Realizar cadastro completo e integração com o sistema.',
                'tipo' => 'contato_empresa',
                'prioridade' => 'baixa',
                'data_alerta' => now()->subMonths(5)->toDateString(),
                'funcionario_id' => $createdFuncionarios[3]->id,
                'empresa_id' => $createdEmpresas[1]->id,
                'admin_responsavel_id' => $admin->id,
                'status' => 'resolvido',
                'observacoes' => 'Cadastro completo realizado. Integrada ao sistema como prestadora de serviços.',
                'data_resolucao' => now()->subMonths(4),
                'created_at' => now()->subMonths(5),
                'updated_at' => now()->subMonths(4),
            ],
            [
                'titulo' => 'Alerta de segurança - Acesso suspeito',
                'descricao' => 'Detectada tentativa múltipla de acesso falha ao sistema. IP suspeito: 192.168.1.100',
                'tipo' => 'outro',
                'prioridade' => 'urgente',
                'data_alerta' => now()->subHours(6)->toDateString(),
                'admin_responsavel_id' => $admin->id,
                'status' => 'em_andamento',
                'created_at' => now()->subHours(6),
                'updated_at' => now()->subHours(6),
            ],
        ];

        foreach ($alertas as $alertaData) {
            Alerta::create($alertaData);
        }

        echo "✅ Database seeding completed successfully!\n";
        echo "📊 Created data:\n";
        echo "   - 1 Admin user (admin@sorrimed.com.br / admin123)\n";
        echo "   - 3 Companies\n";
        echo "   - 4 Employees\n";
        echo "   - 4 Documents\n";
        echo "   - 3 Tickets\n";
        echo "   - 4 Alerts\n";
        echo "\n🔑 Login credentials:\n";
        echo "   Email: admin@sorrimed.com.br\n";
        echo "   Password: admin123\n";
        echo "\n🌐 Access the application at: http://localhost:8000\n";
    }
}
