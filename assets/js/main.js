// =============================================
// RAW VIBES - Main JavaScript
// =============================================

document.addEventListener('DOMContentLoaded', function() {

    // Mobile Menu Toggle
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (mobileToggle && navMenu) {
        mobileToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            
            // Cambiar ícono (hamburguesa ↔ cerrar)
            if (navMenu.classList.contains('active')) {
                mobileToggle.innerHTML = '✕';
            } else {
                mobileToggle.innerHTML = '☰';
            }
        });
    }

    // Cart count update (futuro)
    console.log('✅ Raw Vibes JS cargado correctamente');
});