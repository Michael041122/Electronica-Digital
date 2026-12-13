<style>
    .editor-layout { display: grid; grid-template-columns: minmax(0, 1fr) 380px; gap: 1.5rem; align-items: start; }
    .editor-form { min-width: 0; }
    .editor-preview { position: sticky; top: 90px; }
    @media (max-width: 1100px) { .editor-layout { grid-template-columns: 1fr; } .editor-preview { position: static; order: -1; } }

    .preview-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--admin-muted); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.45rem; }

    .pv-scope { --white: #FFFFFF; }
    .pv-kit .product-item { background: var(--admin-card); border: 1px solid var(--admin-border); border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 8px 24px rgba(10,17,31,0.10); }
    .pv-kit .product-badge-tag { position: absolute; margin: 0.75rem; background: #EF4444; color: #fff; font-size: 0.68rem; font-weight: 800; padding: 0.25rem 0.6rem; border-radius: 999px; z-index: 2; }
    .pv-kit .product-badge-tag.red { background: #DC2626; }
    .pv-kit { position: relative; }
    .pv-kit .product-img { width: 100%; aspect-ratio: 16 / 10; background: var(--admin-hover); }
    .pv-kit .product-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .pv-kit .product-info { padding: 1rem 1.1rem 1.1rem; }
    .pv-kit .product-category { font-size: 0.72rem; font-weight: 700; color: var(--admin-muted); text-transform: uppercase; letter-spacing: 0.04em; display: inline-flex; align-items: center; gap: 0.4rem; }
    .pv-kit .product-info h3 { font-size: 1.05rem; margin: 0.4rem 0; color: var(--admin-dark); }
    .pv-kit .product-summary { font-size: 0.84rem; color: var(--admin-muted); margin-bottom: 0.5rem; }
    .pv-kit .product-specs { list-style: none; padding: 0; margin: 0.5rem 0; display: flex; flex-direction: column; gap: 0.3rem; font-size: 0.8rem; color: var(--admin-text); }
    .pv-kit .product-specs li i { color: #059669; margin-right: 0.35rem; }
    .pv-kit .product-action-row { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--admin-border); }
    .pv-kit .price-box small { display: block; font-size: 0.68rem; color: var(--admin-muted); }
    .pv-kit .price-box strong { font-size: 0.95rem; color: var(--admin-dark); }
    .pv-kit .btn { display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.9rem; border-radius: 8px; font-weight: 700; font-size: 0.8rem; }
    .pv-kit .btn-product-whatsapp { background: #25D366; color: #fff; }
</style>
