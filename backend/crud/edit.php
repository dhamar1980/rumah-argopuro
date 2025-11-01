<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="../assets/img/polije.png" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            backdrop-filter: blur(8px);
            z-index: 0;
        }
        
        .container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.15);
            padding: 40px;
            border-radius: 16px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.8s ease-in-out;
            margin: auto;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .container h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #fff;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #fff;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            outline: none;
            font-size: 15px;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
            background: #6a11cb;
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #2575fc;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #fff;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<?php
include '../../auth/db.php';

// ambil data user berdasarkan id
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id='$id'");
    $user = mysqli_fetch_assoc($result);
}

// update data
if (isset($_POST['submit'])) {
    $id       = $_POST['id'];
    $username = $_POST['username'];
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $address  = $_POST['address'];
    $phone    = $_POST['phone'];

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE users SET username='$username', password='$password', name='$name', 
                email='$email', address='$address', phone='$phone' WHERE id='$id'";
    } else {
        $sql = "UPDATE users SET username='$username', name='$name', 
                email='$email', address='$address', phone='$phone' WHERE id='$id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data user berhasil diperbarui.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = 'table.php';
            });
        </script>
        ";
        exit;
    } else {
        echo "
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Data user gagal diperbarui.'
            });
        </script>
        ";
    }
}
?>

<div class="container">
    <h2><i class="fa fa-user-edit"></i> Edit User</h2>
    <form method="POST" action="">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="<?php echo $user['username']; ?>" required>
        </div>
        <div class="form-group">
            <label>Password (kosongkan jika tidak diganti)</label>
            <input type="password" name="password">
        </div>
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="name" placeholder="<?php echo $user['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="<?php echo $user['email']; ?>">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="address" placeholder="<?php echo $user['address']; ?>">
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="phone" placeholder="<?php echo $user['phone']; ?>">
        </div>
        <button type="submit" name="submit" class="btn"><i class="fa fa-save"></i> Update</button>
    </form>
    <a href="table.php" class="back-link"><i class="fa fa-arrow-left"></i> Kembali</a>
</div>

</body>
</html>
