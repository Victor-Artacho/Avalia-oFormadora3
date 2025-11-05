function validarFormulario() {
    var nome = document.getElementById('nome').value;
    var nomeMaterno = document.getElementById('nomeMaterno').value;
    var cpf = document.getElementById('cpf').value;
    var celular = document.getElementById('celular').value;
    var telefoneFixo = document.getElementById('telefoneFixo').value;
    var enderecoCompleto = document.getElementById('enderecoCompleto').value;
    var login = document.getElementById('login').value;
    var senha = document.getElementById('senha').value;
    var confirmacaoSenha = document.getElementById('confirmacaoSenha').value;

    var regexNome = /^[A-Z][a-zA-Z ]{9,}$/;
    var regexCpf = /^\d{3}\.\d{3}\.\d{3}-\d{2}$/;
    var regexCelular = /^\+55\(\d{2}\)\d{5}-\d{4}$/;
    var regexTelefoneFixo = /^\+55\(\d{2}\) [2-5]\d{4}-\d{4}$/;
    var regexEndereco = /^(Rua|Avenida|Travessa|Av\.)\s[a-zA-Z0-9\s]{10,}$/;
    var regexLogin = /^[A-Z]{5}$/;
    var regexSenha = /^[a-zA-Z0-9]{7}$/;

    if (!regexNome.test(nome)) {
        alert('Nome inválido! Deve ter pelo menos dez caracteres alfabéticos, incluindo espaços, com a primeira letra maiúscula.');
        return false;
    }

    if (!regexNome.test(nomeMaterno)) {
        alert('Nome Materno inválido! Deve ter pelo menos dez caracteres alfabéticos, incluindo espaços, com a primeira letra maiúscula.');
        return false;
    }

    var cpfInput = document.getElementById('cpf');

    cpfInput.addEventListener('input', function () {
        var value = cpfInput.value;
        value = value.replace(/\D/g, ''); // Remove qualquer caracter que não seja dígito
        value = value.replace(/^(\d{3})(\d)/, '$1.$2'); // Coloca ponto após os três primeiros dígitos
        value = value.replace(/^(\d{3})\.(\d{3})(\d)/, '$1.$2.$3'); // Coloca ponto após os seis primeiros dígitos
        value = value.replace(/(\d{3})\.(\d{3})\.(\d{3})(\d{1,2})/, '$1.$2.$3-$4'); // Coloca hífen antes do último dígito
        cpfInput.value = value;
    });

    if (!regexCelular.test(celular)) {
        alert('Celular inválido! Formato esperado: +55(XX)XXXXX-XXXX.');
        return false;
    }

    if (!regexTelefoneFixo.test(telefoneFixo)) {
        alert('Telefone Fixo inválido! Formato esperado: +55(XX) 2XXXX-XXXX, 3XXXX-XXXX, 4XXXX-XXXX ou 5XXXX-XXXX.');
        return false;
    }

    if (!regexEndereco.test(enderecoCompleto)) {
        alert('Endereço Completo inválido! Deve iniciar com "Rua", "Avenida", "Travessa" ou "Av." seguido de pelo menos dez caracteres alfanuméricos, incluindo espaços.');
        return false;
    }

    if (!regexLogin.test(login)) {
        alert('Login inválido! Deve ter exatamente cinco caracteres alfabéticos em maiúsculas.');
        return false;
    }

    if (!regexSenha.test(senha)) {
        alert('Senha inválida! Deve ter exatamente sete caracteres alfanuméricos.');
        return false;
    }

    if (senha !== confirmacaoSenha) {
        alert('A senha e a confirmação de senha não coincidem.');
        return false;
    }

    // Se todas as validações passarem, o formulário pode ser enviado
    return true;
}



