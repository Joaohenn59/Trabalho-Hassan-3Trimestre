<?php
include("config.php");

// Verifica se recebeu o nome pela URL
if (isset($_GET['nome'])) {
    $nome = mysqli_real_escape_string($conexao, $_GET['nome']); // segurança

    // Monta a query de exclusão
    $sql = "DELETE FROM usuarios WHERE nome = '$nome'";

    if (mysqli_query($conexao, $sql)) {
        echo "<script>
                alert('Usuário \"$nome\" deletado com sucesso!');
                window.location.href = 'listar_usuarios.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao deletar usuário: " . mysqli_error($conexao) . "');
                window.location.href = 'listar_usuarios.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Nome não informado!');
            window.location.href = 'listar_usuarios.php';
          </script>";
}
?>
