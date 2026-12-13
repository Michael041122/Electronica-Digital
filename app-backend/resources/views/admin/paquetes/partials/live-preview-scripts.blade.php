<script>
(function () {
    const form = document.querySelector('.editor-form form');
    if (!form) return;

    const select = document.getElementById('sectorSelect');
    const newWrap = document.getElementById('newSectorWrap');
    const tagInput = document.getElementById('sectorTagInput');
    const titleInput = document.getElementById('sectorTitleInput');
    const iconInput = document.getElementById('sectorIconInput');
    const styleInput = document.getElementById('cardStyleInput');
    const imagePreview = document.getElementById('imagePreview');

    let uploadedImageUrl = null;

    function field(name) {
        return form.querySelector('[name="' + name + '"]');
    }

    function val(name) {
        const el = field(name);
        return el ? el.value.trim() : '';
    }

    function slugify(text) {
        return text.toString().toLowerCase().trim()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    }

    window.previewImage = function (input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                uploadedImageUrl = e.target.result;
                if (imagePreview) { imagePreview.src = e.target.result; imagePreview.style.display = 'block'; }
                updatePaquetePreview();
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            uploadedImageUrl = null;
            if (imagePreview) imagePreview.style.display = 'none';
            updatePaquetePreview();
        }
    };

    function currentImageSrc() {
        const remove = field('remove_image');
        if (remove && remove.checked) return null;
        if (uploadedImageUrl) return uploadedImageUrl;
        const url = val('image_url');
        if (url) {
            if (/^https?:\/\//.test(url) || url.startsWith('/')) return url;
            return '/storage/' + url;
        }
        const current = document.getElementById('currentImage');
        return current ? current.getAttribute('src') : null;
    }

    function updatePaquetePreview() {
        const card = document.getElementById('pvCard');
        const title = val('title');
        const short = val('short_description');
        const sectorTag = val('sector_tag');
        const sectorTitle = val('sector_title');
        const sectorIcon = val('sector_icon');
        const style = val('card_style') || 'dark';
        const price = val('price_label') || 'Consultar';
        const waName = val('whatsapp_name') || title;
        const waDetails = val('whatsapp_details') || short;

        let sectorKey = select ? select.value : '';
        let sectorLabel;
        if (sectorKey === '__new') {
            sectorLabel = val('sector_new') || 'Nuevo sector';
        } else if (select && select.selectedOptions[0]) {
            sectorLabel = sectorTitle || select.selectedOptions[0].textContent.trim();
        } else {
            sectorLabel = sectorTitle || 'Sector';
        }

        const set = (id, text) => { const el = document.getElementById(id); if (el) el.textContent = text; };
        set('pvTitle', title || 'Título del paquete');
        set('pvShort', short);
        set('pvSectorTag', sectorTag);
        set('pvSectorTitle', sectorLabel || 'Sector');
        set('pvPrice', price);
        set('pvWaName', waName);
        set('pvWaDetails', waDetails);

        const iconEl = document.getElementById('pvSectorIcon');
        if (iconEl) iconEl.className = 'fa-solid ' + (sectorIcon || 'fa-shield-halved');

        if (card) {
            card.classList.remove('dark', 'blue');
            card.classList.add(style === 'blue' ? 'blue' : 'dark');
            const footer = card.querySelector('.btn');
            if (footer) { footer.classList.remove('btn-sector-dark', 'btn-sector-light'); footer.classList.add(style === 'blue' ? 'btn-sector-light' : 'btn-sector-dark'); }
        }

        const thumb = document.getElementById('pvThumb');
        if (thumb) {
            const src = currentImageSrc();
            if (src) { thumb.src = src; thumb.style.display = 'block'; } else { thumb.style.display = 'none'; thumb.removeAttribute('src'); }
        }
    }

    function refreshSector(fill) {
        if (!select) return;
        const opt = select.options[select.selectedIndex];
        const isNew = select.value === '__new';
        if (newWrap) newWrap.style.display = isNew ? 'block' : 'none';
        if (fill && !isNew && opt) {
            if (tagInput) tagInput.value = opt.dataset.tag || '';
            if (titleInput) titleInput.value = opt.dataset.title || '';
            if (iconInput) iconInput.value = opt.dataset.icon || '';
            if (styleInput && opt.dataset.style) styleInput.value = opt.dataset.style;
        }
    }

    if (select) {
        select.addEventListener('change', () => { refreshSector(true); updatePaquetePreview(); });
    }

    form.addEventListener('input', updatePaquetePreview);
    form.addEventListener('change', updatePaquetePreview);

    refreshSector(false);
    updatePaquetePreview();
})();
</script>
