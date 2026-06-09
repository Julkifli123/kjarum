<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

// AMBIL DATA ANTRIAN USER
$data = mysqli_query($conn,"
SELECT 
    booking.*,
    dokter.nama_dokter,
    dokter.spesialis,
    jadwal.hari,
    jadwal.jam
FROM booking

JOIN jadwal
ON booking.id_jadwal = jadwal.id_jadwal

JOIN dokter
ON jadwal.id_dokter = dokter.id_dokter

WHERE booking.id_user = '".$user['id_user']."'

ORDER BY booking.id_booking DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Antrian Saya</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Antrian Saya
    </div>

    <!-- CEK ADA ANTRIAN / TIDAK -->
    <?php if(mysqli_num_rows($data) > 0){ ?>

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

            <div class="card">

                <div class="title">
                    Nomor Antrian:
                    <?= $d['antrian']; ?>
                </div>

                <br>

                <b>Dokter :</b>
                <?= $d['nama_dokter']; ?>

                <br><br>

                <b>Spesialis :</b>
                <?= $d['spesialis']; ?>

                <br><br>

                <b>Hari :</b>
                <?= $d['hari']; ?>

                <br><br>

                <b>Jam :</b>
                <?= $d['jam']; ?>

                <br><br>

                <b>Tanggal Booking :</b>
                <?= $d['tanggal']; ?>

                <br><br>

                <b>Status :</b>

                <?php if($d['status'] == "menunggu"){ ?>

                    <span class="status-menunggu">
                        Menunggu
                    </span>

                <?php } ?>

                <?php if($d['status'] == "dipanggil"){ ?>

                    <span class="status-dipanggil">
                        Dipanggil
                    </span>

                <?php } ?>

                <?php if($d['status'] == "selesai"){ ?>

                    <span class="status-selesai">
                        Selesai
                    </span>

                <?php } ?>

            </div>

        <?php } ?>

    <?php }else{ ?>

        <div class="card">

            Anda belum memiliki antrian.

        </div>

    <?php } ?>

    <!-- BUTTON -->
    <a href="dashboard.php">
        <button>
            Kembali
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