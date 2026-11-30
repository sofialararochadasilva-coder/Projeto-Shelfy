document.addEventListener("DOMContentLoaded", function () {
    // Localiza a faixa de livros.
    const carrossel = document.getElementById(
        "carrossel-leituras"
    );
    if (!carrossel) return;
    // Localiza os botões com setas.
    const botoes = document.querySelectorAll(
        ".shelfy-carousel-arrow"
    );
    botoes.forEach(function (botao) {
        botao.addEventListener("click", function () {
            // -1 significa voltar; 1 significa avançar.
            const direcao = Number(botao.dataset.direcao);
            // Descobre a largura de um cartão.
            const cartao = carrossel.querySelector(
                ".shelfy-reading-card"
            );
            if (!cartao) return;
            const distancia = cartao.offsetWidth + 16;
            // Movimenta o carrossel.
            carrossel.scrollBy({
                left: distancia * direcao,
                behavior: "smooth"
            });
        });
    });
});