@php
    $paquete = $paquete ?? null;
    $sectors = $sectors ?? collect();
    $selectedSector = old('sector', $paquete->sector ?? (optional($sectors->first())->sector ?? '__new'));
    $haySectores = $sectors->isNotEmpty();
@endphp

<div class="form-grid">
    <div class="form-group full">
        <label class="form-label">Título del Paquete *</label>
        <input type="text" name="title" class="form-input" value="{{ old('title', $paquete->title ?? '') }}" placeholder="Ej. Básico — 2 cámaras" required autofocus>
        <span class="form-hint">Solo el título es obligatorio. Todo lo demás tiene valores sugeridos.</span>
    </div>

    <div class="form-group full">
        <label class="form-label">Descripción breve</label>
        <input type="text" name="short_description" class="form-input" value="{{ old('short_description', $paquete->short_description ?? '') }}" placeholder="Ej. Casas pequeñas · 1 zona crítica" maxlength="255">
    </div>

    <div class="form-group">
        <label class="form-label">Sector / tarjeta donde va el paquete</label>
        <select name="sector" class="form-input" id="sectorSelect">
            @foreach($sectors as $s)
                <option value="{{ $s->sector }}"
                        data-tag="{{ $s->sector_tag }}"
                        data-title="{{ $s->sector_title }}"
                        data-icon="{{ $s->sector_icon }}"
                        data-style="{{ $s->card_style }}"
                        {{ $selectedSector === $s->sector ? 'selected' : '' }}>
                    {{ $s->sector_title ?: Str::headline($s->sector) }}
                </option>
            @endforeach
            <option value="__new" {{ $selectedSector === '__new' || !$haySectores ? 'selected' : '' }}>+ Crear nuevo sector...</option>
        </select>
        <div id="newSectorWrap" style="display:none; margin-top: 0.5rem;">
            <input type="text" name="sector_new" class="form-input" value="{{ old('sector_new') }}" placeholder="Nombre del nuevo sector, ej. Acceso Vehicular" maxlength="60">
            <span class="form-hint">Se guarda como tarjeta nueva. La etiqueta, ícono y estilo pueden ajustarse abajo.</span>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Texto de precio / cotización</label>
        <input type="text" name="price_label" class="form-input" value="{{ old('price_label', $paquete->price_label ?? 'Consultar') }}" placeholder="Consultar" maxlength="60">
    </div>

    <div class="form-group full">
        <label class="form-label">Qué se envía por WhatsApp (especificaciones)</label>
        <textarea name="whatsapp_details" rows="2" class="form-input" placeholder="Ej. 2 Cámaras + DVR + Disco 1TB + Instalación. Si se deja vacío, usa la descripción breve.">{{ old('whatsapp_details', $paquete->whatsapp_details ?? '') }}</textarea>
    </div>

    <div class="form-group full">
        <label class="form-label">Imagen del paquete</label>
        <div style="display: flex; flex-wrap: wrap; gap: 1rem; align-items: flex-start;">
            <div style="flex: 1 1 240px;">
                <input type="file" name="image_file" class="form-input" accept="image/png, image/jpeg, image/jpg, image/webp" onchange="previewImage(this)">
                <span class="form-hint">Sube una foto (JPG, PNG o WebP, máx. 4 MB).</span>
            </div>
            <div>
                @if($paquete && $paquete->image_src)
                    <img src="{{ $paquete->image_src }}" alt="Imagen actual" class="image-preview" id="currentImage">
                @endif
                <img id="imagePreview" class="image-preview" style="display:none;">
            </div>
        </div>
    </div>
</div>

<details class="advanced-options" style="margin-bottom: 1.5rem; border: 1px solid var(--admin-border); border-radius: 8px; padding: 1rem;">
    <summary style="cursor: pointer; font-weight: 600; font-size: 0.9rem; color: var(--admin-dark);">
        <i class="fa-solid fa-sliders"></i> Opciones avanzadas (etiqueta de sector, ícono, orden, imagen por URL...)
    </summary>
    <div class="form-grid" style="margin-top: 1rem;">
        <div class="form-group">
            <label class="form-label">Nombre para WhatsApp</label>
            <input type="text" name="whatsapp_name" class="form-input" value="{{ old('whatsapp_name', $paquete->whatsapp_name ?? '') }}" placeholder="Si se deja vacío, usa el título" maxlength="150">
        </div>

        <div class="form-group">
            <label class="form-label">Etiqueta del sector</label>
            <input type="text" name="sector_tag" class="form-input" id="sectorTagInput" value="{{ old('sector_tag', $paquete->sector_tag ?? '') }}" placeholder="Ej. SERVICIO RESIDENCIAL" maxlength="80">
        </div>

        <div class="form-group">
            <label class="form-label">Título de la tarjeta (sector)</label>
            <input type="text" name="sector_title" class="form-input" id="sectorTitleInput" value="{{ old('sector_title', $paquete->sector_title ?? '') }}" placeholder="Ej. Cámaras para Hogar" maxlength="150">
        </div>

        <div class="form-group">
            <label class="form-label">Ícono de la tarjeta (FontAwesome)</label>
            <input type="text" name="sector_icon" class="form-input" id="sectorIconInput" value="{{ old('sector_icon', $paquete->sector_icon ?? '') }}" placeholder="Ej. fa-house-shield" maxlength="60">
            <span class="form-hint"><a href="https://fontawesome.com/icons" target="_blank" rel="noopener">Ver íconos</a>, por ejemplo <code>fa-store</code>.</span>
        </div>

        <div class="form-group">
            <label class="form-label">Estilo de tarjeta</label>
            <select name="card_style" class="form-input" id="cardStyleInput">
                <option value="dark" {{ old('card_style', $paquete->card_style ?? 'dark') == 'dark' ? 'selected' : '' }}>Oscura</option>
                <option value="blue" {{ old('card_style', $paquete->card_style ?? 'dark') == 'blue' ? 'selected' : '' }}>Azul</option>
            </select>
        </div>

        <div class="form-group">
            <label class="form-label">Orden dentro del sector</label>
            <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', $paquete->sort_order ?? '') }}" min="0" placeholder="Automático">
        </div>

        <div class="form-group">
            <label class="form-checkbox">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $paquete->is_active ?? true) ? 'checked' : '' }}>
                <span>Visible en la página pública</span>
            </label>
        </div>

        <div class="form-group full">
            <label class="form-label">O imagen por URL</label>
            <input type="text" name="image_url" class="form-input" value="{{ old('image_url', $paquete->image_url ?? '') }}" placeholder="https://images.unsplash.com/...">
            @if($paquete)
                <label class="form-checkbox" style="margin-top: 0.4rem;">
                    <input type="checkbox" name="remove_image" value="1">
                    <span>Quitar imagen actual</span>
                </label>
            @endif
        </div>
    </div>
</details>

