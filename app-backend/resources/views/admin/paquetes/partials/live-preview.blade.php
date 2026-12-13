<aside class="editor-preview pv-scope" id="paquetePreview" aria-label="Vista previa en tiempo real">
    <div class="preview-label"><i class="fa-solid fa-eye"></i> Vista previa en vivo</div>

    <div class="sector-card dark" id="pvCard">
        <div class="sector-card-header">
            <div class="sector-icon"><i class="fa-solid fa-shield-halved" id="pvSectorIcon"></i></div>
            <span class="sector-tag" id="pvSectorTag"></span>
            <h3 id="pvSectorTitle">Sector</h3>
        </div>
        <div class="sector-card-body">
            <div class="package-line" style="cursor: default;">
                <div class="package-line-main">
                    <img id="pvThumb" class="package-line-thumb" alt="" style="display:none;">
                    <div>
                        <strong id="pvTitle">Título del paquete</strong>
                        <small id="pvShort"></small>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right"></i>
            </div>
        </div>
        <div class="sector-card-footer">
            <span class="btn btn-sector-dark" style="pointer-events:none;">Ver detalles y paquetes <i class="fa-solid fa-arrow-right"></i></span>
        </div>
    </div>

    <div class="preview-extra">
        <div class="preview-extra-row"><i class="fa-solid fa-tag"></i> <span id="pvPrice">Consultar</span></div>
        <div class="preview-extra-row"><i class="fa-brands fa-whatsapp"></i> <span id="pvWaName"></span></div>
        <div class="preview-extra-row preview-muted" id="pvWaDetails"></div>
    </div>
</aside>
