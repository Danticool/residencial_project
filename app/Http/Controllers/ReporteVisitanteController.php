<?php

namespace App\Http\Controllers;

use App\Models\Visitante;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteVisitanteController extends Controller
{
    /**
     * Generar reporte PDF de todos los visitantes
     */
    public function generarReportePDF()
    {
        $visitantes = Visitante::with('apartamento.torre')->orderBy('fecha_ingreso', 'desc')->get();

        $pdf = Pdf::loadView('reportes.visitantes.pdf', ['visitantes' => $visitantes])
            ->setPaper('A4', 'portrait')
            ->setOption('margin-bottom', 0);

        return $pdf->download('reporte-visitantes-' . date('Y-m-d-His') . '.pdf');
    }

    /**
     * Ver vista previa del reporte PDF
     */
    public function previewReportePDF()
    {
        $visitantes = Visitante::with('apartamento.torre')->orderBy('fecha_ingreso', 'desc')->get();

        return view('reportes.visitantes.preview', ['visitantes' => $visitantes]);
    }

    /**
     * Generar reporte PDF de un visitante específico
     */
    public function generarReporteIndividualPDF(Visitante $visitante)
    {
        $visitante->load('apartamento.torre');

        $pdf = Pdf::loadView('reportes.visitantes.pdf-individual', ['visitante' => $visitante])
            ->setPaper('A4', 'portrait');

        return $pdf->download('visitante-' . $visitante->cedula . '.pdf');
    }

    /**
     * Generar reporte PDF por rango de fechas
     */
    public function generarReportePorFechasPDF()
    {
        $fechaInicio = request('fecha_inicio');
        $fechaFin = request('fecha_fin');

        $query = Visitante::with('apartamento.torre')->orderBy('fecha_ingreso', 'desc');

        if ($fechaInicio) {
            $query->whereDate('fecha_ingreso', '>=', $fechaInicio);
        }

        if ($fechaFin) {
            $query->whereDate('fecha_salida', '<=', $fechaFin);
        }

        $visitantes = $query->get();

        $pdf = Pdf::loadView('reportes.visitantes.pdf-fechas', [
            'visitantes' => $visitantes,
            'fechaInicio' => $fechaInicio,
            'fechaFin' => $fechaFin
        ])->setPaper('A4', 'portrait');

        return $pdf->download('reporte-visitantes-' . date('Y-m-d-His') . '.pdf');
    }
}
