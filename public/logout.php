<?php
defined('CONTROL') or die('Acesso negado!');

// 1. Limpa a variável de sessão da memória imediatamente
$_SESSION = [];

// 2. Destrói a sessão no servidor
session_destroy();

// 3. Redireciona e garante a parada do script
header('Location: index.php?rota=login');
exit();
