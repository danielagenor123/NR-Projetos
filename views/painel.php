
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body class="pagina-painel">
    <?php require __DIR__ . '/_menu.php'; ?>

    <div class="titulo-pagina">
        <div>
            <h2>Painel</h2>
            <p class="sub">Olá, <?= htmlspecialchars($usuario['nome']) ?> (<?= htmlspecialchars($usuario['tipo']) ?>)</p>
        </div>
    </div>

    <h3><?= $equipe ? 'Resumo geral' : 'Resumo dos seus projetos' ?></h3>
    <?php
    $itens = [
        ['total', 'Total', 'total'],
        ['planejamento', 'Planejamento', 'planejamento'],
        ['em_andamento', 'Em andamento', 'em_andamento'],
        ['concluido', 'Concluídos', 'concluido'],
        ['atrasado', 'Atrasados', 'atrasado'],
    ];
    ?>
    <div class="resumo">
        <?php foreach ($itens as [$chave, $rotulo, $classe]): ?>
            <div class="resumo-item resumo-<?= $classe ?><?= ($chave === 'atrasado' && $totais['atrasado'] > 0) ? ' resumo-alerta' : '' ?>">
                <span class="resumo-num"><?= $totais[$chave] ?></span>
                <span class="resumo-rot"><?= $rotulo ?></span>
            </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totais['total'] > 0): ?>
        <div class="distribuicao" role="img" aria-label="Distribuição dos projetos por status">
            <?php foreach (['planejamento', 'em_andamento', 'concluido', 'atrasado'] as $k): ?>
                <?php if ($totais[$k] > 0): ?>
                    <span class="seg seg-<?= $k ?>" style="width: <?= number_format($totais[$k] * 100 / $totais['total'], 2, '.', '') ?>%"></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <section class="secao">
        <?php if ($equipe): ?>
            <h3>Precisam de atenção</h3>
            <p class="sub" style="margin: -6px 0 14px;">Projetos atrasados ou com prazo final nos próximos 30 dias.</p>
            <?php if (!$atencao): ?>
                <p class="vazio">Nenhum projeto atrasado ou perto do prazo.</p>
            <?php else: ?>
                <?php $projetos = $atencao; require __DIR__ . '/projetos/_tabela.php'; ?>
            <?php endif; ?>
        <?php else: ?>
            <h3><?= $usuario['tipo'] === 'cliente' ? 'Seus projetos' : 'Projetos dos quais você participa' ?></h3>
            <?php require __DIR__ . '/projetos/_tabela.php'; ?>
        <?php endif; ?>
    </section>

    <section class="secao">
        <h3>O que você pode fazer</h3>
        <ul class="lista-simples">
            <?php foreach ($lista as $item): ?>
                <li><?= htmlspecialchars($item) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
</main>
</body>
</html>
