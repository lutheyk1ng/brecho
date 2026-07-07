<?php
include 'conexao.php';

$totalProdutos = 0;
$totalEstoque = 0;
$totalSemEstoque = 0;

$sqlProdutos = "SELECT COUNT(*) AS total FROM produtos";
$resultProdutos = $conn->query($sqlProdutos);
if ($resultProdutos && $row = $resultProdutos->fetch_assoc()) {
    $totalProdutos = $row['total'];
}

$sqlEstoque = "SELECT SUM(estoque) AS total_estoque FROM produtos";
$resultEstoque = $conn->query($sqlEstoque);
if ($resultEstoque && $row = $resultEstoque->fetch_assoc()) {
    $totalEstoque = $row['total_estoque'] ?? 0;
}

$sqlSemEstoque = "SELECT COUNT(*) AS sem_estoque FROM produtos WHERE estoque <= 0";
$resultSemEstoque = $conn->query($sqlSemEstoque);
if ($resultSemEstoque && $row = $resultSemEstoque->fetch_assoc()) {
    $totalSemEstoque = $row['sem_estoque'];
}

$sqlRecentes = "SELECT * FROM produtos ORDER BY id DESC LIMIT 5";
$resultRecentes = $conn->query($sqlRecentes);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Brechó</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f1ee;
            color: #333;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            background: #6b4f4f;
            position: fixed;
            left: 0;
            top: 0;
            padding: 25px 20px;
        }

        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: #8b5e5e;
        }

        .main {
            margin-left: 230px;
            padding: 30px;
        }

        .topo h1 {
            margin: 0 0 25px;
            color: #6b4f4f;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            color: #666;
        }

        .card p {
            font-size: 30px;
            font-weight: bold;
            margin: 12px 0 0;
            color: #6b4f4f;
        }

        .acoes {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .acoes a {
            text-decoration: none;
            background: #8b5e5e;
            color: white;
            padding: 12px 18px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .acoes a:hover {
            background: #6f4949;
        }

        .tabela-box {
            background: white;
            border-radius: 14px;
            padding: 20px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }

        .tabela-box h2 {
            margin-top: 0;
            color: #6b4f4f;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table th {
            background: #8b5e5e;
            color: white;
        }

        table tr:hover {
            background: #f9f3f3;
        }

        .btn-editar, .btn-excluir {
            text-decoration: none;
            color: white;
            padding: 8px 10px;
            border-radius: 6px;
            font-size: 13px;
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

        .sem-produto {
            text-align: center;
            color: #777;
            padding: 20px 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin Brechó</h2>
        <a href="admin.php">Dashboard</a>
        <a href="index.php">Cadastrar Produto</a>
        <a href="listar.php">Listar Produtos</a>
    </div>

    <div class="main">
        <div class="topo">
            <h1>Painel Administrativo</h1>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total de Produtos</h3>
                <p><?php echo $totalProdutos; ?></p>
            </div>

            <div class="card">
                <h3>Total em Estoque</h3>
                <p><?php echo $totalEstoque; ?></p>
            </div>

            <div class="card">
                <h3>Produtos Sem Estoque</h3>
                <p><?php echo $totalSemEstoque; ?></p>
            </div>
        </div>

        <div class="acoes">
            <a href="index.php">+ Cadastrar Novo Produto</a>
            <a href="listar.php">Ver Todos os Produtos</a>
        </div>

        <div class="tabela-box">
            <h2>Produtos Recentes</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Preço</th>
                    <th>Categoria</th>
                    <th>Estoque</th>
                    <th>Ações</th>
                </tr>

                <?php
                if ($resultRecentes && $resultRecentes->num_rows > 0) {
                    while ($row = $resultRecentes->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['id']}</td>
                                <td>{$row['nome']}</td>
                                <td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>
                                <td>{$row['categoria']}</td>
                                <td>{$row['estoque']}</td>
                                <td>
                                    <a class='btn-editar' href='editar.php?id={$row['id']}'>Editar</a>
                                    <a class='btn-excluir' href='excluir.php?id={$row['id']}' onclick='return confirm(\"Tem certeza que deseja excluir este produto?\")'>Excluir</a>
                                </td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='sem-produto'>Nenhum produto cadastrado.</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>

</body>
</html>