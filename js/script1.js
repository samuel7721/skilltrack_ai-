document.addEventListener("DOMContentLoaded", function() {

    const titleText = "SkillTrack AI";
    const subText = "Potencia tu carrera";

    const typingElement = document.getElementById("typing");
    const subtextElement = document.getElementById("subtext");
    const squares = document.querySelectorAll(".square");

    let index = 0;
    let subIndex = 0;

    function typeTitle() {
        if (index < titleText.length) {
            typingElement.textContent += titleText[index];
            index++;
            setTimeout(typeTitle, 60);
        } else {
            typeSubtext();
        }
    }

    function typeSubtext() {
        if (subIndex < subText.length) {
            subtextElement.textContent += subText[subIndex];
            subIndex++;
            setTimeout(typeSubtext, 40);
        } else {
            // detener animación de los cuadrados
            squares.forEach(square => {
                square.style.animation = "none";
                square.style.opacity = "1";
            });
        }
    }

    typeTitle();

    /* --- NUEVA MODIFICACIÓN PARA EL LOGIN --- */
    const btnToggle = document.getElementById('btn-login-toggle');
    const formContainer = document.getElementById('login-form-container');

    if (btnToggle && formContainer) {
        // 1. Lógica para abrir/cerrar con el clic
        btnToggle.addEventListener('click', function() {
            if (formContainer.style.display === 'none' || formContainer.style.display === '') {
                formContainer.style.display = 'block';
            } else {
                formContainer.style.display = 'none';
            }
        });

        // 2. DETECCIÓN DE ERROR (Aquí es donde va):
        // Si la URL tiene "?error=1", forzamos que el formulario se vea
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('error')) {
            formContainer.style.display = 'block';
        }
    }
    /* ---------------------------------------- */

    if (window.history.replaceState && urlParams.has('error')) {
    setTimeout(() => {
        window.history.replaceState(null, null, window.location.pathname);
    }, 100); 
}
    
});