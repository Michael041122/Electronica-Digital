/* ==========================================================================
   Electrónica Digital MX - JavaScript Interactivity & WhatsApp Integration
   ========================================================================== */

// Configuración del Número WhatsApp de la Empresa Electrónica Digital MX
const PHONE_WHATSAPP = '527227060068';

document.addEventListener('DOMContentLoaded', () => {
    initNavigation();
    initCategoryTabs();
    initPackageLineAccessibility();
    initCatalogSearch();
});

/* --------------------------------------------------------------------------
   1. Mobile Navigation & Sticky Header Behavior
   -------------------------------------------------------------------------- */
function initNavigation() {
    const mobileToggle = document.getElementById('mobileToggle');
    const navMenu = document.getElementById('navMenu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });
    }

    // Close mobile menu when clicking outside or clicking link
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', () => {
            if (navMenu && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
            }
        });
    });

    // Close mobile menu when clicking outside the menu or pressing Escape
    document.addEventListener('click', (e) => {
        if (navMenu && navMenu.classList.contains('active') && !navMenu.contains(e.target) && e.target !== mobileToggle) {
            navMenu.classList.remove('active');
        }
    });
    document.addEventListener('keydown', (e) => {
        if (navMenu && navMenu.classList.contains('active') && e.key === 'Escape') {
            navMenu.classList.remove('active');
        }
    });

    document.querySelectorAll('.dropdown-toggle').forEach(link => {
        link.addEventListener('click', () => {
            link.setAttribute('aria-expanded', link.getAttribute('aria-expanded') === 'true' ? 'false' : 'true');
        });
    });
}

function initPackageLineAccessibility() {
    document.querySelectorAll('.package-line').forEach(line => {
        line.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                line.click();
            }
        });
    });
}

/* --------------------------------------------------------------------------
   2. Category Filter Tabs for Products / Kits
   -------------------------------------------------------------------------- */
function initCategoryTabs() {
    const tabButtons = document.querySelectorAll('.pill-btn');
    const productCards = document.querySelectorAll('.product-item');

    tabButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Manage Active Class
            tabButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            const filterValue = button.getAttribute('data-filter');

            productCards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filterValue === 'all' || category === filterValue) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });
}

function filterCategory(catName) {
    const targetTab = document.querySelector(`.pill-btn[data-filter="${catName}"]`);
    if (targetTab) {
        targetTab.click();
    } else {
        const allTab = document.querySelector('.pill-btn[data-filter="all"]');
        if (allTab) allTab.click();
    }
}

function initCatalogSearch() {
    const searchInput = document.getElementById('catalogSearch');
    const clearBtn = document.getElementById('clearSearchBtn');
    if (!searchInput) return;

    const applyFilter = () => {
        const query = searchInput.value.trim().toLowerCase();
        if (clearBtn) {
            clearBtn.style.display = query ? 'flex' : 'none';
        }
        document.querySelectorAll('.product-item').forEach(item => {
            if (!query) {
                item.style.display = '';
                return;
            }
            item.style.display = item.textContent.toLowerCase().includes(query) ? '' : 'none';
        });
    };

    searchInput.addEventListener('input', applyFilter);

    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            applyFilter();
        });
    }
}

/* --------------------------------------------------------------------------
   3. WhatsApp Messaging & Quote Redirection Engine
   -------------------------------------------------------------------------- */

/**
 * Enviar cotización directa de un Kit o Producto al hacer click en el botón
 */
function sendWhatsAppQuote(kitTitle, price, details) {
    const message = 
`*SOLICITUD DE COTIZACIÓN - ELECTRÓNICA DIGITAL MX* 🛡️

*Kit / Producto:* ${kitTitle}
*Precio Estimado:* ${price}
*Especificaciones:* ${details}

Hola, me interesa este paquete. ¿Podrían brindarme información adicional e instalación en mi zona?`;

    const encodedMessage = encodeURIComponent(message);
    const whatsappUrl = `https://wa.me/${PHONE_WHATSAPP}?text=${encodedMessage}`;
    
    window.open(whatsappUrl, '_blank');
}

/**
 * Manejo de Formulario Personalizado del Cotizador Interactivo
 */
function handleCustomKitSubmit(event) {
    event.preventDefault();

    const property = document.getElementById('propertyType').value;
    const cameras = document.getElementById('cameraCount').value;
    const installation = document.getElementById('needInstallation').value;

    const message = 
`*COTIZACIÓN A LA MEDIDA - ELECTRÓNICA DIGITAL MX* 🛠️

*Detalles del Requerimiento:*
• *Tipo de Propiedad:* ${property}
• *Número de Cámaras:* ${cameras}
• *Instalación:* ${installation}

Hola, armé esta configuración en su sitio web. ¿Podrían apoyarme con el presupuesto exacto?`;

    const encodedMessage = encodeURIComponent(message);
    const whatsappUrl = `https://wa.me/${PHONE_WHATSAPP}?text=${encodedMessage}`;

    window.open(whatsappUrl, '_blank');
}

