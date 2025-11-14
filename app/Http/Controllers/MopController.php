<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MopController extends Controller
{
    public function print()
    {
        // Apenas retorna a view pronta pra imprimir
        return view('pages.Mop');
    }

    public function downloadPdf()
    {
        // Usa a mesma tela como PDF (ou outra view específica)
        $pdf = Pdf::loadView('pages.Mop');

        return $pdf->download('mop.pdf');
    }
}
