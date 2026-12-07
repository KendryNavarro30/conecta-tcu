// Evitar envíos repetidos mientras se guarda un formulario válido.
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form[data-guardar]').forEach(function (formulario) {
        formulario.addEventListener('submit', function () {
            if (!formulario.checkValidity()) return;
            const boton = formulario.querySelector('button[type="submit"]');
            if (boton) {
                boton.disabled = true;
                boton.dataset.enviando = 'si';
                boton.textContent = 'Guardando…';
            }
        });
    });
});
window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-guardar] button[type="submit"]').forEach(function (boton) {
        if (boton.dataset.enviando === 'si') {
            boton.disabled = false;
            delete boton.dataset.enviando;
            boton.textContent = boton.dataset.texto || 'Guardar';
        }
    });
});
