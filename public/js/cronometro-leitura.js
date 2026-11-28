document.addEventListener('DOMContentLoaded', function () {

    const area = document.getElementById('area-leitura');
    const relogio = document.getElementById('tempo-leitura');
    const status = document.getElementById('status-cronometro');

    if (!area || !relogio || !status) {
        return;
    }

    // Informações recebidas do PHP.
    const url = area.dataset.urlTempo;
    const csrf = area.dataset.csrf;
    const podeSalvar = area.dataset.podeSalvar === '1';

    const tempoAnterior = Number(area.dataset.tempoTotal) || 0;

    let segundosNovos = 0;
    let segundosPendentes = 0;
    let fracaoSegundo = 0;
    let enviando = false;

    let ultimoInstante = performance.now();

    function estaAtivo() {
        return !document.hidden && document.hasFocus();
    }

    let estavaAtivo = estaAtivo();

    // Formata os segundos em horas:minutos:segundos.
    function atualizarRelogio() {
        const total = tempoAnterior + segundosNovos;

        const horas = Math.floor(total / 3600);
        const minutos = Math.floor((total % 3600) / 60);
        const segundos = total % 60;

        relogio.textContent =
            String(horas).padStart(2, '0') + ':' +
            String(minutos).padStart(2, '0') + ':' +
            String(segundos).padStart(2, '0');
    }

    // Cria os dados que serão enviados ao PHP.
    function prepararDados(segundos) {
        const dados = new FormData();

        dados.append('csrf', csrf);
        dados.append('segundos', String(segundos));

        return dados;
    }

    // Envia pequenos intervalos ao servidor.
    async function salvarTempo() {
        if (!podeSalvar || enviando || segundosPendentes < 1) {
            return;
        }

        const quantidade = Math.min(10, segundosPendentes);

        segundosPendentes -= quantidade;
        enviando = true;

        try {
            const resposta = await fetch(url, {
                method: 'POST',
                body: prepararDados(quantidade),
                credentials: 'same-origin',
                keepalive: true
            });

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.ok) {
                throw new Error('Falha ao salvar tempo');
            }

            status.textContent = 'Tempo registrado!';

        } catch (erro) {
            // Devolve os segundos à fila para tentar novamente.
            segundosPendentes += quantidade;

            status.textContent = 'Não foi possível salvar o tempo.';
            console.error(erro);

        } finally {
            enviando = false;
        }
    }

    // Atualiza a contagem.
    function contarTempo() {
        const agora = performance.now();

        const intervalo = (agora - ultimoInstante) / 1000;
        ultimoInstante = agora;

        if (estavaAtivo && podeSalvar && intervalo >= 0 && intervalo < 3) {
            fracaoSegundo += intervalo;

            while (fracaoSegundo >= 1) {
                segundosNovos++;
                segundosPendentes++;
                fracaoSegundo--;
            }
        }

        estavaAtivo = estaAtivo();

        atualizarRelogio();

        if (!podeSalvar) {
            status.textContent = 'Adicione o livro à estante para registrar o tempo.';
        } else if (!estaAtivo()) {
            status.textContent = 'Cronômetro pausado';
        } else if (!enviando && segundosPendentes === 0) {
            status.textContent = 'Leitura em andamento';
        }

        // Envia o tempo em intervalos de aproximadamente 5 segundos.
        if (segundosPendentes >= 5) {
            salvarTempo();
        }
    }

    // Conta o tempo a cada segundo.
    setInterval(contarTempo, 1000);

    // Pausa e tenta salvar ao trocar de aba.
    document.addEventListener('visibilitychange', function () {
        contarTempo();

        if (document.hidden) {
            salvarTempo();
        }
    });

    window.addEventListener('blur', function () {
        contarTempo();
        salvarTempo();
    });

    window.addEventListener('focus', contarTempo);

    // Tenta enviar os últimos segundos quando a página é fechada.
    window.addEventListener('pagehide', function () {
        contarTempo();

        if (!podeSalvar || !navigator.sendBeacon) {
            return;
        }

        while (segundosPendentes > 0) {
            const quantidade = Math.min(10, segundosPendentes);

            const enviado = navigator.sendBeacon(
                url,
                prepararDados(quantidade)
            );

            if (!enviado) {
                break;
            }

            segundosPendentes -= quantidade;
        }
    });

    atualizarRelogio();
    contarTempo();
});