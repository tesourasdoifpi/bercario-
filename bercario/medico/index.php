<?php
require_once '../config/database.php';

function e($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

$sql = "SELECT medico.*, especialidade.descricao AS especialidade
        FROM medico
        INNER JOIN especialidade
            ON medico.codigo_especialidade = especialidade.codigo
        ORDER BY medico.nome";

$stmt = $pdo->query($sql);
$medicos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Médicos</title>
    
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
    <h1>Médicos</h1>

    <div class="top-actions">
        <a class="btn btn-secondary" href="../index.html">Voltar ao início</a>
        <a class="btn btn-success" href="create.php">Cadastrar médico</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>CRM</th>
                <th>CPF</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Especialidade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($medicos) > 0): ?>
                <?php foreach ($medicos as $medico): ?>
                    <tr>
                        <td><?= e($medico['crm']) ?></td>
                        <td><?= e($medico['cpf']) ?></td>
                        <td><?= e($medico['nome']) ?></td>
                        <td><?= e($medico['telefone']) ?></td>
                        <td><?= e($medico['especialidade']) ?></td>
                        <td class="actions">
                            <a class="btn" href="show.php?crm=<?= urlencode($medico['crm']) ?>">Ver</a>
                            <a class="btn btn-warning" href="update.php?crm=<?= urlencode($medico['crm']) ?>">Editar</a>
                            <a class="btn btn-danger" href="delete.php?crm=<?= urlencode($medico['crm']) ?>">Excluir</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Nenhum médico cadastrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
