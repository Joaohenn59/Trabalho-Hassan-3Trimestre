<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de login</title>
    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background-image: linear-gradient(to right, rgb(20, 147, 220), rgb(17, 54, 71));
            color: white;
            transition: background 0.3s, color 0.3s;
        }
        div{
            background-color: rgba(0, 0, 0, 0.9);
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%,-50%);
            padding: 80px;
            border-radius: 15px;
            color: white;
        }
        input{
            padding: 15px;
            border: none;
            outline: none;
            font-size: 15px;
            border-radius: 5px;
        }
        .inputSubmit{
            background-color: dodgerblue;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 10px;
            color: white;
            font-size: 15px;
            transition: background 0.3s;
        }
        .inputSubmit:hover{
            background-color: deepskyblue;
            cursor: pointer;
        }

        /* Botão modo escuro */
        #modoEscuroBtn{
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            background-color: gray;
            color: white;
            cursor: pointer;
        }

        /* Estilo do modo escuro */
        body.dark-mode{
            background-image: linear-gradient(to right, #121212, #1e1e1e);
            color: white;
        }

        body.dark-mode div{
            background-color: rgba(30, 30, 30, 0.95);
        }

        body.dark-mode input{
            background-color: #333;
            color: white;
        }

        body.dark-mode .inputSubmit{
            background-color: #5555ff;
        }

        body.dark-mode .inputSubmit:hover{
            background-color: #7777ff;
        }

        body.dark-mode #modoEscuroBtn{
            background-color: #222;
        }

    </style>
</head>
<body>
    <a href="home.php" style="color:white;">Voltar</a>
    <div >
        <h1>Login</h1>
        <form action="testLogin.php" method="POST">
            <input type="text" name="email" placeholder="Email">
            <br><br>
            <input type="password" name="senha" placeholder="Senha">
            <br><br>
            <input class="inputSubmit" type="submit" name="submit" value="Enviar">
        </form>
    </div>
    
    <button id="modoEscuroBtn">Modo Escuro 🌙</button>

    <script>
        const btn = document.getElementById('modoEscuroBtn');
        btn.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
        });
    </script>
</body>
</html>
