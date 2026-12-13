@extends('layouts.admin')

@section('title', 'Nuevo Paquete | Electrónica Digital MX')
@section('page-title', 'Registrar Nuevo Paquete de Instalación')

@section('styles')
    @include('admin.paquetes.partials.form-styles')
@endsection

@section('content')
    <div class="editor-layout">
        <div class="editor-form">
            <div class="card">
                <form action="{{ route('admin.paquetes.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('admin.paquetes.partials.form', ['paquete' => null])
                    <div style="display:flex; gap:1rem;">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Guardar Paquete</button>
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
