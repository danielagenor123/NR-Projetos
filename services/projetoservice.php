<?php
class ProjetoService
{
    public const STATUS = [
        'planejamento' => 'Planejamento',
        'em_andamento' => 'Em andamento',
        'concluido'    => 'Concluído',
    ];

    public static function rotuloStatus(string $status): string
    {
        return $status === 'atrasado' ? 'Atrasado' : (self::STATUS[$status] ?? $status);
    }

    public static function data(string $data): string
    {
        return date('d/m/Y', strtotime($data));
    }

    public static function dinheiro($valor): string
    {
        return 'R$ ' . number_format((float) $valor, 2, ',', '.');
    }

    // quem pode ver o projeto.
    public static function podeVer(array $usuario, array $projeto): bool
    {
        switch ($usuario['tipo']) {
            case 'administrador':
            case 'funcionario':
                return true;
            case 'cliente':
                return (int) $projeto['cliente_id'] === (int) $usuario['usuario_id'];
            case 'patrocinador':
                return Participante::existe((int) $projeto['projeto_id'], (int) $usuario['usuario_id']);
        }
        return false;
    }

    // quem pode editar e alterar status: admin, ou funcionário que trabalha no projeto.
    public static function podeEditar(array $usuario, array $projeto): bool
    {
        if ($usuario['tipo'] === 'administrador') {
            return true;
        }
        if ($usuario['tipo'] === 'funcionario') {
            return (int) $projeto['responsavel_id'] === (int) $usuario['usuario_id']
                || Participante::existe((int) $projeto['projeto_id'], (int) $usuario['usuario_id']);
        }
        return false;
    }

    
    public static function validar(array $in, bool $admin, ?array $atual): array
    {
        $erros = [];

        $nome = trim((string) ($in['nome'] ?? ''));
        if ($nome === '') {
            $erros[] = 'Informe o nome do projeto.';
        } elseif (mb_strlen($nome) > 150) {
            $erros[] = 'O nome pode ter no máximo 150 caracteres.';
        }

        $descricao = trim((string) ($in['descricao'] ?? ''));

        $inicio = (string) ($in['data_inicio'] ?? '');
        $fim    = (string) ($in['data_fim'] ?? '');
        if (!self::dataValida($inicio)) {
            $erros[] = 'Data de início inválida.';
        }
        if (!self::dataValida($fim)) {
            $erros[] = 'Prazo final inválido.';
        }
        if (self::dataValida($inicio) && self::dataValida($fim) && $fim < $inicio) {
            $erros[] = 'O prazo final não pode ser antes da data de início.';
        }

        
        $enviadas = is_array($in['areas'] ?? null) ? $in['areas'] : [];
        $areas    = array_values(array_unique(array_map('intval', $enviadas)));
        $validas  = array_map('intval', array_column(Area::todas(), 'area_id'));
        if (!$areas) {
            $erros[] = 'Escolha pelo menos uma área.';
        } elseif (array_diff($areas, $validas)) {
            $erros[] = 'Área inválida.';
            $areas   = [];
        }

        $dados = [
            'nome'        => $nome,
            'descricao'   => $descricao,
            'data_inicio' => $inicio,
            'data_fim'    => $fim,
            'areas'       => $areas,
            'status'      => 'planejamento',
        ];

        if ($admin) {
            $cliente = Usuario::buscarPorId((int) ($in['cliente_id'] ?? 0));
            if (!$cliente || $cliente['tipo'] !== 'cliente') {
                $erros[] = 'Escolha um cliente válido.';
            }
            $responsavel = Usuario::buscarPorId((int) ($in['responsavel_id'] ?? 0));
            if (!$responsavel || $responsavel['tipo'] !== 'funcionario') {
                $erros[] = 'Escolha um funcionário responsável válido.';
            }

            $orc = trim(str_replace(['R$', ' '], '', (string) ($in['orcamento'] ?? '0')));
            if ($orc === '') {
                $orc = '0';
            }
            if (strpos($orc, ',') !== false) {
                $orc = str_replace(',', '.', str_replace('.', '', $orc));
            }
            if (!is_numeric($orc) || (float) $orc < 0 || (float) $orc > 9999999999999.99) {
                $erros[] = 'Orçamento inválido.';
            }

            $status = (string) ($in['status'] ?? 'planejamento');
            if (!array_key_exists($status, self::STATUS)) {
                $erros[] = 'Status inválido.';
            }

            $dados['cliente_id']     = (int) ($in['cliente_id'] ?? 0);
            $dados['responsavel_id'] = (int) ($in['responsavel_id'] ?? 0);
            $dados['orcamento']      = is_numeric($orc) ? (float) $orc : 0;
            $dados['status']         = $status;
        } else {
            $dados['cliente_id']     = (int) $atual['cliente_id'];
            $dados['responsavel_id'] = (int) $atual['responsavel_id'];
            $dados['orcamento']      = (float) $atual['orcamento'];
        }

        return [$erros, $dados];
    }

    
    public static function prazo(string $dataFim, string $status): string
    {
        if ($status === 'concluido') {
            return '';
        }
        $dias = (int) (new DateTime('today'))->diff(new DateTime($dataFim))->format('%r%a');
        if ($dias === 0) {
            return 'vence hoje';
        }
        if ($dias === 1) {
            return 'vence amanhã';
        }
        if ($dias > 0) {
            return "em $dias dias";
        }
        return $dias === -1 ? 'venceu ontem' : 'há ' . abs($dias) . ' dias';
    }

    
    public static function totais(array $projetos): array
    {
        $t = ['total' => count($projetos), 'planejamento' => 0, 'em_andamento' => 0, 'concluido' => 0, 'atrasado' => 0];
        foreach ($projetos as $p) {
            $t[$p['status_exibido']]++;
        }
        return $t;
    }

    
    public static function precisamAtencao(array $projetos, int $dias = 30): array
    {
        $limite = date('Y-m-d', strtotime("+$dias days"));
        return array_values(array_filter($projetos, function ($p) use ($limite) {
            return $p['status'] !== 'concluido' && $p['data_fim'] <= $limite;
        }));
    }

    private static function dataValida(string $data): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $data);
        return $d !== false && $d->format('Y-m-d') === $data;
    }
}
