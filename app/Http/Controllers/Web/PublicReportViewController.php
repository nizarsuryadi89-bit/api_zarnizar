<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PublicReport;
use Illuminate\View\View;

class PublicReportViewController extends Controller
{
    public function show(string $id): View
    {
        $report = PublicReport::query()->findOrFail($id);

        return view('reports.public', [
            'report' => $report,
        ]);
    }
}
