<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="./index.html" class="brand-link">
        <!--begin::Brand Image-->
        <img src="<?php echo $ruta; ?>assets/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image opacity-75 shadow" />
        <!--end::Brand Image-->
        <!--begin::Brand Text-->
        <span class="brand-text fw-light">Bolsa de Empleo</span>
        <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
    </div>
    <!--end::Sidebar Brand-->
    <!--begin::Sidebar Search-->
    <div class="sidebar-search" role="search">
    <label for="sidebar-search-input" class="visually-hidden">Menu</label>
    <input type="search" id="sidebar-search-input" class="form-control form-control-sm" placeholder="Menu…"
        autocomplete="off" data-lte-toggle="sidebar-search" data-lte-target="#navigation" />
    <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
        No matching pages.
    </p>
    </div>
    <!--end::Sidebar Search-->
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
    <nav class="mt-2" aria-label="Main navigation">
        <!--begin::Sidebar Menu-->
    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
        <li class="nav-item menu-open">
            <a href="<?php echo $ruta; ?>index.php" class="nav-link active">
            <i class="nav-icon bi bi-speedometer"></i>
            <p>
            Inicio
                <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
            </a>
        <ul class="nav nav-treeview">

                <?php if($_SESSION["id_role"]==1){ ?>
                <li class="nav-item">
                    <a href="<?php echo $ruta; ?>usuarios/listado.php" class="nav-link">
                    <i class="nav-icon bi bi-people-fill"></i>
                    <p>Usuarios</p>
                    </a>
                </li>
                <?php } ?>

                <?php if(in_array($_SESSION["id_role"], [1,2])){ ?>
                <li class="nav-item">
                    <a href="<?php echo $ruta; ?>empresas/listado.php" class="nav-link">
                    <i class="nav-icon bi bi-buildings"></i>
                    <p>Empresas</p>
                    </a>
                </li>
                <?php } ?>

                <?php if(in_array($_SESSION["id_role"], [1,3])){ ?>
                <li class="nav-item">
                    <a href="<?php echo $ruta; ?>alumnos/listado.php" class="nav-link">
                    <i class="nav-icon bi bi-mortarboard-fill"></i>
                    <p>Alumnos</p>
                    </a>
                </li>
                <?php } ?>

                <?php if(in_array($_SESSION["id_role"], [1,2,3])){ ?>
                <li class="nav-item">
                    <a href="<?php echo $ruta; ?>ofertas/listado.php" class="nav-link">
                    <i class="nav-icon bi bi-briefcase-fill"></i>
                    <p>Ofertas</p>
                    </a>
                </li>
                <?php } ?>
        
                <?php if(in_array($_SESSION["id_role"], [1,2,3])){ ?>
                <li class="nav-item">
                    <a href="<?php echo $ruta; ?>ref_ofertas_alumnos/listado.php" class="nav-link">
                    <i class="nav-icon bi bi-person-check-fill"></i>
                    <p>Inscripciones</p>
                    </a>
                </li>
                <?php } ?>
            </ul>            
        </nav>          
    </div>
</aside>