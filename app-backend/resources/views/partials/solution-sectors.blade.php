@php
    $footerClass = 'btn-sector-dark';
@endphp

@forelse($solutionSectors as $sectorKey => $packages)
    @php
        $first = $packages->first();
        $isBlue = ($first->card_style ?? 'dark') === 'blue';
        $footerClass = $isBlue ? 'btn-sector-light' : 'btn-sector-dark';
    @endphp

    <div class="sector-card {{ $isBlue ? 'blue' : 'dark' }}">
        <div class="sector-card-header">
            <div class="sector-icon"><i class="fa-solid {{ $first->sector_icon ?: 'fa-shield-halved' }}"></i></div>
            @if(!empty($first->sector_tag))
                <span class="sector-tag">{{ $first->sector_tag }}</span>
            @endif
            <h3>{{ $first->sector_title ?: Str::headline($sectorKey) }}</h3>
        </div>
        <div class="sector-card-body">
            @foreach($packages as $pkg)
                <div class="package-line"
                     role="button"
                     tabindex="0"
                     data-wa-name="{{ $pkg->whatsapp_name }}"
                     data-wa-price="{{ $pkg->price_label }}"
                     data-wa-details="{{ $pkg->whatsapp_details ?? '' }}">
                    <div class="package-line-main">
                        @if($pkg->image_src)
                            <img src="{{ $pkg->image_src }}" alt="{{ $pkg->title }}" class="package-line-thumb" loading="lazy">
                        @endif
                        <div>
                            <strong>{{ $pkg->title }}</strong>
                            @if($pkg->short_description)
                                <small>{{ $pkg->short_description }}</small>
                            @endif
                        </div>
                    </div>
                    <i class="fa-solid fa-chevron-right"></i>
                </div>
            @endforeach
        </div>
        <div class="sector-card-footer">
            <a href="#cotizador" class="btn {{ $footerClass }}">Ver detalles y paquetes <i class="fa-solid fa-arrow-right"></i></a>
        </div>
    </div>
@empty
    <div class="text-center" style="grid-column: 1 / -1; padding: 2rem;">
        <p>No hay paquetes registrados en este momento.</p>
    </div>
@endforelse
