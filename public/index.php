<?php

// iniciar a sessão
session_start();

// definir uma constante de controle
define('CONTROL', true);

// verificar se existe um usuário logado
$usuario_logado = $_SESSION['usuario'] ?? null;

// verifica qual é a rota na URL (Original do Tutorial)
if (empty($usuario_logado)) {
    $rota = 'login';
} else {
    $rota = $_GET['rota'] ?? 'home';
}

// se o usuário estiver logado e tentar acessar a página de login, redireciona para a home
if (!empty($usuario_logado) && $rota == 'login') {
    $rota = 'home';
}

// analisa a rota
$rotas = [
    'login' => 'login.php',
    'home' => 'home.php',
    'page1' => 'page1.php',
    'page2' => 'page2.php',
    'page3' => 'page3.php',
    'logout' => 'logout.php'
];

if (!array_key_exists($rota, $rotas)) {
    die('Acesso negado!');
}

require_once $rotas[$rota];
