(function () {
    "use strict";

    const area = document.getElementById("area-leitura");
    const relogio = document.getElementById("tempo-leitura");
    const status = document.getElementById("status-cronometro");
    const botaoPausar = document.getElementById("pausar-leitura");
    const botaoRetomar = document.getElementById("retomar-leitura");

    if (!area || !relogio) return;

    const url = area.dataset.urlTempo;
    const csrf = area.dataset.csrf;
    const usuarioId = area.dataset.usuarioId || "usuario";
    const podeSalvar = ["1", "true"].includes(
        area.dataset.podeSalvar
    );

    if (!url || !csrf || !podeSalvar) return;

    const tempoAnterior = Math.max(
        0,
        Number(area.dataset.tempoTotal) || 0
    );

    // Três minutos de inatividade.
    const LIMITE_INATIVIDADE = 180000;

    let segundosNovos = 0;
    let segundosPendentes = 0;
    let fracaoSegundo = 0;
    let ultimoInstante = performance.now();
    let ultimaInteracao = Date.now();
    let pausaManual = false;
    let precisaConfirmar = false;
    let falhaConexao = false;
    let enviando = false;

    // Fila de intervalos ainda não confirmados.
    const chaveArmazenamento =
        "shelfy:tempo:" + usuarioId + ":" + url;

    let fila = [];

    try {
        const restaurada = JSON.parse(
            sessionStorage.getItem(chaveArmazenamento) || "[]"
        );

        if (Array.isArray(restaurada)) {
            fila = restaurada.filter(item =>
                item &&
                typeof item.chave === "string" &&
                /^[a-f0-9]{32}$/.test(item.chave) &&
                Number.isInteger(item.segundos) &&
                item.segundos >= 1 &&
                item.segundos <= 10
            );
        }
    } catch (erro) {
        fila = [];
    }

    function guardarFila() {
        try {
            sessionStorage.setItem(
                chaveArmazenamento,
                JSON.stringify(fila)
            );
        } catch (erro) {
            // O cronômetro continuará tentando salvar.
        }
    }

    function gerarChave() {
        const bytes = new Uint8Array(16);

        crypto.getRandomValues(bytes);

        return Array.from(bytes)
            .map(byte => byte.toString(16).padStart(2, "0"))
            .join("");
    }

    function formatarTempo(total) {
        const horas = Math.floor(total / 3600);
        const minutos = Math.floor((total % 3600) / 60);
        const segundos = total % 60;

        return [horas, minutos, segundos]
            .map(valor => String(valor).padStart(2, "0"))
            .join(":");
    }

    function atualizarTela() {
        relogio.textContent = formatarTempo(
            tempoAnterior + segundosNovos
        );

        if (botaoPausar) {
            botaoPausar.textContent = pausaManual
                ? "Continuar leitura"
                : "Pausar leitura";
        }

        if (botaoRetomar) {
            botaoRetomar.hidden = !precisaConfirmar;
        }

        if (!status) return;

        if (falhaConexao) {
            status.textContent =
                "Sincronização interrompida. Tentando reconectar.";
        } else if (pausaManual) {
            status.textContent = "Leitura pausada manualmente.";
        } else if (precisaConfirmar) {
            status.textContent =
                "Pausado por inatividade. Confirme que está lendo.";
        } else if (
            document.hidden ||
            !document.hasFocus()
        ) {
            status.textContent = "Pausado: aba sem foco.";
        } else {
            status.textContent = "Cronômetro ativo.";
        }
    }

    // Cria um lote de segundos com chave exclusiva.
    function criarLote(segundos) {
        fila.push({ chave: gerarChave(), segundos: segundos });

        guardarFila();
    }

    // Transforma os segundos acumulados em lotes.
    function prepararPendentes(forcar = false) {
        while ( segundosPendentes >= 5 || (forcar && segundosPendentes > 0)) {
            const quantidade = Math.min(10, segundosPendentes);
            segundosPendentes -= quantidade;
            criarLote(quantidade);
        }
    }

    function prepararDados(lote) {
        const dados = new FormData();

        dados.append("csrf", csrf);
        dados.append("segundos", String(lote.segundos));
        dados.append("chave_envio", lote.chave);

        return dados;
    }

    // Envia um lote e aguarda a confirmação do PHP.
    async function enviarProximo() {
        if (enviando || fila.length === 0) return;

        enviando = true;

        const lote = fila[0];

        try {
            const resposta = await fetch(url, {
                method: "POST",
                credentials: "same-origin",
                keepalive: true,
                body: prepararDados(lote)
            });

            const resultado = await resposta.json();

            if (!resposta.ok || resultado.ok !== true) {
                throw new Error("Falha ao registrar o tempo.");
            }

            // Remove somente o lote confirmado.
            if (fila[0]?.chave === lote.chave) {
                fila.shift();
                guardarFila();
            }

            // Após uma falha de rede, pede nova confirmação.
            if (falhaConexao) {
                falhaConexao = false;
                precisaConfirmar = true;
            }

        } catch (erro) {
            falhaConexao = true;
            fracaoSegundo = 0;
        } finally {
            enviando = false;
            atualizarTela();
        }
    }

    function marcarAtividade() {
        if (
            !precisaConfirmar &&
            !pausaManual &&
            document.visibilityState === "visible" &&
            document.hasFocus()
        ) {
            ultimaInteracao = Date.now();
        }
    }

    // Registra ações que indicam interação com a página.
    ["pointerdown", "keydown", "wheel", "touchstart", "scroll"]
        .forEach(evento => {
            document.addEventListener(
                evento,
                marcarAtividade,
                { passive: true }
            );
        });

    // Botão de pausa manual.
    if (botaoPausar) {
        botaoPausar.addEventListener("click", function () {
            pausaManual = !pausaManual;

            ultimoInstante = performance.now();
            fracaoSegundo = 0;

            if (pausaManual) {
                prepararPendentes(true);
                enviarProximo();
            } else {
                ultimaInteracao = Date.now();
            }

            atualizarTela();
        });
    }

    // Confirmação após inatividade.
    if (botaoRetomar) {
        botaoRetomar.addEventListener("click", function () {
            precisaConfirmar = false;
            pausaManual = false;

            ultimaInteracao = Date.now();
            ultimoInstante = performance.now();
            fracaoSegundo = 0;

            atualizarTela();
        });
    }

    // Contagem principal.
    setInterval(function () {
        const agora = performance.now();
        const intervalo = agora - ultimoInstante;

        ultimoInstante = agora;

        if (
            Date.now() - ultimaInteracao >= LIMITE_INATIVIDADE
        ) {
            precisaConfirmar = true;
        }

        const podeContar =
            !document.hidden &&
            document.hasFocus() &&
            !pausaManual &&
            !precisaConfirmar &&
            !falhaConexao;

        if (!podeContar) {
            fracaoSegundo = 0;
            atualizarTela();
            return;
        }

        // Não contabiliza saltos provocados por suspensão.
        if (intervalo < 0 || intervalo > 2000) {
            fracaoSegundo = 0;
            atualizarTela();
            return;
        }

        fracaoSegundo += intervalo;

        while (fracaoSegundo >= 1000) {
            fracaoSegundo -= 1000;

            segundosNovos++;
            segundosPendentes++;
        }

        prepararPendentes();
        enviarProximo();
        atualizarTela();

    }, 1000);

    // Tenta novamente intervalos pendentes.
    setInterval(enviarProximo, 5000);

    document.addEventListener("visibilitychange", function () {
        ultimoInstante = performance.now();
        fracaoSegundo = 0;

        if (document.hidden) {
            prepararPendentes(true);
            enviarProximo();
        }

        atualizarTela();
    });

    window.addEventListener("blur", function () {
        ultimoInstante = performance.now();
        fracaoSegundo = 0;
        prepararPendentes(true);
        enviarProximo();
        atualizarTela();
    });

    window.addEventListener("focus", function () {
        ultimoInstante = performance.now();
        atualizarTela();
    });

    // Ao sair, tenta enviar os intervalos restantes.
    window.addEventListener("pagehide", function () {
        prepararPendentes(true);
        guardarFila();
        if (navigator.sendBeacon) {
            for (const lote of fila) {
                navigator.sendBeacon(
                    url,
                    prepararDados(lote)
                );
            }
        }
    });
    atualizarTela();
    enviarProximo();
})();