<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Contatos</title>
</head>
<body>

    <h1>Agenda de Contatos</h1>

    <?php

    if (isset($_SESSION["ultimo"])) {
        echo "<p>Último contato cadastrado: "
            . $_SESSION["ultimo"] . "</p>";
    }

    if (!isset($_SESSION["contatos"]) ||
        count($_SESSION["contatos"]) == 0) {

        echo "<p>Agenda vazia.</p>";

    } else {

        echo "<h2>Lista de contatos</h2>";

        echo "<table border='1' cellpadding='8'>";

        echo "<tr>";
        echo "<th>Posição</th>";
        echo "<th>Nome</th>";
        echo "<th>Telefone</th>";
        echo "<th>Categoria</th>";
        echo "<th>Excluir</th>";
        echo "</tr>";

        foreach ($_SESSION["contatos"] as $posicao => $contato) {

            echo "<tr>";

            echo "<td>" . $posicao . "</td>";
            echo "<td>" . htmlspecialchars($contato["nome"]) . "</td>";
            echo "<td>" . htmlspecialchars($contato["telefone"]) . "</td>";
            echo "<td>" . htmlspecialchars($contato["categoria"]) . "</td>";

            echo "<td><a href='excluir.php?id=" . $posicao
                . "'>Excluir</a></td>";

            echo "</tr>";
        }

        echo "</table>";

        echo "<p>Total de contatos: "
            . count($_SESSION["contatos"]) . "</p>";

        $familia = 0;
        $amigos = 0;
        $trabalho = 0;

        foreach ($_SESSION["contatos"] as $contato) {

            if ($contato["categoria"] == "Família") {
                $familia++;
            } elseif ($contato["categoria"] == "Amigos") {
                $amigos++;
            } elseif ($contato["categoria"] == "Trabalho") {
                $trabalho++;
            }
        }

        echo "<h2>Contatos por categoria</h2>";

        echo "<p>Família: " . $familia . "</p>";
        echo "<p>Amigos: " . $amigos . "</p>";
        echo "<p>Trabalho: " . $trabalho . "</p>";
    }
    ?>

    <br>
    <a href="view.php">Cadastrar outro contato</a>

    <br><br>
    <a href="limpar.php">Limpar agenda</a>

</body>
</html>
