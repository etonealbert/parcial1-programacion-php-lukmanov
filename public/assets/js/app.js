/*
 * app.js - Lukmanov Auto Group
 * -----------------------------------------------------------------
 * Pequeñas mejoras de UX. El sistema funciona sin JavaScript.
 */

(function () {
    "use strict";

    // Oculta los mensajes flash tras unos segundos.
    const flashes = document.querySelectorAll(".flash");
    flashes.forEach(function (flash) {
        setTimeout(function () {
            flash.style.transition = "opacity 0.5s ease";
            flash.style.opacity = "0";
            setTimeout(function () { flash.remove(); }, 500);
        }, 5000);
    });

    // Formatea el precio al escribirlo (solo estética).
    const precioInput = document.querySelector('input[name="precio"]');
    if (precioInput) {
        precioInput.addEventListener("blur", function () {
            const v = parseFloat(precioInput.value);
            if (!isNaN(v)) {
                precioInput.value = v.toFixed(2);
            }
        });
    }

    // Resalta la fila al hacer hover sobre la tabla (opcional).
    document.querySelectorAll(".table tbody tr").forEach(function (fila) {
        fila.addEventListener("click", function (ev) {
            if (ev.target.closest("a, button, form")) return;
            const link = fila.querySelector('a[href*="vehiculo_form.php"]');
            if (link) window.location = link.href;
        });
    });
})();
