<?php
$mensagem_sucesso = "";

if(isset($_POST['submit'])) { 
    include_once ('config.php'); 
    
    $nome = $_POST['nome']; 
    $senha = $_POST['senha']; 
    $email = $_POST['email']; 
    $telefone = $_POST['telefone']; 
    $sexo = $_POST['genero']; 
    $data_nasc = $_POST['data_nascimento']; 
    $cidade = $_POST['cidade']; 
    $estado = $_POST['estado']; 
    $endereco = $_POST['endereco']; 
    
    $result = mysqli_query($conexao, "INSERT INTO usuarios(nome,senha,email,telefone,sexo,data_nasc,cidade,estado,endereco) VALUES('$nome','$senha','$email','$telefone','$sexo','$data_nasc','$cidade','$estado','$endereco')");
    
    $mensagem_sucesso = $result ? "Cadastro realizado com sucesso!" : "Erro ao cadastrar. Tente novamente.";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulário | GN</title>
<style>
    :root {
        --bg-color: linear-gradient(to right, rgb(20, 147, 220), rgb(17, 54, 71));
        --text-color: white;
        --box-bg: rgba(0,0,0,0.6);
        --input-bg: none;
        --label-color: white;
        --input-border: 1px solid white;
        --submit-bg: linear-gradient(to right,rgb(0, 92, 197), rgb(90, 20, 220));
        --submit-hover: linear-gradient(to right,rgb(0, 80, 172), rgb(80, 19, 195));
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background: var(--bg-color);
        color: var(--text-color);
        transition: all 0.3s ease;
    }
    .box {
        color: var(--text-color);
        position: absolute;
        top: 55%;
        left: 50%;
        transform: translate(-50%,-50%);
        background-color: var(--box-bg);
        padding: 20px;
        border-radius: 15px;
        width: 25%;
    }
    fieldset{
        border: 3px solid dodgerblue;
    }
    legend{
        border: 1px solid dodgerblue;
        padding: 10px;
        text-align: center;
        background-color: dodgerblue;
        border-radius: 8px;
    }
    .inputBox{ position: relative; }
    .inputUser{
        background: var(--input-bg);
        border: none;
        border-bottom: var(--input-border);
        outline: none;
        color: var(--text-color);
        font-size: 15px;
        width: 100%;
        letter-spacing: 2px;
    }
    .labelInput{
        position: absolute;
        top: 0px;
        left: 0px;
        pointer-events: none;
        transition: .5s;
        color: var(--label-color);
    }
    .inputUser:focus ~ .labelInput,
    .inputUser:valid ~ .labelInput{
        top: -20px;
        font-size: 12px;
        color: dodgerblue;
    }
    #data_nascimento{
        border: none;
        padding: 8px;
        border-radius: 10px;
        outline: none;
        font-size: 15px;
    }
    #submit{
        background-image: var(--submit-bg);
        width: 100%;
        border: none;
        padding: 15px;
        color: white;
        font-size: 15px;
        cursor: pointer;
        border-radius: 10px;
    }
    #submit:hover{
        background-image: var(--submit-hover);
    }
    .erro{
        background-color: #ff4d4d;
        color: white;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 15px;
        text-align: center;
        font-weight: bold;
    }

    #modoEscuroBtn {
        position: fixed;
        top: 10px;
        right: 10px;
        padding: 10px 15px;
        cursor: pointer;
        background-color: dodgerblue;
        color: white;
        border: none;
        border-radius: 8px;
    }

    /* Modo escuro */
    body.dark {
        --bg-color: #121212;
        --text-color: #ffffff;
        --box-bg: rgba(0,0,0,0.7);
        --input-border: 1px solid #ffffff;
        --label-color: #ffffff;
        --submit-bg: linear-gradient(to right,#1e90ff, #00bfff);
        --submit-hover: linear-gradient(to right,#00bfff, #1e90ff);
    }
</style>
</head>
<body>
<a href="home.php" style="color:white; margin:15px; display:inline-block;">Voltar</a>
<div class="box">
    <form action="formulario.php" method="POST" onsubmit="return validarEmail()">
        <fieldset>
            <legend><b>Formulário de Clientes</b></legend>
            <br>
            <div class="inputBox">
                <input type="text" name="nome" id="nome" class="inputUser" required>
                <label for="nome" class="labelInput">Nome completo</label>
            </div>
            <br><br>
            <div class="inputBox">
                <input type="password" name="senha" id="senha" class="inputUser" required>
                <label for="senha" class="labelInput">Senha</label>
            </div>
            <br><br>
            <div class="inputBox">
                <input type="email" name="email" id="email" class="inputUser" required>
                <label for="email" class="labelInput">Email</label>
            </div>
            <br><br>
            <div class="inputBox">
                <input type="tel" name="telefone" id="telefone" class="inputUser" required>
                <label for="telefone" class="labelInput">Telefone</label>
            </div>
            <p>Sexo:</p>
            <input type="radio" id="feminino" name="genero" value="feminino" required>
            <label for="feminino">Feminino</label><br>
            <input type="radio" id="masculino" name="genero" value="masculino" required>
            <label for="masculino">Masculino</label><br>
            <input type="radio" id="outro" name="genero" value="outro" required>
            <label for="outro">Outro</label><br><br>
            <label for="data_nascimento"><b>Data de Nascimento:</b></label>
            <input type="date" name="data_nascimento" id="data_nascimento" required><br><br><br>
            <div class="inputBox">
                <input type="text" name="cidade" id="cidade" class="inputUser" required>
                <label for="cidade" class="labelInput">Cidade</label>
            </div><br><br>
            <div class="inputBox">
                <input type="text" name="estado" id="estado" class="inputUser" required>
                <label for="estado" class="labelInput">Estado</label>
            </div><br><br>
            <div class="inputBox">
                <input type="text" name="endereco" id="endereco" class="inputUser" required>
                <label for="endereco" class="labelInput">Endereço</label>
            </div><br><br>
            <input type="submit" name="submit" id="submit" value="Cadastrar">
            <br><br>
            <div id="mensagem" style="display:none; text-align:center; margin-bottom:15px; padding:10px; border-radius:8px; font-weight:bold;"></div>
        </fieldset>
    </form>
</div>

<button id="modoEscuroBtn">Modo Escuro 🌙</button>

<script>
function validarEmail() {
    const email = document.getElementById("email").value.trim().toLowerCase();
    if (!(email.endsWith("@gmail.com") || email.endsWith("@hotmail.com"))) {
        alert("❌ O email deve terminar com @gmail.com ou @hotmail.com");
        return false;
    }
    return true;
}

// Mensagem de sucesso/erro
window.onload = function() {
    <?php if($mensagem_sucesso != ""): ?>
        const mensagemDiv = document.getElementById("mensagem");
        mensagemDiv.style.display = "block";
        mensagemDiv.textContent = "<?php echo $mensagem_sucesso; ?>";
        mensagemDiv.style.backgroundColor = "<?php echo ($result) ? 'green' : 'red'; ?>";
        mensagemDiv.style.color = "white";

        setTimeout(() => {
            mensagemDiv.style.transition = "opacity 1s";
            mensagemDiv.style.opacity = 0;
        }, 4000);
    <?php endif; ?>

    // Modo escuro
    const btn = document.getElementById("modoEscuroBtn");
    btn.addEventListener("click", () => {
        document.body.classList.toggle("dark");
        btn.textContent = document.body.classList.contains("dark") ? "Modo Claro ☀️" : "Modo Escuro 🌙";
    });
}
</script>
</body>
</html>
