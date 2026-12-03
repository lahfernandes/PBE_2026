<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Relatório da Session</h1>
    <!-- Dados Simples: nome e curso -->
    <!-- Tratamento de erro, caso não existir nada session -->
    <?php if(isset($_SESSION['nome'])) : ?>
        <p>Nome: <?= $_SESSION['nome'] ?></p>
        <br>
        <p>Curso: <?= $_SESSION['curso'] ?></p>
        <?php else: ?>
            <p>Nenhum nome encotrado</p>
        <?php endif; ?>
        <h2>Turma</h2>
        <?php if(isset($_SESSION['turma'])) : ?>
            <p>Total de alunos: <?= count($_SESSION['turma']) ?></p>
        <table>
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Nome</th>
                    <th>Curso</th>
                </th>
            </thead>
            <tbody>
                <?php foreach($_SESSION['turma'] as $id => $aluno) : ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= $aluno['nome'] ?></td>
                        <td><?= $aluno['curso'] ?></td>
                    </tr>
                    <?php endforeach ?>
            </tbody>
            <?php else: ?>
            <p>Nenhum aluno encontrado</p>
        <?php endif; ?>
</body>
</html>