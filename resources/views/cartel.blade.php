<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cartel · Farmacia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --verde:    #00C875;
            --verde-dk: #009955;
            --bg:       #0D1F16;
            --borde:    #1E3328;
            --texto:    #E8F5EE;
            --muted:    #5A8C6A;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cartel {
            width: 380px;
            border: 1.5px solid var(--borde);
            border-radius: 4px;
            padding: 48px 40px;
            text-align: center;
            color: var(--texto);
        }

        .cruz {
            font-size: 40px;
            margin-bottom: 20px;
            display: block;
            color: var(--verde);
            text-shadow: 0 0 30px rgba(0,200,117,0.4);
        }

        h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 36px;
            letter-spacing: 6px;
            text-transform: uppercase;
            margin-bottom: 32px;
            color: var(--texto);
        }

        .separador {
            border: none;
            border-top: 1.5px dashed var(--borde);
            margin: 24px 0;
        }

        .mensaje {
            font-size: 16px;
            font-weight: 500;
            line-height: 1.5;
            margin-bottom: 8px;
            color: var(--texto);
        }

        .submensaje {
            font-size: 13px;
            color: var(--muted);
            font-weight: 300;
        }

        .fecha {
            margin-top: 32px;
            font-size: 12px;
            color: var(--muted);
            font-variant-numeric: tabular-nums;
        }

        @media print {
            body { background: white; }
            .cartel { border-color: #1A2E25; color: #1A2E25; }
            .cruz { color: #009955; text-shadow: none; }
            h1 { color: #1A2E25; }
            .mensaje { color: #1A2E25; }
        }
    </style>
</head>
<body>
    <div class="cartel">
        <span class="cruz">✚</span>
        <h1>Farmacia</h1>
        <hr class="separador">
        <p class="mensaje">Solicitá tu turno<br>en la pantalla táctil</p>
        <p class="submensaje">Aguardá tu número en la pantalla principal</p>
        <hr class="separador">
        <div class="fecha">{{ now()->format('d/m/Y · H:i') }}</div>
    </div>
</body>
</html>