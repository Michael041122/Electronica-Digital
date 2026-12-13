@extends('layouts.admin')

@section('title', 'Paquetes de Instalación | Electrónica Digital MX')
@section('page-title', 'Soluciones a tu Medida · Paquetes de Instalación y Equipamiento')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i class="fa-solid fa-screwdriver-wrench"></i> Paquetes de Instalación y Equipamiento
                </h3>
                <p style="font-size: 0.82rem; color: var(--admin-muted); margin-top: 0.25rem;">
                    Administra los paquetes de la sección “SOLUCIONES A TU MEDIDA”. Los activos aparecen en la página pública y cada uno se cotiza directo por WhatsApp.
                </p>
            </div>
            <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.datos.export', ['dataset' => 'solution_packages', 'format' => 'xlsx']) }}" class="btn btn-secondary">
                        <i class="fa-solid fa-file-excel"></i> Exportar Excel
                    </a>
                    <a href="{{ route('admin.datos.index') }}" class="btn btn-secondary">
                        <i class="fa-solid fa-cloud-arrow-up"></i> Importar
                    </a>
                @endif
                <a href="{{ route('admin.paquetes.create') }}" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> Registrar Nuevo Paquete
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Imagen</th>
                        <th>Paquete</th>
                        <th>Sector</th>
                        <th>Precio / Texto</th>
                        <th>Orden</th>
                        <th>Estado</th>
                        <th style="text-align: right;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paquetes as $paquete)
                        <tr>
                            <td>
                                @if($paquete->image_src)
                                    <img src="{{ $paquete->image_src }}"
                                         alt="{{ $paquete->title }}"
                                         style="width: 52px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid var(--admin-border); background: var(--admin-hover);">
                                @else
                                    <div style="width: 52px; height: 40px; border-radius: 6px; background: var(--admin-hover); border: 1px solid var(--admin-border); display: flex; align-items: center; justify-content: center; color: var(--admin-muted); font-size: 0.8rem;">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $paquete->title }}</strong>
                                <small style="display: block; color: var(--admin-muted); margin-top: 2px;">
                                    {{ Str::limit($paquete->short_description, 60) }}
                                </small>
                            </td>
                            <td>
                                <span class="badge badge-blue">{{ $paquete->sector_title ?: $paquete->sector }}</span>
                                @if($paquete->sector_tag)
                                    <small style="display: block; color: var(--admin-muted); margin-top: 2px;">{{ $paquete->sector_tag }}</small>
                                @endif
                            </td>
                            <td><strong>{{ $paquete->price_label }}</strong></td>
                            <td>{{ $paquete->sort_order }}</td>
                            <td>
                                @if($paquete->is_active)
                                    <span class="badge badge-success"><i class="fa-solid fa-check"></i> Activo</span>
                                @else
                                    <span class="badge" style="background: rgba(148, 163, 184, 0.1); color: #64748B; border: 1px solid rgba(148, 163, 184, 0.2);">
                                        Oculto
                                    </span>
                                @endif
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <a href="https://wa.me/527227060068?text={{ rawurlencode("*SOLICITUD DE COTIZACIÓN - ELECTRÓNICA DIGITAL MX* 🛡️\n\n• *Kit de Interés:* {$paquete->whatsapp_name}\n• *Precio Estimado:* {$paquete->price_label}\n• *Especificaciones:* {$paquete->whatsapp_details}\n\nHola, me interesa adquirir e instalar este paquete. ¿Podrían brindarme información adicional sobre cobertura en mi zona y tiempos de instalación?") }}"
                                   target="_blank" class="btn btn-sm" style="background: rgba(37, 211, 102, 0.12); color: #059669; border: 1px solid rgba(37, 211, 102, 0.3);" title="Cotizar por WhatsApp">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </a>
                                <a href="{{ route('admin.paquetes.edit', $paquete) }}" class="btn btn-secondary btn-sm" title="Editar paquete">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.paquetes.destroy', $paquete) }}" method="POST" style="display: inline-block;" onsubmit="return confirm('¿Seguro que deseas eliminar este paquete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar paquete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 3rem 1.5rem; color: var(--admin-muted);">
                                <i class="fa-solid fa-screwdriver-wrench" style="font-size: 2rem; margin-bottom: 0.75rem; display: block; opacity: 0.5;"></i>
                                No hay paquetes registrados. Registra el primero con el botón “Registrar Nuevo Paquete”.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1rem;">{{ $paquetes->links() }}</div>
    </div>
@endsection
