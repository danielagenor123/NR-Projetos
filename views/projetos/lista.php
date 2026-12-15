<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Projetos - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/../_menu.php'; ?>

    <div class="titulo-pagina">
        <div>
            <h2>Projetos</h2>
            <p class="sub">Ordenados pelo prazo final, do mais próximo ao mais distante.</p>
        </div>
        <?php if ($logado['tipo'] === 'administrador'): ?>
            <a class="btn" href="/projetos/novo">Novo projeto</a>
        <?php endif; ?>
    </div>

    <?php require __DIR__ . '/_tabela.php'; ?>
</main>
</body>
</html>
