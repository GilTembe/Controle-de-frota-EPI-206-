// Botões simples (só desenho): mostrar/esconder palavra-passe e imprimir.
// As abas e o menu móvel são feitos só com CSS; os modais usam o Bootstrap.
document.querySelectorAll('[data-ver], #toggle-password').forEach((botao) => {
    botao.addEventListener('click', () => {
        const campo = document.getElementById(botao.dataset.ver || 'login-password');
        if (!campo) return;
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';
        const icone = botao.querySelector('.material-symbols-outlined');
        if (icone) icone.textContent = mostrar ? 'visibility_off' : 'visibility';
        botao.setAttribute('aria-label', mostrar ? 'Esconder palavra-passe' : 'Mostrar palavra-passe');
    });
});

document.querySelectorAll('[data-imprimir]').forEach((botao) => {
    botao.addEventListener('click', () => window.print());
});
