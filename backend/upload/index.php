<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../../auth/login.php");
    exit();
}
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Data Mahasiswa - Bank Sampah</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="../assets/img/polije.png" rel="icon">
  <link href="../assets/img/apple-touch-icon.png" rel="apple-touch-icon">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">


  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="../assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="../assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="../assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="../assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="../assets/css/style.css" rel="stylesheet">

  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
  <style>
    .card {
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      border: none;
      border-radius: 8px;
    }
    .table th {
      background-color: #f8f9fa;
      font-weight: 600;
    }
    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
    }
    
    /* Style untuk sidebar aktif */
    .nav-content.collapse.show {
      display: block !important;
    }
    .nav-link.active {
      color: #4154f1 !important;
      background: #f6f9ff !important;
    }
    .nav-link.active i {
      color: #4154f1 !important;
    }
    .bi-chevron-down.ms-auto {
      transition: transform 0.3s;
    }
    .nav-link[aria-expanded="true"] .bi-chevron-down {
      transform: rotate(180deg);
    }
  </style>
</head>
<body>
 <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="../index.php" class="logo d-flex align-items-center">
        <img src="../assets/img/banksampah.png" alt="">
        <span class="d-none d-lg-block">Bank Sampah</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <div class="search-bar">
      <form class="search-form d-flex align-items-center" method="POST" action="#">
        <input type="text" name="query" placeholder="Search" title="Enter search keyword">
        <button type="submit" title="Search"><i class="bi bi-search"></i></button>
      </form>
    </div><!-- End Search Bar -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-bell"></i>
            <span class="badge bg-primary badge-number">4</span>
          </a><!-- End Notification Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow notifications">
            <li class="dropdown-header">
              You have 4 new notifications
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-exclamation-circle text-warning"></i>
              <div>
                <h4>Lorem Ipsum</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>30 min. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-x-circle text-danger"></i>
              <div>
                <h4>Atque rerum nesciunt</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>1 hr. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-check-circle text-success"></i>
              <div>
                <h4>Sit rerum fuga</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>2 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="notification-item">
              <i class="bi bi-info-circle text-primary"></i>
              <div>
                <h4>Dicta reprehenderit</h4>
                <p>Quae dolorem earum veritatis oditseno</p>
                <p>4 hrs. ago</p>
              </div>
            </li>

            <li>
              <hr class="dropdown-divider">
            </li>
            <li class="dropdown-footer">
              <a href="#">Show all notifications</a>
            </li>

          </ul><!-- End Notification Dropdown Items -->

        </li><!-- End Notification Nav -->

        <li class="nav-item dropdown">

          <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-chat-left-text"></i>
            <span class="badge bg-success badge-number">3</span>
          </a><!-- End Messages Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow messages">
            <li class="dropdown-header">
              You have 3 new messages
              <a href="#"><span class="badge rounded-pill bg-primary p-2 ms-2">View all</span></a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="../assets/img/messages-1.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Maria Hudson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>4 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="../assets/img/messages-2.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>Anna Nelson</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>6 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="message-item">
              <a href="#">
                <img src="../assets/img/messages-3.jpg" alt="" class="rounded-circle">
                <div>
                  <h4>David Muldon</h4>
                  <p>Velit asperiores et ducimus soluta repudiandae labore officia est ut...</p>
                  <p>8 hrs. ago</p>
                </div>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li class="dropdown-footer">
              <a href="#">Show all messages</a>
            </li>

          </ul><!-- End Messages Dropdown Items -->

        </li><!-- End Messages Nav -->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="../assets/img/profile-img.jpg" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">Aditya Fadni</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              <h6>Aditya Fadni</h6>
              <span>Web Admin</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="../../auth/logout.php">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <?php 
  $current_file = basename($_SERVER['PHP_SELF']);
  $current_folder = basename(dirname($_SERVER['PHP_SELF']));
  ?>
  
  <ul class="sidebar-nav" id="sidebar-nav">
    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="../../frontend/dashboard.php">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Index -->
    <li class="nav-item">
      <a class="nav-link collapsed" href="../index.php">
        <i class="bi bi-file-earmark"></i>
        <span>Index</span>
      </a>
    </li>

    <!-- Tables -->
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
          <a href="../crud/table.php" class="<?php echo ($current_folder == 'crud' && $current_file == 'table.php') ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>General Tables</span>
          </a>
        </li>
        <li>
          <a href="../crud-oop/index.php" class="<?php echo ($current_folder == 'crud-oop') ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>Mahasiswa</span>
          </a>
        </li>
      </ul>
    </li>

    <!-- Upload -->
    <li class="nav-item">
      <a class="nav-link <?php echo ($current_folder == 'upload') ? '' : 'collapsed'; ?>" 
         data-bs-target="#upload-nav" data-bs-toggle="collapse" href="#"
         aria-expanded="<?php echo ($current_folder == 'upload') ? 'true' : 'false'; ?>">
        <i class="bi bi-upload"></i>
        <span>Upload</span>
        <i class="bi bi-chevron-down ms-auto"></i>
      </a>
      <ul id="upload-nav" class="nav-content collapse <?php echo ($current_folder == 'upload') ? 'show' : ''; ?>" data-bs-parent="#sidebar-nav">
        <li>
          <a href="../upload/index.php" class="<?php echo ($current_file == 'index.php' && $current_folder == 'upload') ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>Upload File</span>
          </a>
        </li>
      </ul>
    </li>
  </ul>
</aside>
<!-- End Sidebar -->
  <!-- ======= Main Content ======= -->
  <main id="main" class="main">
    <div class="pagetitle">
      <h1>Upload File</h1>
    </div>

    <section class="section">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Upload File (Simpan ke Database)</h5>

          <form action="upload.php" method="post" enctype="multipart/form-data" class="mb-3">
            <div class="input-group">
              <input type="file" name="file" class="form-control" required>
              <button class="btn btn-primary" type="submit">
                <i class="bi bi-upload"></i> Upload Sekarang
              </button>
            </div>
          </form>

          <h5 class="mt-4">Daftar File Upload</h5>
          <div class="table-responsive">
            <table id="fileTable" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Asli</th>
                  <th>Nama Tersimpan</th>
                  <th>Tipe</th>
                  <th>Ukuran (KB)</th>
                  <th>Tanggal Upload</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                $result = $conn->query("SELECT * FROM files ORDER BY id DESC");
                if ($result->num_rows > 0):
                    $no = 1;
                    while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars($row['original_name']) ?></td>
                  <td><?= htmlspecialchars($row['new_name']) ?></td>
                  <td><?= htmlspecialchars($row['mime_type']) ?></td>
                  <td><?= round($row['size']/1024, 2) ?></td>
                  <td><?= $row['upload_date'] ?></td>
                  <td>
                    <a href="uploads/<?= urlencode($row['new_name']) ?>" target="_blank" class="btn btn-sm btn-success">
                      <i class="bi bi-eye"></i> Lihat
                    </a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger btn-delete">
                      <i class="bi bi-trash"></i> Hapus
                    </a>
                  </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7" class="text-center">Belum ada file diunggah.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ======= Footer ======= -->
  <?php include '../footer.php'; ?>

  <!-- Vendor JS -->
  <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
 <script>
$(document).ready(function() {
  // Konfirmasi hapus
  $('.btn-delete').on('click', function(e) {
    e.preventDefault();
    const href = $(this).attr('href');
    Swal.fire({
      title: 'Yakin hapus file ini?',
      text: 'Data akan dihapus permanen!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!'
    }).then((result) => {
      if (result.isConfirmed) {
        document.location.href = href;
      }
    });
  });

  // Notifikasi hasil hapus & upload
  const urlParams = new URLSearchParams(window.location.search);
  const deleted = urlParams.get('deleted');
  const uploaded = urlParams.get('uploaded');
  const error = urlParams.get('error');

  if (deleted === '1') {
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: 'File berhasil dihapus.',
      showConfirmButton: false,
      timer: 2000
    }).then(() => {
      window.history.replaceState(null, null, window.location.pathname);
    });

  } else if (deleted === '0') {
    Swal.fire({
      icon: 'error',
      title: 'Gagal!',
      text: 'File tidak ditemukan atau gagal dihapus!',
      showConfirmButton: false,
      timer: 2000
    }).then(() => {
      window.history.replaceState(null, null, window.location.pathname);
    });
  }

  if (uploaded === '1') {
    Swal.fire({
      icon: 'success',
      title: 'Upload Berhasil!',
      text: 'File kamu sudah berhasil diunggah!',
      showConfirmButton: false,
      timer: 2000
    }).then(() => {
      window.history.replaceState(null, null, window.location.pathname);
    });
  }
if (error) {
    let msg = '';
    switch (error) {
      case 'nofile':
        msg = 'Tidak ada file yang dikirim!';
        break;
      case 'uploadfail':
        msg = 'Gagal upload file!';
        break;
      case 'toolarge':
        msg = 'Ukuran file terlalu besar (maks 5MB)!';
        break;
      case 'ext':
        msg = 'Ekstensi file tidak diizinkan!';
        break;
      case 'mime':
        msg = 'Tipe file tidak diizinkan!';
        break;
      case 'movefail':
        msg = 'Gagal menyimpan file ke folder uploads!';
        break;
      default:
        msg = 'Terjadi kesalahan saat upload!';
    }

    Swal.fire({
      icon: 'error',
      title: 'Gagal!',
      text: msg,
      showConfirmButton: true
    }).then(() => {
      window.history.replaceState(null, null, window.location.pathname);
    });
  }
});
</script>
</body>
</html>
