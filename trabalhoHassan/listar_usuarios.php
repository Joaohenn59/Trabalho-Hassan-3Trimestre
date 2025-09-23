<?php
include("config.php");

// Consulta todos os usuários
$sql = "SELECT * FROM usuarios";
$result = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #1e3c72, #2a5298);
            color: #fff;
            text-align: center;
            padding: 30px;
        }
        h1 {
            margin-bottom: 20px;
        }
        table {
            width: 80%;
            margin: auto;
            border-collapse: collapse;
            background: #fff;
            color: #333;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
        }
        th {
            background: #2a5298;
            color: #fff;
        }
        tr:hover {
            background: #f1f1f1;
        }
        a.btn-delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }
        a.btn-delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <h1>Lista de Usuários</h1>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <table>
            <tr>
                <th>Nome</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
            <?php while ($linha = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $linha['nome']; ?></td>
                    <td><?php echo $linha['email']; ?></td>
                    <td>
                        <a class="btn-delete" 
                           href="delete.php?nome=<?php echo urlencode($linha['nome']); ?>" 
                           onclick="return confirm('Tem certeza que deseja deletar o usuário <?php echo $linha['nome']; ?>?')">
                           🗑 Deletar
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>Nenhum usuário encontrado.</p>
    <?php endif; ?>

</body>
</html>
