<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Desafio 4 — Exercícios PHP</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --border: #1e1e2e;
            --accent: #e8ff47;
            --text: #e8e8f0;
            --muted: #6b6b80;
            --bloco1: #e8ff47;
            --bloco2: #47ffe8;
            --bloco3: #ff6b47;
            --bloco4: #ff47c8;
            --bloco5: #47a8ff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            min-height: 100vh;
        }
        header {
            padding: 60px 60px 40px;
            border-bottom: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }
        header::after {
            content: 'PHP';
            position: absolute;
            right: -20px;
            top: -30px;
            font-family: 'Space Mono', monospace;
            font-size: 180px;
            font-weight: 700;
            color: #1e1e2e;
            letter-spacing: -10px;
            pointer-events: none;
            user-select: none;
        }
        .header-tag {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            color: var(--accent);
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .header-tag::before { content: ''; width: 24px; height: 1px; background: var(--accent); }
        h1 {
            font-size: clamp(36px, 5vw, 64px);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -2px;
            position: relative;
            z-index: 1;
        }
        h1 span { color: var(--accent); }
        .header-sub {
            font-family: 'Space Mono', monospace;
            font-size: 13px;
            color: var(--muted);
            margin-top: 12px;
        }
        main { padding: 60px; max-width: 1200px; }
        .bloco { margin-bottom: 56px; animation: fadeUp 0.5s ease both; }
        .bloco:nth-child(1) { animation-delay: 0.05s; }
        .bloco:nth-child(2) { animation-delay: 0.1s; }
        .bloco:nth-child(3) { animation-delay: 0.15s; }
        .bloco:nth-child(4) { animation-delay: 0.2s; }
        .bloco:nth-child(5) { animation-delay: 0.25s; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .bloco-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }
        .bloco-number {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            padding: 4px 10px;
            border-radius: 2px;
            color: #0a0a0f;
        }
        .bloco-1 .bloco-number { background: var(--bloco1); }
        .bloco-2 .bloco-number { background: var(--bloco2); }
        .bloco-3 .bloco-number { background: var(--bloco3); }
        .bloco-4 .bloco-number { background: var(--bloco4); }
        .bloco-5 .bloco-number { background: var(--bloco5); }
        .bloco-title { font-size: 18px; font-weight: 600; color: var(--muted); letter-spacing: 1px; }
        .bloco-line { flex: 1; height: 1px; background: var(--border); }
        .exercises {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 12px;
        }
        .ex-btn {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
            padding: 20px 22px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--text);
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
            font-family: 'Syne', sans-serif;
        }
        .ex-btn::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 0.2s;
        }
        .bloco-1 .ex-btn::before { background: linear-gradient(135deg, rgba(232,255,71,0.08), transparent); }
        .bloco-2 .ex-btn::before { background: linear-gradient(135deg, rgba(71,255,232,0.08), transparent); }
        .bloco-3 .ex-btn::before { background: linear-gradient(135deg, rgba(255,107,71,0.08), transparent); }
        .bloco-4 .ex-btn::before { background: linear-gradient(135deg, rgba(255,71,200,0.08), transparent); }
        .bloco-5 .ex-btn::before { background: linear-gradient(135deg, rgba(71,168,255,0.08), transparent); }
        .ex-btn:hover::before { opacity: 1; }
        .bloco-1 .ex-btn:hover { border-color: var(--bloco1); }
        .bloco-2 .ex-btn:hover { border-color: var(--bloco2); }
        .bloco-3 .ex-btn:hover { border-color: var(--bloco3); }
        .bloco-4 .ex-btn:hover { border-color: var(--bloco4); }
        .bloco-5 .ex-btn:hover { border-color: var(--bloco5); }
        .ex-btn:hover { transform: translateY(-2px); }
        .ex-btn:active { transform: translateY(0); }
        .ex-num {
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .bloco-1 .ex-num { color: var(--bloco1); }
        .bloco-2 .ex-num { color: var(--bloco2); }
        .bloco-3 .ex-num { color: var(--bloco3); }
        .bloco-4 .ex-num { color: var(--bloco4); }
        .bloco-5 .ex-num { color: var(--bloco5); }
        .ex-name { font-size: 15px; font-weight: 600; line-height: 1.3; }
        .ex-arrow {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 18px;
            opacity: 0;
            transition: all 0.2s;
            color: var(--muted);
        }
        .ex-btn:hover .ex-arrow { opacity: 1; right: 14px; }
        footer {
            padding: 30px 60px;
            border-top: 1px solid var(--border);
            font-family: 'Space Mono', monospace;
            font-size: 11px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        footer span { color: var(--accent); }
        @media (max-width: 768px) {
            header, main, footer { padding-left: 24px; padding-right: 24px; }
            header { padding-top: 40px; }
            header::after { font-size: 100px; }
        }
    </style>
</head>
<body>

    <header>
        <div class="header-tag">Desafio 4</div>
        <h1>Exercícios<br><span>PHP</span></h1>
        <p class="header-sub">Selecione um exercício para executar</p>
    </header>

    <main>

        <section class="bloco bloco-1">
            <div class="bloco-header">
                <span class="bloco-number">BLOCO 01</span>
                <span class="bloco-title">Conversão de Moeda</span>
                <div class="bloco-line"></div>
            </div>
            <div class="exercises">
                <a class="ex-btn" href="Bloco1/exercicio1.php">
                    <span class="ex-num">EX. 01</span>
                    <span class="ex-name">Converter R$ em $</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco1/exercicio2.php">
                    <span class="ex-num">EX. 02</span>
                    <span class="ex-name">Calcular Área e Perímetro</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco1/exercicio3.php">
                    <span class="ex-num">EX. 03</span>
                    <span class="ex-name">Calcular Consumo Médio</span>
                    <span class="ex-arrow">→</span>
                </a>
            </div>
        </section>

        <section class="bloco bloco-2">
            <div class="bloco-header">
                <span class="bloco-number">BLOCO 02</span>
                <span class="bloco-title">Condicionais</span>
                <div class="bloco-line"></div>
            </div>
            <div class="exercises">
                <a class="ex-btn" href="Bloco2/exercicio4.php">
                    <span class="ex-num">EX. 04</span>
                    <span class="ex-name">Calcular Média</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco2/exercicio5.php">
                    <span class="ex-num">EX. 05</span>
                    <span class="ex-name">Verificar Obrigação de Voto</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco2/exercicio6.php">
                    <span class="ex-num">EX. 06</span>
                    <span class="ex-name">Par ou Ímpar</span>
                    <span class="ex-arrow">→</span>
                </a>
            </div>
        </section>

        <section class="bloco bloco-3">
            <div class="bloco-header">
                <span class="bloco-number">BLOCO 03</span>
                <span class="bloco-title">Switch / Seleção</span>
                <div class="bloco-line"></div>
            </div>
            <div class="exercises">
                <a class="ex-btn" href="Bloco3/exercicio7.php">
                    <span class="ex-num">EX. 07</span>
                    <span class="ex-name">Dia da Semana</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco3/exercicio8.php">
                    <span class="ex-num">EX. 08</span>
                    <span class="ex-name">Calculadora Simples</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco3/exercicio9.php">
                    <span class="ex-num">EX. 09</span>
                    <span class="ex-name">Mês por Extenso</span>
                    <span class="ex-arrow">→</span>
                </a>
            </div>
        </section>

        <section class="bloco bloco-4">
            <div class="bloco-header">
                <span class="bloco-number">BLOCO 04</span>
                <span class="bloco-title">Laços de Repetição</span>
                <div class="bloco-line"></div>
            </div>
            <div class="exercises">
                <a class="ex-btn" href="Bloco4/exercicio10.php">
                    <span class="ex-num">EX. 10</span>
                    <span class="ex-name">Fatorial de um Número</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco4/exercicio11.php">
                    <span class="ex-num">EX. 11</span>
                    <span class="ex-name">Somatório de 1 a N</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco4/exercicio12.php">
                    <span class="ex-num">EX. 12</span>
                    <span class="ex-name">Sequência de Pares no Intervalo</span>
                    <span class="ex-arrow">→</span>
                </a>
            </div>
        </section>

        <section class="bloco bloco-5">
            <div class="bloco-header">
                <span class="bloco-number">BLOCO 05</span>
                <span class="bloco-title">Arrays</span>
                <div class="bloco-line"></div>
            </div>
            <div class="exercises">
                <a class="ex-btn" href="Bloco5/exercicio13.php">
                    <span class="ex-num">EX. 13</span>
                    <span class="ex-name">Calcular Média de 5 Notas</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco5/exercicio14.php">
                    <span class="ex-num">EX. 14</span>
                    <span class="ex-name">Lista de Compras</span>
                    <span class="ex-arrow">→</span>
                </a>
                <a class="ex-btn" href="Bloco5/exercicio15.php">
                    <span class="ex-num">EX. 15</span>
                    <span class="ex-name">Maior Número do Array</span>
                    <span class="ex-arrow">→</span>
                </a>
            </div>
        </section>

    </main>

    <footer>
        <span>DESAFIO 4</span>
        <div>Total: <span>15 exercícios</span> · 5 blocos</div>
    </footer>

</body>
</html>
