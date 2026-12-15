<?php

class UsuarioController
{
    private const TIPOS = [
        'funcionario'  => 'Funcionário',
        'cliente'      => 'Cliente',
        'patrocinador' => 'Patrocinador',
    ];

    public function listar(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        $this->mostrar([], ['nome' => '', 'email' => '', 'tipo' => 'funcionario']);
    }

    public function criar(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $nome  = trim((string) ($_POST['nome'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $senha = (string) ($_POST['senha'] ?? '');
        $tipo  = (string) ($_POST['tipo'] ?? '');

        $erros = [];
        if ($nome === '') {
            $erros[] = 'Informe o nome.';
        } elseif (mb_strlen($nome) > 100) {
            $erros[] = 'O nome pode ter no máximo 100 caracteres.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $erros[] = 'E-mail inválido.';
        } elseif (Usuario::emailExiste($email)) {
            $erros[] = 'Já existe um usuário com esse e-mail.';
        }

        if (strlen($senha) < 6) {
            $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
        }

        if (!array_key_exists($tipo, self::TIPOS)) {
            $erros[] = 'Tipo de usuário inválido.';
        }

        if ($erros) {
            $this->mostrar($erros, ['nome' => $nome, 'email' => $email, 'tipo' => $tipo]);
            return;
        }

        Usuario::criar($nome, $email, password_hash($senha, PASSWORD_DEFAULT), $tipo);
        $_SESSION['msg'] = 'Usuário criado.';
        header('Location: /usuarios');
        exit;
    }

    public function editar(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $id    = (int) ($_POST['usuario_id'] ?? 0);
        $nome  = trim((string) ($_POST['nome'] ?? ''));
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $senha = (string) ($_POST['senha'] ?? '');
        $tipo  = (string) ($_POST['tipo'] ?? '');

        $erros = [];
        $usuario = Usuario::buscarPorId($id);

        if (!$usuario) {
            $_SESSION['msg'] = 'Usuário não encontrado.';
            header('Location: /usuarios');
            exit;
        }

        if ($nome === '' || mb_strlen($nome) > 100) {
            $erros[] = 'Nome inválido.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $erros[] = 'E-mail inválido.';
        } elseif ($email !== $usuario['email'] && Usuario::emailExiste($email)) {
            $erros[] = 'Já existe um usuário com esse e-mail.';
        }

        if ($senha !== '' && strlen($senha) < 6) {
            $erros[] = 'A senha precisa ter pelo menos 6 caracteres.';
        }

        // O tipo de um administrador não muda por aqui.
        if ($usuario['tipo'] === 'administrador') {
            $tipo = 'administrador';
        } elseif (!array_key_exists($tipo, self::TIPOS)) {
            $erros[] = 'Tipo de usuário inválido.';
        }

        if ($erros) {
            $this->mostrar($erros, [
                'nome' => $nome,
                'email' => $email,
                'tipo' => $tipo
            ]);
            return;
        }

        $senhaHash = $senha !== ''
            ? password_hash($senha, PASSWORD_DEFAULT)
            : null;

        Usuario::atualizar($id, $nome, $email, $senhaHash, $tipo);

        $_SESSION['msg'] = 'Usuário atualizado.';
        header('Location: /usuarios');
        exit;
    }

    public function excluir(): void
    {
        PermissionMiddleware::exigirTipo(['administrador']);
        AuthMiddleware::verificarToken();

        $id = (int) ($_POST['usuario_id'] ?? 0);

        $usuario = Usuario::buscarPorId($id);

        if (!$usuario) {
            $_SESSION['msg'] = 'Usuário não encontrado.';
            header('Location: /usuarios');
            exit;
        }

        if ($id === (int) AuthMiddleware::usuarioLogado()['usuario_id']) {
            $_SESSION['msg'] = 'Você não pode excluir a sua própria conta.';
            header('Location: /usuarios');
            exit;
        }

        if ($usuario['tipo'] === 'administrador') {
            $_SESSION['msg'] = 'Não é possível excluir um administrador.';
            header('Location: /usuarios');
            exit;
        }

        try {
            Usuario::deletar($id);
            $_SESSION['msg'] = 'Usuário excluído.';
        } catch (PDOException $e) {
            $_SESSION['msg'] = 'Não foi possível excluir este usuário porque ele está vinculado a projetos.';
        }

        header('Location: /usuarios');
        exit;
    }

    private function mostrar(array $erros, array $form): void
    {
        $usuarios = Usuario::listarTodos();
        $tipos    = self::TIPOS;
        require __DIR__ . '/../views/usuarios.php';
    }
}