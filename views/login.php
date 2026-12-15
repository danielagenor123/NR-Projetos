
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - +NR Projetos</title>
    <link rel="stylesheet" href="/estilo.css">
</head>
<body class="pagina-login">
    <main class="login">
        <p class="marca-login">+NR <span>Projetos</span></p>
        <h1>Entrar</h1>

        <?php if ($erro): ?>
            <p class="erros" role="alert"><?= htmlspecialchars($erro) ?></p>
        <?php endif; ?>

        <form method="POST" action="/login">
            <input type="hidden" name="csrf" value="<?= AuthMiddleware::token() ?>">

            <label class="campo">E-mail
                <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required autofocus>
            </label>

            <label class="campo">Senha
                <div class="senha-container">
                    <input type="password" name="senha" id="senha" required>
                    <button type="button" class="mostrar-senha" onclick="alternarSenha()" aria-label="Mostrar senha">
                        <span id="icone-senha">◉</span>
                    </button>
                </div>
            </label>

            <button type="submit" class="btn">Entrar</button>
        </form>
    </main>

    <script>
        function alternarSenha() {
            const senha = document.getElementById('senha');
            const icone = document.getElementById('icone-senha');

            if (senha.type === 'password') {
                senha.type = 'text';
                icone.textContent = '◎';
            } else {
                senha.type = 'password';
                icone.textContent = '◉';
            }
        }
    </script>
</body>
</html>
