# =====================================================================
# Guía de Despliegue Gratuito y Mantenimiento
# Sistema Web de Gestión y Difusión para Electrónica Digital MX
# Residencia Profesional - TESSFP
# =====================================================================

## 1. Opciones Recomendadas de Hospedaje Gratuito (Render / Railway)

Para cumplir con lo estipulado en tu Anteproyecto (Tabla 1: Servidor web *Render* / *Vercel*):

### Opción A: Despliegue 100% Gratuito en Render + TiDB Cloud Serverless (Recomendada)
1. **Crea la Base de Datos MySQL gratuita (sin tarjeta):**
   - Crea una cuenta gratuita en **TiDB Cloud** (`tidbcloud.com`) y crea un clúster **Starter / Serverless** (5 GiB gratis, compatible con MySQL).
   - En el panel de TiDB Cloud, copia los datos de conexión:
     - `DB_HOST` (ej. `gateway01.us-west-2.prod.aws.tidbcloud.com`)
     - `DB_PORT`: `4000`
     - `DB_DATABASE`: `test` (o el nombre de tu base creada en TiDB)
     - `DB_USERNAME` y `DB_PASSWORD`
     - `MYSQL_ATTR_SSL_CA`: `/etc/ssl/certs/ca-certificates.crt`
2. **Sube tu proyecto a GitHub** (`git add .`, `git commit`, `git push`).
3. **Despliega en Render.com:**
   - Entra a [Render.com](https://render.com) → **New +** → **Blueprint** (o **Web Service** con Docker) y selecciona tu repositorio `ElectronicaDigital`.
   - Render leerá automáticamente `render.yaml`, `app-backend/Dockerfile` y `app-backend/docker-entrypoint.sh`.
   - Cuando Render te solicite las variables marcadas con `sync: false`, pega `DB_HOST`, `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD` de TiDB Cloud (y actualiza `APP_URL` con tu URL final `https://tu-servicio.onrender.com`).
4. **Respaldos y carga masiva en producción:**
   - Desde el panel `/admin/datos` (**Importar / Exportar BD**), puedes descargar un respaldo completo en Excel (`.xlsx` multi-hoja) o CSV en cualquier momento, y cargar nuevos kits o paquetes sin usar consola ni phpMyAdmin.
   - *Nota sobre imágenes en plan gratuito:* Como el plan `free` de Render no incluye disco persistente, se recomienda usar URLs externas en el campo **URL de Imagen** al dar de alta kits o paquetes en producción.

---

## 2. Buenas Prácticas de Reutilización de Código Aplicadas

### En el Frontend:
- **Plantilla Maestra (`resources/views/layouts/app.blade.php`)**: Toda la cabecera, navegación con dropdown, CDN de iconos, scripts base y pie de página con datos de Toluca están centralizados en un único archivo. Ninguna otra vista duplica código de layout.
- **Componentes Blade (`<x-product-card :kit="$kit" />`)**: Cada kit o producto cotizable se renderiza mediante un único componente reutilizable en `resources/views/components/product-card.blade.php`. Si mañana cambias el diseño de una tarjeta de kit o el botón de cotización, se actualiza automáticamente en todo el sistema.
- **Módulo JavaScript Centralizado (`public/js/script.js`)**: Las funciones de filtrado y generación de mensajes hacia WhatsApp (`sendWhatsAppQuote`) están encapsuladas y reciben parámetros dinámicos sin duplicar lógica en el HTML.

### En el Backend:
- **Modelos Eloquent Relacionales**: `Category`, `ProductKit`, `Service` y `QuoteLead` manejan relaciones relacionales limpias (`hasMany`, `belongsTo`) evitando consultas SQL manuales repetitivas.
- **Controlador Centralizado (`HomeController`)**: Una sola consulta procesa y alimenta los catálogos y categorías con eager loading (`with('category')`), reduciendo el consumo de memoria y optimizando la base de datos para servidores con recursos gratuitos (512MB RAM).
