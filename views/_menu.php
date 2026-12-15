
<?php
$logado = AuthMiddleware::usuarioLogado();
$atual  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$ativo = function (string $prefixo) use ($atual): string {
    return strpos($atual, $prefixo) === 0 ? ' class="ativo" aria-current="page"' : '';
};

$rotulosTipo = [
    'administrador' => 'Administrador',
    'funcionario'   => 'Funcionário',
    'cliente'       => 'Cliente',
    'patrocinador'  => 'Patrocinador'
];

$tipoUsuario = $rotulosTipo[$logado['tipo']] ?? 'Usuário';
?>

<header class="topo">
    <div class="topo-interno">

        <a class="marca" href="/painel">
            +NR

            <svg class="marca-lettering"
                 viewBox="0 0 150 42"
                 xmlns="http://www.w3.org/2000/svg"
                 aria-label="Projetos"
                 role="img">

                <g fill="none"
                   stroke="#AEB4BA"
                   stroke-width="2.7"
                   stroke-linecap="round"
                   stroke-linejoin="round">

                    <!-- P -->
                    <path d="M7 32 C7 24 8 13 8 7
                             C8 3 21 3 24 8
                             C29 16 18 20 9 17" />

                    <!-- r -->
                    <path d="M28 26 C28 19 29 13 31 12
                             C33 10 36 12 37 15" />

                    <!-- o -->
                    <path d="M41 19
                             C41 12 49 9 53 14
                             C58 21 51 28 45 25
                             C42 24 41 21 41 19" />

                    <!-- j -->
                    <path d="M61 12 C60 22 60 30 56 34
                             C54 36 51 36 49 34" />
                    <path d="M61 6 L61 7" />

                    <!-- e -->
                    <path d="M66 19
                             C72 18 77 16 75 12
                             C73 9 67 11 65 17
                             C63 24 72 28 79 23" />

                    <!-- t -->
                    <path d="M85 7 C84 14 83 21 82 25
                             C81 29 87 27 90 24" />
                    <path d="M79 14 C85 13 91 12 96 11" />

                    <!-- o -->
                    <path d="M96 19
                             C96 12 104 9 108 14
                             C113 21 106 28 100 25
                             C97 24 96 21 96 19" />

                    <!-- s -->
                    <path d="M119 14
                             C115 9 108 14 112 18
                             C115 21 123 20 122 25
                             C121 30 113 29 110 26" />

                    <!-- Acabamento -->
                    <path d="M124 29 C131 31 137 29 143 25" />
                </g>
            </svg>
        </a>

        <nav class="menu" aria-label="Principal">
            <a href="/painel"<?= $ativo('/painel') ?>>Painel</a>
            <a href="/projetos"<?= $ativo('/projetos') ?>>Projetos</a>
            <a href="/areas"<?= $ativo('/area') ?>>Áreas</a>

            <?php if ($logado['tipo'] === 'administrador'): ?>
                <a href="/usuarios"<?= $ativo('/usuarios') ?>>Usuários</a>
            <?php endif; ?>
        </nav>

        <div class="topo-usuario">
            <span>Olá, <?= htmlspecialchars($tipoUsuario) ?>!</span>

            <form class="form-sair" method="POST" action="/logout">
                <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                <button type="submit" class="btn-sair">Sair</button>
            </form>
        </div>

    </div>
</header>

<main class="conteudo">
<?php if (!empty($_SESSION['msg'])): ?>
    <p class="aviso" role="status"><?= htmlspecialchars($_SESSION['msg']) ?></p>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>
