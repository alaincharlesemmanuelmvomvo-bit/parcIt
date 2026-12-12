document.addEventListener("DOMContentLoaded", () => {

    // gestion du js de la page de connexion et d'inscription

    const toggleOption = document.querySelector(".option-toggle");
    const topbar = document.querySelector(".topbar");
    const encadreur = document.querySelector(".encadreur");
    const conteneur = document.querySelector(".conteneur");

    if (toggleOption && topbar) {

        function changerCouleur() {
            topbar.classList.toggle("special");

            document.body.classList.toggle("dark-mode");

            if (encadreur) {
                encadreur.classList.toggle("box-shadow");
            }

            if (conteneur) {
                conteneur.classList.toggle("box-shadow");
            }

            const isDarkMode =
                document.body.classList.contains("dark-mode");

            toggleOption.textContent = isDarkMode ? "☀️" : "🌙";
        }
        
        toggleOption.addEventListener("click", changerCouleur);
    }



    const togglePassword = document.querySelector(".toggle-password");
    const passwordInput = document.getElementById("password");

    if (togglePassword && passwordInput) {

        togglePassword.addEventListener("click", () => {

            passwordInput.type =
                passwordInput.type === "password" ? "text" : "password";

        });
    }
    

    // ouverture et fermeture du sidebar

    const sidebar = document.getElementById("sidebar");
    const openMenuButton = document.getElementById("open-menu-button");
    const closeMenuButton = document.getElementById("close-menu-button");
    const pageOverlay = document.getElementById("page-overlay");

    function ouvrirSidebar() {

        if (!sidebar || !pageOverlay) return;

        sidebar.setAttribute("aria-hidden", "false");
        pageOverlay.hidden = false;

        if (openMenuButton) {
                   openMenuButton.setAttribute("aria-expanded", "true");
        }

        document.body.style.overflow = "hidden";
    }

    function fermerSidebar() {

        if (!sidebar || !pageOverlay) return;

        sidebar.setAttribute("aria-hidden", "true");
        pageOverlay.hidden = true;

        if (openMenuButton) {
            openMenuButton.setAttribute("aria-expanded", "false");
            openMenuButton.focus();
        }

        document.body.style.overflow = "";
    }
 if (sidebar && pageOverlay) {

        if (openMenuButton) {
            openMenuButton.addEventListener("click", ouvrirSidebar);
        }

        if (closeMenuButton) {
            closeMenuButton.addEventListener("click", fermerSidebar);
        }

        pageOverlay.addEventListener("click", fermerSidebar);

        document.addEventListener("keydown", (event) => {

            if (
                event.key === "Escape" &&
                sidebar.getAttribute("aria-hidden") === "false"
            ) {
                fermerSidebar();
            }

        });
    }
    
// Thème sombre

    const themeButton = document.getElementById("theme-button");
    const themeSwitch = document.querySelector(".theme-switch");
    const themeSwitchHandle = document.querySelector(".theme-switch-handle");

    if (themeButton) {

        const themeIcon = themeButton.querySelector(".theme-icon");
        const themeLabel = themeButton.querySelector(".theme-label");
        function actualiserBoutonTheme(modeSombre) {

            themeButton.setAttribute(
                "aria-label",
                modeSombre ? "Activer le thème clair" : "Activer le thème sombre"
            );

            if (themeIcon) {
                themeIcon.textContent = modeSombre ? "dark_mode" : "light_mode";
            }

            if (themeLabel) {
                themeLabel.textContent = modeSombre ? "Thème sombre" : "Thème clair";
            }
        }

        themeButton.addEventListener("click", () => {
                        document.body.classList.toggle("dark-mode");

            const modeSombre = document.body.classList.contains("dark-mode");
            inter = document.body.classList.contains("dark-mode");

            actualiserBoutonTheme(modeSombre);
            if(themeSwitchHandle){
                themeSwitchHandle.style.backgroundColor = modeSombre ? "#eeae25" : "#ffffff";
                themeSwitchHandle.style.translate = modeSombre ? "17px" : "0";
            }


        });

        actualiserBoutonTheme(
            document.body.classList.contains("dark-mode")
        );
    }

});

