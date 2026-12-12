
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

        <!-- Navigation principale -->
        <nav aria-label="Navigation principale">
          <p class="navigation-label">MENU PRINCIPAL</p>

          <a class="nav-item <?= $active === "Dashboard" ? "active" : ""; ?>" href="../dashboard/dashboard.php">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              dashboard
            </span>
            <span>Tableau de bord</span>
          </a>
          
          <a class="nav-item  <?= $active === "Matériels" ? "active" : ""; ?>" href="../materiels/materiels.php">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              inventory_2
            </span>
            <span>Matériels</span>
          </a>

          <a
            class="nav-item <?= $active === "Fournisseurs" ? "active" : ""; ?>"
            href="../fournisseurs/fournisseurs.php"
            aria-current="page"
          >
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              local_shipping
            </span>

            <span>Fournisseurs</span>

          </a>

          <a class="nav-item <?= $active === "Affectations" ? "active" : ""; ?>" href="../affectations/affectations.php">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              assignment_ind
            </span>
            <span>Affectations</span>
          </a>

          <a class="nav-item <?= $active === "Maintenance" ? "active" : ""; ?>" href="../techniciens/techniciens.php">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              engineering
            </span>
            <span>Maintenance</span>
          </a>

          <a class="nav-item <?= $active === "Services" ? "active" : ""; ?>" href="../services/services.php">
            <span
              class="material-symbols-outlined"
              aria-hidden="true"
            >
              corporate_fare
            </span>
            <span>Services</span>
          </a>
        </nav>

        <a
          class="profile-link"
          href="../profil/profil.php"
          aria-label="Consulter le profil"
        >

          <span class="profile-information">
            <strong><?= isset($presentation) ? $presentation : "Acteur"; ?></strong>
            <span><?= isset($role) ? $role : "Acteur"; ?></span>
          </span>

          <span
            class="material-symbols-outlined"
            aria-hidden="true"
          >
            chevron_right
          </span>
        </a>
      </aside>

      <!-- Fond sombre derrière la sidebar -->
      <button
        class="page-overlay"
        id="page-overlay"
        type="button"
        aria-label="Fermer le menu"
        hidden
      ></button>

      
      