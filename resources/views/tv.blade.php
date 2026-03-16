<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pantalla Turnos · Farmacia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --verde:    #00C875;
            --verde-dk: #009955;
            --bg:       #0D1F16;
            --bg2:      #112019;
            --borde:    #1E3328;
            --texto:    #E8F5EE;
            --muted:    #5A8C6A;
            --ambar:    #F59E0B;
        }

        html, body {
            height: 100%;
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--texto);
            overflow: hidden;
        }

        .pantalla {
            height: 100vh;
            display: grid;
            grid-template-rows: 72px 1fr 72px;
        }

        /* ── Topbar ── */
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            border-bottom: 1px solid var(--borde);
            background: var(--bg2);
        }
        .topbar-marca {
            font-family: 'DM Serif Display', serif;
            font-size: 40px;
            color: var(--texto);
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .topbar-cruz { color: var(--verde); text-shadow: 0 0 14px rgba(0,200,117,0.5); }
        .topbar-reloj { text-align: right; }
        #reloj-hora { font-size: 30px; font-weight: 500; font-variant-numeric: tabular-nums; }
        #reloj-fecha { font-size: 20px; color: var(--muted); margin-top: 1px; }

        /* ── Cuerpo ── */
        .cuerpo {
            display: grid;
            grid-template-columns: 1fr 340px;
            overflow: hidden;
        }

        /* ── Zona izquierda: turno en curso ── */
        .principal {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            border-right: 1px solid var(--borde);
            gap: 18px;
        }
        .principal-label {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--muted);
        }
        .turno-caja {
            background: linear-gradient(145deg, #0A3320, #0F4A2A);
            border: 1px solid rgba(0,200,117,0.15);
            border-radius: 24px;
            padding: 48px 80px;
            text-align: center;
            box-shadow: 0 0 80px rgba(0,200,117,0.10);
        }
        .turno-caja.flash { animation: pulso 0.9s ease; }
        @keyframes pulso {
            0%   { transform: scale(1);    box-shadow: 0 0 80px rgba(0,200,117,0.10); }
            40%  { transform: scale(1.04); box-shadow: 0 0 160px rgba(0,200,117,0.40); }
            100% { transform: scale(1);    box-shadow: 0 0 80px rgba(0,200,117,0.10); }
        }
        #turno-actual {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(72px, 9vw, 120px);
            color: var(--verde);
            line-height: 1;
            letter-spacing: -3px;
            text-shadow: 0 0 50px rgba(0,200,117,0.35);
        }
        #turno-tipo-label {
            margin-top: 10px;
            font-size: 17px;
            color: rgba(232,245,238,0.55);
        }

        /* ── Sidebar: 4 tipos ── */
        .sidebar {
            display: grid;
            grid-template-rows: repeat(4, 1fr);
            overflow: hidden;
        }

        .tipo-fila {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px 20px;
            border-bottom: 1px solid var(--borde);
            border-left: 3px solid transparent;
            gap: 4px;
            transition: background 0.4s, border-color 0.4s;
            overflow: hidden;
        }
        .tipo-fila:last-child { border-bottom: none; }
        .tipo-fila.activo {
            background: rgba(0,200,117,0.05);
            border-left-color: var(--verde);
        }

        .tipo-cabecera {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .tipo-nombre {
            font-size: 26px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
        }

        /* Badge de cantidad en espera */
        .tipo-badge {
            font-size: 16px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 50px;
            background: rgba(245,158,11,0.15);
            color: var(--ambar);
            border: 1px solid rgba(245,158,11,0.2);
            display: none; /* oculto si no hay pendientes */
        }
        .tipo-badge.visible { display: inline-block; }

        /* Turno llamado */
        .tipo-llamado {
            font-family: 'DM Serif Display', serif;
            font-size: 26px;
            color: var(--texto);
            line-height: 1.1;
            transition: color 0.3s;
        }
        .tipo-fila.activo .tipo-llamado {
            color: var(--verde);
            text-shadow: 0 0 20px rgba(0,200,117,0.25);
        }
        .tipo-llamado.vacio { color: var(--borde); font-size: 20px; }

        /* Cola de turnos en espera */
        .tipo-cola {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 2px;
        }
        .tipo-cola span {
            font-size: 26px;
            font-weight: 600;
            padding: 2px 7px;
            border-radius: 4px;
            background: rgba(245,158,11,0.12);
            color: var(--ambar);
            border: 1px solid rgba(245,158,11,0.18);
            font-family: 'DM Sans', monospace;
        }
        /* Máximo mostramos 5, el resto es "+N más" */
        .tipo-cola .mas {
            background: var(--borde);
            color: var(--muted);
            border-color: transparent;
        }

        /* ── Footer historial ── */
        .footer {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 0 40px;
            border-top: 1px solid var(--borde);
            background: var(--bg2);
            overflow: hidden;
        }
        .footer-label {
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            white-space: nowrap;
            flex-shrink: 0;
        }
        #historial { display: flex; gap: 8px; list-style: none; overflow: hidden; }
        #historial li {
            background: var(--borde);
            padding: 5px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            white-space: nowrap;
        }
        #historial li.reciente { color: var(--texto); background: #1A3325; }
    </style>
</head>
<body>

<div class="pantalla">

    <div class="topbar">
        <div class="topbar-marca">
            <span class="topbar-cruz">✚</span>
            Farmacia — Sistema de Turnos
        </div>
        <div class="topbar-reloj">
            <div id="reloj-hora">00:00:00</div>
            <div id="reloj-fecha"></div>
        </div>
    </div>

    <div class="cuerpo">

        <!-- Turno grande izquierda -->
        <div class="principal">
            <div class="principal-label">Turno en curso</div>
            <div class="turno-caja" id="turno-caja">
                <div id="turno-actual">—</div>
                <div id="turno-tipo-label"></div>
            </div>
        </div>

        <!-- Sidebar 4 tipos -->
        <div class="sidebar">
            @foreach(['ioma_pami' => 'IOMA / PAMI', 'obra_social' => 'Obra Social', 'particular' => 'Particular', 'perfumeria' => 'Perfumería'] as $key => $label)
            <div class="tipo-fila" id="fila-{{ $key }}">
                <div class="tipo-cabecera">
                    <span class="tipo-nombre">{{ $label }}</span>
                    <span class="tipo-badge" id="badge-{{ $key }}"></span>
                </div>
                <div class="tipo-llamado vacio" id="num-{{ $key }}">—</div>
                <div class="tipo-cola" id="cola-{{ $key }}"></div>
            </div>
            @endforeach
        </div>

    </div>

    <div class="footer">
        <span class="footer-label">Últimos llamados</span>
        <ul id="historial"></ul>
    </div>

</div>

<audio id="ding"><source src="/sounds/ding.mp3" type="audio/mpeg"></audio>

<script>
const labels = {
    ioma_pami:   'IOMA / PAMI',
    obra_social: 'Obra Social',
    particular:  'Particular',
    perfumeria:  'Perfumería',
};

let ultimoTurno = null;

// ── Reloj ──
function tickReloj() {
    const now = new Date();
    document.getElementById('reloj-hora').textContent =
        now.toLocaleTimeString('es-AR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    document.getElementById('reloj-fecha').textContent =
        now.toLocaleDateString('es-AR', { weekday: 'long', day: 'numeric', month: 'long' });
}
setInterval(tickReloj, 1000);
tickReloj();

// ── Carga unificada ──
async function cargar() {
    let data;
    try {
        const res = await fetch('/api/tv/estado');
        if (!res.ok) return;
        data = await res.json();
    } catch (e) { return; }

    const { actual, ultimos, porTipo } = data;

    // ── Turno principal ──
    if (actual?.numero) {
        if (ultimoTurno !== actual.numero) {
            const caja  = document.getElementById('turno-caja');
            const audio = document.getElementById('ding');
            caja.classList.remove('flash');
            void caja.offsetWidth;
            caja.classList.add('flash');
            audio.currentTime = 0;
            audio.play().catch(() => {});
            ultimoTurno = actual.numero;
        }
        document.getElementById('turno-actual').textContent     = actual.numero;
        document.getElementById('turno-tipo-label').textContent = labels[actual.tipo] ?? actual.tipo;
    } else {
        document.getElementById('turno-actual').textContent     = '—';
        document.getElementById('turno-tipo-label').textContent = '';
    }

    // ── Sidebar ──
    for (const tipo of Object.keys(porTipo)) {
        const { actual: act, pendientes: cant, cola } = porTipo[tipo];
        const esActivo = actual?.numero && actual.tipo === tipo;

        // Turno llamado
        const elNum = document.getElementById(`num-${tipo}`);
        if (act?.numero) {
            elNum.textContent = act.numero;
            elNum.classList.remove('vacio');
        } else {
            elNum.textContent = '—';
            elNum.classList.add('vacio');
        }

        // Badge cantidad en espera
        const badge = document.getElementById(`badge-${tipo}`);
        if (cant > 0) {
            badge.textContent = `${cant} en espera`;
            badge.classList.add('visible');
        } else {
            badge.classList.remove('visible');
        }

        // Cola de turnos pendientes (máximo 5 chips, luego "+N más")
        const colaEl = document.getElementById(`cola-${tipo}`);
        colaEl.innerHTML = '';
        if (cola && cola.length > 0) {
            const MAX = 5;
            cola.slice(0, MAX).forEach(t => {
                const span = document.createElement('span');
                span.textContent = t.numero;
                colaEl.appendChild(span);
            });
            if (cola.length > MAX) {
                const span = document.createElement('span');
                span.textContent = `+${cola.length - MAX} más`;
                span.classList.add('mas');
                colaEl.appendChild(span);
            }
        }

        // Resaltar fila activa
        document.getElementById(`fila-${tipo}`).classList.toggle('activo', !!esActivo);
    }

    // ── Historial ──
    const ul = document.getElementById('historial');
    ul.innerHTML = '';
    (ultimos ?? []).forEach((t, i) => {
        const li = document.createElement('li');
        li.textContent = `${t.numero} · ${labels[t.tipo] ?? t.tipo}`;
        if (i === 0) li.classList.add('reciente');
        ul.appendChild(li);
    });
}

cargar();
setInterval(cargar, 2500);
</script>

</body>
</html>