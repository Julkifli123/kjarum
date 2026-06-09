<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Pasien</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Dashboard Pasien
    </div>

    <!-- CARD WELCOME -->
    <div class="card">

        <div class="title">
            Selamat Datang 👋
        </div>

        <br>

        <b>Nama :</b>
        <?= $user['nama']; ?>

        <br><br>

        <b>Email :</b>
        <?= $user['email']; ?>

    </div>

    <!-- MENU -->
    <div class="menu">

        <a href="booking.php">
            <button>
                Booking
            </button>
        </a>

        <a href="antrian_saya.php">
            <button>
                Antrian
            </button>
        </a>

        <a href="pembayaran.php">
            <button>
                Pembayaran
            </button>
        </a>

        <a href="riwayat.php">
            <button>
                Riwayat
            </button>
        </a>

    </div>

    <br>

    <!-- INFO -->
    <div class="card">

        <div class="title">
            Informasi
        </div>

        <br>

        ✅ Booking online tanpa antre lama

        <br><br>

        ✅ Lihat status antrean secara realtime

        <br><br>

        ✅ Upload bukti pembayaran dengan mudah

    </div>

    <!-- LOGOUT -->
    <a href="logout.php">
        <button>
            Logout
        </button>
    </a>

</div>

<!-- NAVBAR -->
<div class="navbar">

    <a href="dashboard.php">
        Home
    </a>

    <a href="booking.php">
        Booking
    </a>

    <a href="antrian_saya.php">
        Antrian
    </a>

    <a href="riwayat.php">
        Riwayat
    </a>

</div>

</body>
</html>