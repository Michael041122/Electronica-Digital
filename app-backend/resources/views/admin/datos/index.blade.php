@extends('layouts.admin')

@section('title', 'Importar y Exportar BD | Electrónica Digital MX')
@section('page-title', 'Respaldo, Importación y Exportación (Excel / CSV)')

@section('styles')
<style>
    .data-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
    }

    .backup-banner {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(37, 99, 235, 0.08) 100%);
        border: 1px solid var(--admin-border);
        border-left: 4px solid var(--admin-emerald);
        border-radius: 12px;
        padding: 1.4rem 1.6rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .backup-banner h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.12rem;
        font-weight: 800;
        color: var(--admin-dark);
        margin-bottom: 0.25rem;
    }

    .backup-banner p {
        font-size: 0.84rem;
        color: var(--admin-muted);
        max-width: 720px;
        line-height: 1.45;
    }

    .form-group {
        margin-bottom: 1.1rem;
    }

    .form-label {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--admin-dark);
        margin-bottom: 0.45rem;
    }

    .form-control {
        width: 100%;
        padding: 0.65rem 0.85rem;
        border-radius: 8px;
        border: 1px solid var(--admin-border);
        background: var(--admin-bg);
        color: var(--admin-text);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.86rem;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--admin-blue);
    }

    .alert-error {
        background: rgba(239, 68, 68, 0.08);
        border: 1px solid rgba(239, 68, 68, 0.28);
        color: #DC2626;
        padding: 0.9rem 1.25rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        font-size: 0.86rem;
        font-weight: 600;
    }

    .dataset-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.75rem;
        padding: 0.9rem 0;
        border-bottom: 1px solid var(--admin-border);
    }

    .dataset-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .dataset-meta strong {
        display: block;
        font-size: 0.9rem;
        color: var(--admin-dark);
    }

    .dataset-meta small {
        display: block;
        font-size: 0.78rem;
        color: var(--admin-muted);
        margin-top: 2px;
    }

    .dataset-actions {
        display: flex;
        gap: 0.45rem;
        flex-wrap: wrap;
    }

    .btn-emerald {
        background: #059669;
        color: #FFFFFF;
    }

    .btn-emerald:hover {
        background: #047857;
    }

    .rules-list {
        margin-top: 1rem;
        padding-left: 1.15rem;
        font-size: 0.8rem;
        color: var(--admin-muted);
        line-height: 1.6;
    }

    @media (max-width: 1024px) {
        .data-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
    @if($errors->any())
        <div class="alert-error">
            <i class="fa-solid fa-triangle-exclamation"></i>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="backup-banner">
        <div>
            <h3><i class="fa-solid fa-database"></i> Respaldo Portable Completo en Excel (.xlsx)</h3>
            <p>
                Descarga toda la información operativa (categorías, kits, soluciones a tu medida y prospectos) en un solo libro Excel multi-hoja.
                También puedes subir ese mismo libro para restaurar o actualizar tu catálogo sin depender de herramientas externas.
            </p>
        </div>
        <a href="{{ route('admin.datos.export', ['dataset' => 'full_backup', 'format' => 'xlsx']) }}" class="btn btn-emerald">
            <i class="fa-solid fa-file-excel"></i> Descargar Respaldo Completo (.xlsx)
        </a>
    </div>

    <div class="data-grid">
        <!-- Exportar por Tabla -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-cloud-arrow-down"></i> Exportar Datos y Plantillas
                </h3>
            </div>

            @foreach($datasets as $key => $info)
                @continue($key === 'full_backup')
                <div class="dataset-item">
                    <div class="dataset-meta">
                        <strong>
                            {{ $info['label'] }}
                            <span class="badge badge-blue" style="margin-left: 0.35rem;">{{ $counts[$key] ?? 0 }} registros</span>
                        </strong>
                        <small>{{ $info['description'] }}</small>
                    </div>
                    <div class="dataset-actions">
                        <a href="{{ route('admin.datos.export', ['dataset' => $key, 'format' => 'xlsx']) }}" class="btn btn-primary btn-sm" title="Exportar en Excel">
                            <i class="fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('admin.datos.export', ['dataset' => $key, 'format' => 'csv']) }}" class="btn btn-secondary btn-sm" title="Exportar en CSV UTF-8">
                            <i class="fa-solid fa-file-csv"></i> CSV
                        </a>
                        @if($info['importable'])
                            <a href="{{ route('admin.datos.template', ['dataset' => $key, 'format' => 'xlsx']) }}" class="btn btn-secondary btn-sm" title="Descargar plantilla de ejemplo">
                                <i class="fa-solid fa-table"></i> Plantilla
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Importar desde Excel o CSV -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Importar / Actualizar desde Archivo
                </h3>
            </div>

            <form action="{{ route('admin.datos.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="dataset" class="form-label">¿Qué deseas importar?</label>
                    <select name="dataset" id="dataset" class="form-control" required>
                        <option value="product_kits" {{ old('dataset') === 'product_kits' ? 'selected' : '' }}>Kits de Seguridad (.xlsx o .csv)</option>
                        <option value="solution_packages" {{ old('dataset') === 'solution_packages' ? 'selected' : '' }}>Paquetes a tu Medida (.xlsx o .csv)</option>
                        <option value="categories" {{ old('dataset') === 'categories' ? 'selected' : '' }}>Categorías (.xlsx o .csv)</option>
                        <option value="full_backup" {{ old('dataset') === 'full_backup' ? 'selected' : '' }}>Respaldo Completo Multi-hoja (.xlsx)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="file" class="form-label">Archivo Excel (.xlsx) o CSV (.csv)</label>
                    <input type="file" name="file" id="file" class="form-control" accept=".xlsx,.csv" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fa-solid fa-upload"></i> Validar e Importar a Base de Datos
                </button>
            </form>

            <ul class="rules-list">
                <li><strong>Sin duplicados (Upsert):</strong> si el <code>slug</code> del kit/categoría (o <code>sector + title</code> en paquetes) ya existe, actualiza sus datos; si no existe, crea el registro.</li>
                <li><strong>Seguridad transaccional:</strong> si una fila tiene error (por ejemplo una categoría inexistente o precio inválido), no se guarda nada parcial y se te indica la fila exacta.</li>
                <li><strong>Tip para Excel en español:</strong> los CSV exportados incluyen BOM UTF-8 (respetan acentos y ñ) y al importar se detectan automáticamente comas <code>,</code> o punto y coma <code>;</code>.</li>
            </ul>
        </div>
    </div>
@endsection
