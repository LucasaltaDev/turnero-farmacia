<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Carbon\Carbon;

class TurnoController extends Controller
{
    public function crear($tipo)
    {
        $prefijos = [
            'ioma_pami'   => 'OPM',
            'obra_social' => 'OBR',
            'particular'  => 'PAR',
            'perfumeria'  => 'PER',
        ];

        if (!isset($prefijos[$tipo])) {
            abort(400, 'Tipo inválido');
        }

        $ultimo = Turno::where('tipo', $tipo)
            ->orderBy('id', 'desc')
            ->first();

        $siguienteNumero = $ultimo
            ? intval(substr($ultimo->numero, 3)) + 1
            : 1;

        $numero = $prefijos[$tipo] . str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
        while (Turno::where('numero', $numero)->exists()) {
            $siguienteNumero++;
            $numero = $prefijos[$tipo] . str_pad($siguienteNumero, 3, '0', STR_PAD_LEFT);
        }

        return Turno::create([
            'numero' => $numero,
            'tipo'   => $tipo,
            'estado' => 'pendiente',
        ]);
    }

    public function llamarSiguiente($tipo)
    {
        $turno = Turno::where('tipo', $tipo)
            ->where('estado', 'pendiente')
            ->orderBy('id')
            ->first();

        if (!$turno) {
            return response()->json(['mensaje' => 'No hay turnos en espera']);
        }

        $turno->update([
            'estado'     => 'llamado',
            'llamado_at' => Carbon::now(),
        ]);

        return response()->json($turno);
    }

    public function atender($tipo)
    {
        $turno = Turno::where('tipo', $tipo)
            ->where('estado', 'llamado')
            ->orderBy('llamado_at', 'desc')
            ->first();

        if (!$turno) {
            return response()->json(['mensaje' => 'No hay turno llamado para atender']);
        }

        $turno->update(['estado' => 'atendido']);

        return response()->json($turno);
    }

    // Siempre devuelve JSON válido (null si no hay turno)
    public function turnoActual($tipo)
    {
        $turno = Turno::where('tipo', $tipo)
            ->where('estado', 'llamado')
            ->orderBy('llamado_at', 'desc')
            ->first();

        return response()->json($turno);
    }

    // Siempre devuelve array JSON (nunca null)
    public function pendientes($tipo)
    {
        $lista = Turno::where('tipo', $tipo)
            ->where('estado', 'pendiente')
            ->orderBy('id')
            ->get();

        return response()->json($lista);
    }

    // Turno actual global para la TV
    public function actual()
    {
        $turno = Turno::where('estado', 'llamado')
            ->orderBy('llamado_at', 'desc')
            ->first();

        return response()->json($turno);
    }

    // Historial: llamados + atendidos para que no desaparezcan
    public function ultimos()
    {
        $lista = Turno::whereIn('estado', ['llamado', 'atendido'])
            ->orderBy('llamado_at', 'desc')
            ->limit(8)
            ->get();

        return response()->json($lista);
    }

    // Endpoint unificado para la TV: un solo fetch
    public function estadoTV()
    {
        $tipos = ['ioma_pami', 'obra_social', 'particular', 'perfumeria'];

        $porTipo = [];
        foreach ($tipos as $tipo) {
            $cola = Turno::where('tipo', $tipo)
                        ->where('estado', 'pendiente')
                        ->orderBy('id')
                        ->get();

            $porTipo[$tipo] = [
                'actual'     => Turno::where('tipo', $tipo)
                                    ->where('estado', 'llamado')
                                    ->orderBy('llamado_at', 'desc')
                                    ->first(),
                'pendientes' => $cola->count(),
                'cola'       => $cola,   // lista completa para mostrar chips en TV
            ];
        }

        $actual = Turno::where('estado', 'llamado')
            ->orderBy('llamado_at', 'desc')
            ->first();

        $ultimos = Turno::whereIn('estado', ['llamado', 'atendido'])
            ->orderBy('llamado_at', 'desc')
            ->limit(8)
            ->get();

        return response()->json([
            'actual'  => $actual,
            'ultimos' => $ultimos,
            'porTipo' => $porTipo,
        ]);
    }

    public function admin()
    {
        $tipos = ['ioma_pami', 'obra_social', 'particular', 'perfumeria'];

        $pendientes = [];
        $actual = [];

        foreach ($tipos as $tipo) {
            $pendientes[$tipo] = Turno::where('tipo', $tipo)
                ->where('estado', 'pendiente')
                ->orderBy('id')
                ->get();

            $actual[$tipo] = Turno::where('tipo', $tipo)
                ->where('estado', 'llamado')
                ->orderBy('llamado_at', 'desc')
                ->first();
        }

        return view('admin', compact('pendientes', 'actual'));
    }
}