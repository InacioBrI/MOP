<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class MopController extends Controller
{
    public function index()
    {
        return view('pages.Mop');
    }

    public function print(Request $request)
    {
        // imprime a versão web
        return view('pages.Mop', [
            'data' => $request->all()
        ]);
    }

    public function downloadPdf(Request $request)
    {
        // envia os dados preenchidos para o layout PDF
        $pdf = Pdf::loadView('pdf.mop', [
            'data' => $request->all()
        ])->setPaper('a4');

        return $pdf->download('mop.pdf');
    }
}
