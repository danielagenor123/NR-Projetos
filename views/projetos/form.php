<?php
$editando = $projeto !== null;
$acao     = $editando ? '/projetos/editar?id=' . (int) $projeto['projeto_id'] : '/projetos/novo';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $editando ? 'Editar projeto' : 'Novo projeto' ?> - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/../_menu.php'; ?>

    <div class="titulo-pagina">
        <h2><?= $editando ? 'Editar projeto' : 'Novo projeto' ?></h2>
    </div>

    <?php if ($erros): ?>
        <ul class="erros" role="alert">
            <?php foreach ($erros as $erro): ?>
                <li><?= htmlspecialchars($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form class="form" method="POST" action="<?= $acao ?>">
        <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">

        <label class="campo">Nome
            <input type="text" name="nome" maxlength="150" value="<?= htmlspecialchars((string) $form['nome']) ?>" required>
        </label>

        <label class="campo">Descrição
            <textarea name="descricao" rows="4"><?= htmlspecialchars((string) $form['descricao']) ?></textarea>
        </label>

        <?php if ($ehAdmin): ?>
            <div class="form-linha">
                <label class="campo">Cliente responsável
                    <select name="cliente_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?= (int) $c['usuario_id'] ?>" <?= (string) $form['cliente_id'] === (string) $c['usuario_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label class="campo">Funcionário responsável
                    <select name="responsavel_id" required>
                        <option value="">Selecione</option>
                        <?php foreach ($funcionarios as $f): ?>
                            <option value="<?= (int) $f['usuario_id'] ?>" <?= (string) $form['responsavel_id'] === (string) $f['usuario_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($f['nome']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <label class="campo">Orçamento (R$)
                <input type="text" name="orcamento" value="<?= htmlspecialchars((string) $form['orcamento']) ?>">
            </label>
        <?php else: ?>
            <p class="fixo">Cliente: <strong><?= htmlspecialchars($projeto['cliente_nome']) ?></strong></p>
            <p class="fixo">Responsável: <strong><?= htmlspecialchars($projeto['responsavel_nome']) ?></strong></p>
            <p class="dica">Cliente, responsável e orçamento só podem ser alterados pelo administrador.</p>
        <?php endif; ?>

        <div class="form-linha">
            <label class="campo">Data de início
                <input type="date" name="data_inicio" value="<?= htmlspecialchars((string) $form['data_inicio']) ?>" required>
            </label>

            <label class="campo">Prazo final
                <input type="date" name="data_fim" value="<?= htmlspecialchars((string) $form['data_fim']) ?>" required>
            </label>
        </div>

        <?php if (!$editando): ?>
            <label class="campo">Status inicial
                <select name="status">
                    <?php foreach (ProjetoService::STATUS as $valor => $rotulo): ?>
                        <option value="<?= $valor ?>" <?= $form['status'] === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        <?php endif; ?>

        <fieldset class="areas">
            <legend>Áreas</legend>
            <div class="opcoes">
                <?php foreach ($todasAreas as $a): ?>
                    <label class="opcao">
                        <input type="checkbox" name="areas[]" value="<?= (int) $a['area_id'] ?>"
                            <?= in_array((int) $a['area_id'], $form['areas'], true) ? 'checked' : '' ?>>
                        <?= htmlspecialchars($a['nome']) ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <div class="acoes">
            <button type="submit" class="btn"><?= $editando ? 'Salvar alterações' : 'Criar projeto' ?></button>
            <a href="<?= $editando ? '/projetos/ver?id=' . (int) $projeto['projeto_id'] : '/projetos' ?>">Cancelar</a>
        </div>
    </form>
</main>
</body>
</html>
