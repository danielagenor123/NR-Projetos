<?php
class ProjetoController
{
    public function listar(): void
    {
        $projetos = Projeto::visiveisPara(AuthMiddleware::usuarioLogado());
        require __DIR__ . '/../views/projetos/lista.php';
    }

    public function ver(): void
    {
        $usuario = AuthMiddleware::usuarioLogado();
        $projeto = $this->carregar();
        PermissionMiddleware::exigirVer($projeto);

        $id            = (int) $projeto['projeto_id'];
        $areas         = Projeto::areasDoProjeto($id);
        $participantes = Participante::doProjeto($id);
        $podeEditar    = ProjetoService::podeEditar($usuario, $projeto);
        $ehAdmin       = $usuario['tipo'] === 'administrador';

        
        $candidatos = [];
        if ($ehAdmin) {
            $jaSao = array_column($participantes, 'usuario_id');
            foreach (Usuario::listarPorTipo(['funcionario', 'patrocinador']) as $u) {
                if (!in_array($u['usuario_id'], $jaSao)) {
                    $candidatos[] = $u;
                }
            }
        }

        require __DIR__ . '/../views/projetos/ver.php';
    }

    public function formNovo(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        $form = [
            'nome' => '', 'descricao' => '', 'cliente_id' => '', 'responsavel_id' => '',
            'orcamento' => '0', 'data_inicio' => '', 'data_fim' => '', 'status' => 'planejamento', 'areas' => [],
        ];
        $this->mostrarForm(null, $form, []);
    }

    public function criar(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        [$erros, $dados] = ProjetoService::validar($_POST, true, null);
        if ($erros) {
            $this->mostrarForm(null, $this->formDoPost(), $erros);
            return;
        }

        $id = Projeto::criar($dados, $dados['areas']);
        $this->ir('/projetos/ver?id=' . $id, 'Projeto criado.');
    }

    public function formEditar(): void
    {
        $projeto = $this->carregar();
        PermissionMiddleware::exigirEditar($projeto);

        $form = [
            'nome'           => $projeto['nome'],
            'descricao'      => $projeto['descricao'],
            'cliente_id'     => $projeto['cliente_id'],
            'responsavel_id' => $projeto['responsavel_id'],
            'orcamento'      => number_format((float) $projeto['orcamento'], 2, ',', ''),
            'data_inicio'    => $projeto['data_inicio'],
            'data_fim'       => $projeto['data_fim'],
            'areas'          => array_map('intval', array_column(Projeto::areasDoProjeto((int) $projeto['projeto_id']), 'area_id')),
        ];
        $this->mostrarForm($projeto, $form, []);
    }

    public function atualizar(): void
    {
        $projeto = $this->carregar();
        PermissionMiddleware::exigirEditar($projeto);
        AuthMiddleware::verificarToken();

        $admin = AuthMiddleware::usuarioLogado()['tipo'] === 'administrador';
        [$erros, $dados] = ProjetoService::validar($_POST, $admin, $projeto);
        if ($erros) {
            $this->mostrarForm($projeto, $this->formDoPost(), $erros);
            return;
        }

        Projeto::atualizar((int) $projeto['projeto_id'], $dados, $dados['areas']);
        $this->ir('/projetos/ver?id=' . $projeto['projeto_id'], 'Projeto atualizado.');
    }

    public function atualizarStatus(): void
    {
        $projeto = $this->carregar();
        PermissionMiddleware::exigirEditar($projeto);
        AuthMiddleware::verificarToken();

        $status = (string) ($_POST['status'] ?? '');
        if (!array_key_exists($status, ProjetoService::STATUS)) {
            $this->ir('/projetos/ver?id=' . $projeto['projeto_id'], 'Status inválido.');
        }

        Projeto::atualizarStatus((int) $projeto['projeto_id'], $status);
        $this->ir('/projetos/ver?id=' . $projeto['projeto_id'], 'Status atualizado.');
    }

    public function excluir(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $projeto = $this->carregar();
        Projeto::excluir((int) $projeto['projeto_id']);
        $this->ir('/projetos', 'Projeto excluído.');
    }

    public function adicionarParticipante(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $projeto = $this->carregar();
        $id      = (int) $projeto['projeto_id'];
        $usuario = Usuario::buscarPorId((int) ($_POST['usuario_id'] ?? 0));
        $funcao  = trim((string) ($_POST['funcao'] ?? ''));

        if (!$usuario || !in_array($usuario['tipo'], ['funcionario', 'patrocinador'], true)) {
            $this->ir("/projetos/ver?id=$id", 'Usuário inválido.');
        }
        if (Participante::existe($id, (int) $usuario['usuario_id'])) {
            $this->ir("/projetos/ver?id=$id", 'Essa pessoa já participa do projeto.');
        }

        Participante::adicionar($id, (int) $usuario['usuario_id'], $funcao === '' ? null : mb_substr($funcao, 0, 100));
        $this->ir("/projetos/ver?id=$id", 'Participante adicionado.');
    }

    public function removerParticipante(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $projeto = $this->carregar();
        $id      = (int) $projeto['projeto_id'];

        Participante::remover($id, (int) ($_POST['usuario_id'] ?? 0));
        $this->ir("/projetos/ver?id=$id", 'Participante removido.');
    }

    
    private function carregar(): array
    {
        $projeto = Projeto::buscar((int) ($_GET['id'] ?? 0));
        if ($projeto === null) {
            http_response_code(404);
            exit('404 - Projeto não encontrado');
        }
        return $projeto;
    }

    private function mostrarForm(?array $projeto, array $form, array $erros): void
    {
        $ehAdmin      = AuthMiddleware::usuarioLogado()['tipo'] === 'administrador';
        $todasAreas   = Area::todas();
        $clientes     = Usuario::listarPorTipo(['cliente']);
        $funcionarios = Usuario::listarPorTipo(['funcionario']);
        require __DIR__ . '/../views/projetos/form.php';
    }

    // Reaproveita o que a pessoa digitou quando o formulário volta com erro.
    private function formDoPost(): array
    {
        $form = array_merge([
            'nome' => '', 'descricao' => '', 'cliente_id' => '', 'responsavel_id' => '',
            'orcamento' => '0', 'data_inicio' => '', 'data_fim' => '', 'status' => 'planejamento',
        ], $_POST);
        $form['areas'] = is_array($_POST['areas'] ?? null) ? array_map('intval', $_POST['areas']) : [];
        return $form;
    }

    private function ir(string $url, string $mensagem): void
    {
        $_SESSION['msg'] = $mensagem;
        header('Location: ' . $url);
        exit;
    }
}
