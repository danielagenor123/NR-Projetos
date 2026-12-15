<?php
$caminho = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';
$metodo  = $_SERVER['REQUEST_METHOD'];


if (!in_array($caminho, ['/', '/login', '/logout'], true)) {
    AuthMiddleware::exigirLogin();
}


$soPost = ['/projetos/status', '/projetos/excluir', '/projetos/participantes/adicionar', '/projetos/participantes/remover', '/usuarios/editar', '/usuarios/excluir'];
if (in_array($caminho, $soPost, true) && $metodo !== 'POST') {
    header('Location: /projetos');
    exit;
}

$projetos = new ProjetoController();

switch ($caminho) {
    case '/':
        header('Location: ' . (AuthMiddleware::usuarioLogado() ? '/painel' : '/login'));
        exit;

    case '/login':
        $auth = new AuthController();
        if ($metodo === 'POST') {
            $auth->login();
        } else {
            $auth->mostrarLogin();
        }
        break;

    case '/logout':
        if ($metodo === 'POST') {
            (new AuthController())->logout();
        } else {
            header('Location: /painel');
        }
        break;

    case '/painel':
        (new PainelController())->index();
        break;

    case '/areas':
        (new AreaController())->listar();
        break;

    case '/area':
        (new AreaController())->ver();
        break;

    case '/projetos':
        $projetos->listar();
        break;

    case '/projetos/novo':
        if ($metodo === 'POST') {
            $projetos->criar();
        } else {
            $projetos->formNovo();
        }
        break;

    case '/projetos/ver':
        $projetos->ver();
        break;

    case '/projetos/editar':
        if ($metodo === 'POST') {
            $projetos->atualizar();
        } else {
            $projetos->formEditar();
        }
        break;

    case '/projetos/status':
        $projetos->atualizarStatus();
        break;

    case '/projetos/excluir':
        $projetos->excluir();
        break;

    case '/projetos/participantes/adicionar':
        $projetos->adicionarParticipante();
        break;

    case '/projetos/participantes/remover':
        $projetos->removerParticipante();
        break;

    case '/usuarios':
        $usuarios = new UsuarioController();
        if ($metodo === 'POST') {
            $usuarios->criar();
        } else {
            $usuarios->listar();
        }
        break;

    case '/usuarios/editar':
        if ($metodo === 'POST') {
            (new UsuarioController())->editar();
        } else {
            header('Location: /usuarios');
            exit;
        }
        break;

    case '/usuarios/excluir':
        if ($metodo === 'POST') {
            (new UsuarioController())->excluir();
        } else {
            header('Location: /usuarios');
            exit;
        }
        break;

    default:
        http_response_code(404);
        echo '404 - Página não encontrada';
}
