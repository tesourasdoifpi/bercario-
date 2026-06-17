<?php
require_once '../config/database.php';

function e($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}

$numero_registro = $_GET['numero_registro'] ?? '';

$sql = "SELECT 
            bebe.*,
            mae.nome AS nome_mae,
            mae.cpf AS cpf_mae_dado,
            medico.nome AS nome_medico,
            medico.crm AS crm_medico_dado,
            especialidade.descricao AS especialidade
        FROM bebe
        INNER JOIN mae
            ON bebe.cpf_mae = mae.cpf
        INNER JOIN medico
            ON bebe.crm_medico = medico.crm
        INNER JOIN especialidade
            ON medico.codigo_especialidade = especialidade.codigo
        WHERE bebe.numero_registro = :numero_registro";

$stmt = $pdo->prepare($sql);
$stmt->execute([':numero_registro' => $numero_registro]);
$bebe = $stmt->fetch();

if (!$bebe) {
    die('Bebê não encontrado.');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Detalhes do Bebê</title>
    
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
    <h1>Detalhes do bebê</h1>

    <p><strong>Número do registro:</strong> <?= e($bebe['numero_registro']) ?></p>
    <p><strong>Nome:</strong> <?= e($bebe['nome']) ?></p>
    <p><strong>Data de nascimento:</strong> <?= e($bebe['data_nascimento']) ?></p>
    <p><strong>Peso:</strong> <?= e($bebe['peso']) ?> kg</p>
    <p><strong>Altura:</strong> <?= e($bebe['altura']) ?> cm</p>
    <p><strong>Mãe:</strong> <?= e($bebe['nome_mae']) ?> - CPF: <?= e($bebe['cpf_mae_dado']) ?></p>
    <p><strong>Médico:</strong> <?= e($bebe['nome_medico']) ?> - CRM: <?= e($bebe['crm_medico_dado']) ?></p>
    <p><strong>Especialidade do médico:</strong> <?= e($bebe['especialidade']) ?></p>

    <a class="btn btn-secondary" href="index.php">Voltar</a>
    <a class="btn btn-warning" href="update.php?numero_registro=<?= urlencode($bebe['numero_registro']) ?>">Editar</a>
</div>
</body>
</html>
