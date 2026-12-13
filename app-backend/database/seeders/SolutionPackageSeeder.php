<?php

namespace Database\Seeders;

use App\Models\SolutionPackage;
use Illuminate\Database\Seeder;

class SolutionPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['sector' => 'residencial', 'sector_tag' => 'SERVICIO RESIDENCIAL', 'sector_title' => 'Cámaras para Hogar', 'sector_icon' => 'fa-house-shield', 'card_style' => 'dark', 'title' => 'Básico — 2 cámaras', 'short_description' => 'Casas pequeñas · 1 zona crítica', 'whatsapp_name' => 'Kit Básico - 2 Cámaras Hogar', 'whatsapp_details' => '2 Cámaras + DVR + Disco 1TB + Instalación', 'price_label' => 'Consultar'],
            ['sector' => 'residencial', 'sector_tag' => 'SERVICIO RESIDENCIAL', 'sector_title' => 'Cámaras para Hogar', 'sector_icon' => 'fa-house-shield', 'card_style' => 'dark', 'title' => 'Estándar — 4 cámaras', 'short_description' => 'Casa media · cochera + perímetro', 'whatsapp_name' => 'Kit Estándar - 4 Cámaras Hogar', 'whatsapp_details' => '4 Cámaras + DVR + Disco 1TB + Instalación', 'price_label' => 'Consultar'],
            ['sector' => 'residencial', 'sector_tag' => 'SERVICIO RESIDENCIAL', 'sector_title' => 'Cámaras para Hogar', 'sector_icon' => 'fa-house-shield', 'card_style' => 'dark', 'title' => 'Premium — 8 cámaras', 'short_description' => 'Casa grande · cobertura total', 'whatsapp_name' => 'Kit Premium - 8 Cámaras Hogar', 'whatsapp_details' => '8 Cámaras + DVR + Disco 2TB + Instalación', 'price_label' => 'Consultar'],
            ['sector' => 'residencial', 'sector_tag' => 'SERVICIO RESIDENCIAL', 'sector_title' => 'Cámaras para Hogar', 'sector_icon' => 'fa-house-shield', 'card_style' => 'dark', 'title' => 'Residencial Plus — 16+', 'short_description' => 'Residenciales · jardín y patios', 'whatsapp_name' => 'Kit Residencial Plus - 16 Cámaras', 'whatsapp_details' => '16 Cámaras + DVR/NVR + Instalación', 'price_label' => 'Consultar'],

            ['sector' => 'comercial', 'sector_tag' => 'SERVICIO COMERCIAL', 'sector_title' => 'Cámaras para Comercio', 'sector_icon' => 'fa-store', 'card_style' => 'blue', 'title' => 'Tienda — 4 cámaras', 'short_description' => 'Punto de venta + entrada', 'whatsapp_name' => 'Kit Tienda - 4 Cámaras', 'whatsapp_details' => '4 Cámaras Full HD + DVR + Monitoreo Celular', 'price_label' => 'Consultar'],
            ['sector' => 'comercial', 'sector_tag' => 'SERVICIO COMERCIAL', 'sector_title' => 'Cámaras para Comercio', 'sector_icon' => 'fa-store', 'card_style' => 'blue', 'title' => 'Oficina — 6 cámaras', 'short_description' => 'Áreas comunes + accesos', 'whatsapp_name' => 'Kit Oficina - 6 Cámaras', 'whatsapp_details' => '6 Cámaras + DVR + Disco 2TB', 'price_label' => 'Consultar'],
            ['sector' => 'comercial', 'sector_tag' => 'SERVICIO COMERCIAL', 'sector_title' => 'Cámaras para Comercio', 'sector_icon' => 'fa-store', 'card_style' => 'blue', 'title' => 'Bodega — 8 cámaras', 'short_description' => 'Perímetro + interior', 'whatsapp_name' => 'Kit Bodega - 8 Cámaras', 'whatsapp_details' => '8 Cámaras Exterior IP67 + DVR', 'price_label' => 'Consultar'],
            ['sector' => 'comercial', 'sector_tag' => 'SERVICIO COMERCIAL', 'sector_title' => 'Cámaras para Comercio', 'sector_icon' => 'fa-store', 'card_style' => 'blue', 'title' => 'Cadena — 16+ cámaras', 'short_description' => 'Multi-sucursal con monitoreo', 'whatsapp_name' => 'Kit Cadena - 16+ Cámaras', 'whatsapp_details' => '16+ Cámaras IP + NVR Corporativo', 'price_label' => 'Consultar'],

            ['sector' => 'industrial', 'sector_tag' => 'SERVICIO INDUSTRIAL', 'sector_title' => 'Sistemas Industriales', 'sector_icon' => 'fa-industry', 'card_style' => 'dark', 'title' => 'Nave — 8 cámaras', 'short_description' => 'Perímetro + área de carga', 'whatsapp_name' => 'Nave Industrial - 8 Cámaras IP', 'whatsapp_details' => '8 Cámaras IP PoE + NVR Nivel Industrial', 'price_label' => 'Consultar'],
            ['sector' => 'industrial', 'sector_tag' => 'SERVICIO INDUSTRIAL', 'sector_title' => 'Sistemas Industriales', 'sector_icon' => 'fa-industry', 'card_style' => 'dark', 'title' => 'Planta — 16 cámaras', 'short_description' => 'Producción + accesos + patios', 'whatsapp_name' => 'Planta Industrial - 16 Cámaras IP', 'whatsapp_details' => '16 Cámaras IP 4K + NVR Industrial', 'price_label' => 'Consultar'],
            ['sector' => 'industrial', 'sector_tag' => 'SERVICIO INDUSTRIAL', 'sector_title' => 'Sistemas Industriales', 'sector_icon' => 'fa-industry', 'card_style' => 'dark', 'title' => 'Industrial Premium', 'short_description' => 'Térmicas + PTZ + control acceso', 'whatsapp_name' => 'Sistema Térmico / PTZ Industrial', 'whatsapp_details' => 'Cámaras Térmicas PTZ 360 + Analítica', 'price_label' => 'Consultar'],
            ['sector' => 'industrial', 'sector_tag' => 'SERVICIO INDUSTRIAL', 'sector_title' => 'Sistemas Industriales', 'sector_icon' => 'fa-industry', 'card_style' => 'dark', 'title' => 'Centro de monitoreo', 'short_description' => 'Cuarto de control y NVR de alta capacidad', 'whatsapp_name' => 'Centro de Monitoreo NVR', 'whatsapp_details' => 'Servidor NVR + Videowall + Monitoreo', 'price_label' => 'Consultar'],

            ['sector' => 'acceso', 'sector_tag' => 'SERVICIO COMPLEMENTARIO', 'sector_title' => 'Control de Acceso', 'sector_icon' => 'fa-shield-cat', 'card_style' => 'blue', 'title' => 'Videoportero IP', 'short_description' => 'Pantalla + audio bidireccional', 'whatsapp_name' => 'Videoportero IP HD', 'whatsapp_details' => 'Frente de Calle IP + Monitor 7 pulg + App Celular', 'price_label' => 'Consultar'],
            ['sector' => 'acceso', 'sector_tag' => 'SERVICIO COMPLEMENTARIO', 'sector_title' => 'Control de Acceso', 'sector_icon' => 'fa-shield-cat', 'card_style' => 'blue', 'title' => 'Cerradura inteligente', 'short_description' => 'App + huella + código', 'whatsapp_name' => 'Cerradura Inteligente / Biométrica', 'whatsapp_details' => 'Huella Dactilar + Código + Tarjeta + App', 'price_label' => 'Consultar'],
            ['sector' => 'acceso', 'sector_tag' => 'SERVICIO COMPLEMENTARIO', 'sector_title' => 'Control de Acceso', 'sector_icon' => 'fa-shield-cat', 'card_style' => 'blue', 'title' => 'Biométrico', 'short_description' => 'Huella, rostro o tarjeta', 'whatsapp_name' => 'Biométrico de Asistencia', 'whatsapp_details' => 'Lector Huella/Rostro + Software de Asistencia', 'price_label' => 'Consultar'],
            ['sector' => 'acceso', 'sector_tag' => 'SERVICIO COMPLEMENTARIO', 'sector_title' => 'Control de Acceso', 'sector_icon' => 'fa-shield-cat', 'card_style' => 'blue', 'title' => 'Acceso vehicular', 'short_description' => 'Pluma + lector de placas', 'whatsapp_name' => 'Acceso Vehicular / Torniquetes', 'whatsapp_details' => 'Pluma Vehicular + Torniquete Lector Placas', 'price_label' => 'Consultar'],

            ['sector' => 'mantenimiento', 'sector_tag' => 'SERVICIO TÉCNICO ESPECIALIZADO', 'sector_title' => 'Mantenimiento y Reparación', 'sector_icon' => 'fa-screwdriver-wrench', 'card_style' => 'dark', 'title' => 'Mantenimiento Preventivo', 'short_description' => 'Limpieza de lentes, fuentes y DVR', 'whatsapp_name' => 'Mantenimiento Preventivo CCTV', 'whatsapp_details' => 'Limpieza óptica + ajuste enfoque + revisión fuentes y DVR', 'price_label' => 'Cotizar Visita'],
            ['sector' => 'mantenimiento', 'sector_tag' => 'SERVICIO TÉCNICO ESPECIALIZADO', 'sector_title' => 'Mantenimiento y Reparación', 'sector_icon' => 'fa-screwdriver-wrench', 'card_style' => 'dark', 'title' => 'Reparación y Diagnóstico', 'short_description' => 'Fallas de señal, video negro y fuentes', 'whatsapp_name' => 'Mantenimiento Correctivo / Reparación', 'whatsapp_details' => 'Cámaras sin video + reemplazo disco + reseteo contraseñas', 'price_label' => 'Cotizar Diagnóstico'],
            ['sector' => 'mantenimiento', 'sector_tag' => 'SERVICIO TÉCNICO ESPECIALIZADO', 'sector_title' => 'Mantenimiento y Reparación', 'sector_icon' => 'fa-screwdriver-wrench', 'card_style' => 'dark', 'title' => 'Reubicación de Equipos', 'short_description' => 'Cambio de lugar de cámaras y cables', 'whatsapp_name' => 'Reubicación y Cableado de Cámaras', 'whatsapp_details' => 'Cambio de posición + nuevo cableado estructurado protegido', 'price_label' => 'Cotizar en Sitio'],
            ['sector' => 'mantenimiento', 'sector_tag' => 'SERVICIO TÉCNICO ESPECIALIZADO', 'sector_title' => 'Mantenimiento y Reparación', 'sector_icon' => 'fa-screwdriver-wrench', 'card_style' => 'dark', 'title' => 'Pólizas de Servicio', 'short_description' => 'Planes para comercios, escuelas y naves', 'whatsapp_name' => 'Póliza Mensual / Anual para Negocios', 'whatsapp_details' => 'Visitas periódicas programadas + soporte técnico prioritario', 'price_label' => 'A Medida'],
        ];

        $order = [];
        foreach ($packages as $package) {
            $sector = $package['sector'];
            $order[$sector] = ($order[$sector] ?? 0) + 1;
            SolutionPackage::firstOrCreate(
                ['sector' => $package['sector'], 'title' => $package['title']],
                $package + ['sort_order' => $order[$sector] * 10, 'is_active' => true]
            );
        }
    }
}
