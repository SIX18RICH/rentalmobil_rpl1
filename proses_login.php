<?php

session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query(
$conn,
"SELECT * FROM user
WHERE username='$username'
AND password='$password'"
);

$cek = mysqli_num_rows($data);

if($cek > 0){

    $user = mysqli_fetch_assoc($data);

    if($user['role']=="admin"){

        $_SESSION['id_user']=$user['id_user'];

        header(
        "location:admin/dashboard.php"
        );

    }else{

        $_SESSION['id_user']=$user['id_user'];

        header(
        "location:penyewa/dashboard.php"
        );
    }

}else{

    echo "Login Gagal";

}
?>