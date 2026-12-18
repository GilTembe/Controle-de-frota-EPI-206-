// Editar: copia os data-... do botão para os campos do formulário
document.querySelectorAll('[data-editar]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const form = document.querySelector(botao.dataset.form);
        form.reset();
        form.elements['id'].value = '';

        for (const nome in botao.dataset) {
            if (form.elements[nome]) {
                form.elements[nome].value = botao.dataset[nome];
            }
        }
    });
});

// Novo: limpa o formulário
document.querySelectorAll('[data-novo]').forEach((botao) => {
    botao.addEventListener('click', () => {
        const form = document.querySelector(botao.dataset.form);
        form.reset();
        form.elements['id'].value = '';
    });
});
