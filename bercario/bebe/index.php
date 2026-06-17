<?php
require_once '../config/database.php';

function e($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT 
            bebe.numero_registro,
            bebe.nome,
            bebe.data_nascimento,
            bebe.peso,
            bebe.altura,
            mae.nome AS nome_mae,
            medico.nome AS nome_medico
        FROM bebe
        INNER JOIN mae
            ON bebe.cpf_mae = mae.cpf
        INNER JOIN medico
            ON bebe.crm_medico = medico.crm
        ORDER BY bebe.numero_registro";

$stmt = $pdo->query($sql);
$bebes = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Bebês</title>
    
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f6f9;
        margin: 0;
        padding: 30px;
        color: #222;
    }
    .container {
        max-width: 1100px;
        margin: 0 auto;
        background: #fff;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    h1, h2 {
        margin-top: 0;
        color: #2c3e50;
    }
    a {
        color: #0d6efd;
        text-decoration: none;
        font-weight: bold;
    }
    a:hover {
        text-decoration: underline;
    }
    .btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 6px;
        color: #fff;
        background: #0d6efd;
        border: none;
        cursor: pointer;
        text-decoration: none;
        font-weight: bold;
        font-size: 14px;
    }
    .btn:hover {
        text-decoration: none;
        opacity: 0.9;
    }
    .btn-success {
        background: #198754;
    }
    .btn-warning {
        background: #ffc107;
        color: #000;
    }
    .btn-danger {
        background: #dc3545;
    }
    .btn-secondary {
        background: #6c757d;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    table th, table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    table th {
        background: #2c3e50;
        color: #fff;
    }
    form {
        margin-top: 15px;
    }
    label {
        display: block;
        margin-top: 12px;
        font-weight: bold;
    }
    input, select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
    }
    .actions {
        white-space: nowrap;
    }
    .top-actions {
        margin-bottom: 15px;
    }
    .message {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        background: #e7f3ff;
        border: 1px solid #b6dcff;
    }
    .error {
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 15px;
        background: #fdecea;
        border: 1px solid #f5c2c7;
        color: #842029;
    }
</style>

</head>
<body>
<div class="container">
    <h1>Bebês</h1>

    <div class="top-actions">
        <a class="btn btn-secondary" href="../index.html">Voltar ao início</a>
        <a class="btn btn-success" href="create.php">Cadastrar bebê</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Registro</th>
                <th>Nome</th>
                <th>Nascimento</th>
                <th>Peso</th>
                <th>Altura</th>
                <th>Mãe</th>
                <th>Médico</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($bebes) > 0): ?>
                <?php foreach ($bebes as $bebe): ?>
                    <tr>
                        <td><?= e($bebe['numero_registro']) ?></td>
                        <td><?= e($bebe['nome']) ?></td>
                        <td><?= e($bebe['data_nascimento']) ?></td>
                        <td><?= e($bebe['peso']) ?> kg</td>
                        <td><?= e($bebe['altura']) ?> cm</td>
                        <td><?= e($bebe['nome_mae']) ?></td>
                        <td><?= e($bebe['nome_medico']) ?></td>
                        <td class="actions">
                            <a class="btn" href="show.php?numero_registro=<?= urlencode($bebe['numero_registro']) ?>">Ver</a>
                            <a class="btn btn-warning" href="update.php?numero_registro=<?= urlencode($bebe['numero_registro']) ?>">Editar</a>
                            <a class="btn btn-danger" href="delete.php?numero_registro=<?= urlencode($bebe['numero_registro']) ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8">Nenhum bebê cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
