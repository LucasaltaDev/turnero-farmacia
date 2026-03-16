<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Turno</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
            margin-top: 80px;
        }

        .turno {
            font-size: 80px;
            font-weight: bold;
            margin: 30px 0;
        }

        .tipo {
            font-size: 32px;
        }

        .fecha {
            margin-top: 40px;
            font-size: 18px;
        }

        @media print {
            button {
                display: none;
            }
        }
    </style>
</head>
<body>

<h1>Farmacia</h1>

<div class="turno">
    {{ $turno }}
</div>

<div class="tipo">
    Aguarde su llamado en pantalla
</div>

<div class="fecha">
    {{ now()->format('d/m/Y H:i') }}
</div>

<br><br>

<button onclick="window.print()">Imprimir</button>

</body>
</html>
