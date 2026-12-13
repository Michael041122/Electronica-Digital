<?php

namespace App\Services;

use App\Models\Category;
use App\Models\ProductKit;
use App\Models\QuoteLead;
use App\Models\SolutionPackage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Options as CsvReaderOptions;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\CSV\Options as CsvWriterOptions;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;

class SpreadsheetCatalogService
{
    public const DATASET_CATEGORIES = 'categories';
    public const DATASET_KITS = 'product_kits';
    public const DATASET_PACKAGES = 'solution_packages';
    public const DATASET_LEADS = 'quote_leads';
    public const DATASET_FULL = 'full_backup';

    /**
     * Definición centralizada de columnas, ejemplos y capacidades por tabla.
     *
     * @return array<string, array<string, mixed>>
     */
    public function datasets(): array
    {
        return [
            self::DATASET_CATEGORIES => [
                'label' => 'Categorías',
                'description' => 'Categorías principales del catálogo (CCTV, Control de Acceso, Alarmas, Redes).',
                'importable' => true,
                'columns' => ['name', 'slug', 'description', 'icon', 'is_active'],
                'example' => ['Cámaras IP', 'camaras-ip', 'Videovigilancia IP de alta definición.', 'fa-video', 1],
            ],
            self::DATASET_KITS => [
                'label' => 'Kits de Seguridad',
                'description' => 'Paquetes cotizables mostrados en el catálogo principal.',
                'importable' => true,
                'columns' => [
                    'category_slug',
                    'name',
                    'slug',
                    'badge',
                    'estimated_price',
                    'specs_summary',
                    'description',
                    'image_url',
                    'features',
                    'includes_installation',
                    'is_active',
                ],
                'example' => [
                    'cctv',
                    'Kit 4 Cámaras ColorVu 2MP',
                    'kit-4-camaras-colorvu-2mp',
                    'Nuevo',
                    4690.00,
                    'DVR 4Ch + Disco 1TB + 4 Cámaras ColorVu + Cableado',
                    'Sistema con visión nocturna a color y monitoreo en app móvil.',
                    'https://images.unsplash.com/photo-1557597774-9d273605dfa9?auto=format&fit=crop&w=600&q=80',
                    'Visión nocturna a color | App móvil sin rentas | Garantía 1 año',
                    1,
                    1,
                ],
            ],
            self::DATASET_PACKAGES => [
                'label' => 'Paquetes a tu Medida',
                'description' => 'Tarjetas de sectores (residencial, comercial, industrial, acceso, mantenimiento).',
                'importable' => true,
                'columns' => [
                    'sector',
                    'sector_tag',
                    'sector_title',
                    'sector_icon',
                    'card_style',
                    'title',
                    'short_description',
                    'whatsapp_name',
                    'whatsapp_details',
                    'price_label',
                    'image_url',
                    'sort_order',
                    'is_active',
                ],
                'example' => [
                    'residencial',
                    'SERVICIO RESIDENCIAL',
                    'Cámaras para Hogar',
                    'fa-house-shield',
                    'dark',
                    'Kit Hogar 6 Cámaras',
                    'Cobertura interior, patio y cochera',
                    'Kit Hogar 6 Cámaras',
                    '6 Cámaras Full HD + DVR 8Ch + Disco 1TB + Instalación',
                    'Consultar',
                    '',
                    50,
                    1,
                ],
            ],
            self::DATASET_LEADS => [
                'label' => 'Prospectos / Cotizaciones',
                'description' => 'Solicitudes registradas desde el cotizador web y WhatsApp (solo exportación).',
                'importable' => false,
                'columns' => [
                    'id',
                    'kit_name',
                    'customer_name',
                    'customer_phone',
                    'property_type',
                    'camera_count',
                    'requires_installation',
                    'extra_services',
                    'status',
                    'created_at',
                ],
                'example' => [],
            ],
            self::DATASET_FULL => [
                'label' => 'Respaldo Completo (Multi-hoja)',
                'description' => 'Libro Excel (.xlsx) con todas las tablas principales para respaldo y restauración.',
                'importable' => true,
                'columns' => [],
                'example' => [],
            ],
        ];
    }

    /**
     * Genera un archivo temporal .xlsx o .csv con los datos reales o una plantilla vacía de ejemplo.
     *
     * @return array{path: string, filename: string}
     */
    public function export(string $dataset, string $format = 'xlsx', bool $templateOnly = false): array
    {
        $datasets = $this->datasets();
        if (! isset($datasets[$dataset])) {
            throw ValidationException::withMessages(['dataset' => 'El conjunto de datos seleccionado no es válido.']);
        }

        if ($dataset === self::DATASET_FULL && $format !== 'xlsx') {
            $format = 'xlsx';
        }

        if ($templateOnly && ! $datasets[$dataset]['importable']) {
            throw ValidationException::withMessages(['dataset' => 'Este módulo es solo de exportación y no admite plantilla de importación.']);
        }

        $format = strtolower($format) === 'csv' ? 'csv' : 'xlsx';
        $prefix = $templateOnly ? 'plantilla_' : 'respaldo_';
        $timestamp = now()->format('Ymd_His');
        $filename = "{$prefix}{$dataset}_{$timestamp}.{$format}";
        $tempPath = tempnam(sys_get_temp_dir(), 'edmx_exp_') . ".{$format}";

        if ($format === 'csv') {
            $options = new CsvWriterOptions();
            $options->SHOULD_ADD_BOM = true;
            $writer = new CsvWriter($options);
            $writer->openToFile($tempPath);

            $config = $datasets[$dataset];
            $writer->addRow(Row::fromValues($config['columns']));
            $rows = $templateOnly ? [$config['example']] : $this->rowsForDataset($dataset);
            foreach ($rows as $row) {
                $writer->addRow(Row::fromValues($row));
            }
            $writer->close();

            return ['path' => $tempPath, 'filename' => $filename];
        }

        $writer = new XlsxWriter();
        $writer->openToFile($tempPath);

        $sheetsToWrite = $dataset === self::DATASET_FULL
            ? [self::DATASET_CATEGORIES, self::DATASET_KITS, self::DATASET_PACKAGES, self::DATASET_LEADS]
            : [$dataset];

        foreach ($sheetsToWrite as $index => $sheetDataset) {
            $sheet = $index === 0
                ? $writer->getCurrentSheet()
                : $writer->addNewSheetAndMakeItCurrent();
            $sheet->setName($sheetDataset);

            $config = $datasets[$sheetDataset];
            $writer->addRow(Row::fromValues($config['columns']));

            if ($templateOnly) {
                if (! empty($config['example'])) {
                    $writer->addRow(Row::fromValues($config['example']));
                }
                continue;
            }

            foreach ($this->rowsForDataset($sheetDataset) as $row) {
                $writer->addRow(Row::fromValues($row));
            }
        }

        $writer->close();

        return ['path' => $tempPath, 'filename' => $filename];
    }

    /**
     * Importa un archivo .xlsx o .csv validando columnas y filas de forma transaccional.
     *
     * @return array{created: int, updated: int, sheets: array<string, array{created: int, updated: int}>}
     */
    public function import(string $dataset, string $filePath, string $extension): array
    {
        $datasets = $this->datasets();
        if (! isset($datasets[$dataset]) || ! $datasets[$dataset]['importable']) {
            throw ValidationException::withMessages(['dataset' => 'El tipo de datos elegido no admite importación.']);
        }

        $ext = strtolower($extension);
        if ($dataset === self::DATASET_FULL && $ext !== 'xlsx') {
            throw ValidationException::withMessages(['file' => 'El respaldo completo multi-hoja debe ser un archivo Excel (.xlsx).']);
        }

        $sheetsData = $this->readSpreadsheet($filePath, $ext);

        return DB::transaction(function () use ($dataset, $sheetsData) {
            $summary = ['created' => 0, 'updated' => 0, 'sheets' => []];

            if ($dataset === self::DATASET_FULL) {
                $importOrder = [self::DATASET_CATEGORIES, self::DATASET_KITS, self::DATASET_PACKAGES];
                $foundAny = false;

                foreach ($importOrder as $sheetName) {
                    if (! isset($sheetsData[$sheetName])) {
                        continue;
                    }
                    $foundAny = true;
                    $res = $this->importSingleSheet($sheetName, $sheetsData[$sheetName]);
                    $summary['created'] += $res['created'];
                    $summary['updated'] += $res['updated'];
                    $summary['sheets'][$sheetName] = $res;
                }

                if (! $foundAny) {
                    throw ValidationException::withMessages([
                        'file' => 'El libro Excel debe contener hojas llamadas "categories", "product_kits" o "solution_packages".',
                    ]);
                }

                return $summary;
            }

            // Para archivo individual: toma la hoja con el mismo nombre o la primera hoja disponible
            $rows = $sheetsData[$dataset] ?? reset($sheetsData);
            if ($rows === false) {
                throw ValidationException::withMessages(['file' => 'El archivo está vacío o no contiene filas válidas.']);
            }

            $res = $this->importSingleSheet($dataset, $rows, $dataset);
            $summary['created'] = $res['created'];
            $summary['updated'] = $res['updated'];
            $summary['sheets'][$dataset] = $res;

            return $summary;
        });
    }

    /**
     * @return iterable<int, array<int, mixed>>
     */
    private function rowsForDataset(string $dataset): iterable
    {
        return match ($dataset) {
            self::DATASET_CATEGORIES => Category::orderBy('id')->get()->map(fn (Category $c) => [
                $c->name,
                $c->slug,
                $c->description ?? '',
                $c->icon ?? 'fa-video',
                $c->is_active ? 1 : 0,
            ]),
            self::DATASET_KITS => ProductKit::with('category')->orderBy('id')->get()->map(fn (ProductKit $k) => [
                $k->category?->slug ?? '',
                $k->name,
                $k->slug,
                $k->badge ?? '',
                $k->estimated_price !== null ? (float) $k->estimated_price : '',
                $k->specs_summary,
                $k->description ?? '',
                $k->image_url ?? '',
                is_array($k->features) ? implode(' | ', $k->features) : '',
                $k->includes_installation ? 1 : 0,
                $k->is_active ? 1 : 0,
            ]),
            self::DATASET_PACKAGES => SolutionPackage::orderBy('sector')->orderBy('sort_order')->orderBy('id')->get()->map(fn (SolutionPackage $p) => [
                $p->sector,
                $p->sector_tag ?? '',
                $p->sector_title ?? '',
                $p->sector_icon ?? '',
                $p->card_style ?: 'dark',
                $p->title,
                $p->short_description ?? '',
                $p->whatsapp_name,
                $p->whatsapp_details ?? '',
                $p->price_label ?: 'Consultar',
                $p->image_url ?? '',
                (int) $p->sort_order,
                $p->is_active ? 1 : 0,
            ]),
            self::DATASET_LEADS => QuoteLead::with('productKit')->latest()->get()->map(fn (QuoteLead $l) => [
                $l->id,
                $l->productKit?->name ?? 'Cotización Personalizada',
                $l->customer_name ?? '',
                $l->customer_phone ?? '',
                $l->property_type ?? '',
                $l->camera_count ?? '',
                $l->requires_installation ?? '',
                $l->extra_services ?? '',
                $l->status,
                $l->created_at?->format('Y-m-d H:i:s') ?? '',
            ]),
            default => [],
        };
    }

    /**
     * Lee un archivo .xlsx o .csv y devuelve un arreglo indexado por nombre de hoja en minúsculas.
     *
     * @return array<string, array<int, array<int, mixed>>>
     */
    private function readSpreadsheet(string $filePath, string $ext): array
    {
        if ($ext === 'xlsx') {
            $reader = new XlsxReader();
        } else {
            $options = new CsvReaderOptions();
            $options->FIELD_DELIMITER = $this->detectCsvDelimiter($filePath);
            $reader = new CsvReader($options);
        }

        $reader->open($filePath);
        $sheets = [];

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                $sheetKey = strtolower(trim($sheet->getName()));
                $rows = [];
                foreach ($sheet->getRowIterator() as $row) {
                    $cells = $row->toArray();
                    if ($this->isRowEmpty($cells)) {
                        continue;
                    }
                    $rows[] = $cells;
                }
                if (! empty($rows)) {
                    $sheets[$sheetKey] = $rows;
                }
            }
        } finally {
            $reader->close();
        }

        return $sheets;
    }

    private function detectCsvDelimiter(string $filePath): string
    {
        $handle = @fopen($filePath, 'rb');
        if (! $handle) {
            return ',';
        }

        $firstLine = fgets($handle) ?: '';
        fclose($handle);

        return substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
    }

    private function isRowEmpty(array $cells): bool
    {
        foreach ($cells as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    /**
     * @param array<int, array<int, mixed>> $rows
     * @return array{created: int, updated: int}
     */
    private function importSingleSheet(string $dataset, array $rows, ?string $sheetLabel = null): array
    {
        $label = $sheetLabel ?? $dataset;
        if (count($rows) < 2) {
            throw ValidationException::withMessages([
                'file' => "La hoja '{$label}' debe incluir encabezados y al menos una fila de datos.",
            ]);
        }

        $rawHeaders = array_shift($rows);
        $headers = array_map(function ($h, $idx) {
            $clean = trim((string) $h);
            if ($idx === 0) {
                $clean = preg_replace('/^\xEF\xBB\xBF/', '', $clean) ?? $clean;
            }

            return strtolower($clean);
        }, $rawHeaders, array_keys($rawHeaders));

        return match ($dataset) {
            self::DATASET_CATEGORIES => $this->importCategories($headers, $rows, $label),
            self::DATASET_KITS => $this->importProductKits($headers, $rows, $label),
            self::DATASET_PACKAGES => $this->importSolutionPackages($headers, $rows, $label),
            default => ['created' => 0, 'updated' => 0],
        };
    }

    private function mapRow(array $headers, array $row): array
    {
        $assoc = [];
        foreach ($headers as $index => $key) {
            if ($key === '') {
                continue;
            }
            $assoc[$key] = $row[$index] ?? null;
        }

        return $assoc;
    }

    /**
     * @return array{created: int, updated: int}
     */
    private function importCategories(array $headers, array $rows, string $label): array
    {
        if (! in_array('name', $headers, true)) {
            throw ValidationException::withMessages(['file' => "En '{$label}' falta la columna obligatoria 'name'."]);
        }

        $created = 0;
        $updated = 0;

        foreach ($rows as $i => $rawRow) {
            $line = $i + 2;
            $data = $this->mapRow($headers, $rawRow);
            $name = trim((string) ($data['name'] ?? ''));

            if ($name === '') {
                throw ValidationException::withMessages(['file' => "Hoja '{$label}', fila {$line}: el campo 'name' es obligatorio."]);
            }

            $slug = Str::slug(trim((string) ($data['slug'] ?? '')) ?: $name);
            $existing = Category::where('slug', $slug)->first();

            $payload = [
                'name' => Str::limit($name, 100, ''),
                'description' => $this->nullableString($data['description'] ?? null),
                'icon' => Str::limit(trim((string) ($data['icon'] ?? '')) ?: 'fa-video', 60, ''),
                'is_active' => $this->parseBool($data['is_active'] ?? true, true),
            ];

            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                Category::create($payload + ['slug' => Str::limit($slug, 120, '')]);
                $created++;
            }
        }

        return ['created' => $created, 'updated' => $updated];
    }

    /**
     * @return array{created: int, updated: int}
     */
    private function importProductKits(array $headers, array $rows, string $label): array
    {
        foreach (['category_slug', 'name', 'specs_summary'] as $required) {
            if (! in_array($required, $headers, true)) {
                throw ValidationException::withMessages(['file' => "En '{$label}' falta la columna obligatoria '{$required}'."]);
            }
        }

        $categoriesBySlug = Category::all()->keyBy(fn (Category $c) => strtolower($c->slug));
        $categoriesByName = Category::all()->keyBy(fn (Category $c) => strtolower($c->name));

        $created = 0;
        $updated = 0;

        foreach ($rows as $i => $rawRow) {
            $line = $i + 2;
            $data = $this->mapRow($headers, $rawRow);

            $catInput = trim((string) ($data['category_slug'] ?? ''));
            $name = trim((string) ($data['name'] ?? ''));
            $specs = trim((string) ($data['specs_summary'] ?? ''));

            if ($catInput === '' || $name === '' || $specs === '') {
                throw ValidationException::withMessages([
                    'file' => "Hoja '{$label}', fila {$line}: 'category_slug', 'name' y 'specs_summary' son obligatorios.",
                ]);
            }

            $category = $categoriesBySlug->get(strtolower($catInput))
                ?? $categoriesByName->get(strtolower($catInput))
                ?? (is_numeric($catInput) ? Category::find((int) $catInput) : null);

            if (! $category) {
                throw ValidationException::withMessages([
                    'file' => "Hoja '{$label}', fila {$line}: la categoría '{$catInput}' no existe (usa el slug, ej. cctv, acceso, alarmas, redes).",
                ]);
            }

            $priceRaw = trim((string) ($data['estimated_price'] ?? ''));
            $price = null;
            if ($priceRaw !== '') {
                $normalizedPrice = str_replace(['$', ',', 'MXN', ' '], '', $priceRaw);
                if (! is_numeric($normalizedPrice) || (float) $normalizedPrice < 0) {
                    throw ValidationException::withMessages([
                        'file' => "Hoja '{$label}', fila {$line}: 'estimated_price' ('{$priceRaw}') debe ser un número mayor o igual a 0.",
                    ]);
                }
                $price = round((float) $normalizedPrice, 2);
            }

            $slug = Str::slug(trim((string) ($data['slug'] ?? '')) ?: $name);
            $existing = ProductKit::where('slug', $slug)->first();

            $payload = [
                'category_id' => $category->id,
                'name' => Str::limit($name, 150, ''),
                'badge' => $this->nullableString($data['badge'] ?? null, 50),
                'estimated_price' => $price,
                'specs_summary' => $specs,
                'description' => $this->nullableString($data['description'] ?? null),
                'image_url' => $this->nullableString($data['image_url'] ?? null, 255),
                'features' => $this->parseFeatures($data['features'] ?? null),
                'includes_installation' => $this->parseBool($data['includes_installation'] ?? true, true),
                'is_active' => $this->parseBool($data['is_active'] ?? true, true),
            ];

            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                ProductKit::create($payload + ['slug' => Str::limit($slug, 180, '')]);
                $created++;
            }
        }

        return ['created' => $created, 'updated' => $updated];
    }

    /**
     * @return array{created: int, updated: int}
     */
    private function importSolutionPackages(array $headers, array $rows, string $label): array
    {
        foreach (['sector', 'title'] as $required) {
            if (! in_array($required, $headers, true)) {
                throw ValidationException::withMessages(['file' => "En '{$label}' falta la columna obligatoria '{$required}'."]);
            }
        }

        $created = 0;
        $updated = 0;

        foreach ($rows as $i => $rawRow) {
            $line = $i + 2;
            $data = $this->mapRow($headers, $rawRow);

            $sector = Str::slug(trim((string) ($data['sector'] ?? '')));
            $title = trim((string) ($data['title'] ?? ''));

            if ($sector === '' || $title === '') {
                throw ValidationException::withMessages([
                    'file' => "Hoja '{$label}', fila {$line}: 'sector' y 'title' son obligatorios.",
                ]);
            }

            $cardStyle = strtolower(trim((string) ($data['card_style'] ?? 'dark')));
            if (! in_array($cardStyle, ['dark', 'blue'], true)) {
                $cardStyle = 'dark';
            }

            $sortOrderRaw = trim((string) ($data['sort_order'] ?? '0'));
            $sortOrder = is_numeric($sortOrderRaw) && (int) $sortOrderRaw >= 0 ? (int) $sortOrderRaw : 0;

            $existing = SolutionPackage::where('sector', $sector)->where('title', $title)->first();

            $payload = [
                'sector' => Str::limit($sector, 60, ''),
                'sector_tag' => $this->nullableString($data['sector_tag'] ?? null, 80),
                'sector_title' => $this->nullableString($data['sector_title'] ?? null, 150),
                'sector_icon' => $this->nullableString($data['sector_icon'] ?? null, 60),
                'card_style' => $cardStyle,
                'title' => Str::limit($title, 150, ''),
                'short_description' => $this->nullableString($data['short_description'] ?? null, 255),
                'whatsapp_name' => $this->nullableString($data['whatsapp_name'] ?? null, 150),
                'whatsapp_details' => $this->nullableString($data['whatsapp_details'] ?? null),
                'price_label' => Str::limit(trim((string) ($data['price_label'] ?? '')) ?: 'Consultar', 60, ''),
                'image_url' => $this->nullableString($data['image_url'] ?? null, 255),
                'sort_order' => $sortOrder,
                'is_active' => $this->parseBool($data['is_active'] ?? true, true),
            ];

            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                SolutionPackage::create($payload);
                $created++;
            }
        }

        return ['created' => $created, 'updated' => $updated];
    }

    private function parseBool(mixed $value, bool $default = true): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        $normalized = strtolower(trim((string) $value));
        if ($normalized === '') {
            return $default;
        }
        if (in_array($normalized, ['1', 'true', 'si', 'sí', 'yes', 'activo', 'on'], true)) {
            return true;
        }
        if (in_array($normalized, ['0', 'false', 'no', 'inactivo', 'oculto', 'off'], true)) {
            return false;
        }

        return $default;
    }

    private function nullableString(mixed $value, ?int $maxLength = null): ?string
    {
        $trimmed = trim((string) ($value ?? ''));
        if ($trimmed === '') {
            return null;
        }

        return $maxLength ? Str::limit($trimmed, $maxLength, '') : $trimmed;
    }

    /**
     * @return array<int, string>
     */
    private function parseFeatures(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map('trim', $value)));
        }

        $raw = trim((string) ($value ?? ''));
        if ($raw === '') {
            return [];
        }

        if (str_starts_with($raw, '[')) {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
        }

        $parts = preg_split('/\s*\|\s*|\R+/', $raw) ?: [];

        return array_values(array_filter(array_map('trim', $parts)));
    }
}
