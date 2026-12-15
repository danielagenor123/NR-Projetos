<?php
require __DIR__ . '/../config/database.php';

$pdo = conectar();

$usuarios = [
    ['Administrador', 'admin@nr.com',        'admin123',   'administrador'],
    ['Funcionário',   'funcionario@nr.com',  'func123',    'funcionario'],
    ['Cliente',       'cliente@nr.com',      'cliente123', 'cliente'],
    ['Patrocinador',  'patrocinador@nr.com', 'patro123',   'patrocinador'],
];

$stmt = $pdo->prepare('INSERT IGNORE INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)');
foreach ($usuarios as [$nome, $email, $senha, $tipo]) {
    $stmt->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT), $tipo]);
}
echo "Usuários de teste criados.\n";
