<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Turnero · Farmacia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            --card:     #132218;
            --card-hov: #1A2E22;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--texto);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 48px 24px 80px;
        }

        header {
            text-align: center;
            margin-bottom: 56px;
        }

        .logo-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 56px; height: 56px;
            background: var(--verde-dk);
            border-radius: 16px;
            margin-bottom: 16px;
            box-shadow: 0 0 32px rgba(0,200,117,0.2);
        }
        .logo-mark svg { width: 28px; height: 28px; fill: white; }

        h1 {
            font-family: 'DM Serif Display', serif;
            font-size: clamp(28px, 5vw, 40px);
            color: var(--texto);
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 15px;
            color: var(--muted);
            margin-top: 6px;
            font-weight: 300;
        }

        .seccion { width: 100%; max-width: 520px; margin-bottom: 40px; }

        .seccion-titulo {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 16px;
            padding-left: 4px;
        }

        .grilla {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .btn-turno {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            background: var(--card);
            border: 1.5px solid var(--borde);
            border-radius: 16px;
            padding: 20px 20px 18px;
            cursor: pointer;
            transition: border-color 0.18s, background 0.18s, transform 0.12s, box-shadow 0.18s;
            text-align: left;
        }

        .btn-turno:hover {
            border-color: var(--verde);
            background: var(--card-hov);
            box-shadow: 0 4px 24px rgba(0,200,117,0.12);
            transform: translateY(-2px);
        }
        .btn-turno:active { transform: translateY(0); }
        .btn-turno.cargando { opacity: 0.5; pointer-events: none; }

        .btn-icono { font-size: 22px; margin-bottom: 10px; }

        .btn-label {
            font-size: 14px;
            font-weight: 600;
            color: var(--texto);
            line-height: 1.3;
        }

        .btn-codigo {
            font-size: 11px;
            color: var(--muted);
            margin-top: 4px;
            font-weight: 400;
        }

        #toast {
            position: fixed;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: var(--verde-dk);
            color: white;
            padding: 14px 28px;
            border-radius: 50px;
            font-size: 15px;
            font-weight: 500;
            opacity: 0;
            transition: opacity 0.3s, transform 0.3s;
            pointer-events: none;
            white-space: nowrap;
            z-index: 100;
            box-shadow: 0 8px 24px rgba(0,200,117,0.25);
        }
        #toast.visible { opacity: 1; transform: translateX(-50%) translateY(0); }

        footer {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            text-align: center;
            padding: 16px;
            font-size: 12px;
            color: var(--muted);
            background: linear-gradient(to top, var(--bg), transparent);
        }
    </style>
</head>
<body>

<header>
    <div class="logo-mark">
        <svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14a1 1 0 0 1-1-1v-4H7a1 1 0 0 1 0-2h4V6a1 1 0 0 1 2 0v4h4a1 1 0 0 1 0 2h-4v4a1 1 0 0 1-1 1z"/></svg>
    </div>
    <h1>Sacar Turno</h1>
    <p class="subtitle">Seleccioná tu tipo de atención</p>
</header>

<div class="seccion">
    <div class="seccion-titulo">Tipo de cobertura</div>
    <div class="grilla">
        <button class="btn-turno" onclick="sacarTurno('ioma_pami', this)">
            <span class="btn-icono">🏥</span>
            <span class="btn-label">IOMA / PAMI</span>
            <span class="btn-codigo">Prefijo OPM</span>
        </button>
        <button class="btn-turno" onclick="sacarTurno('obra_social', this)">
            <span class="btn-icono">💳</span>
            <span class="btn-label">Obra Social</span>
            <span class="btn-codigo">Prefijo OBR</span>
        </button>
        <button class="btn-turno" onclick="sacarTurno('particular', this)">
            <span class="btn-icono">👤</span>
            <span class="btn-label">Particular</span>
            <span class="btn-codigo">Prefijo PAR</span>
        </button>
        <button class="btn-turno" onclick="sacarTurno('perfumeria', this)">
            <span class="btn-icono">🧴</span>
            <span class="btn-label">Perfumería</span>
            <span class="btn-codigo">Prefijo PER</span>
        </button>
    </div>
</div>

<div id="toast"></div>
<footer>Aguardá tu número en la pantalla principal</footer>

<script>
const csrfToken = '{{ csrf_token() }}';

async function sacarTurno(tipo, btn) {
    btn.classList.add('cargando');
    const res  = await fetch(`/turno/crear/${tipo}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
    });
    const data = await res.json();
    btn.classList.remove('cargando');
    if (data.numero) {
        mostrarToast(`Turno ${data.numero} creado`);
        setTimeout(() => { window.location.href = `/ticket/${data.numero}`; }, 1200);
    }
}

function mostrarToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = '✓ ' + msg;
    t.classList.add('visible');
    setTimeout(() => t.classList.remove('visible'), 3000);
}
</script>
</body>
</html>