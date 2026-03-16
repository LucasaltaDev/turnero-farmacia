<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin · Turnero Farmacia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --verde:    #00C875;
            --verde-dk: #009955;
            --azul:     #4A9EFF;
            --azul-dk:  #1A6FCC;
            --bg:       #0D1F16;
            --bg2:      #112019;
            --borde:    #1E3328;
            --texto:    #E8F5EE;
            --muted:    #5A8C6A;
            --card:     #112019;
            --ambar:    #F59E0B;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--texto);
            min-height: 100vh;
        }

        .topbar {
            background: var(--bg2);
            border-bottom: 1px solid var(--borde);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-icon {
            width: 36px; height: 36px;
            background: var(--verde-dk);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 16px rgba(0,200,117,0.2);
        }
        .topbar-icon svg { width: 18px; height: 18px; fill: white; }

        .topbar-title {
            font-family: 'DM Serif Display', serif;
            font-size: 20px;
            color: var(--texto);
        }

        .topbar-badge {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            background: var(--borde);
            padding: 4px 12px;
            border-radius: 50px;
            border: 1px solid var(--borde);
        }

        .contenido {
            padding: 32px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .tarjeta {
            background: var(--card);
            border: 1px solid var(--borde);
            border-radius: 20px;
            overflow: hidden;
        }

        .tarjeta-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--borde);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .tarjeta-tipo {
            font-size: 13px;
            font-weight: 600;
            color: var(--texto);
        }

        .badge-pendientes {
            font-size: 12px;
            font-weight: 600;
            background: rgba(245,158,11,0.15);
            color: var(--ambar);
            padding: 3px 10px;
            border-radius: 50px;
            border: 1px solid rgba(245,158,11,0.25);
        }
        .badge-pendientes.vacio {
            background: var(--borde);
            color: var(--muted);
            border-color: transparent;
        }

        .actual-wrap {
            padding: 20px;
            border-bottom: 1px solid var(--borde);
        }

        .actual-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .actual-numero {
            font-family: 'DM Serif Display', serif;
            font-size: 52px;
            color: var(--verde);
            line-height: 1;
            min-height: 52px;
            text-shadow: 0 0 30px rgba(0,200,117,0.3);
            transition: all 0.3s;
        }
        .actual-numero.vacio {
            font-size: 32px;
            color: var(--borde);
            text-shadow: none;
        }

        .acciones {
            display: flex;
            gap: 8px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--borde);
        }

        .btn {
            flex: 1;
            padding: 10px 12px;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: opacity 0.15s, transform 0.1s;
        }
        .btn:hover  { opacity: 0.85; transform: translateY(-1px); }
        .btn:active { transform: translateY(0); }
        .btn:disabled { opacity: 0.3; cursor: not-allowed; transform: none; }

        .btn-llamar {
            background: var(--verde-dk);
            color: white;
        }
        .btn-atender {
            background: rgba(74,158,255,0.15);
            color: var(--azul);
            border: 1px solid rgba(74,158,255,0.2);
        }

        .pendientes-wrap { padding: 16px 20px 20px; }

        .pendientes-titulo {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 10px;
        }

        .pendientes-lista {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pendientes-lista li {
            background: var(--borde);
            color: var(--texto);
            font-size: 13px;
            font-weight: 500;
            padding: 4px 10px;
            border-radius: 6px;
        }

        .pendientes-vacio {
            font-size: 13px;
            color: var(--muted);
            font-style: italic;
        }

        #toast {
            position: fixed;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%) translateY(16px);
            background: var(--bg2);
            color: var(--texto);
            border: 1px solid var(--borde);
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            opacity: 0;
            transition: opacity 0.25s, transform 0.25s;
            pointer-events: none;
            z-index: 100;
            white-space: nowrap;
            box-shadow: 0 8px 32px rgba(0,0,0,0.4);
        }
        #toast.visible { opacity: 1; transform: translateX(-50%) translateY(0); }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-brand">
        <div class="topbar-icon">
            <svg viewBox="0 0 24 24"><path d="M19 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 14a1 1 0 0 1-1-1v-4H7a1 1 0 0 1 0-2h4V6a1 1 0 0 1 2 0v4h4a1 1 0 0 1 0 2h-4v4a1 1 0 0 1-1 1z"/></svg>
        </div>
        <span class="topbar-title">Panel de Gestión</span>
    </div>
    <span class="topbar-badge">Farmacéutico</span>
</div>

<div class="contenido">
    @php
        $labels = [
            'ioma_pami'   => 'IOMA / PAMI',
            'obra_social' => 'Obra Social',
            'particular'  => 'Particular',
            'perfumeria'  => 'Perfumería',
        ];
    @endphp

    @foreach ($pendientes as $tipo => $lista)
    <div class="tarjeta">
        <div class="tarjeta-header">
            <span class="tarjeta-tipo">{{ $labels[$tipo] }}</span>
            <span class="badge-pendientes {{ count($lista) === 0 ? 'vacio' : '' }}" id="badge-{{ $tipo }}">
                {{ count($lista) }} en espera
            </span>
        </div>

        <div class="actual-wrap">
            <div class="actual-label">Turno en curso</div>
            <div class="actual-numero {{ $actual[$tipo] ? '' : 'vacio' }}" id="actual-{{ $tipo }}">
                {{ $actual[$tipo]?->numero ?? '—' }}
            </div>
        </div>

        <div class="acciones">
            <button class="btn btn-llamar" onclick="llamar('{{ $tipo }}')">↓ Llamar siguiente</button>
            <button class="btn btn-atender"
                    id="btn-atender-{{ $tipo }}"
                    onclick="atender('{{ $tipo }}')"
                    {{ $actual[$tipo] ? '' : 'disabled' }}>
                ✓ Atendido
            </button>
        </div>

        <div class="pendientes-wrap">
            <div class="pendientes-titulo">Cola de espera</div>
            <ul class="pendientes-lista" id="pendientes-{{ $tipo }}">
                @forelse ($lista as $turno)
                    <li>{{ $turno->numero }}</li>
                @empty
                    <li class="pendientes-vacio" style="background:none;padding:0">Sin turnos en espera</li>
                @endforelse
            </ul>
        </div>
    </div>
    @endforeach
</div>

<div id="toast"></div>

<script>
const csrf = '{{ csrf_token() }}';

async function llamar(tipo) {
    const res  = await fetch(`/turno/llamar/${tipo}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (data.mensaje) {
        toast('⚠ ' + data.mensaje);
    } else if (data.numero) {
        toast(`↓ Llamando ${data.numero}`);
    }
    actualizarTarjeta(tipo);
}

async function atender(tipo) {
    const res  = await fetch(`/turno/atender/${tipo}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (data.mensaje) {
        toast('⚠ ' + data.mensaje);
    } else if (data.numero) {
        toast(`✓ ${data.numero} atendido`);
    }
    actualizarTarjeta(tipo);
}

async function actualizarTarjeta(tipo) {
    const [actual, pendientes] = await Promise.all([
        fetch(`/turno/actual/${tipo}`).then(r => r.json()),
        fetch(`/turno/pendientes/${tipo}`).then(r => r.json()),
    ]);

    const elActual = document.getElementById(`actual-${tipo}`);
    if (actual?.numero) {
        elActual.textContent = actual.numero;
        elActual.classList.remove('vacio');
        document.getElementById(`btn-atender-${tipo}`).disabled = false;
    } else {
        elActual.textContent = '—';
        elActual.classList.add('vacio');
        document.getElementById(`btn-atender-${tipo}`).disabled = true;
    }

    const ul    = document.getElementById(`pendientes-${tipo}`);
    const badge = document.getElementById(`badge-${tipo}`);

    if (pendientes.length > 0) {
        ul.innerHTML = pendientes.map(t => `<li>${t.numero}</li>`).join('');
        badge.textContent = `${pendientes.length} en espera`;
        badge.classList.remove('vacio');
    } else {
        ul.innerHTML = '<li class="pendientes-vacio" style="background:none;padding:0">Sin turnos en espera</li>';
        badge.textContent = '0 en espera';
        badge.classList.add('vacio');
    }
}

// ── Polling automático: actualiza todas las tarjetas cada 3 segundos ──
const tipos = ['ioma_pami', 'obra_social', 'particular', 'perfumeria'];

async function polling() {
    await Promise.all(tipos.map(t => actualizarTarjeta(t)));
}

polling();
setInterval(polling, 3000);

function toast(msg) {
    const el = document.getElementById('toast');
    el.textContent = msg;
    el.classList.add('visible');
    clearTimeout(el._t);
    el._t = setTimeout(() => el.classList.remove('visible'), 2800);
}
</script>
</body>
</html>