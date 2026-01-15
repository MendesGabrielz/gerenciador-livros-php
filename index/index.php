<?php

require_once '../config/conexao-index.php'; // Inclui o arquivo de conexão

// CADASTRO DE LIVRO

if (isset($_POST['cadastrar'])) {
    
    $stmt = $pdo->prepare("INSERT INTO LIVROS (nome_livro, data) VALUES (?, ?)"); // Prepara a consulta de inserção     
    $stmt->execute([$_POST['titulo'], $_POST['data_livro']]); // Insere o novo livro
    header("Location: index.php"); // Redireciona após o cadastro
    exit;
}

// EXCLUSÃO DE LIVRO

if (isset($_GET['excluir'])) {
    $id = (int)$_GET['excluir']; // Garantir que é um inteiro
    $stmt = $pdo->prepare("DELETE FROM LIVROS WHERE id_livro = ?"); // Prepara a consulta de exclusão
    $stmt->execute([$id]); // Exclui o livro com o ID fornecido
    header("Location: index.php"); // Redireciona após a exclusão
    exit;
}

// BUSCA E ORDENAÇÃO

$ordem_atual = isset($_GET['ordem']) ? strtoupper($_GET['ordem']) : 'ASC';
$busca = isset($_GET['q']) ? $_GET['q'] : '';
$sql = "SELECT id_livro, nome_livro, data FROM LIVROS WHERE nome_livro LIKE :busca order by id_livro $ordem_atual"; 
$stmt = $pdo->prepare($sql); // Preparar a consulta
$stmt->execute(['busca' => "%$busca%"]); // Executar com o parâmetro de busca
$livros = $stmt->fetchAll(PDO::FETCH_ASSOC); // Buscar os resultados
$total_livros = count($livros); // Contar o total de livros encontrados

// VARIÁVEIS DE APOIO
$edit_id = '';
$edit_nome = '';
$edit_data = '';
$modo_edicao = false;

// SE CLICAR EM EDITAR (Pega os dados do banco para preencher o form)
if (isset($_GET['editar'])) {
    $edit_id = (int)$_GET['editar'];
    $stmt = $pdo->prepare("SELECT * FROM LIVROS WHERE id_livro = ?");
    $stmt->execute([$edit_id]);
    $livro_para_editar = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($livro_para_editar) {
        $edit_nome = $livro_para_editar['nome_livro'];
        $edit_data = $livro_para_editar['data'];
        $modo_edicao = true;
    }
}

if (isset($_POST['atualizar'])) {
    $id = $_POST['id_livro'];
    $nome = $_POST['titulo'];
    $data = $_POST['data_livro'];
    $stmt = $pdo->prepare("UPDATE LIVROS SET nome_livro = ?, data = ? WHERE id_livro = ?");
    $stmt->execute([$nome, $data, $id]);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Livros</title>
    <link rel="stylesheet" href="tabela.css">
</head>
<body>

<div class="container">
    
<div class="Logo-Topo">

<img class="logo" src="../img/IMAGEM-EXEMPLO.jpg" alt="Logo Exemplo">
    <h1 class="header">Gestão de Livros</h1>
</div>

    <form method="POST" class="form-group"> 
        <input type="hidden" name="id_livro" value="<?= $edit_id ?>">

        <input type="text" name="titulo" placeholder="Título do Livro" required value="<?= $edit_nome ?>"> 

        <input type="date" name="data_livro" required min="1900-01-01" max="<?= date('Y-m-d'); ?>" value="<?= $edit_data ?>">

        <?php if ($modo_edicao): ?>
            <button type="submit" name="atualizar">SALVAR</button>
            <a class="btn-cancelar" href="index.php">CANCELAR</a>
        <?php else: ?>
            <button type="submit" name="cadastrar" class="btn-cadastrar">CADASTRAR</button>
        <?php endif; ?>
    </form> <form method="GET" class="form-group">
        <input type="text" name="q" placeholder="Pesquisar por título..." value="<?= htmlspecialchars($busca) ?>">
        <button type="submit" class="btn-buscar">BUSCAR</button>
    </form>


    
    <table>
        <thead>
            <tr>
                <th>
<a class="link" href="?q=<?= urlencode($busca) ?>&ordem=<?= ($ordem_atual == 'ASC') ? 'desc' : 'asc' ?>">
    ID <?= ($ordem_atual == 'ASC') ? '▲' : '▼' ?>
</a>
                </th>
                <th>Título</th>
                <th>Data</th>
                <th>Excluir</th>
                <th>Editar</th>
            </tr>
        </thead>
        <tbody>
            <?php $count = ($ordem_atual == 'ASC') ? 1 : $total_livros; ?>
            <?php foreach ($livros as $livro): ?> 
            <tr>
                <td><?= $count ?></td> <?php ($ordem_atual == 'ASC') ? $count++ : $count--; ?>

                <td><?= htmlspecialchars($livro['nome_livro']) ?></td>

                <td><?= date('d/m/Y', strtotime($livro['data'])) ?></td>

                <td>
                    <a href="?excluir=<?= $livro['id_livro'] ?>" class="btn-del" onclick="return confirm('Tem certeza?')">Excluir</a>
                </td>
                <td>
                    <a href="?editar=<?= $livro['id_livro'] ?>" class="btn-edi" onclick="">Editar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>