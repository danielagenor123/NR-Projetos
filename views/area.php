<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($area['nome']) ?> - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/_menu.php'; ?>

    <div class="titulo-pagina">
        <div>
            <h2><?= htmlspecialchars($area['nome']) ?></h2>
            <?php if (!empty($area['descricao'])): ?>
                <p class="sub"><?= htmlspecialchars($area['descricao']) ?></p>
            <?php endif; ?>
        </div>
        <a class="btn btn-secundario" href="/areas">Todas as áreas</a>
    </div>

    <?php require __DIR__ . '/projetos/_tabela.php'; ?>
</main>
</body>
</html>
