<?php include 'conexao.php'; ?>

<?php
$id = $_GET['id'];

$sql = "SELECT * FROM produtos WHERE id = $id";
$result = $conn->query($sql);
$produto = $result->fetch_assoc();

if (isset($_POST['atualizar'])) {
    $nome = $_POST['nome'];
    $preco = $_POST['preco'];
    $tamanho = $_POST['tamanho'];
    $categoria = $_POST['categoria'];
    $estado = $_POST['estado'];
    $estoque = $_POST['estoque'];

    $sql = "UPDATE produtos SET 
                nome='$nome',
                preco='$preco',
                tamanho='$tamanho',
                categoria='$categoria',
                estado='$estado',
                estoque='$estoque'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: listar.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brechó - Editar Produto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f1ee;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 500px;
            margin: 40px auto;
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

        label {
            font-weight: bold;
            color: #444;
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #217dbb;
        }

        .voltar {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #8b5e5e;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editar Produto</h2>

    <form method="POST">
        <label>Nome:</label>
        <input type="text" name="nome" value="<?php echo $produto['nome']; ?>" required>

        <label>Preço:</label>
        <input type="text" name="preco" value="<?php echo $produto['preco']; ?>" required>

        <label>Tamanho:</label>
        <input type="text" name="tamanho" value="<?php echo $produto['tamanho']; ?>" required>

        <label>Categoria:</label>
        <input type="text" name="categoria" value="<?php echo $produto['categoria']; ?>" required>

        <label>Estado:</label>
        <input type="text" name="estado" value="<?php echo $produto['estado']; ?>" required>

        <label>Estoque:</label>
        <input type="number" name="estoque" value="<?php echo $produto['estoque']; ?>" required>

        <button type="submit" name="atualizar">Atualizar</button>
    </form>

    <a class="voltar" href="listar.php">Voltar para lista</a>
</div>

</body>
</html>