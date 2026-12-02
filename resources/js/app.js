import './bootstrap'; // Esto importa la config de axios que trae Laravel

// El JS de Bootstrap (dropdowns, modales, etc.) ya se carga vía CDN en
// layouts/app.blade.php. Importarlo también aquí registraba el data-api de
// Bootstrap DOS veces (dos handlers de click independientes en document),
// lo que hacía que los dropdowns (ej. la campana de notificaciones) se
// abrieran y se cerraran en el mismo clic sin que se llegara a ver nada.