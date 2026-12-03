<?php
session_start();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Minha Playlist</title>
</head>
<body>

    <h1>Minha Playlist</h1>

    <?php
    if (isset($_SESSION["usuario"])) {
        echo "Usuário: " . $_SESSION["usuario"] . "<br>";
    } else {
        echo "Nenhum usuário guardado na session.";
    }

    if (isset($_SESSION["plano"])) {
        echo "Plano: " . $_SESSION["plano"] . "<br>";
    } else {
        echo "Nenhum plano guardado na session.";
    }

    echo "<h2>Lista de músicas</h2>";

    if (isset($_SESSION["playlist"]) &&
        count($_SESSION["playlist"]) > 0) {

        echo "Total de músicas: "
            . count($_SESSION["playlist"]);

        echo "<table border='1' cellpadding='8'>";

        echo "<tr>";
        echo "<th>Posição</th>";
        echo "<th>Música</th>";
        echo "<th>Artista</th>";
        echo "<th>Duração</th>";
        echo "</tr>";

        foreach ($_SESSION["playlist"] as $posicao => $musica) {
            echo "<tr>";
            echo "<td>" . $posicao . "</td>";
            echo "<td>" . $musica["musica"] . "</td>";
            echo "<td>" . $musica["artista"] . "</td>";
            echo "<td>" . $musica["duracao"] . " segundos</td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "Playlist vazia.";
    }
    ?>

    <br><br>
    <a href="logica.php">Rodar a logica.php de novo</a>

</body>
</html>
