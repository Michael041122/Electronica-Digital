<style>
    .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
    .form-group { display: flex; flex-direction: column; gap: 0.4rem; }
    .form-group.full { grid-column: span 2; }
    .form-label { font-size: 0.88rem; font-weight: 600; color: var(--admin-dark); }
    .form-hint { font-size: 0.76rem; color: var(--admin-muted); }
    .form-input { padding: 0.75rem 1rem; border: 1px solid var(--admin-border); border-radius: 8px; font-size: 0.9rem; outline: none; }
    .form-input:focus { border-color: var(--admin-blue); box-shadow: 0 0 0 3px rgba(21,78,231,0.1); }
    .form-checkbox { display: flex; align-items: center; gap: 0.6rem; font-size: 0.9rem; font-weight: 500; cursor: pointer; }
    .image-preview { max-width: 220px; border-radius: 8px; border: 1px solid var(--admin-border); margin-top: 0.5rem; }
    @media (max-width: 700px) { .form-grid { grid-template-columns: 1fr; } .form-group.full { grid-column: span 1; } }

    .editor-layout { display: grid; grid-template-columns: minmax(0, 1fr) 380px; gap: 1.5rem; align-items: start; }
    .editor-form { min-width: 0; }
    .editor-preview { position: sticky; top: 90px; }
    @media (max-width: 1100px) { .editor-layout { grid-template-columns: 1fr; } .editor-preview { position: static; order: -1; } }

    .preview-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: var(--admin-muted); margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.45rem; }

    .pv-scope { --white: #FFFFFF; --brand-blue: #2563EB; }
    .pv-scope .sector-card { border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; box-shadow: 0 8px 24px rgba(10,17,31,0.12); }
    .pv-scope .sector-card.dark { background-color: #0C1524; color: var(--white); }
    .pv-scope .sector-card.blue { background-color: var(--brand-blue); color: var(--white); }
    .pv-scope .sector-card-header { padding: 1.5rem 1.25rem 0.85rem; }
    .pv-scope .sector-icon { font-size: 1.75rem; margin-bottom: 0.4rem; }
    .pv-scope .sector-tag { font-size: 0.66rem; font-weight: 800; letter-spacing: 1px; opacity: 0.75; display: block; margin-bottom: 0.2rem; }
    .pv-scope .sector-card-header h3 { font-size: 1.2rem; }
    .pv-scope .sector-card-body { padding: 0.85rem 1.25rem; flex-grow: 1; display: flex; flex-direction: column; gap: 0.6rem; }
    .pv-scope .package-line { background: rgba(255,255,255,0.08); padding: 0.85rem 1rem; min-height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: space-between; border: 1px solid rgba(255,255,255,0.05); }
    .pv-scope .package-line-main { display: flex; align-items: center; gap: 0.75rem; min-width: 0; }
    .pv-scope .package-line strong { font-size: 0.92rem; display: block; color: var(--white); letter-spacing: -0.2px; }
    .pv-scope .package-line small { font-size: 0.76rem; opacity: 0.85; display: block; color: rgba(255,255,255,0.8); }
    .pv-scope .package-line-thumb { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255,255,255,0.18); flex-shrink: 0; background: rgba(255,255,255,0.06); }
    .pv-scope .sector-card-footer { padding: 1rem 1.25rem; }
    .pv-scope .btn { display: block; text-align: center; padding: 0.7rem; border-radius: 8px; font-weight: 700; font-size: 0.82rem; }
    .pv-scope .btn-sector-dark { background: rgba(255,255,255,0.12); color: var(--white); }
    .pv-scope .btn-sector-light { background: var(--white); color: var(--brand-blue); }

    .preview-extra { margin-top: 1rem; background: var(--admin-card); border: 1px solid var(--admin-border); border-radius: 10px; padding: 0.85rem 1rem; display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.82rem; color: var(--admin-text); }
    .preview-extra-row { display: flex; align-items: center; gap: 0.5rem; }
    .preview-extra-row i { color: var(--admin-blue); width: 16px; text-align: center; }
    .preview-extra-row i.fa-whatsapp { color: #25D366; }
    .preview-muted { color: var(--admin-muted); font-size: 0.78rem; padding-left: 1.6rem; }
</style>
