<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $captcha  = $_POST['captcha'];

    // cek captcha
    if($captcha != $_SESSION['captcha']){
        echo "<script>
                alert('Captcha salah!');
                window.location='login.php';
              </script>";
        exit;
    }

    // cek username dan password di database
    $query = mysqli_query($conn, "SELECT * FROM staf WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if($data){

        $_SESSION['username'] = $data['username'];
        $_SESSION['password'] = $data['password'];
        $_SESSION['id_staf']  = $data['id_staf'];

        echo "<script>
                alert('Login berhasil!');
                window.location='index.php';
              </script>";

    }else{

        echo "<script>
                alert('Username atau Password salah!');
                window.location='login.php';
              </script>";

    }

}else{

    header("Location: login.php");

}
?>