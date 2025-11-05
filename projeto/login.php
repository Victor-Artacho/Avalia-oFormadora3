<?php
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>TECSTORE-Login</title>
</head>
<body>
    <div id="accessibility-bar">
        <button id="increase-font" aria-label="Aumentar tamanho da fonte">A+</button>
        <button id="decrease-font" aria-label="Diminuir tamanho da fonte">A-</button>
        <button id="toggle-contrast" aria-label="Alternar alto contraste">Alto Contraste</button>
    </div>
    <div class="container">
        <div class="card">
            <h1>Login</h1>

            <div class="label-float">
                <input type="text" id="usuario" placeholder="" required>
                <label for="usuario">Usuário</label>
            </div>

            <div class="label-float">
                <input type="password" id="senha" placeholder="" required>
                <label for="senha">Senha</label>
                <i class="fa fa-eye" aria-hidden="true"></i>
            </div>

            <div class="justify-center">
                <div class="btn-vai">
                    <button onclick="entrar(event)">Entrar</button>
                    <button onclick="limparCampos()">Limpar</button>
                </div>
                <br>
                <br>
                <p>Não tem uma conta?
                    <a href="cadastro.php"> Cadastre-se </a>
                </p>
            </div>
        </div>
    </div> 
    
    
    <script src="login.js"></script>
</body>
</html>