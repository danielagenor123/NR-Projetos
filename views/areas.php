<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Áreas - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/_menu.php'; ?>

    <div class="titulo-pagina">
        <div>
            <h2>Áreas</h2>
            <p class="sub">Escolha uma área para ver os projetos dela.</p>
        </div>
    </div>

    <ul class="lista-areas">
        <?php foreach ($areas as $area): ?>
            <li>
                <a href="/area?id=<?= (int) $area['area_id'] ?>">
                    <span class="area-nome"><?= htmlspecialchars($area['nome']) ?></span>
                    <?php if (!empty($area['descricao'])): ?>
                        <span class="area-desc"><?= htmlspecialchars($area['descricao']) ?></span>
                    <?php endif; ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</main>
</body>
</html>
