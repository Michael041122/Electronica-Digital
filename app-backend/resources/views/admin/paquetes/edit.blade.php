@extends('layouts.admin')

@section('title', 'Editar Paquete | Electrónica Digital MX')
@section('page-title', 'Modificar Paquete de Instalación')

@section('styles')
    @include('admin.paquetes.partials.form-styles')
@endsection

@section('content')
    <div class="editor-layout">
        <div class="editor-form">
            <div class="card">
                <form action="{{ route('admin.paquetes.update', $paquete) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('admin.paquetes.partials.form', ['paquete' => $paquete])
                    <div style="display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar Cambios</button>
                        <a href="{{ route('admin.paquetes.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
        @include('admin.paquetes.partials.live-preview')
    </div>
@endsection

@section('scripts')
    @include('admin.paquetes.partials.live-preview-scripts')
@endsection
