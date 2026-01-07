<?php

namespace App\Http\Controllers;

use App\Models\Residente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReporteResidenteController extends Controller
{
    /**
     * Generar reporte PDF de todos los residentes
     */
    public function generarReportePDF()
    {
        $residentes = Residente::with('apartamento.torre')->get();

        $pdf = Pdf::loadView('reportes.residentes.pdf', ['residentes' => $residentes])
            ->setPaper('A4', 'portrait')
            ->setOption('margin-bottom', 0);

        return $pdf->download('reporte-residentes-' . date('Y-m-d-His') . '.pdf');
    }

    /**
     * Ver vista previa del reporte PDF
     */
    public function previewReportePDF()
    {
        $residentes = Residente::with('apartamento.torre')->get();

        return view('reportes.residentes.preview', ['residentes' => $residentes]);
    }

    /**
     * Generar reporte PDF de un residente específico
     */
    public function generarReporteIndividualPDF(Residente $residente)
    {
        $residente->load('apartamento.torre');

        $pdf = Pdf::loadView('reportes.residentes.pdf-individual', ['residente' => $residente])
            ->setPaper('A4', 'portrait');

        return $pdf->download('residente-' . $residente->cedula . '.pdf');
    }
}
