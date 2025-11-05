function validarFormulario(event) {
    event.preventDefault();
    
    var nomeCompleto = document.getElementById('nome_completo').value;
    var dataNascimento = document.getElementById('data_nascimento').value;
    var sexo = document.querySelector('#sexo_estilizar').value;
    var nomeMaterno = document.getElementById('nome_materno').value;
    var cpf = document.getElementById('cpf').value;
    var celular = document.getElementById('celular').value;
    var telefoneFixo = document.getElementById('telefone_fixo').value;
    var email = document.getElementById('email').value;
    var cep = document.querySelector('#cep').value;
    var endereco = document.getElementById('endereco').value; 
    var bairro = document.getElementById('bairro').value; 
    var numero = document.getElementById('numero').value;
    var login = document.getElementById('login').value;
    var senha = document.getElementById('senha').value;
    var confirmarSenha = document.getElementById('confirmar_senha').value;

    var formularioValido = true;
    
    var mensagensErro = document.getElementsByClassName('mensagem-erro');
    for (var i = 0; i < mensagensErro.length; i++) {
        mensagensErro[i].textContent = '';
    }

    if (nomeCompleto.length < 15 || nomeCompleto.length > 80 || !/^[a-zA-Z\s]*$/.test(nomeCompleto)) {
        document.getElementById('erro_nome').textContent = 'O nome deve conter de 15 a 80 caracteres alfabéticos.';
        formularioValido = false;
    }

    if (!dataNascimento) {
        document.getElementById('erro_data_nascimento').textContent = 'Campo obrigatório.';
        formularioValido = false;
    }

    if (!nomeMaterno) {
        document.getElementById('erro_nome_materno').textContent = 'Campo obrigatório.';
        formularioValido = false;
    }

    if (!cpf || !validarCPF(cpf)) {
        document.getElementById('erro_cpf').textContent = 'CPF inválido.';
        formularioValido = false;
    }

    if (!celular || !/^(\+55\s?)?\d{2}\s?\d{5}-\d{4}$/.test(celular)) {
        document.getElementById('erro_celular').textContent = 'Formato inválido. Use: XX XXXXX-XXXX';
        formularioValido = false;
    }

    if (!telefoneFixo || !/^(\+55\s?)?\d{2}\s?\d{4}-\d{4}$/.test(telefoneFixo)) {
        document.getElementById('erro_telefone_fixo').textContent = 'Formato inválido. Use: XX XXXXX-XXXX';
        formularioValido = false;
    }

    if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
        document.getElementById('erro_email').textContent = 'E-mail inválido.';
        formularioValido = false;
    }

    if (!endereco) {
        document.getElementById('erro_endereco').textContent = 'Campo obrigatório.';
        formularioValido = false;
    }

    if (!bairro) {
        document.getElementById('erro_bairro').textContent = 'Campo obrigatório.';
        formularioValido = false;
    }

    if (!numero) {
        document.getElementById('erro_numero').textContent = 'Campo obrigatório.';
        formularioValido = false;
    }

    if (login.length !== 6 || !/^[a-zA-Z]*$/.test(login)) {
        document.getElementById('erro_login').textContent = 'O login deve conter exatamente 6 caracteres alfabéticos.';
        formularioValido = false;
    }

    if (senha.length !== 8 || !/^[a-zA-Z0-9]*$/.test(senha)) {
        document.getElementById('erro_senha').textContent = 'A senha deve conter exatamente 8 caracteres alfanuméricos.';
        formularioValido = false;
    }

    if (senha !== confirmarSenha) {
        document.getElementById('erro_confirmar_senha').textContent = 'As senhas não coincidem.';
        formularioValido = false;
    }

    if (formularioValido) {
        localStorage.setItem('nome', nomeCompleto);
        localStorage.setItem('data', dataNascimento);
        localStorage.setItem('sexo', sexo);
        localStorage.setItem('mae', nomeMaterno);
        localStorage.setItem('cpf', cpf);
        localStorage.setItem('email', email);
        localStorage.setItem('cell', celular);
        localStorage.setItem('tel', telefoneFixo);
        localStorage.setItem('cep', cep);
        localStorage.setItem('rua', endereco);
        localStorage.setItem('num', numero);
        localStorage.setItem('bai', bairro);
        localStorage.setItem('login', login);
        localStorage.setItem('sen', senha);
        localStorage.setItem('csen', confirmarSenha);

        alert('Cadastro realizado com sucesso!');
    }
}

function limparCampos() {
    var inputs = document.getElementsByTagName('input');
    
    for (var i = 0; i < inputs.length; i++) {
        inputs[i].value = '';
    }

    var mensagensErro = document.getElementsByClassName('mensagem-erro');
    for (var i = 0; i < mensagensErro.length; i++) {
        mensagensErro[i].textContent = '';
    }
}

function validarCPF(cpf) {
    cpf = cpf.replace(/[^\d]+/g, '');
    if (cpf === '') return false;
    
    if (
        cpf.length !== 11 ||
        cpf === '00000000000' ||
        cpf === '11111111111' ||
        cpf === '22222222222' ||
        cpf === '33333333333' ||
        cpf === '44444444444' ||
        cpf === '55555555555' ||
        cpf === '66666666666' ||
        cpf === '77777777777' ||
        cpf === '88888888888' ||
        cpf === '99999999999'
    ) {
        return false;
    }
   
    let add = 0;
    for (let i = 0; i < 9; i++) {
        add += parseInt(cpf.charAt(i)) * (10 - i);
    }
    let rev = 11 - (add % 11);
    if (rev === 10 || rev === 11) {
        rev = 0;
    }
    if (rev !== parseInt(cpf.charAt(9))) {
        return false;
    }
    
    add = 0;
    for (let i = 0; i < 10; i++) {
        add += parseInt(cpf.charAt(i)) * (11 - i);
    }
    rev = 11 - (add % 11);
    if (rev === 10 || rev === 11) {
        rev = 0;
    }
    if (rev !== parseInt(cpf.charAt(10))) {
        return false;
    }
    return true;
}

function consultarCEP() {
    var cep = document.getElementById('cep').value;
    cep = cep.replace(/\D/g, '');  // Remove caracteres não numéricos

    if (cep.length !== 8) {
        document.getElementById('erro_cep').textContent = 'CEP inválido. O CEP deve conter 8 dígitos.';
        return;
    }

    var url = `https://viacep.com.br/ws/${cep}/json/`; // Corrigido com crase

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.erro) {
                document.getElementById('erro_cep').textContent = 'CEP não encontrado.';
            } else {
                document.getElementById('endereco').value = data.logradouro;
                document.getElementById('bairro').value = data.bairro;
            }
        })
        .catch(error => {
            console.error('Erro na consulta de CEP:', error);
            alert('Erro na consulta de CEP. Verifique sua conexão.');
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const increaseFontButton = document.getElementById('increase-font');
    const decreaseFontButton = document.getElementById('decrease-font');
    const toggleContrastButton = document.getElementById('toggle-contrast');
    const content = document.querySelector('.container');
    let currentFontSize = 16;

    increaseFontButton.addEventListener('click', function() {
        currentFontSize += 1;
        content.style.fontSize = `${currentFontSize}px`; // Corrigido com crase
    });

    decreaseFontButton.addEventListener('click', function() {
        if (currentFontSize > 8) {
            currentFontSize -= 1;
            content.style.fontSize = `${currentFontSize}px`; // Corrigido com crase
        }
    });

    toggleContrastButton.addEventListener('click', function() {
        document.body.classList.toggle('high-contrast');

        const isHighContrast = document.body.classList.contains('high-contrast');
        localStorage.setItem('highContrastEnabled', isHighContrast);
    });

    const isHighContrastSaved = localStorage.getItem('highContrastEnabled');
    if (isHighContrastSaved === 'true') {
        document.body.classList.add('high-contrast');
    }

    document.getElementById('cep').addEventListener('keypress', function(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            consultarCEP();
        }
    });

    document.getElementById('cep').addEventListener('blur', function() {
        consultarCEP();
    });
});
