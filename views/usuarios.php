<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Usuários - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body>
    <?php require __DIR__ . '/_menu.php'; ?>

    <div class="titulo-pagina">
        <h2>Usuários</h2>
    </div>

    <div class="tabela-rolagem">
        <table class="tabela">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Tipo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['nome']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['tipo']) ?></td>
                        <td>
                            <details>
                                <summary class="btn">Alterar</summary>

                                <form method="POST" action="/usuarios/editar" class="form">
                                    <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                                    <input type="hidden" name="usuario_id" value="<?= (int) $u['usuario_id'] ?>">

                                    <label class="campo">Nome
                                        <input type="text" name="nome" maxlength="100" value="<?= htmlspecialchars($u['nome']) ?>" required>
                                    </label>

                                    <label class="campo">E-mail
                                        <input type="email" name="email" maxlength="150" value="<?= htmlspecialchars($u['email']) ?>" required>
                                    </label>

                                            <?php if ($u['tipo'] !== 'administrador'): ?>
                                        <label class="campo">Tipo
                                            <select name="tipo" required>
                                                    <?php foreach ($tipos as $valor => $rotulo): ?>
                                                <option value="<?= $valor ?>" <?= $u['tipo'] === $valor ? 'selected' : '' ?>>
                                             <?= htmlspecialchars($rotulo) ?>
                                            </option>
                                        <?php endforeach; ?>
                                            </select>
                                        </label>
                                             <?php endif; ?>

                                    <label class="campo">Nova senha (opcional)
                                        <input type="password" name="senha" minlength="6">
                                    </label>

                                    <button type="submit" class="btn">Salvar alterações</button>
                                </form>
                            </details>
                                
                                <?php if ($u['tipo'] !== 'administrador'): ?>
                            <form method="POST" action="/usuarios/excluir" style="margin-top: 8px;" onsubmit="return confirm('Tem certeza que deseja excluir este usuário?');">
                                <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">
                                <input type="hidden" name="usuario_id" value="<?= (int) $u['usuario_id'] ?>">
                                <button type="submit" class="btn">Excluir</button>
                            </form>
                               <?php endif; ?> 
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <section class="secao">
        <h3>Registrar novo usuário</h3>

        <?php if ($erros): ?>
            <ul class="erros" role="alert">
                <?php foreach ($erros as $erro): ?>
                    <li><?= htmlspecialchars($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="form" method="POST" action="/usuarios">
            <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">

            <label class="campo">Nome
                <input type="text" name="nome" maxlength="100" value="<?= htmlspecialchars($form['nome']) ?>" required>
            </label>

            <label class="campo">E-mail
                <input type="email" name="email" maxlength="150" value="<?= htmlspecialchars($form['email']) ?>" required>
            </label>

            <div class="form-linha">
                <label class="campo">Senha
                    <input type="password" name="senha" minlength="6" required>
                    <span class="dica">Mínimo de 6 caracteres.</span>
                </label>

                <label class="campo">Tipo
                    <select name="tipo">
                        <?php foreach ($tipos as $valor => $rotulo): ?>
                            <option value="<?= $valor ?>" <?= $form['tipo'] === $valor ? 'selected' : '' ?>><?= $rotulo ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>

            <button type="submit" class="btn">Registrar usuário</button>
        </form>
    </section>
</main>
</body>
</html>