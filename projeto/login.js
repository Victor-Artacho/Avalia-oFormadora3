function limparCampos() {
    document.getElementById('usuario').value = '';
    document.getElementById('senha').value = '';
}

function entrar(event) {
    event.preventDefault(); // Previne a ação padrão de submissão do formulário

    var usuario = document.getElementById('usuario').value;
    var senha = document.getElementById('senha').value;

    // Recupera os dados de login e senha armazenados no localStorage
    let login = localStorage.getItem('login');
    let pass = localStorage.getItem('sen');

    // Verifica se o usuário e a senha estão corretos
    if (usuario === login && senha === pass) {
        alert("Usuário logado com sucesso!");

        // Redireciona para a página home.php após o login bem-sucedido
        window.location.href = "home.php"; // Isso deve redirecionar imediatamente
    } else {
        alert("Usuário ou senha incorretos.");
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const increaseFontButton = document.getElementById('increase-font');
    const decreaseFontButton = document.getElementById('decrease-font');
    const toggleContrastButton = document.getElementById('toggle-contrast');
    const content = document.querySelector('.container');
    let currentFontSize = 16;

    increaseFontButton.addEventListener('click', function() {
        currentFontSize += 2;
        content.style.fontSize = currentFontSize + 'px';
    });

    decreaseFontButton.addEventListener('click', function() {
        if (currentFontSize > 10) {
            currentFontSize -= 2;
            content.style.fontSize = currentFontSize + 'px';
        }
    });

    toggleContrastButton.addEventListener('click', function() {
        document.body.classList.toggle('high-contrast');
    });
});
