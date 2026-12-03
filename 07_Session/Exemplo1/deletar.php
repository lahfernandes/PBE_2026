<?php
session_start();

// remover da lista 
//remover apenas um item 
//unset($_SESSION['nome']);
//unset($_SESSION['turma'][1]);

session_destroy();

echo "<h4> Após  Remover </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";