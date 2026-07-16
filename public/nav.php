<?php
defined('CONTROL') or die('Acesso negado!');
?>

<span>Usuário: <strong><?= $_SESSION['usuario'] ?></strong></span>
<span>
    <a href="index.php?rota=logout">Sair</a>
    <hr>
</span>


<nav>
    <a href="index.php?rota=home">Home</a>
    <a href="index.php?rota=page1">Pagina 1</a>
    <a href="index.php?rota=page2">Pagina 2</a>
    <a href="index.php?rota=page3">Pagina 3</a>
    <a href="index.php?rota=logout">Sair</a>
</nav>