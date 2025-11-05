<?php 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cadastro.css">
    <title>TECSTORE-Cadastro</title>
</head>
<body>

    <div id="accessibility-bar">
        <button id="increase-font" aria-label="Aumentar tamanho da fonte">A+</button>
        <button id="decrease-font" aria-label="Diminuir tamanho da fonte">A-</button>
        <button id="toggle-contrast" aria-label="Alternar alto contraste">Alto Contraste</button>
    </div>

    <div class="container">
        <div class="card">
            <h1>Cadastrar</h1>

            <div class="label-float">
                <input type="text" id="nome_completo" placeholder="" required>
                <label for="nome_completo">Nome Completo</label>
                <br>
                <div class="mensagem-erro" id="erro_nome"></div>
            </div>

            <div class="label-float">
                <input type="date" id="data_nascimento" placeholder="" required>
                <label for="data_nascimento">Data de Nascimento</label>
                <br>
                <div class="mensagem-erro" id="erro_data_nascimento"></div>
            </div>

            <div class="label-float">
                <input type="text" id="nome_materno" placeholder="" required>
                <label for="nome_materno">Nome Materno</label>
                <br>
                <div class="mensagem-erro" id="erro_nome_materno"></div>
            </div>

            <div class="box-select">
                <label for="sexo">Selecione o Sexo:</label>
                <select id="sexo_estilizar" name="sexo">
                    <option value="masculino">Masculino</option>
                    <option value="feminino">Feminino</option>
                    <option value="outros">Outros</option>
                </select>
            </div>

            <div class="label-float">
                <input type="text" id="cpf" placeholder="000.000.000-00" required>
                <label for="cpf">CPF</label>
                <br>
                <div class="mensagem-erro" id="erro_cpf"></div> 
            </div>

            <div class="label-float">
                <input type="text" id="email" placeholder="example@example.com" required>
                <label for="email">E-mail</label>
                <br>
                <div class="mensagem-erro" id="erro_email"></div>
            </div>

            <div class="label-float">
                <input type="text" id="celular" placeholder="XX XXXXX-XXXX" required>
                <label for="celular">Celular</label>
                <br>
                <div class="mensagem-erro" id="erro_celular"></div>
            </div>

            <div class="label-float">
                <input type="text" id="telefone_fixo" placeholder="XX XXXXX-XXXX" required>
                <label for="telefone_fixo">Telefone Fixo</label>
                <br>
                <div class="mensagem-erro" id="erro_telefone_fixo"></div>
            </div>


            <div class="label-float">
                <input type="text" id="cep" placeholder="00000-000" required>
                <label for="cep">CEP</label>
                <div class="mensagem-erro" id="erro_cep"></div> 
            </div>

            <div class="label-float">
                <input type="text" id="endereco" placeholder="" required>
                <label for="endereco">Endereço</label>
                <br>
                <div class="mensagem-erro" id="erro_endereco"></div> 
            </div>

            <div class="label-float">
                <input type="text" id="bairro" placeholder="" required>
                <label for="bairro">Bairro</label>
                <br>
                <div class="mensagem-erro" id="erro_bairro"></div> 
            </div>

            <div class="label-float">
                <input type="text" id="numero" placeholder="" required>
                <label for="numero">Número</label>
                <br>
                <div class="mensagem-erro" id="erro_numero"></div> 
            </div>

            <div class="label-float">
                <input type="text" id="login" placeholder="" required>
                <label for="login">Login</label>
                <br>
                <div class="mensagem-erro" id="erro_login"></div> 
            </div>

            <div class="label-float">
                <input type="password" id="senha" placeholder="" required>
                <label for="senha">Senha</label>
                <br>
                <i id="ver_senha" class="fa fa-eye" aria-hidden="true"></i>
                <div class="mensagem-erro" id="erro_senha"></div> 
            </div>

            <div class="label-float">
                <input type="password" id="confirmar_senha" placeholder="" required>
                <label for="confirmar_senha">Confirmar Senha</label>
                <br>
                <i id="ver_confirmar_senha" class="fa fa-eye" aria-hidden="true"></i>
                <div class="mensagem-erro" id="erro_confirmar_senha"></div> 
            </div>

            <div class="justify-center">
                <div>
                    <button><a class="a" href="login.php">Login</a></button>
                    <button onclick="validarFormulario(event)" class="a">Cadastrar</button>
                    <button onclick="limparCampos()" class="a">Limpar Campos</button> 
                </div>
            </div>
        </div>
    </div>

    <script src="cadastro.js"></script>
</body>
</html>