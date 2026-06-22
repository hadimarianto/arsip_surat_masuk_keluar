<?php

session_start();
include 'config/koneksi.php';

$username = mysqli_real_escape_string(
    $koneksi,
    $_POST['username']
);

$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM users WHERE username='$username'"
);

$data = mysqli_fetch_assoc($query);

if($data){

    if(password_verify($password, $data['password'])){

        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $data['id'];
        $_SESSION['nama'] = $data['nama_lengkap'];

        header("Location: dashboard.php");
        exit;

    }else{

        echo "
        <script>
        alert('Password Salah!');
        window.location='login.php';
        </script>
        ";
    }

}else{

    echo "
    <script>
    alert('Username Tidak Ditemukan!');
    window.location='login.php';
    </script>
    ";
}
?>