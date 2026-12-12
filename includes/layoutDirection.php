
      <!-- Barre de navigation supérieure -->
      <header class="header-app">
        <?php  ?>
        <div class="header-start">
          <button
            class="icon-button"
            id="open-menu-button"
            type="button"
            aria-label="Ouvrir le menu"
            aria-controls="sidebar"
            aria-expanded="false"
          >
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              menu
            </span>
          </button>

          <div class="logo-slot">
            <img
              id="application-logo"
              src="../logo.png"
              width="100"
              height="100"
              alt="Logo"
            />
          </div>
        </div>

        <div class="header-actions">
          <!-- Bouton de changement de thème -->
          <button
            class="theme-button"
            id="theme-button"
            type="button"
            aria-label="Activer le thème sombre"
          >
            <span
              class="material-symbols-outlined theme-icon"
              aria-hidden="true"
            >
              light_mode
            </span>

            <span class="theme-label">Thème clair</span>

            <span class="theme-switch" aria-hidden="true">
              <span class="theme-switch-handle"></span>
            </span>
          </button>

          <!-- Présence utilisateur -->
          <a
            class="user-presence"
            href="../profil/profil.php"
            aria-label="Ouvrir le profil de Marie Laurent"
          >
            <span class="presence-copy">
              <strong><?= isset($presentation) ? $presentation : "Acteur"; ?></strong>
              <small>En ligne</small>
            </span>
          </a>
        </div>
      </header>

      <!-- Sidebar latérale -->
      <aside
        class="sidebar"
        id="sidebar"
        aria-hidden="true"
      >
        <div class="sidebar-header">
          <div class="sidebar-mark">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              grid_view
            </span>
          </div>

          <div class="sidebar-title">
            <span>Espace de gestion</span>
            <strong><?= isset($role) ? $role : "Acteur"; ?></strong>
          </div>

          <button
            class="sidebar-close"
            id="close-menu-button"
            type="button"
            aria-label="Fermer le menu"
          >
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              close
            </span>
          </button>
        </div>
