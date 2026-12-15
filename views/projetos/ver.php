<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($projeto['nome']) ?> - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/../_menu.php'; ?>

    <div class="cabeca-projeto">
        <h2><?= htmlspecialchars($projeto['nome']) ?></h2>
        <span class="selo selo-<?= htmlspecialchars($projeto['status_exibido']) ?>">
            <?= htmlspecialchars(ProjetoService::rotuloStatus($projeto['status_exibido'])) ?>
        </span>
    </div>
    <?php if (trim((string) $projeto['descricao']) !== ''): ?>
        <p class="descricao"><?= nl2br(htmlspecialchars((string) $projeto['descricao'])) ?></p>
    <?php endif; ?>

    <section class="bloco">
        <dl class="ficha">
            <div class="ficha-item"><dt>Cliente</dt><dd><?= htmlspecialchars($projeto['cliente_nome']) ?></dd></div>
            <div class="ficha-item"><dt>Responsável</dt><dd><?= htmlspecialchars($projeto['responsavel_nome']) ?></dd></div>
            <?php if (in_array($usuario['tipo'], ['administrador', 'funcionario'], true)): ?>
                <div class="ficha-item"><dt>Orçamento</dt><dd><?= ProjetoService::dinheiro($projeto['orcamento']) ?></dd></div>
            <?php endif; ?>
            <div class="ficha-item"><dt>Início</dt><dd><?= ProjetoService::data($projeto['data_inicio']) ?></dd></div>
            <div class="ficha-item">
                <dt>Prazo final</dt>
                <dd>
                    <?= ProjetoService::data($projeto['data_fim']) ?>
                    <?php $rel = ProjetoService::prazo($projeto['data_fim'], $projeto['status']); ?>
                    <?php if ($rel !== ''): ?><span class="prazo-rel"><?= htmlspecialchars($rel) ?></span><?php endif; ?>
                </dd>
            </div>
            <div class="ficha-item"><dt>Áreas</dt><dd><?= htmlspecialchars(implode(', ', array_column($areas, 'nome'))) ?></dd></div>
        </dl>
    </section>

    <?php if ($podeEditar): ?>
        <section class="bloco">
            <h3>Gerenciar</h3>
            <div class="linha-form">
                <form class="linha-form form-acao" method="POST" action="/projetos/status?id=<?= (int) $projeto['projeto_id'] ?>">
                    <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                    <label class="campo">Alterar status
                        <select name="status">
                            <?php foreach (ProjetoService::STATUS as $valor => $rotulo): ?>
                                <option value="<?= $valor ?>" <?= $projeto['status'] === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
                            <?php endforeach; ?>
                        </select>
                    </label>
                    <button type="submit" class="btn">Salvar status</button>
                </form>
                <a class="btn btn-secundario" href="/projetos/editar?id=<?= (int) $projeto['projeto_id'] ?>">Editar projeto</a>
            </div>
        </section>
    <?php endif; ?>

    <section class="bloco">
        <h3>Participantes</h3>
        <?php if (!$participantes): ?>
            <p class="vazio">Nenhum participante cadastrado.</p>
        <?php else: ?>
            <div class="tabela-rolagem">
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>Função</th>
                            <?php if ($ehAdmin): ?><th></th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participantes as $pa): ?>
                            <tr>
                                <td><?= htmlspecialchars($pa['nome']) ?></td>
                                <td><?= htmlspecialchars($pa['tipo']) ?></td>
                                <td><?= htmlspecialchars((string) $pa['funcao']) ?></td>
                                <?php if ($ehAdmin): ?>
                                    <td>
                                        <form class="form-acao" method="POST" action="/projetos/participantes/remover?id=<?= (int) $projeto['projeto_id'] ?>">
                                            <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                                            <input type="hidden" name="usuario_id" value="<?= (int) $pa['usuario_id'] ?>">
                                            <button type="submit" class="btn btn-secundario btn-pequeno">Remover</button>
                                        </form>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if ($ehAdmin && $candidatos): ?>
            <h4>Adicionar participante</h4>
            <form class="linha-form" method="POST" action="/projetos/participantes/adicionar?id=<?= (int) $projeto['projeto_id'] ?>">
                <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                <label class="campo">Pessoa
                    <select name="usuario_id" required>
                        <?php foreach ($candidatos as $c): ?>
                            <option value="<?= (int) $c['usuario_id'] ?>"><?= htmlspecialchars($c['nome']) ?> (<?= htmlspecialchars($c['tipo']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label class="campo">Função (opcional)
                    <input type="text" name="funcao" maxlength="100">
                </label>
                <button type="submit" class="btn">Adicionar</button>
            </form>
        <?php endif; ?>
    </section>

    <?php if ($ehAdmin): ?>
        <section class="bloco perigo">
            <h3>Excluir projeto</h3>
            <p class="sub" style="margin: 0 0 14px;">Isso apaga o projeto e seus participantes, e não pode ser desfeito.</p>
            <form class="form-acao" method="POST" action="/projetos/excluir?id=<?= (int) $projeto['projeto_id'] ?>"
                  onsubmit="return confirm('Excluir este projeto? Isso não pode ser desfeito.');">
                <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                <button type="submit" class="btn btn-perigo">Excluir projeto</button>
            </form>
        </section>
    <?php endif; ?>
</main>
</body>
</html>
