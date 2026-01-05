<?php
session_start();
include 'koneksi.php';

if (isset($_POST['submit'])) {
    
    $lapangan  = mysqli_real_escape_string($conn, $_POST['lapangan']);
    $nama_user = mysqli_real_escape_string($conn, $_POST['nama_user']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $tanggal   = $_POST['tanggal'];
    $jam       = $_POST['jam'];

    
    if (empty($lapangan) || empty($nama_user) || empty($email) || empty($tanggal) || empty($jam)) {
        $_SESSION['error'] = "Semua kolom wajib diisi!";
        header("Location: booking.php");
        exit();
    }

    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Format email tidak valid!";
        header("Location: booking.php");
        exit();
    }

    
    $sql = "INSERT INTO bookings (lapangan, nama_user, email, tanggal, jam) 
            VALUES ('$lapangan', '$nama_user', '$email', '$tanggal', '$jam')";

    if (mysqli_query($conn, $sql)) {
        
        $_SESSION['pesan'] = "Booking Berhasil!";
        header("Location: booking.php");
    } else {
        $_SESSION['error'] = "Terjadi kesalahan: " . mysqli_error($conn);
        header("Location: booking.php");
    }
} else {
    
    header("Location: booking.php");
}
?>