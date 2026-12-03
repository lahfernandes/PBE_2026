<?php

session_start();

$_SESSION['nome'] = "Ana";
$_SESSION['curso'] = "Desenvolvimento de sistemas";

echo "<h4> Primeiro Print </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

//criar uma lista e adicionar o valores 
//igual o append do python
$_SESSION['turma'][] = [
    "nome"=> "Maria",
    "curso" => "ADS"
];

$_SESSION['turma'][] = [
    "nome"=> "José",
    "curso" => "TI"
];

echo "<h4> Segundo Print </h4>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<a href='deletar.php'> Apagar </a>";