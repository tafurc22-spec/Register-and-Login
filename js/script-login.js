    function verPassword() {
        const input = document.getElementById("inputPassword");
        const icono = document.getElementById("iconoOjo");

        if (input.type === "password") {
            input.type = "text";       
            icono.textContent = "🙈";  
        } else {
            input.type = "password";   
            icono.textContent = "👁️"; 
        }
    }