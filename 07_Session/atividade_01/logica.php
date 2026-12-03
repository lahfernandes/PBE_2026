<?php
session_start();

// Guardar usuário e plano
$_SESSION["usuario"] = "Lavínia";
$_SESSION["plano"] = "Premium";

// Primeiro PRINT
echo "<h2>Primeiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Adicionar 3 músicas
$_SESSION["playlist"] = [
    [
        "musica" => "Cama de Casal",
        "artista" => "Hungria",
        "duracao" => 444
    ],
    [
        "musica" => "Puxa o Lança",
        "artista" => "MC Jvila & KayBlack & Veigh & Vulgo FK",
        "duracao" => 451
    ],
    [
        "musica" => "Imagina Você",
        "artista" => "Canção de Ícaro & Gilmar",
        "duracao" => 318
    ]
];

// Segundo PRINT
echo "<h2>Segundo PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Remover a música da posição 1
unset($_SESSION["playlist"][1]);

// Terceiro PRINT
echo "<h2>Terceiro PRINT</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Link para o relatório
echo '<a href="view_relatorio.php">Ver relatório da playlist</a>';
?>
