<script>
(function () {
    const form = document.querySelector('.editor-form form');
    if (!form) return;

    let uploadedImageUrl = null;
    const DEFAULT_IMG = 'https://images.unsplash.com/photo-1557597774-9d273605dfa9?auto=format&fit=crop&w=600&q=80';

    function field(name) { return form.querySelector('[name="' + name + '"]'); }
    function val(name) { const el = field(name); return el ? el.value.trim() : ''; }

    function formatMoney(n) {
        return '$' + Number(n).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MXN';
    }

    function updateKitPreview() {
        const name = val('name');
        const specs = val('specs_summary');
        const desc = val('description');
        const price = val('estimated_price');
        const badge = val('badge');

        const set = (id, text) => { const el = document.getElementById(id); if (el) el.textContent = text; };
        set('kvName', name || 'Nombre del Kit / Paquete');
        set('kvSummary', desc || specs);
        set('kvPrice', price !== '' && !isNaN(Number(price)) ? formatMoney(Number(price)) : 'A Cotizar');

        const badgeEl = document.getElementById('kvBadge');
        if (badgeEl) { badgeEl.textContent = badge; badgeEl.style.display = badge ? 'inline-block' : 'none'; }

        const catSelect = field('category_id');
        const catEl = document.getElementById('kvCategory');
        if (catSelect && catEl) {
            const opt = catSelect.selectedOptions[0];
            catEl.textContent = opt && opt.value ? opt.textContent.trim() : 'Seguridad';
        }

        const feats = val('features_text').split('\n').map(s => s.trim()).filter(Boolean);
        const list = document.getElementById('kvFeatures');
        if (list) {
            list.innerHTML = '';
            feats.forEach(f => {
                const li = document.createElement('li');
                const i = document.createElement('i');
                i.className = 'fa-solid fa-check';
                li.appendChild(i);
                li.appendChild(document.createTextNode(' ' + f));
                list.appendChild(li);
            });
        }

        const img = document.getElementById('kvImg');
        if (img) {
            const url = val('image_url');
            let src = DEFAULT_IMG;
            if (uploadedImageUrl) src = uploadedImageUrl;
            else if (url) src = (/^https?:\/\//.test(url) || url.startsWith('/')) ? url : '/storage/' + url;
            img.src = src;
        }
    }

    const imageInput = field('image_file');
    if (imageInput) {
        imageInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { uploadedImageUrl = e.target.result; updateKitPreview(); };
                reader.readAsDataURL(this.files[0]);
            } else { uploadedImageUrl = null; updateKitPreview(); }
        });
    }

    form.addEventListener('input', updateKitPreview);
    form.addEventListener('change', updateKitPreview);
    updateKitPreview();
})();
</script>
