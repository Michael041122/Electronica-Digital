<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProductKit;
use App\Models\QuoteLead;
use App\Models\SolutionPackage;
use App\Models\User;
use App\Services\SpreadsheetCatalogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Tests\TestCase;

class DataTransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_admin_can_access_data_transfer_module(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $empleado = User::factory()->create(['role' => User::ROLE_EMPLEADO]);
        $cliente = User::factory()->create(['role' => User::ROLE_CLIENTE]);

        $this->get(route('admin.datos.index'))->assertRedirect(route('login'));
        $this->actingAs($cliente)->get(route('admin.datos.index'))->assertStatus(403);
        $this->actingAs($empleado)->get(route('admin.datos.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('admin.datos.index'))->assertStatus(200);
    }

    public function test_admin_can_export_kits_csv_and_full_backup_xlsx(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $cat = Category::create(['name' => 'CCTV', 'slug' => 'cctv', 'icon' => 'fa-video']);
        ProductKit::create([
            'category_id' => $cat->id,
            'name' => 'Kit Export Test',
            'slug' => 'kit-export-test',
            'estimated_price' => 3500,
            'specs_summary' => 'DVR 4Ch + 4 Cámaras',
            'features' => ['App Móvil', 'Garantía'],
            'includes_installation' => true,
            'is_active' => true,
        ]);
        SolutionPackage::create([
            'sector' => 'residencial',
            'title' => 'Básico Hogar',
            'card_style' => 'dark',
            'price_label' => 'Consultar',
            'is_active' => true,
        ]);
        QuoteLead::create([
            'customer_name' => 'Lead Export',
            'status' => 'nuevo',
        ]);

        $csvResponse = $this->actingAs($admin)->get(route('admin.datos.export', [
            'dataset' => 'product_kits',
            'format' => 'csv',
        ]));
        $csvResponse->assertStatus(200);
        $csvPath = $csvResponse->getFile()->getPathname();
        $csvContent = file_get_contents($csvPath);
        $this->assertStringContainsString('Kit Export Test', $csvContent);
        $this->assertStringContainsString('kit-export-test', $csvContent);
        @unlink($csvPath);

        $xlsxResponse = $this->actingAs($admin)->get(route('admin.datos.export', [
            'dataset' => 'full_backup',
            'format' => 'xlsx',
        ]));
        $xlsxResponse->assertStatus(200);
        $xlsxPath = $xlsxResponse->getFile()->getPathname();

        $reader = new XlsxReader();
        $reader->open($xlsxPath);
        $sheetNames = [];
        foreach ($reader->getSheetIterator() as $sheet) {
            $sheetNames[] = $sheet->getName();
        }
        $reader->close();
        @unlink($xlsxPath);

        $this->assertSame(['categories', 'product_kits', 'solution_packages', 'quote_leads'], $sheetNames);
    }

    public function test_admin_can_import_and_upsert_kits_from_semicolon_csv(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $cat = Category::create(['name' => 'CCTV', 'slug' => 'cctv', 'icon' => 'fa-video']);
        ProductKit::create([
            'category_id' => $cat->id,
            'name' => 'Kit Existente',
            'slug' => 'kit-existente',
            'estimated_price' => 3000,
            'specs_summary' => 'Specs viejas',
            'is_active' => true,
        ]);

        $csvContent = "\xEF\xBB\xBF"
            . "category_slug;name;slug;badge;estimated_price;specs_summary;description;image_url;features;includes_installation;is_active\n"
            . "cctv;Kit Existente Actualizado;kit-existente;Oferta;3490;Specs nuevas;Desc nueva;;App móvil | 1 año;si;1\n"
            . "cctv;Kit Nuevo Importado;kit-nuevo-importado;Top;5200;DVR 8Ch + 8 Cámaras;Desc 8Ch;;Visión nocturna;1;activo\n";

        $file = UploadedFile::fake()->createWithContent('kits.csv', $csvContent);

        $response = $this->actingAs($admin)->post(route('admin.datos.import'), [
            'dataset' => 'product_kits',
            'file' => $file,
        ]);

        $response->assertRedirect(route('admin.datos.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('product_kits', [
            'slug' => 'kit-existente',
            'name' => 'Kit Existente Actualizado',
            'estimated_price' => 3490.00,
            'specs_summary' => 'Specs nuevas',
        ]);
        $this->assertDatabaseHas('product_kits', [
            'slug' => 'kit-nuevo-importado',
            'name' => 'Kit Nuevo Importado',
            'estimated_price' => 5200.00,
        ]);
        $this->assertSame(2, ProductKit::count());
    }

    public function test_admin_can_import_full_backup_xlsx_and_rolls_back_on_error(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $xlsxPath = tempnam(sys_get_temp_dir(), 'test_full_') . '.xlsx';
        $writer = new XlsxWriter();
        $writer->openToFile($xlsxPath);

        $writer->getCurrentSheet()->setName('categories');
        $writer->addRow(Row::fromValues(['name', 'slug', 'description', 'icon', 'is_active']));
        $writer->addRow(Row::fromValues(['Alarmas', 'alarmas', 'Paneles WiFi', 'fa-bell', 1]));

        $writer->addNewSheetAndMakeItCurrent()->setName('product_kits');
        $writer->addRow(Row::fromValues(['category_slug', 'name', 'slug', 'badge', 'estimated_price', 'specs_summary', 'description', 'image_url', 'features', 'includes_installation', 'is_active']));
        $writer->addRow(Row::fromValues(['alarmas', 'Kit Alarma Pro', 'kit-alarma-pro', 'Nuevo', 2990, 'Panel + 2 Sensores', 'Sin rentas', '', 'WiFi | Sirena', 1, 1]));

        $writer->addNewSheetAndMakeItCurrent()->setName('solution_packages');
        $writer->addRow(Row::fromValues(['sector', 'sector_tag', 'sector_title', 'sector_icon', 'card_style', 'title', 'short_description', 'whatsapp_name', 'whatsapp_details', 'price_label', 'image_url', 'sort_order', 'is_active']));
        $writer->addRow(Row::fromValues(['comercial', 'COMERCIO', 'Cámaras Comercio', 'fa-store', 'blue', 'Paquete Local', '4 Cámaras', 'Paquete Local', '4 Cámaras HD', 'Consultar', '', 10, 1]));
        $writer->close();

        $upload = new UploadedFile($xlsxPath, 'respaldo.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

        $this->actingAs($admin)->post(route('admin.datos.import'), [
            'dataset' => SpreadsheetCatalogService::DATASET_FULL,
            'file' => $upload,
        ])->assertRedirect(route('admin.datos.index'))->assertSessionHas('success');

        @unlink($xlsxPath);

        $this->assertDatabaseHas('categories', ['slug' => 'alarmas']);
        $this->assertDatabaseHas('product_kits', ['slug' => 'kit-alarma-pro']);
        $this->assertDatabaseHas('solution_packages', ['sector' => 'comercial', 'title' => 'Paquete Local']);

        // Validar rollback transaccional ante error en segunda fila
        $badCsv = "category_slug,name,slug,estimated_price,specs_summary\n"
            . "alarmas,Kit Temporal,kit-temporal,1000,Specs\n"
            . "categoria-inexistente,Kit Roto,kit-roto,1000,Specs\n";

        $badFile = UploadedFile::fake()->createWithContent('bad_kits.csv', $badCsv);

        $this->actingAs($admin)->post(route('admin.datos.import'), [
            'dataset' => 'product_kits',
            'file' => $badFile,
        ])->assertSessionHasErrors('file');

        $this->assertDatabaseMissing('product_kits', ['slug' => 'kit-temporal']);
    }
}
