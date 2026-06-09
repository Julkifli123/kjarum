<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

// AMBIL DATA RIWAYAT
$data = mysqli_query($conn,"
SELECT
    booking.*,
    dokter.nama_dokter,
    dokter.spesialis,
    jadwal.hari,
    jadwal.jam,
    pembayaran.metode,
    pembayaran.status as status_pembayaran,
    pembayaran.bukti

FROM booking

JOIN jadwal
ON booking.id_jadwal = jadwal.id_jadwal

JOIN dokter
ON jadwal.id_dokter = dokter.id_dokter

LEFT JOIN pembayaran
ON booking.id_booking = pembayaran.id_booking

WHERE booking.id_user = '".$user['id_user']."'

ORDER BY booking.id_booking DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Riwayat Booking</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Riwayat Booking
    </div>

    <!-- CEK DATA -->
    <?php if(mysqli_num_rows($data) > 0){ ?>

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

            <div class="card">

                <div class="title">
                    Booking #<?= $d['id_booking']; ?>
                </div>

                <br>

                <b>Nomor Antrian :</b>
                <?= $d['antrian']; ?>

                <br><br>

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

                <b>Status Booking :</b>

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

                <br><br>

                <b>Metode Pembayaran :</b>

                <?php
                if($d['metode'] != ""){
                    echo $d['metode'];
                }else{
                    echo "-";
                }
                ?>

                <br><br>

                <b>Status Pembayaran :</b>

                <?php if($d['status_pembayaran'] == "belum bayar"){ ?>

                    <span class="status-menunggu">
                        Belum Bayar
                    </span>

                <?php } ?>

                <?php if($d['status_pembayaran'] == "menunggu verifikasi"){ ?>

                    <span class="status-dipanggil">
                        Menunggu Verifikasi
                    </span>

                <?php } ?>

                <?php if($d['status_pembayaran'] == "lunas"){ ?>

                    <span class="status-selesai">
                        Lunas
                    </span>

                <?php } ?>

                <!-- BUKTI -->
                <?php if($d['bukti'] != ""){ ?>

                    <br><br>

                    <b>Bukti Pembayaran :</b>

                    <br><br>

                    <img
                        src="bukti/<?= $d['bukti']; ?>"
                        width="100%"
                        style="border-radius:10px;"
                    >

                <?php } ?>

            </div>

        <?php } ?>

    <?php }else{ ?>

        <div class="card">

            Belum ada riwayat booking.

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