<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
    <ul class="sidebar-nav" id="sidebar-nav">

        <li class="nav-item">
            <a class="nav-link collapsed" href="../frontend/dashboard.php">
                <i class="bi bi-grid"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed" href="index.php">
                <i class="bi bi-file-earmark"></i>
                <span>Index</span>
            </a>
        </li>

      <!-- Menu Tables -->
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_folder == 'crud' || $current_folder == 'crud-oop') ? '' : 'collapsed'; ?>" 
         data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#"
         aria-expanded="<?php echo ($current_folder == 'crud' || $current_folder == 'crud-oop') ? 'true' : 'false'; ?>">
        <i class="bi bi-layout-text-window-reverse"></i>
        <span>Tables</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="tables-nav" class="nav-content collapse <?php echo ($current_folder == 'crud' || $current_folder == 'crud-oop') ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li>
          <a href="crud/table.php" class="<?php echo ($current_folder == 'crud' && $current_file == 'table.php') ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>General Tables</span>
          </a>
        </li>
        <li>
          <a href="crud-oop/index.php" class="<?php echo ($current_folder == 'crud-oop') ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>Mahasiswa</span>
          </a>
        </li>
      </ul>
    </li>

        <!-- Menu Upload -->
        <li class="nav-item">
            <a class="nav-link collapsed" data-bs-target="#upload-nav" data-bs-toggle="collapse" href="#">
                <i class="bi bi-upload"></i>
                <span>Upload</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="upload-nav" class="nav-content collapse" data-bs-parent="#sidebar-nav">
                <li>
                    <a href="upload/index.php">
                        <i class="bi bi-circle"></i>
                        <span>Upload File</span>
                    </a>
                </li>
            </ul>
        </li>

    </ul>
</aside>
<!-- ======= End Sidebar ======= -->
