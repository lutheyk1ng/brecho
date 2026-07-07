<?php include 'conexao.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brechó - Lista de Produtos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f1ee;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 95%;
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #6b4f4f;
            margin-bottom: 20px;
        }

        .topo {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .topo div {
            display: flex;
            gap: 10px;
        }

        .topo a {
            text-decoration: none;
            color: white;
            padding: 10px 14px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-novo {
            background: #8b5e5e;
        }

        .btn-novo:hover {
            background: #6f4949;
        }

        .btn-voltar {
            background: #555;
        }

        .btn-voltar:hover {
            background: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            overflow: hidden;
            border-radius: 10px;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #8b5e5e;
            color: white;
        }

        tr:hover {
            background: #f9f3f3;
        }

        .btn-editar, .btn-excluir {
            padding: 8px 12px;
            text-decoration: none;
            color: white;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-editar {
            background: #3498db;
        }

        .btn-editar:hover {
            background: #217dbb;
        }

        .btn-excluir {
            background: #e74c3c;
        }

        .btn-excluir:hover {
            background: #c0392b;
        }

        .vazio {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="topo">
        <h2>Produtos Cadastrados</h2>
        <div>
            <a href="index.php" class="btn-novo">+ Novo Produto</a>
            <a href="index.php" class="btn-voltar">⬅ Voltar</a>
        </div>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Preço</th>
            <th>Tamanho</th>
            <th>Categoria</th>
            <th>Estado</th>
            <th>Estoque</th>
            <th>Ações</th>
        </tr>

        <?php
        $sql = "SELECT * FROM produtos";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nome']}</td>
                        <td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>
                        <td>{$row['tamanho']}</td>
                        <td>{$row['categoria']}</td> 
                        <td>{$row['estado']}</td>
                        <td>{$row['estoque']}</td>
                        <td>
                            <a class='btn-editar' href='editar.php?id={$row['id']}'>Editar</a>
                            <a class='btn-excluir' href='excluir.php?id={$row['id']}' onclick='return confirm(\"Tem certeza que deseja excluir este produto?\")'>Excluir</a>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='8' class='vazio'>Nenhum produto cadastrado.</td></tr>";
        }
        ?>
    </table>
</div>

</body>
</html>