<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ProductKit;
use App\Models\QuoteLead;
use App\Models\SolutionPackage;
use App\Services\SpreadsheetCatalogService;
use Illuminate\Http\Request;

class DataTransferController extends Controller
{
    public function __construct(private readonly SpreadsheetCatalogService $service)
    {
    }

    public function index()
    {
        return view('admin.datos.index', [
            'datasets' => $this->service->datasets(),
            'counts' => [
                'categories' => Category::count(),
                'product_kits' => ProductKit::count(),
                'solution_packages' => SolutionPackage::count(),
                'quote_leads' => QuoteLead::count(),
            ],
        ]);
    }

    public function export(Request $request, string $dataset)
    {
        $format = $request->query('format', 'xlsx');
        $file = $this->service->export($dataset, $format, false);

        return response()->download($file['path'], $file['filename'])->deleteFileAfterSend(true);
    }

    public function template(Request $request, string $dataset)
    {
        $format = $request->query('format', 'xlsx');
        $file = $this->service->export($dataset, $format, true);

        return response()->download($file['path'], $file['filename'])->deleteFileAfterSend(true);
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'dataset' => ['required', 'string', 'in:categories,product_kits,solution_packages,full_backup'],
            'file' => ['required', 'file', 'mimes:xlsx,csv,txt', 'max:5120'],
        ], [
            'dataset.required' => 'Selecciona qué catálogo deseas importar.',
            'file.required' => 'Selecciona un archivo Excel (.xlsx) o CSV para importar.',
            'file.mimes' => 'Formato no soportado. Sube un archivo .xlsx o .csv.',
            'file.max' => 'El archivo no debe superar los 5 MB.',
        ]);

        $uploaded = $request->file('file');
        $ext = $uploaded->getClientOriginalExtension() ?: $uploaded->extension() ?: 'xlsx';

        $summary = $this->service->import($validated['dataset'], $uploaded->getRealPath(), $ext);

        $message = sprintf(
            'Importación completada: %d registros creados y %d actualizados.',
            $summary['created'],
            $summary['updated']
        );

        return redirect()->route('admin.datos.index')->with('success', $message);
    }
}
