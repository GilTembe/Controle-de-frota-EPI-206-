// Se o browser mostrar esta página a partir do histórico (botões voltar/avançar),
// pede-a outra vez ao servidor. Sem sessão, o servidor manda para o login.
(function () {
    function recarregar() {
        window.location.reload();
    }

    window.addEventListener('pageshow', function (evento) {
        if (evento.persisted) {
            recarregar();
        }
    });

    var navegacao = performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
    if (navegacao && navegacao.type === 'back_forward') {
        recarregar();
    }
})();
