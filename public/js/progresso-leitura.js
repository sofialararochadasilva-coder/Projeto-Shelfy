document.addEventListener('DOMContentLoaded', function () {
    const area = document.getElementById('area-leitura');
    const porcentagem = document.getElementById('porcentagem-leitura');
    const barra = document.getElementById('barra-leitura');
    const status = document.getElementById('status-posicao');
    if (!area || !porcentagem || !barra) {
        return;
    }
    // Informações recebidas do PHP.
    const url = area.dataset.urlSalvar;
    const csrf = area.dataset.csrf;
    const podeSalvar = area.dataset.podeSalvar === '1';
    let ultimaPosicaoSalva = Number(area.dataset.posicaoSalva) || 0;
    let temporizador = null;
    // Calcula a posição em uma escala de 0 a 10000.
    function calcularPosicao() {
        const distancia = area.scrollHeight - area.clientHeight;
        if (distancia <= 0) {
            return 0;
        }
        const proporcao = area.scrollTop / distancia;
        return Math.round(
            Math.max(0, Math.min(1, proporcao)) * 10000
        );
    }
    // Atualiza a barra visual.
    function atualizarBarra() {
        const distancia = area.scrollHeight - area.clientHeight;
        if (distancia <= 0) {
            porcentagem.textContent = 'Texto curto';
            barra.style.width = '0%';
            return;
        }
        const progresso = Math.min(
            99,
            Math.round(calcularPosicao() / 100)
        );
        porcentagem.textContent = progresso + '%';
        barra.style.width = progresso + '%';
    }
    // Envia a posição ao PHP.
    async function salvarPosicao() {
        if (!podeSalvar) {
            return;
        }
        const posicao = calcularPosicao();
        if (posicao === ultimaPosicaoSalva) {
            return;
        }
        const dados = new FormData();
        dados.append('csrf', csrf);
        dados.append('posicao', String(posicao));
        try {
            if (status) {
                status.textContent = 'Salvando posição...';
            }
            const resposta = await fetch(url, {
                method: 'POST',
                body: dados,
                credentials: 'same-origin'
            });
            if (!resposta.ok) {
                throw new Error('Falha ao salvar');
            }
            const resultado = await resposta.json();
            if (!resultado.ok) {
                throw new Error('Falha ao salvar');
            }
            ultimaPosicaoSalva = posicao;
            if (status) {
                status.textContent = 'Posição salva!';
            }
        } catch (erro) {
            if (status) {
                status.textContent = 'Não foi possível salvar a posição.';
            }
            console.error(erro);
        }
    }
    // Quando o leitor rolar o texto.
    area.addEventListener('scroll', function () {
        atualizarBarra();
        // Evita enviar uma requisição a cada movimento.
        clearTimeout(temporizador);
        temporizador = setTimeout(salvarPosicao, 800);
    });
    // Recupera a posição quando o livro abrir.
    window.addEventListener('load', function () {
        const distancia = area.scrollHeight - area.clientHeight;
        if (distancia > 0) {
            area.scrollTop = Math.round(
                distancia * (ultimaPosicaoSalva / 10000)
            );
        }
        atualizarBarra();
    });
    atualizarBarra();
});
