<?php
require_once '../config/database.php';

$erro = '';

$stmt = $pdo->query("SELECT cpf, nome FROM mae ORDER BY nome");
$maes = $stmt->fetchAll();

$stmt = $pdo->query("SELECT crm, nome FROM medico ORDER BY nome");
$medicos = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $peso = $_POST['peso'] ?? '';
    $altura = $_POST['altura'] ?? '';
    $cpf_mae = $_POST['cpf_mae'] ?? '';
    $crm_medico = $_POST['crm_medico'] ?? '';

    try {
        $sql = "INSERT INTO bebe (nome, data_nascimento, peso, altura, cpf_mae, crm_medico)
                VALUES (:nome, :data_nascimento, :peso, :altura, :cpf_mae, :crm_medico)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome' => $nome,
            ':data_nascimento' => $data_nascimento,
            ':peso' => $peso,
            ':altura' => $altura,
            ':cpf_mae' => $cpf_mae,
            ':crm_medico' => $crm_medico
        ]);

        header('Location: index.php');
        exit;
    } catch (PDOException $e) {
        $erro = "Erro ao cadastrar bebê: " . $e->getMessage();
    }
}

function e($valor) {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Bebê</title>
    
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
    <h1>Cadastrar bebê</h1>

    <?php if ($erro): ?>
        <div class="error"><?= e($erro) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nome</label>
        <input type="text" name="nome" required>

        <label>Data de nascimento</label>
        <input type="date" name="data_nascimento" required>

        <label>Peso em kg</label>
        <input type="number" name="peso" step="0.001" min="0" required>

        <label>Altura em cm</label>
        <input type="number" name="altura" step="0.01" min="0" required>

        <label>Mãe</label>
        <select name="cpf_mae" required>
            <option value="">Selecione</option>
            <?php foreach ($maes as $mae): ?>
                <option value="<?= e($mae['cpf']) ?>">
                    <?= e($mae['nome']) ?> - CPF: <?= e($mae['cpf']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Médico</label>
        <select name="crm_medico" required>
            <option value="">Selecione</option>
            <?php foreach ($medicos as $medico): ?>
                <option value="<?= e($medico['crm']) ?>">
                    <?= e($medico['nome']) ?> - CRM: <?= e($medico['crm']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <br><br>
        <button class="btn btn-success" type="submit">Salvar</button>
        <a class="btn btn-secondary" href="index.php">Cancelar</a>
    </form>
</div>
</body>
</html>
