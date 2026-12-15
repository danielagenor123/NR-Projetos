<?php

function conectar(): PDO
{
    $host  = '127.0.0.1';
    $banco = 'nr_projetos';
    $user  = 'root';
    $senha = '';

    return new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $user,
        $senha,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}