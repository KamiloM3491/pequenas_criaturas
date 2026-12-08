
/* =====================================================
   PEQUEÑAS CRIATURAS
   PANEL ADMINISTRATIVO
   DESKTOP + RESPONSIVE
===================================================== */


/* =====================================================
   1. VARIABLES GENERALES
===================================================== */

:root {
    --morado: #6816b9;
    --morado-oscuro: #371080;
    --morado-claro: #a45bc4;
    --morado-suave: #f8f1fc;

    --rosa: #ff419c;
    --rosa-claro: #fff0f7;

    --azul: #438fe9;
    --azul-claro: #eff6ff;

    --verde: #48ad43;
    --verde-claro: #eff8e9;

    --naranja: #f39a00;
    --naranja-claro: #fff7e9;

    --texto: #354064;
    --texto-secundario: #7883ae;

    --blanco: #ffffff;
    --fondo: #fcfbfe;

    --borde: #eeeaf4;

    --sombra: 0 3px 15px rgba(75, 35, 120, 0.055);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 85px;
}

body.admin-body {
    width: 100%;
    min-height: 100vh;

    font-family: Arial, Helvetica, sans-serif;

    color: var(--texto);
    background: #ffffff;

    overflow-x: hidden;
}

a {
    text-decoration: none;
}

button {
    font-family: inherit;
}

.admin-layout {
    display: flex;
    width: 100%;
    min-height: 100vh;
}


/* =====================================================
   2. MENÚ LATERAL DESKTOP
===================================================== */

.admin-sidebar {
    width: 245px;
    min-width: 245px;

    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;

    display: flex;
    flex-direction: column;

    padding: 15px 10px 25px;

    background: #ffffff;

    border-right: 1px solid #f0edf4;

    z-index: 1100;
}

.sidebar-logo {
    width: 100%;
    height: 88px;

    display: flex;
    justify-content: center;
    align-items: center;

    margin-bottom: 14px;
}

.sidebar-logo img {
    width: 175px;
    max-height: 75px;

    object-fit: contain;
}

.sidebar-navigation {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.sidebar-link {
    min-height: 55px;

    display: flex;
    align-items: center;
    gap: 15px;

    padding: 0 17px;

    color: var(--texto);

    font-size: 14px;
    font-weight: 600;

    border-radius: 11px;

    transition: all 0.2s ease;
}

.sidebar-link i {
    width: 22px;

    color: var(--morado-claro);

    font-size: 19px;
    text-align: center;
}

.sidebar-link:hover {
    color: var(--morado);
    background: var(--morado-suave);
}

.sidebar-link.active {
    color: #ffffff;

    background: linear-gradient(
        120deg,
        #9652b5,
        #a25bbd
    );
}

.sidebar-link.active i {
    color: #ffffff;
}

.sidebar-decoration {
    margin-top: auto;
    padding: 15px 5px 0;

    text-align: center;
}

.sidebar-decoration > img {
    width: 190px;
    height: 180px;

    object-fit: contain;

    margin-bottom: 15px;
}

.sidebar-message {
    padding: 19px 10px;

    border: 1px solid #f9d7eb;
    border-radius: 13px;

    background: #fffafd;
}

.sidebar-message i {
    color: var(--rosa);
    font-size: 17px;
}

.sidebar-message p {
    display: inline-block;

    margin: 0 0 8px 5px;

    color: var(--morado);

    font-size: 13px;
    font-weight: 700;
    line-height: 1.5;
}

.sidebar-message span {
    display: block;
    font-size: 23px;
}


/* =====================================================
   3. CONTENIDO PRINCIPAL
===================================================== */

.admin-main {
    width: calc(100% - 245px);
    min-width: 0;

    margin-left: 245px;

    display: flex;
    flex-direction: column;
}


/* =====================================================
   4. ENCABEZADO
===================================================== */

.admin-header {
    height: 68px;
    min-height: 68px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    padding: 0 30px;

    background: #ffffff;

    border-bottom: 1px solid #f0edf4;

    box-shadow: 0 2px 8px rgba(50, 30, 80, 0.035);

    position: sticky;
    top: 0;

    z-index: 1000;
}

.header-title {
    color: var(--morado);

    font-size: 17px;
    font-weight: 700;
}

.header-user {
    display: flex;
    align-items: center;
    gap: 11px;
}

.user-avatar {
    width: 41px;
    height: 41px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 50%;

    color: var(--morado);
    background: #f4d9f1;

    font-size: 17px;
}

.user-information {
    display: flex;
    flex-direction: column;
    gap: 3px;

    margin-right: 10px;
}

.user-information strong {
    color: var(--texto);
    font-size: 12px;
}

.user-information span {
    color: var(--texto-secundario);
    font-size: 11px;
}

.logout-button {
    min-height: 39px;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;

    padding: 0 17px;

    border: 1px solid var(--rosa);
    border-radius: 9px;

    color: var(--rosa);

    font-size: 12px;
    font-weight: 600;

    transition: all 0.2s ease;
}

.logout-button:hover {
    color: #ffffff;
    background: var(--rosa);
}

.mobile-menu-button,
.mobile-brand,
.mobile-notifications {
    display: none;
}


/* =====================================================
   5. CONTENEDOR DEL DASHBOARD
===================================================== */

.admin-content {
    width: 100%;

    padding: 25px 30px 0;

    display: flex;
    flex-direction: column;
    gap: 19px;
}


/* =====================================================
   6. TÍTULO Y FECHA
===================================================== */

.dashboard-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-heading h1 {
    margin-bottom: 5px;

    color: var(--morado);

    font-size: 25px;
    font-weight: 700;
}

.dashboard-heading p {
    margin: 0;

    color: var(--texto-secundario);

    font-size: 13px;
}

.dashboard-date {
    min-height: 43px;

    display: flex;
    align-items: center;
    gap: 11px;

    padding: 0 15px;

    border: 1px solid var(--borde);
    border-radius: 11px;

    color: var(--texto);

    font-size: 12px;
}

.dashboard-date i {
    color: var(--morado);
    font-size: 15px;
}


/* =====================================================
   7. ESTADÍSTICAS PRINCIPALES
===================================================== */

.statistics-grid {
    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 18px;
}

.stat-card {
    min-height: 135px;

    display: flex;
    align-items: center;
    gap: 14px;

    padding: 17px 15px;

    border: 1px solid;
    border-radius: 13px;

    transition: transform 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
}

.stat-purple {
    background: #faf6fd;
    border-color: #e5d0f3;
    color: var(--morado);
}

.stat-orange {
    background: #fffaf1;
    border-color: #ffe2b0;
    color: var(--naranja);
}

.stat-pink {
    background: #fff7fb;
    border-color: #fbd6e8;
    color: var(--rosa);
}

.stat-blue {
    background: #f5f9ff;
    border-color: #d6e6ff;
    color: var(--azul);
}

.stat-icon {
    width: 69px;
    min-width: 69px;
    height: 69px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 50%;

    background: rgba(255, 255, 255, 0.85);

    box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.7);

    font-size: 27px;
}

.stat-information {
    min-width: 0;

    display: flex;
    flex-direction: column;
    gap: 5px;
}

.stat-information strong {
    font-size: 25px;
    font-weight: 700;
    line-height: 1.2;

    overflow-wrap: anywhere;
}

.stat-information span {
    color: var(--texto);

    font-size: 11px;
    font-weight: 600;
}

.stat-information a {
    margin-top: 10px;

    font-size: 11px;
    font-weight: 600;

    color: inherit;
}


/* =====================================================
   8. ACCESOS RÁPIDOS
===================================================== */

.quick-access-section {
    padding: 16px;

    background: #ffffff;

    border: 1px solid #eeedf3;
    border-radius: 14px;

    box-shadow: var(--sombra);
}

.section-heading {
    margin-bottom: 16px;
}

.section-heading h2 {
    display: flex;
    align-items: center;
    gap: 12px;

    margin: 0;

    color: var(--morado);

    font-size: 15px;
    font-weight: 700;
}

.section-heading h2 i {
    color: var(--morado-claro);
    font-size: 19px;
}

.quick-access-grid {
    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 18px;
}

.quick-access-card {
    min-height: 79px;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;

    padding: 10px;

    border: 1px solid;
    border-radius: 12px;

    transition: all 0.2s ease;
}

.quick-access-card:hover {
    transform: translateY(-3px);
}

.quick-access-card > span {
    font-size: 13px;
    font-weight: 600;
    line-height: 1.5;
}

.quick-icon {
    width: 47px;
    min-width: 47px;
    height: 47px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 12px;

    background: rgba(255, 255, 255, 0.75);

    font-size: 26px;
}

.quick-purple {
    color: var(--morado);
    background: #faf6fd;
    border-color: #e5d0f3;
}

.quick-orange {
    color: var(--naranja);
    background: #fffaf1;
    border-color: #ffe2b0;
}

.quick-pink {
    color: var(--rosa);
    background: #fff7fb;
    border-color: #fbd6e8;
}

.quick-blue {
    color: var(--azul);
    background: #f5f9ff;
    border-color: #d6e6ff;
}


/* =====================================================
   9. DISTRIBUCIÓN PRINCIPAL
   CONTENIDO + RECORDATORIOS
===================================================== */

.dashboard-main-grid {
    display: grid;

    grid-template-columns: minmax(0, 1fr) 270px;

    gap: 19px;

    align-items: start;
}

.dashboard-left-content {
    min-width: 0;

    display: flex;
    flex-direction: column;
    gap: 20px;
}


/* =====================================================
   10. TRES COLUMNAS CENTRALES
===================================================== */

.dashboard-columns {
    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 18px;

    min-width: 0;
}

.dashboard-panel {
    min-width: 0;

    min-height: 325px;

    display: flex;
    flex-direction: column;

    padding: 14px 12px;

    background: #ffffff;

    border: 1px solid #eeedf3;
    border-radius: 14px;

    box-shadow: var(--sombra);
}

.panel-heading {
    display: flex;
    align-items: center;

    min-height: 25px;

    margin-bottom: 13px;
}

.panel-heading h2 {
    display: flex;
    align-items: center;
    gap: 9px;

    margin: 0;

    color: var(--morado);

    font-size: 12px;
    font-weight: 700;
}

.panel-heading h2 i {
    color: var(--morado-claro);
    font-size: 17px;
}


/* =====================================================
   11. TABLA DE PEDIDOS
===================================================== */

.orders-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.admin-table {
    width: 100%;

    margin: 0;

    border-collapse: separate;
    border-spacing: 0;

    font-size: 10px;

    white-space: nowrap;
}

.admin-table thead th {
    padding: 11px 7px;

    color: #626d91;

    background: #faf9fc;

    font-size: 9px;
    font-weight: 700;

    border-top: 1px solid #f0edf4;
    border-bottom: 1px solid #f0edf4;
}

.admin-table tbody td {
    padding: 11px 7px;

    color: var(--texto);

    border-bottom: 1px solid #f0edf4;

    vertical-align: middle;
}

.admin-table tbody tr:last-child td {
    border-bottom: none;
}

.admin-table tbody tr:hover {
    background: #fdfaff;
}

.order-id {
    color: var(--morado) !important;
    font-weight: 700;
}

.order-total {
    font-weight: 700;
}

.order-status {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    padding: 5px 8px;

    border-radius: 20px;

    font-size: 9px;
    font-weight: 600;
}

.status-green {
    color: #359b35;
    background: #eaf7e5;
}

.status-orange {
    color: #d98500;
    background: #fff3dc;
}

.status-blue {
    color: #2989d8;
    background: #eaf4ff;
}

.status-pink {
    color: #e83e8c;
    background: #fff0f7;
}

.status-purple {
    color: var(--morado);
    background: #f3eafa;
}

.status-default {
    color: #7883ae;
    background: #f0f1f7;
}

.view-order-button {
    padding: 5px 8px;

    border: 1px solid var(--morado-claro);
    border-radius: 6px;

    color: var(--morado);
    background: #ffffff;

    font-size: 9px;
    font-weight: 600;

    cursor: not-allowed;
    opacity: 0.7;
}

.panel-footer-link {
    min-height: 32px;

    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;

    margin-top: auto;
    padding-top: 12px;

    color: var(--morado);

    font-size: 10px;
    font-weight: 600;
}

.panel-footer-link:hover {
    color: var(--rosa);
}


/* =====================================================
   12. PRODUCTOS MÁS VENDIDOS
===================================================== */

.best-products-list {
    display: flex;
    flex-direction: column;
}

.best-product-item {
    min-height: 62px;

    display: flex;
    align-items: center;
    gap: 9px;

    padding: 7px 0;

    border-bottom: 1px solid #f0edf4;
}

.best-product-item:last-child {
    border-bottom: none;
}

.best-product-image {
    width: 43px;
    min-width: 43px;
    height: 43px;

    display: flex;
    justify-content: center;
    align-items: center;

    overflow: hidden;

    border-radius: 9px;

    background: #fff0f7;
}

.best-product-image img {
    width: 100%;
    height: 100%;

    object-fit: cover;
}

.best-product-information {
    min-width: 0;

    display: flex;
    flex-direction: column;
    gap: 5px;
}

.best-product-information strong {
    color: var(--morado);

    font-size: 10px;
    line-height: 1.4;

    overflow-wrap: anywhere;
}

.best-product-information span {
    color: var(--texto-secundario);

    font-size: 9px;
}

.best-product-indicator {
    width: 23px;
    min-width: 23px;
    height: 23px;

    display: flex;
    justify-content: center;
    align-items: center;

    margin-left: auto;

    color: var(--verde);
    background: var(--verde-claro);

    border-radius: 50%;

    font-size: 10px;
}


/* =====================================================
   13. ESTADOS VACÍOS
===================================================== */

.empty-state {
    flex: 1;

    min-height: 145px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 11px;

    color: var(--texto-secundario);

    font-size: 11px;
    text-align: center;
}

.empty-state i {
    color: var(--morado-claro);
    font-size: 28px;
}

.empty-state p {
    margin: 0;

    line-height: 1.5;
}


/* =====================================================
   14. GRÁFICA DE VENTAS
===================================================== */

.chart-panel {
    min-height: 325px;
}

.sales-chart-placeholder {
    height: 190px;

    display: grid;
    grid-template-columns: 59px minmax(0, 1fr);

    margin-top: 8px;
}

.chart-y-axis {
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    padding: 1px 5px 0 0;

    color: var(--texto);

    font-size: 9px;
    text-align: right;
}

.chart-content {
    position: relative;

    min-width: 0;

    border-bottom: 1px solid #e9e7ee;
}

.chart-grid-lines {
    position: absolute;
    inset: 0;

    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.chart-grid-lines span {
    width: 100%;
    height: 1px;

    background: #f0edf4;
}

.chart-empty-message {
    position: absolute;
    inset: 0;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 9px;

    padding: 10px;

    color: var(--texto-secundario);

    font-size: 10px;
    text-align: center;
    line-height: 1.5;
}

.chart-empty-message i {
    color: #c88bd5;
    font-size: 28px;
}

.chart-month-labels {
    display: flex;
    justify-content: space-around;

    margin-left: 59px;
    padding-top: 8px;

    color: var(--texto);

    font-size: 9px;
}

.chart-total {
    min-height: 54px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;

    margin-top: auto;
    padding: 10px;

    border: 1px solid #e7d4f5;
    border-radius: 10px;

    background: #faf6fd;
}

.chart-total span {
    color: var(--morado);

    font-size: 11px;
    font-weight: 600;
}

.chart-total strong {
    color: var(--morado);

    font-size: 15px;
}


/* =====================================================
   15. COLUMNA DERECHA - RECORDATORIOS
===================================================== */

.dashboard-reminders {
    min-width: 0;

    padding: 17px 13px;

    background: #ffffff;

    border: 1px solid #f1d7e9;
    border-radius: 14px;

    box-shadow: var(--sombra);
}

.reminders-heading {
    margin-bottom: 18px;
}

.reminders-heading h2 {
    display: flex;
    align-items: center;
    gap: 11px;

    margin: 0;

    color: var(--morado);

    font-size: 14px;
    font-weight: 700;
}

.reminders-heading i {
    color: var(--rosa);
    font-size: 19px;
}


/* TARJETAS DE RECORDATORIOS */

.reminder-card {
    min-height: 59px;

    display: flex;
    align-items: center;
    gap: 10px;

    margin-bottom: 12px;
    padding: 9px;

    border: 1px solid;
    border-radius: 10px;
}

.reminder-icon {
    width: 38px;
    min-width: 38px;
    height: 38px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 50%;

    background: rgba(255, 255, 255, 0.85);

    font-size: 18px;
}

.reminder-card strong {
    font-size: 21px;
}

.reminder-card > span {
    font-size: 10px;
    line-height: 1.5;
}

.reminder-orange {
    color: var(--naranja);

    background: #fffaf1;
    border-color: #ffe2b0;
}

.reminder-pink {
    color: var(--rosa);

    background: #fff7fb;
    border-color: #fbd6e8;
}

.reminder-blue {
    color: var(--azul);

    background: #f5f9ff;
    border-color: #d6e6ff;
}

.reminder-blue .monthly-report-text {
    color: var(--texto);
    font-size: 11px;
    font-weight: 600;
}

.all-reminders-button {
    min-height: 35px;

    display: flex;
    justify-content: center;
    align-items: center;

    margin-top: 14px;
    padding: 8px;

    border-radius: 8px;

    color: #ffffff;

    background: linear-gradient(
        100deg,
        #f13a91,
        #e83e9a
    );

    font-size: 11px;
    font-weight: 600;

    transition: opacity 0.2s ease;
}

.all-reminders-button:hover {
    color: #ffffff;
    opacity: 0.85;
}


/* DECORACIÓN DE RECORDATORIOS */

.reminders-decoration {
    height: 115px;

    position: relative;

    display: flex;
    justify-content: center;
    align-items: flex-end;

    margin-top: 10px;
}

.reminders-decoration img {
    width: 115px;
    height: 110px;

    object-fit: contain;
}

.reminders-decoration i {
    position: absolute;
    right: 8px;
    top: 25px;

    color: #ff8cbd;
    font-size: 17px;
}


/* =====================================================
   16. MENSAJE INFORMATIVO
===================================================== */

.admin-information {
    min-height: 76px;

    display: flex;
    align-items: center;
    gap: 15px;

    padding: 16px 20px;

    border: 1px solid #cfe3ff;
    border-radius: 12px;

    background: #f3f8ff;
}

.admin-information i {
    color: var(--azul);
    font-size: 23px;
}

.admin-information p {
    margin: 0;

    color: var(--texto);

    font-size: 11px;
    line-height: 1.8;
}


/* =====================================================
   17. AYUDA Y WHATSAPP
===================================================== */

.admin-help {
    min-height: 90px;

    position: relative;

    display: flex;
    align-items: center;
    gap: 15px;

    padding: 13px 20px;

    overflow: hidden;

    border: 1px solid #f7d8e9;
    border-radius: 13px;

    background: #fff7fb;
}

.help-icon {
    width: 47px;
    min-width: 47px;
    height: 47px;

    display: flex;
    justify-content: center;
    align-items: center;

    color: #ffffff;
    background: var(--rosa);

    border-radius: 50%;

    font-size: 27px;
}

.help-information {
    display: flex;
    flex-direction: column;
    gap: 5px;

    position: relative;
    z-index: 1;
}

.help-information strong {
    color: var(--morado);

    font-size: 13px;
}

.help-information > span {
    color: var(--texto-secundario);

    font-size: 10px;
}

.help-information .help-button {
    width: fit-content;

    padding: 6px 13px;

    color: #ffffff;
    background: var(--rosa);

    border-radius: 6px;

    font-size: 10px;
    font-weight: 600;
}

.admin-help > img {
    width: 100px;
    height: 95px;

    object-fit: contain;

    margin-left: auto;
}


/* =====================================================
   18. PIE DE PÁGINA
===================================================== */

.admin-footer {
    min-height: 67px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;

    margin: 0 -30px;
    padding: 10px 30px;

    border-top: 1px solid #f0edf4;

    background: #ffffff;
}

.admin-footer > img {
    width: 125px;
    max-height: 48px;

    object-fit: contain;
}

.admin-footer > span {
    color: var(--texto-secundario);
    font-size: 10px;
}

.admin-footer > span i {
    color: var(--rosa);
    margin: 0 3px;
}

.footer-social {
    display: flex;
    align-items: center;
    gap: 13px;
}

.footer-social i {
    width: 23px;
    height: 23px;

    display: flex;
    justify-content: center;
    align-items: center;

    color: #ffffff;
    background: #7564a9;

    border-radius: 50%;

    font-size: 12px;
}


/* =====================================================
   19. NAVEGACIÓN INFERIOR MOBILE
===================================================== */

.mobile-bottom-navigation {
    display: none;
}


/* =====================================================
   20. ACCESO DENEGADO
===================================================== */

.admin-access-denied {
    width: 100%;
    min-height: 100vh;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 15px;

    padding: 25px;

    text-align: center;
}

.admin-access-denied > i {
    color: var(--rosa);
    font-size: 55px;
}

.admin-access-denied h2 {
    color: var(--morado);
    font-size: 25px;
}

.admin-access-denied p {
    color: var(--texto-secundario);
    font-size: 14px;
}


/* =====================================================
   21. RESPONSIVE - PORTÁTILES
===================================================== */

@media (max-width: 1300px) {

    .admin-sidebar {
        width: 220px;
        min-width: 220px;
    }

    .admin-main {
        width: calc(100% - 220px);
        margin-left: 220px;
    }

    .admin-content {
        padding-left: 20px;
        padding-right: 20px;
    }

    .dashboard-main-grid {
        grid-template-columns: minmax(0, 1fr) 235px;
        gap: 13px;
    }

    .dashboard-columns {
        gap: 10px;
    }

    .dashboard-panel {
        padding: 12px 9px;
    }

    .panel-heading h2 {
        font-size: 11px;
    }

    .stat-card {
        gap: 10px;
        padding: 13px 10px;
    }

    .stat-icon {
        width: 55px;
        min-width: 55px;
        height: 55px;
        font-size: 23px;
    }

    .stat-information strong {
        font-size: 21px;
    }

    .admin-footer {
        margin-left: -20px;
        margin-right: -20px;
        padding-left: 20px;
        padding-right: 20px;
    }

}


/* =====================================================
   22. RESPONSIVE - TABLETS
===================================================== */

@media (max-width: 1050px) {

    .admin-sidebar {
        width: 245px;
        min-width: 245px;

        transform: translateX(-100%);

        transition: transform 0.3s ease;

        box-shadow: 5px 0 20px rgba(50, 30, 80, 0.08);
    }

    .admin-sidebar.sidebar-open {
        transform: translateX(0);
    }

    .admin-main {
        width: 100%;
        margin-left: 0;
    }

    .mobile-menu-button {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .admin-header {
        padding: 0 22px;
    }

    .header-title {
        margin-right: auto;
        margin-left: 15px;
    }

    .dashboard-main-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .dashboard-reminders {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .reminders-heading {
        grid-column: 1 / -1;
        margin-bottom: 0;
    }

    .reminder-card {
        margin: 0;
    }

    .all-reminders-button {
        grid-column: 1 / -1;
    }

    .reminders-decoration {
        display: none;
    }

    .dashboard-columns {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

}


/* =====================================================
   23. RESPONSIVE - TABLETS PEQUEÑAS
===================================================== */

@media (max-width: 850px) {

    .dashboard-columns {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .orders-panel {
        grid-column: 1 / -1;
    }

    .orders-table-wrapper {
        overflow-x: auto;
    }

    .orders-panel .admin-table {
        min-width: 650px;
    }

    .quick-access-grid {
        gap: 10px;
    }

    .quick-access-card {
        gap: 9px;
    }

    .quick-access-card > span {
        font-size: 11px;
    }

    .dashboard-reminders {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}


/* =====================================================
   24. RESPONSIVE - MÓVILES
===================================================== */

@media (max-width: 767px) {

    body.admin-body {
        background: #ffffff;
        padding-bottom: 94px;
    }

    .admin-layout {
        display: block;
    }


    /* HEADER MOBILE */

    .admin-header {
        height: 104px;
        min-height: 104px;

        justify-content: space-between;

        padding: 10px 20px;

        position: relative;
    }

    .mobile-menu-button {
        width: 45px;
        height: 45px;

        display: flex;
        justify-content: center;
        align-items: center;

        flex-shrink: 0;

        border: none;
        border-radius: 12px;

        color: var(--morado);
        background: var(--morado-suave);

        font-size: 21px;

        cursor: pointer;
    }

    .header-title,
    .header-user {
        display: none;
    }

    .mobile-brand {
        display: flex;
        justify-content: center;
        align-items: center;

        position: absolute;
        left: 50%;
        transform: translateX(-50%);
    }

    .mobile-brand img {
        width: 165px;
        height: 75px;

        object-fit: contain;
    }

    .mobile-notifications {
        width: 43px;
        height: 43px;

        display: flex;
        justify-content: center;
        align-items: center;

        position: relative;

        border: none;

        color: var(--morado);
        background: transparent;

        font-size: 25px;

        cursor: pointer;
    }


    /* SIDEBAR MOBILE */

    .admin-sidebar {
        position: fixed;

        top: 0;
        bottom: 0;
        left: 0;

        width: 270px;
        min-width: 270px;

        transform: translateX(-100%);

        padding-top: 20px;

        background: #ffffff;
    }

    .admin-sidebar.sidebar-open {
        transform: translateX(0);
    }

    .sidebar-decoration {
        margin-top: 25px;
    }


    /* CONTENIDO */

    .admin-content {
        gap: 17px;

        padding: 17px 16px 20px;
    }


    /* TÍTULO */

    .dashboard-heading {
        align-items: flex-start;
        gap: 10px;
    }

    .dashboard-heading h1 {
        font-size: 23px;
    }

    .dashboard-heading p {
        max-width: 240px;

        font-size: 12px;
        line-height: 1.5;
    }

    .dashboard-date {
        min-height: 35px;

        gap: 6px;

        padding: 0 8px;

        font-size: 10px;

        white-space: nowrap;
    }


    /* ESTADÍSTICAS */

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .stat-card {
        min-height: 143px;

        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 8px;

        padding: 12px;

        border-radius: 15px;
    }

    .stat-icon {
        width: 45px;
        min-width: 45px;
        height: 45px;

        font-size: 19px;
    }

    .stat-information {
        gap: 3px;
    }

    .stat-information strong {
        font-size: 25px;
    }

    .stat-information span {
        font-size: 11px;
    }

    .stat-information a {
        display: none;
    }

    .stat-pink .stat-information strong {
        font-size: 19px;
    }


    /* ACCESOS RÁPIDOS */

    .quick-access-section {
        padding: 14px 10px;
    }

    .quick-access-grid {
        grid-template-columns: 1fr;
        gap: 5px;
    }

    .quick-access-card {
        min-height: 58px;

        justify-content: flex-start;

        padding: 5px 12px;

        border-color: #eeeaf4;
        border-radius: 12px;

        background: #ffffff;
    }

    .quick-access-card > span {
        color: var(--morado);

        font-size: 13px;
        font-weight: 600;
    }

    .quick-icon {
        width: 43px;
        min-width: 43px;
        height: 43px;

        border-radius: 50%;

        font-size: 21px;
    }


    /* COLUMNAS CENTRALES */

    .dashboard-columns {
        grid-template-columns: 1fr;
        gap: 13px;
    }

    .dashboard-panel {
        min-height: 250px;
        padding: 14px 12px;
    }

    .orders-panel {
        grid-column: auto;
    }

    .panel-heading h2 {
        font-size: 14px;
    }


    /* PEDIDOS */

    .orders-panel .admin-table {
        min-width: 650px;
    }

    .admin-table thead th {
        padding: 10px 8px;
    }

    .admin-table tbody td {
        padding: 11px 8px;
    }


    /* PRODUCTOS */

    .best-product-item {
        min-height: 65px;
    }

    .best-product-image {
        width: 48px;
        height: 48px;
        min-width: 48px;
    }

    .best-product-information strong {
        font-size: 12px;
    }

    .best-product-information span {
        font-size: 10px;
    }


    /* GRÁFICA */

    .chart-panel {
        min-height: 325px;
    }

    .sales-chart-placeholder {
        height: 190px;
    }


    /* RECORDATORIOS */

    .dashboard-reminders {
        display: flex;
        flex-direction: column;
        gap: 0;

        padding: 15px 12px;
    }

    .reminders-heading {
        margin-bottom: 15px;
    }

    .reminder-card {
        min-height: 65px;
        margin-bottom: 10px;
    }

    .reminder-card > span {
        font-size: 10px;
    }

    .reminders-decoration {
        display: none;
    }


    /* INFORMACIÓN */

    .admin-information {
        align-items: flex-start;
        gap: 10px;

        padding: 14px;
    }

    .admin-information i {
        font-size: 20px;
    }

    .admin-information p {
        font-size: 10px;
        line-height: 1.7;
    }


    /* AYUDA */

    .admin-help {
        min-height: 100px;
        padding: 12px;
        gap: 10px;
    }

    .help-icon {
        width: 40px;
        min-width: 40px;
        height: 40px;

        font-size: 22px;
    }

    .help-information strong {
        font-size: 11px;
    }

    .admin-help > img {
        width: 65px;
        height: 75px;
    }


    /* FOOTER */

    .admin-footer {
        min-height: auto;

        flex-direction: column;
        justify-content: center;

        gap: 9px;

        margin: 0 -16px -20px;
        padding: 18px 12px 15px;
    }

    .admin-footer > img {
        width: 115px;
    }

    .admin-footer > span {
        font-size: 10px;
        text-align: center;
    }

    .footer-social {
        margin-top: 5px;
    }


    /* NAVEGACIÓN INFERIOR */

    .mobile-bottom-navigation {
        height: 91px;

        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;

        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));

        align-items: center;

        padding: 8px 9px calc(8px + env(safe-area-inset-bottom));

        background: #ffffff;

        border-top: 1px solid #f0edf4;

        box-shadow: 0 -4px 15px rgba(75, 35, 120, 0.055);

        z-index: 1050;
    }

    .mobile-nav-item {
        min-width: 0;
        height: 75px;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 7px;

        color: var(--texto-secundario);

        border-radius: 16px;

        transition: all 0.2s ease;
    }

    .mobile-nav-item i {
        font-size: 23px;
    }

    .mobile-nav-item span {
        font-size: 11px;
        font-weight: 600;

        white-space: nowrap;
    }

    .mobile-nav-item.active {
        color: var(--morado);
        background: #f7edfc;
    }

}


/* =====================================================
   25. RESPONSIVE - MÓVILES PEQUEÑOS
===================================================== */

@media (max-width: 400px) {

    .admin-header {
        padding: 10px 12px;
    }

    .mobile-brand img {
        width: 140px;
    }

    .admin-content {
        padding-left: 12px;
        padding-right: 12px;
    }

    .dashboard-heading h1 {
        font-size: 21px;
    }

    .dashboard-heading p {
        max-width: 180px;
        font-size: 11px;
    }

    .dashboard-date {
        font-size: 9px;
    }

    .stat-card {
        min-height: 135px;
        padding: 10px;
    }

    .stat-information strong {
        font-size: 22px;
    }

    .stat-pink .stat-information strong {
        font-size: 17px;
    }

    .stat-information span {
        font-size: 10px;
    }

    .mobile-nav-item span {
        font-size: 9px;
    }

    .mobile-nav-item i {
        font-size: 21px;
    }

    .admin-footer {
        margin-left: -12px;
        margin-right: -12px;
    }

}


/* =====================================================
   26. TABLETS Y MÓVILES HORIZONTALES
===================================================== */

@media (min-width: 768px) and (max-width: 1050px) {

    .statistics-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .quick-access-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .dashboard-columns {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .orders-panel {
        grid-column: 1 / -1;
    }

}


/* =====================================================
   27. CONSULTAR PRODUCTOS
   ESTRUCTURA GENERAL
===================================================== */

.productos-toolbar {
    width: 100%;

    display: flex;
    align-items: stretch;
    justify-content: space-between;
    gap: 15px;

    padding: 17px;

    background: #ffffff;

    border: 1px solid #eeedf3;
    border-radius: 14px;

    box-shadow: var(--sombra);
}

.productos-toolbar,
.productos-toolbar * {
    min-width: 0;
}

.buscadorProductos {
    flex: 1;

    display: grid;
    grid-template-columns: minmax(150px, 1.5fr) minmax(140px, 1fr) minmax(120px, 0.9fr) 42px 42px;

    align-items: end;
    gap: 11px;
}

.campoBusquedaProducto {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.campoBusquedaProducto label {
    color: var(--texto);

    font-size: 11px;
    font-weight: 700;
}

.campoBusquedaProducto input,
.campoBusquedaProducto select {
    width: 100%;
    height: 41px;

    padding: 0 11px;

    border: 1px solid #e8e3ef;
    border-radius: 8px;

    outline: none;

    color: var(--texto);
    background: #ffffff;

    font-family: Arial, Helvetica, sans-serif;
    font-size: 11px;

    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.campoBusquedaProducto input::placeholder {
    color: #a2a8bd;
}

.campoBusquedaProducto input:focus,
.campoBusquedaProducto select:focus {
    border-color: var(--morado-claro);
    box-shadow: 0 0 0 3px rgba(164, 91, 196, 0.10);
}

#btnBuscarProducto,
#btnLimpiarFiltros {
    width: 42px;
    height: 41px;

    display: flex;
    justify-content: center;
    align-items: center;

    border-radius: 8px;

    font-size: 15px;

    cursor: pointer;

    transition: all 0.2s ease;
}

#btnBuscarProducto {
    color: #ffffff;
    background: var(--morado);

    border: 1px solid var(--morado);
}

#btnBuscarProducto:hover {
    background: var(--morado-oscuro);
    border-color: var(--morado-oscuro);
}

#btnLimpiarFiltros {
    color: var(--texto-secundario);
    background: #f5f4f8;

    border: 1px solid #e9e6ef;
}

#btnLimpiarFiltros:hover {
    color: var(--rosa);
    background: var(--rosa-claro);
    border-color: #fbd6e8;
}

.btnRegistrarProducto {
    min-width: 175px;
    min-height: 41px;

    display: flex;
    justify-content: center;
    align-items: center;
    gap: 9px;

    align-self: end;

    padding: 0 15px;

    color: #ffffff;
    background: var(--rosa);

    border: 1px solid var(--rosa);
    border-radius: 9px;

    font-size: 11px;
    font-weight: 700;

    white-space: nowrap;

    transition: all 0.2s ease;
}

.btnRegistrarProducto:hover {
    color: #ffffff;
    background: #e92e89;
    border-color: #e92e89;

    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(255, 65, 156, 0.20);
}

.btnRegistrarProducto i {
    font-size: 15px;
}


/* =====================================================
   28. LISTADO DE PRODUCTOS
===================================================== */

.productos-listado {
    width: 100%;
    min-width: 0;

    padding: 18px;

    background: #ffffff;

    border: 1px solid #eeedf3;
    border-radius: 14px;

    box-shadow: var(--sombra);
}

.productos-titulo-seccion {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;

    margin-bottom: 17px;
}

.productos-titulo-seccion h2 {
    margin: 0 0 5px;

    color: var(--morado);

    font-size: 16px;
    font-weight: 700;
}

.productos-titulo-seccion p {
    margin: 0;

    color: var(--texto-secundario);

    font-size: 11px;
}

.productos-titulo-seccion > i {
    width: 42px;
    height: 42px;

    display: flex;
    justify-content: center;
    align-items: center;

    color: var(--morado-claro);
    background: var(--morado-suave);

    border-radius: 12px;

    font-size: 20px;
}

.productos-tabla-contenedor {
    width: 100%;
    overflow-x: hidden;

    border: 1px solid #eeeaf4;
    border-radius: 10px;
}

.tablaProductos {
    width: 100%;
    table-layout: fixed;

    border-collapse: separate;
    border-spacing: 0;

    background: #ffffff;

    font-size: 11px;
}

.tablaProductos thead th {
    padding: 13px 7px;

    color: #626d91;
    background: #faf9fc;

    border-bottom: 1px solid #eeeaf4;

    font-size: 10px;
    font-weight: 700;

    text-align: center;
    vertical-align: middle;
}

.tablaProductos tbody td {
    padding: 11px 7px;

    color: var(--texto);

    border-bottom: 1px solid #f0edf4;

    text-align: center;
    vertical-align: middle;

    overflow-wrap: anywhere;
}

.tablaProductos tbody tr:last-child td {
    border-bottom: none;
}

.tablaProductos tbody tr {
    transition: background 0.2s ease;
}

.tablaProductos tbody tr:hover {
    background: #fdfaff;
}

/* Distribución de las ocho columnas */

.tablaProductos th:nth-child(1),
.tablaProductos td:nth-child(1) {
    width: 9%;
}

.tablaProductos th:nth-child(2),
.tablaProductos td:nth-child(2) {
    width: 16%;
}

.tablaProductos th:nth-child(3),
.tablaProductos td:nth-child(3) {
    width: 13%;
}

.tablaProductos th:nth-child(4),
.tablaProductos td:nth-child(4) {
    width: 11%;
}

.tablaProductos th:nth-child(5),
.tablaProductos td:nth-child(5) {
    width: 12%;
}

.tablaProductos th:nth-child(6),
.tablaProductos td:nth-child(6) {
    width: 14%;
}

.tablaProductos th:nth-child(7),
.tablaProductos td:nth-child(7) {
    width: 11%;
}

.tablaProductos th:nth-child(8),
.tablaProductos td:nth-child(8) {
    width: 14%;
}

/* Imagen del producto */

.producto-imagen-celda {
    text-align: center;
}

.imagenProductoTabla,
.logoProductoTabla {
    width: 55px;
    height: 55px;

    display: inline-block;

    object-fit: cover;

    border-radius: 9px;

    border: 1px solid #eeeaf4;

    background: #fffafd;
}

.logoProductoTabla {
    object-fit: contain;
    padding: 5px;
}

/* Información de escritorio */

.producto-nombre-celda {
    color: var(--morado) !important;

    font-size: 11px;
    font-weight: 700;

    line-height: 1.5;
}

.producto-precio-celda {
    color: var(--morado) !important;

    font-size: 11px;
    font-weight: 700;

    white-space: nowrap;
}

/* La información agrupada solo se utiliza en móvil */

.producto-info-movil {
    display: none;
}


/* =====================================================
   29. CATEGORÍAS Y ESTADOS
===================================================== */

.producto-categoria,
.producto-estado {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    max-width: 100%;

    padding: 6px 9px;

    border-radius: 20px;

    font-size: 9px;
    font-weight: 700;

    line-height: 1.3;
    text-align: center;
}

/* Categorías */

.categoria-amigurumis {
    color: var(--morado);
    background: #f3eafa;
    border: 1px solid #e5d0f3;
}

.categoria-flores {
    color: #e83e91;
    background: #fff0f7;
    border: 1px solid #fbd6e8;
}

.categoria-accesorios {
    color: #287bd1;
    background: #eff6ff;
    border: 1px solid #d6e6ff;
}

.categoria-otra {
    color: var(--texto-secundario);
    background: #f0f1f7;
    border: 1px solid #e4e5ed;
}

/* Estados */

.estado-disponible {
    color: #359b35;
    background: #eaf7e5;
    border: 1px solid #cce8c2;
}

.estado-agotado {
    color: #bd8000;
    background: #fff3dc;
    border: 1px solid #ffe2b0;
}

.estado-inactivo {
    color: #7883ae;
    background: #f0f1f7;
    border: 1px solid #e0e2eb;
}

.estado-sin-definir {
    color: #7883ae;
    background: #f0f1f7;
    border: 1px solid #e0e2eb;
}


/* =====================================================
   30. ACCIONES DE PRODUCTOS
===================================================== */

.producto-acciones-celda {
    text-align: center;
}

.accionesProducto {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
}

.accionesProducto button {
    width: 31px;
    min-width: 31px;
    height: 31px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 0;

    border: 1px solid;
    border-radius: 7px;

    background: #ffffff;

    cursor: pointer;

    transition: all 0.2s ease;
}

.accionesProducto button span {
    display: none;
}

.accionesProducto button i {
    font-size: 12px;
}

/* Ver detalle - morado */

.btnVerDetalle {
    color: var(--morado);
    border-color: #dfc9ef !important;
}

.btnVerDetalle:hover {
    color: #ffffff;
    background: var(--morado);
    border-color: var(--morado) !important;
}

/* Editar - azul */

.btnEditarProducto {
    color: var(--azul);
    border-color: #cfe2fb !important;
}

.btnEditarProducto:hover {
    color: #ffffff;
    background: var(--azul);
    border-color: var(--azul) !important;
}

/* Inhabilitar - gris */

.btnCambiarEstadoProducto.desactivar {
    color: #7883ae;
    border-color: #dfe2eb !important;
}

.btnCambiarEstadoProducto.desactivar:hover {
    color: #ffffff;
    background: #7883ae;
    border-color: #7883ae !important;
}

/* Habilitar - verde */

.btnCambiarEstadoProducto.activar {
    color: var(--verde);
    border-color: #cce8c2 !important;
}

.btnCambiarEstadoProducto.activar:hover {
    color: #ffffff;
    background: var(--verde);
    border-color: var(--verde) !important;
}


/* =====================================================
   31. MODALES DE PRODUCTOS
===================================================== */

/* Evita que los dialog se muestren dentro del documento */

dialog.modalDetalleProducto:not([open]) {
    display: none !important;
}

dialog.modalDetalleProducto[open] {
    display: flex;
}

.modalDetalleProducto {
    width: min(760px, calc(100% - 30px));
    max-width: 760px;
    max-height: 88vh;

    margin: auto;
    padding: 0;

    overflow: hidden;

    border: 1px solid #eadcf2;
    border-radius: 16px;

    color: var(--texto);
    background: #ffffff;

    box-shadow: 0 15px 55px rgba(55, 16, 128, 0.20);
}

.modalDetalleProducto::backdrop {
    background: rgba(37, 23, 54, 0.52);
    backdrop-filter: blur(2px);
}

.contenidoModal {
    width: 100%;
    max-height: 88vh;

    display: flex;
    flex-direction: column;

    background: #ffffff;
}

.encabezadoModal {
    min-height: 76px;

    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;

    padding: 15px 21px;

    background: #faf6fd;

    border-bottom: 1px solid #eee3f5;
}

.encabezadoModal h2 {
    margin: 4px 0 0;

    color: var(--morado);

    font-size: 17px;
    font-weight: 700;
}

.modal-subtitulo {
    color: var(--texto-secundario);

    font-size: 10px;
    font-weight: 600;
}

.btnCerrarModal {
    width: 34px;
    min-width: 34px;
    height: 34px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 0;

    color: var(--texto-secundario);
    background: #ffffff;

    border: 1px solid #e8e2ef;
    border-radius: 50%;

    font-size: 23px;
    line-height: 1;

    cursor: pointer;

    transition: all 0.2s ease;
}

.btnCerrarModal:hover {
    color: #ffffff;
    background: var(--rosa);
    border-color: var(--rosa);
}

.cuerpoModal {
    min-height: 0;

    display: flex;
    flex-direction: column;
    gap: 14px;

    padding: 20px;

    overflow-y: auto;
}

.cuerpoModal section {
    padding: 15px;

    background: #ffffff;

    border: 1px solid #eeeaf4;
    border-radius: 11px;
}

.cuerpoModal section h3 {
    display: flex;
    align-items: center;
    gap: 9px;

    margin: 0 0 13px;

    padding-bottom: 10px;

    color: var(--morado);

    border-bottom: 1px solid #f0edf4;

    font-size: 13px;
    font-weight: 700;
}

.cuerpoModal section h3 i {
    color: var(--morado-claro);
    font-size: 15px;
}

.cuerpoModal section p {
    margin: 0 0 9px;

    color: var(--texto-secundario);

    font-size: 11px;
    line-height: 1.6;

    overflow-wrap: anywhere;
}

.cuerpoModal section p:last-child {
    margin-bottom: 0;
}

.cuerpoModal section p strong {
    color: var(--texto);
}

.cuerpoModal section a {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    margin-top: 5px;

    color: var(--azul);

    font-size: 11px;
    font-weight: 600;
}

.cuerpoModal section a:hover {
    color: var(--morado);
}

.pieModal {
    min-height: 65px;

    display: flex;
    justify-content: flex-end;
    align-items: center;
    flex-wrap: wrap;
    gap: 9px;

    padding: 12px 20px;

    background: #faf9fc;

    border-top: 1px solid #eeeaf4;
}

.pieModal button {
    min-height: 36px;

    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;

    padding: 0 14px;

    border: 1px solid;
    border-radius: 8px;

    font-size: 10px;
    font-weight: 700;

    cursor: pointer;

    transition: all 0.2s ease;
}

.btnEditarDesdeDetalle,
.btnActualizarProducto,
.btnConfirmarCambioEstado {
    color: #ffffff;
    background: var(--morado);
    border-color: var(--morado) !important;
}

.btnEditarDesdeDetalle:hover,
.btnActualizarProducto:hover,
.btnConfirmarCambioEstado:hover {
    color: #ffffff;
    background: var(--morado-oscuro);
    border-color: var(--morado-oscuro) !important;
}

.pieModal > .btnCerrarModal,
.btnCancelarEdicion,
.btnNoCambiarEstado {
    color: var(--texto-secundario);
    background: #ffffff;
    border-color: #e2dfeb !important;
}

.pieModal > .btnCerrarModal:hover,
.btnCancelarEdicion:hover,
.btnNoCambiarEstado:hover {
    color: var(--texto);
    background: #f0f1f7;
}

/* Imagen de detalle */

.imagenDetalle {
    width: 100%;
    max-width: 250px;
    max-height: 220px;

    display: block;

    margin: 12px auto;

    object-fit: contain;

    border-radius: 10px;
    border: 1px solid #eeeaf4;

    background: #fffafd;
}

.imagenPredeterminada {
    max-height: 130px;
    border: none;
}

.mensajeImagenError {
    color: var(--rosa) !important;
}

/* Edición de producto */

.campoModal {
    display: flex;
    flex-direction: column;
    gap: 6px;

    margin-bottom: 13px;
}

.campoModal:last-child {
    margin-bottom: 0;
}

.campoModal label,
.campoImagenProducto > label {
    color: var(--texto);

    font-size: 11px;
    font-weight: 700;
}

.campoModal input,
.campoModal select,
.campoModal textarea {
    width: 100%;

    padding: 10px 11px;

    color: var(--texto);
    background: #ffffff;

    border: 1px solid #e8e3ef;
    border-radius: 8px;

    outline: none;

    font-family: Arial, Helvetica, sans-serif;
    font-size: 11px;

    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.campoModal input,
.campoModal select {
    min-height: 39px;
}

.campoModal textarea {
    min-height: 85px;
    resize: vertical;
}

.campoModal input:focus,
.campoModal select:focus,
.campoModal textarea:focus {
    border-color: var(--morado-claro);
    box-shadow: 0 0 0 3px rgba(164, 91, 196, 0.10);
}

.campoModal input[readonly] {
    color: var(--texto-secundario);
    background: #f8f7fa;
}

.campoImagenProducto {
    display: flex;
    flex-direction: column;
    gap: 10px;

    margin: 15px 0;
    padding: 13px;

    background: #fffafd;

    border: 1px dashed #e8cde0;
    border-radius: 10px;
}

.contenedorImagenEdicion {
    width: 100%;
    min-height: 145px;

    display: flex;
    justify-content: center;
    align-items: center;

    padding: 10px;

    background: #ffffff;

    border: 1px solid #eeeaf4;
    border-radius: 9px;
}

.imagenEditarProducto {
    max-width: 100%;
    max-height: 180px;

    object-fit: contain;
    border-radius: 7px;
}

.campoImagenProducto input[type="file"],
.campoAgregarImagenes input[type="file"] {
    width: 100%;

    padding: 9px;

    color: var(--texto-secundario);
    background: #ffffff;

    border: 1px solid #e8e3ef;
    border-radius: 8px;

    font-size: 10px;
}

.campoImagenProducto p,
.contenedorImagenesAdicionales > p {
    margin: 0;

    color: var(--texto-secundario);

    font-size: 10px;
    line-height: 1.6;
}

.contenedorImagenesAdicionales {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.campoAgregarImagenes {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.campoAgregarImagenes label {
    color: var(--texto);
    font-size: 11px;
    font-weight: 700;
}

.vistaPreviaImagenes {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(90px, 1fr));
    gap: 10px;
}

.imagenAdicionalPreview {
    width: 100%;
    height: 95px;

    object-fit: cover;

    border: 1px solid #eeeaf4;
    border-radius: 9px;

    background: #fffafd;
}

.elementoMultimedia {
    margin-bottom: 12px;
    padding: 12px;

    background: #fffafd;

    border: 1px solid #eeeaf4;
    border-radius: 9px;
}

.elementoMultimedia:last-child {
    margin-bottom: 0;
}

/* Confirmación de estado */

.modalConfirmacionEstado {
    width: min(430px, calc(100% - 30px));
}

.modalConfirmacionEstado .encabezadoModal {
    min-height: 65px;
}

.modalConfirmacionEstado .encabezadoModal h2 {
    font-size: 15px;
}

.modalConfirmacionEstado .cuerpoModal {
    text-align: center;
    gap: 12px;
}

.modalConfirmacionEstado .cuerpoModal p {
    color: var(--texto);
    font-size: 12px;
}

.iconoConfirmacionEstado {
    width: 58px;
    height: 58px;

    display: flex;
    justify-content: center;
    align-items: center;

    margin: 0 auto 5px;

    color: var(--naranja);
    background: var(--naranja-claro);

    border-radius: 50%;

    font-size: 25px;
}

.modalConfirmacionEstado .pieModal {
    justify-content: center;
}


/* =====================================================
   32. PAGINACIÓN Y MENSAJES
===================================================== */

.cantidadProductos {
    margin: 15px 0 0;

    color: var(--texto-secundario);

    font-size: 11px;
}

.paginacion {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;

    margin-top: 13px;
}

.paginacion button {
    min-width: 32px;
    height: 32px;

    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 6px;

    padding: 0 9px;

    color: var(--morado);
    background: #ffffff;

    border: 1px solid #e7d9f0;
    border-radius: 7px;

    font-size: 10px;
    font-weight: 600;

    cursor: pointer;

    transition: all 0.2s ease;
}

.paginacion button:hover:not(:disabled),
.paginacion button.pagina-actual {
    color: #ffffff;
    background: var(--morado);
    border-color: var(--morado);
}

.paginacion button:disabled {
    color: #b8bbca;
    background: #f5f5f8;

    border-color: #e9e9ef;

    cursor: not-allowed;
}

#numerosPaginas {
    display: flex;
    align-items: center;
    gap: 5px;
}

.productos-sin-registros {
    min-height: 240px;

    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 12px;

    padding: 25px;

    text-align: center;

    background: #fffafd;

    border: 1px dashed #e8d8ef;
    border-radius: 12px;
}

.productos-sin-registros > i {
    color: var(--morado-claro);
    font-size: 38px;
}

.productos-sin-registros h3 {
    margin: 0;

    color: var(--morado);

    font-size: 15px;
}

.productos-sin-registros p {
    margin: 0;

    color: var(--texto-secundario);

    font-size: 11px;
    line-height: 1.6;
}


/* =====================================================
   33. RESUMEN DE PRODUCTOS
===================================================== */

.resumenProductos {
    width: 100%;

    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 13px;
}

.resumenProductos > div {
    min-width: 0;
    min-height: 88px;

    display: flex;
    align-items: center;
    gap: 11px;

    padding: 13px;

    border: 1px solid;
    border-radius: 12px;

    transition: transform 0.2s ease;
}

.resumenProductos > div:hover {
    transform: translateY(-2px);
}

.totalProductos {
    color: var(--morado);
    background: #faf6fd;
    border-color: #e5d0f3 !important;
}

.totalDisponibles {
    color: var(--verde);
    background: #f5faef;
    border-color: #d8ebcc !important;
}

.totalAgotados {
    color: var(--naranja);
    background: #fffaf1;
    border-color: #ffe2b0 !important;
}

.totalInactivos {
    color: var(--texto-secundario);
    background: #f7f7fa;
    border-color: #e3e4ec !important;
}

.resumen-icono {
    width: 42px;
    min-width: 42px;
    height: 42px;

    display: flex;
    justify-content: center;
    align-items: center;

    background: rgba(255, 255, 255, 0.85);

    border-radius: 50%;

    font-size: 18px;
}

.resumenProductos h3 {
    margin: 0 0 5px;

    color: var(--texto);

    font-size: 10px;
    font-weight: 600;
    line-height: 1.4;
}

.resumenProductos p {
    margin: 0;

    color: inherit;

    font-size: 20px;
    font-weight: 700;
}


/* =====================================================
   34. RESPONSIVE - CONSULTAR PRODUCTOS
   PORTÁTILES Y TABLETS GRANDES
===================================================== */

@media (max-width: 1300px) {

    .productos-toolbar {
        gap: 10px;
        padding: 14px;
    }

    .buscadorProductos {
        grid-template-columns:
            minmax(125px, 1.4fr)
            minmax(115px, 1fr)
            minmax(105px, 0.9fr)
            38px
            38px;

        gap: 8px;
    }

    #btnBuscarProducto,
    #btnLimpiarFiltros {
        width: 38px;
    }

    .btnRegistrarProducto {
        min-width: 155px;
        padding: 0 10px;
        font-size: 10px;
    }

    .tablaProductos {
        font-size: 10px;
    }

    .tablaProductos thead th {
        padding: 11px 5px;
        font-size: 9px;
    }

    .tablaProductos tbody td {
        padding: 9px 5px;
        font-size: 10px;
    }

    .imagenProductoTabla,
    .logoProductoTabla {
        width: 48px;
        height: 48px;
    }

    .accionesProducto {
        gap: 3px;
    }

    .accionesProducto button {
        width: 28px;
        min-width: 28px;
        height: 28px;
    }

    .accionesProducto button i {
        font-size: 11px;
    }

    .resumenProductos {
        gap: 9px;
    }

    .resumenProductos > div {
        padding: 10px;
        gap: 8px;
    }

    .resumen-icono {
        width: 36px;
        min-width: 36px;
        height: 36px;
        font-size: 16px;
    }

}


/* =====================================================
   35. RESPONSIVE - TABLETS
===================================================== */

@media (max-width: 1050px) {

    .productos-toolbar {
        align-items: stretch;
    }

    .buscadorProductos {
        grid-template-columns: repeat(2, minmax(0, 1fr)) 40px 40px;
    }

    .campoBusquedaProducto:first-child {
        grid-column: 1 / -1;
    }

    .btnRegistrarProducto {
        min-width: 145px;
        align-self: end;
    }

    .productos-tabla-contenedor {
        overflow-x: auto;
    }

    .tablaProductos {
        min-width: 850px;
    }

    .resumenProductos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}


/* =====================================================
   36. RESPONSIVE - TABLETS PEQUEÑAS
===================================================== */

@media (max-width: 850px) {

    .productos-toolbar {
        flex-direction: column;
    }

    .buscadorProductos {
        grid-template-columns: repeat(2, minmax(0, 1fr)) 42px 42px;
    }

    .campoBusquedaProducto:first-child {
        grid-column: 1 / -1;
    }

    .btnRegistrarProducto {
        width: fit-content;
        min-width: 175px;
        align-self: flex-end;
    }

    .productos-tabla-contenedor {
        overflow-x: auto;
    }

}


/* =====================================================
   37. RESPONSIVE - MÓVILES
===================================================== */

@media (max-width: 767px) {

    /* BARRA DE FILTROS */

    .productos-toolbar {
        flex-direction: column;
        gap: 13px;

        padding: 13px;
    }

    .buscadorProductos {
        width: 100%;

        grid-template-columns: minmax(0, 1fr) 42px 42px;

        gap: 9px;
    }

    .campoBusquedaProducto:first-child {
        grid-column: 1 / -1;
    }

    .campoBusquedaProducto:nth-child(2) {
        grid-column: 1 / 2;
    }

    .campoBusquedaProducto:nth-child(3) {
        grid-column: 1 / -1;
    }

    .campoBusquedaProducto label {
        font-size: 11px;
    }

    .campoBusquedaProducto input,
    .campoBusquedaProducto select {
        height: 42px;
        font-size: 12px;
    }

    #btnBuscarProducto,
    #btnLimpiarFiltros {
        width: 42px;
        height: 42px;

        align-self: end;
    }

    #btnBuscarProducto {
        grid-column: 2;
        grid-row: 2;
    }

    #btnLimpiarFiltros {
        grid-column: 3;
        grid-row: 2;
    }

    .btnRegistrarProducto {
        width: 100%;
        min-height: 44px;

        justify-content: center;
        align-self: stretch;

        font-size: 12px;
    }


    /* CONTENEDOR DEL LISTADO */

    .productos-listado {
        padding: 13px 10px;
    }

    .productos-titulo-seccion {
        margin-bottom: 13px;
    }

    .productos-titulo-seccion h2 {
        font-size: 14px;
    }

    .productos-titulo-seccion p {
        font-size: 10px;
        line-height: 1.5;
    }

    .productos-titulo-seccion > i {
        width: 36px;
        height: 36px;
        font-size: 17px;
    }


    /* TABLA ADAPTADA A TARJETAS */

    .productos-tabla-contenedor {
        overflow: visible;

        border: none;
        border-radius: 0;
    }

    .tablaProductos {
        width: 100%;
        min-width: 0;

        display: block;

        table-layout: auto;

        border-collapse: separate;
        border-spacing: 0 10px;

        background: transparent;
    }

    .tablaProductos thead {
        display: none;
    }

    .tablaProductos tbody {
        width: 100%;
        display: block;
    }

    .tablaProductos tbody tr {
        width: 100%;
        min-width: 0;

        display: grid;

        grid-template-columns: 65px minmax(0, 1fr) 91px;

        align-items: center;
        gap: 9px;

        padding: 12px 9px;

        background: #ffffff;

        border: 1px solid #eeeaf4;
        border-radius: 12px;

        box-shadow: 0 2px 9px rgba(75, 35, 120, 0.045);
    }

    .tablaProductos tbody tr:hover {
        background: #fffafd;
    }

    .tablaProductos tbody td {
        width: auto !important;

        display: block;

        padding: 0;

        border: none;

        text-align: left;
    }

    /* Primera columna: imagen */

    .tablaProductos tbody td.producto-imagen-celda {
        grid-column: 1;
        grid-row: 1;

        display: flex;
        justify-content: center;
        align-items: center;
    }

    .imagenProductoTabla,
    .logoProductoTabla {
        width: 61px;
        height: 61px;

        border-radius: 10px;
    }

    /* Segunda columna: información */

    .tablaProductos tbody td.producto-info-movil {
        grid-column: 2;
        grid-row: 1;

        min-width: 0;

        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }

    .producto-nombre-movil {
        width: 100%;

        color: var(--morado);

        font-size: 11px;
        font-weight: 700;
        line-height: 1.4;

        overflow-wrap: anywhere;
    }

    .producto-info-movil .producto-categoria {
        max-width: 100%;

        padding: 4px 7px;

        font-size: 8px;
    }

    .producto-precio-movil {
        color: var(--texto);

        font-size: 11px;
        font-weight: 700;
    }

    .producto-stock-movil,
    .producto-tiempo-movil {
        color: var(--texto-secundario);

        font-size: 9px;
        line-height: 1.4;
    }

    .producto-info-movil .producto-estado {
        padding: 4px 8px;
        font-size: 8px;
    }

    /* Ocultar columnas exclusivas de escritorio */

    .tablaProductos tbody td.desktop-product-cell {
        display: none !important;
    }

    /* Tercera columna: acciones */

    .tablaProductos tbody td.producto-acciones-celda {
        grid-column: 3;
        grid-row: 1;

        display: flex;
        justify-content: center;
        align-items: center;
    }

    .accionesProducto {
        width: 100%;

        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 6px;
    }

    .accionesProducto button {
        width: 100%;
        min-width: 0;
        height: 29px;

        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 6px;

        padding: 0 7px;

        border-radius: 7px;
    }

    .accionesProducto button span {
        display: inline;

        font-size: 8px;
        font-weight: 700;

        white-space: nowrap;
    }

    .accionesProducto button i {
        width: 12px;
        min-width: 12px;

        font-size: 10px;
        text-align: center;
    }


    /* CANTIDAD Y PAGINACIÓN */

    .cantidadProductos {
        margin-top: 8px;
        font-size: 10px;
        text-align: center;
    }

    .paginacion {
        gap: 5px;
        margin-top: 12px;
    }

    .paginacion button {
        min-width: 29px;
        height: 30px;

        padding: 0 7px;

        font-size: 9px;
    }


    /* RESUMEN */

    .resumenProductos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 9px;
    }

    .resumenProductos > div {
        min-height: 79px;

        gap: 8px;

        padding: 9px;
    }

    .resumen-icono {
        width: 34px;
        min-width: 34px;
        height: 34px;

        font-size: 15px;
    }

    .resumenProductos h3 {
        font-size: 9px;
    }

    .resumenProductos p {
        font-size: 18px;
    }


    /* MODALES */

    .modalDetalleProducto {
        width: calc(100% - 20px);
        max-height: 86vh;

        border-radius: 13px;
    }

    .contenidoModal {
        max-height: 86vh;
    }

    .encabezadoModal {
        min-height: 65px;
        padding: 12px 14px;
    }

    .encabezadoModal h2 {
        font-size: 15px;
    }

    .cuerpoModal {
        gap: 10px;
        padding: 12px;
    }

    .cuerpoModal section {
        padding: 12px;
    }

    .cuerpoModal section h3 {
        font-size: 12px;
    }

    .cuerpoModal section p {
        font-size: 10px;
    }

    .pieModal {
        justify-content: center;
        padding: 10px;
    }

    .pieModal button {
        min-height: 35px;
        padding: 0 11px;
        font-size: 9px;
    }

}


/* =====================================================
   38. RESPONSIVE - MÓVILES PEQUEÑOS
===================================================== */

@media (max-width: 400px) {

    .productos-toolbar {
        padding: 11px;
    }

    .buscadorProductos {
        gap: 7px;
    }

    .campoBusquedaProducto input,
    .campoBusquedaProducto select {
        padding: 0 8px;
        font-size: 11px;
    }

    .tablaProductos tbody tr {
        grid-template-columns: 55px minmax(0, 1fr) 83px;
        gap: 6px;

        padding: 10px 7px;
    }

    .imagenProductoTabla,
    .logoProductoTabla {
        width: 52px;
        height: 52px;
    }

    .producto-nombre-movil {
        font-size: 10px;
    }

    .producto-stock-movil,
    .producto-tiempo-movil {
        font-size: 8px;
    }

    .accionesProducto {
        gap: 5px;
    }

    .accionesProducto button {
        height: 27px;
        gap: 4px;
        padding: 0 5px;
    }

    .accionesProducto button span {
        font-size: 7px;
    }

    .accionesProducto button i {
        font-size: 9px;
    }

    .resumenProductos > div {
        padding: 8px 6px;
        gap: 6px;
    }

    .resumen-icono {
        width: 30px;
        min-width: 30px;
        height: 30px;
        font-size: 13px;
    }

    .resumenProductos h3 {
        font-size: 8px;
    }

    .resumenProductos p {
        font-size: 16px;
    }

}


/* =====================================================
   39. RESPONSIVE - TABLETS HORIZONTALES
===================================================== */

@media (min-width: 768px) and (max-width: 1050px) {

    .productos-toolbar {
        flex-wrap: wrap;
    }

    .buscadorProductos {
        flex: 1 1 100%;
    }

    .btnRegistrarProducto {
        margin-left: auto;
    }

    .productos-tabla-contenedor {
        overflow-x: auto;
    }

    .tablaProductos {
        min-width: 850px;
    }

    .resumenProductos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

}
