    function verPassword(inputId, iconoId) {
        const input = document.getElementById(inputId);
        const icono = document.getElementById(iconoId);
        if (input.type === "password") {
            input.type = "text";
            icono.textContent = "🙈";
        } else {
            input.type = "password";
            icono.textContent = "👁️";
        }
    }

    const inputPassword  = document.getElementById("inputPassword");
    const inputConfirmar = document.getElementById("inputConfirmar");
    const barraFuerza    = document.getElementById("barraFuerza");
    const textoFuerza    = document.getElementById("textoFuerza");
    const textoCoincide  = document.getElementById("textoCoincide");

    const reglas = [
        { elemento: document.getElementById("regla-longitud"),  cumple: function(v){ return v.length >= 8; } },
        { elemento: document.getElementById("regla-mayuscula"), cumple: function(v){ return /[A-Z]/.test(v); } },
        { elemento: document.getElementById("regla-minuscula"), cumple: function(v){ return /[a-z]/.test(v); } },
        { elemento: document.getElementById("regla-numero"),    cumple: function(v){ return /[0-9]/.test(v); } },
        { elemento: document.getElementById("regla-simbolo"),   cumple: function(v){ return /[^A-Za-z0-9]/.test(v); } }
    ];

    const niveles = [
        { ancho:"0%",   color:"",        texto:"Ingresa una contraseña",  colorTexto:"#6c757d" },
        { ancho:"20%",  color:"#dc3545", texto:"Muy débil",               colorTexto:"#dc3545" },
        { ancho:"40%",  color:"#fd7e14", texto:"Débil",                   colorTexto:"#fd7e14" },
        { ancho:"60%",  color:"#ffc107", texto:"Moderada",                colorTexto:"#856404" },
        { ancho:"80%",  color:"#20c997", texto:"Buena",                   colorTexto:"#0f6848" },
        { ancho:"100%", color:"#198754", texto:"¡Contraseña segura!",     colorTexto:"#198754" }
    ];

    inputPassword.addEventListener("input", function() {
        const valor = inputPassword.value;
        let puntos = 0;

        reglas.forEach(function(regla) {
            const ok = regla.cumple(valor);
            if (ok) {
                puntos++;
                regla.elemento.classList.add("cumplida");
                regla.elemento.querySelector(".icono").textContent = "✓";
            } else {
                regla.elemento.classList.remove("cumplida");
                regla.elemento.querySelector(".icono").textContent = "✗";
            }
        });

        barraFuerza.style.width           = niveles[puntos].ancho;
        barraFuerza.style.backgroundColor = niveles[puntos].color;
        textoFuerza.textContent           = niveles[puntos].texto;
        textoFuerza.style.color           = niveles[puntos].colorTexto;

        verificarCoincidencia();
    });

    inputConfirmar.addEventListener("input", verificarCoincidencia);

    function verificarCoincidencia() {
        if (inputConfirmar.value === "") { textoCoincide.textContent = ""; return; }
        if (inputPassword.value === inputConfirmar.value) {
            textoCoincide.textContent = "✓ Las contraseñas coinciden";
            textoCoincide.style.color = "#198754";
        } else {
            textoCoincide.textContent = "✗ No coinciden";
            textoCoincide.style.color = "#dc3545";
        }
    }