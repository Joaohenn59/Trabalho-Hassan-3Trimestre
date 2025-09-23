<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SITE | GN</title>
    <style>
        :root {
            --bg-color: linear-gradient(to right, rgb(20, 147, 220), rgb(17, 54, 71));
            --text-color: white;
            --box-bg: rgba(0,0,0,0.6);
            --link-color: white;
            --btn-bg: dodgerblue;
            --btn-hover: deepskyblue;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
            color: var(--text-color);
            background: var(--bg-color);
            transition: all 0.3s ease;
        }
        .box {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            background-color: var(--box-bg);
            padding: 30px;
            border-radius: 10px;
        }
        a {
            text-decoration: none;
            color: var(--link-color);
            border: 3px solid dodgerblue;
            border-radius: 10px;
            padding: 10px;
            margin: 0 10px;
            display: inline-block;
        }
        a:hover {
            background-color: var(--btn-hover);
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
        }
    </style>
</head>
<body>
    <h1>Prof. Hassan Ali Awale</h1>
    <h2>Se inscreva no canal ;)</h2>
    <h3>
        <a href="https://www.youtube.com/@RascunhosMatem%C3%A1ticos" target="_blank">
            Rascunhos Matemáticos
        </a>
    </h3>
    <div class="box">
        <a href="login.php">Login</a>
        <a href="formulario.php">Cadastre-se</a>
        <!-- Novo link para gerenciar usuários -->
        <a href="listar_usuarios.php">Gerenciar Usuários</a>
    </div>

    <button id="modoEscuroBtn">Modo Escuro 🌙</button>

    <script>
        const btn = document.getElementById("modoEscuroBtn");
        btn.addEventListener("click", () => {
            document.body.classList.toggle("dark");
            btn.textContent = document.body.classList.contains("dark") ? "Modo Claro ☀️" : "Modo Escuro 🌙";
        });
    </script>
</body>
</html>
