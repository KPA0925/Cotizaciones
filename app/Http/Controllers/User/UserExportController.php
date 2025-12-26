<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\User\CotizacionesExport;

class UserExportController extends Controller
{
    public function export(Request $request)
    {
        $cotizacionId = $request->get('cotizacion');

        if (!$cotizacionId) {
            abort(404);
        }

        return Excel::download(
            new CotizacionesExport($cotizacionId),
            "cotizacion_{$cotizacionId}.xlsx"
        );
    }
}
