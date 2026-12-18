// Animações suaves da página inicial
const semMovimento = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const elementos = [...document.querySelectorAll('[data-revelar]')];

if (!semMovimento && 'IntersectionObserver' in window) {
    // Atraso em cadeia: cada elemento entra um pouco depois do anterior
    elementos.forEach((el) => {
        const irmaos = [...el.parentElement.children].filter((c) => c.hasAttribute('data-revelar'));
        el.style.setProperty('--ordem', irmaos.indexOf(el));
    });

    const mostrar = new IntersectionObserver((entradas) => {
        entradas.forEach((entrada) => {
            if (!entrada.isIntersecting) return;
            entrada.target.classList.add('visivel');
            mostrar.unobserve(entrada.target);
        });
    }, { threshold: 0.15 });
    elementos.forEach((el) => mostrar.observe(el));

    // Pinos GPS: a numeração da estrada define a ordem de entrada
    const mapa = document.getElementById('estrada');
    mapa.querySelectorAll('.pino').forEach((pino, i) => pino.style.setProperty('--ordem', i));
    mapa.classList.add('animar');
    const pinos = new IntersectionObserver((entradas) => {
        if (!entradas[0].isIntersecting) return;
        mapa.classList.add('com-animacao');
        pinos.disconnect();
    }, { threshold: 0.4 });
    pinos.observe(mapa);
} else {
    elementos.forEach((el) => el.classList.add('visivel'));
}
