<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

$error = "";
$success = "";

if(isset($_POST['booking'])){

    $jadwal = $_POST['jadwal'];

    // VALIDASI
    if($jadwal == ""){

        $error = "Pilih jadwal dokter terlebih dahulu!";

    }else{

        // AMBIL NOMOR ANTRIAN TERAKHIR
        $antrian_query = mysqli_query($conn,"
        SELECT MAX(antrian) as nomor
        FROM booking
        ");

        $antrian_data = mysqli_fetch_assoc($antrian_query);

        $nomor_antrian = $antrian_data['nomor'] + 1;

        // JIKA BELUM ADA ANTRIAN
        if($nomor_antrian < 1){
            $nomor_antrian = 1;
        }

        // TANGGAL HARI INI
        $tanggal = date('Y-m-d');

        // INSERT BOOKING
        mysqli_query($conn,"
        INSERT INTO booking(
            id_user,
            id_jadwal,
            tanggal,
            antrian,
            status
        )
        VALUES(
            '".$user['id_user']."',
            '$jadwal',
            '$tanggal',
            '$nomor_antrian',
            'menunggu'
        )
        ");

        $id_booking = mysqli_insert_id($conn);

        // BUAT PEMBAYARAN OTOMATIS
        mysqli_query($conn,"
        INSERT INTO pembayaran(
            id_booking,
            metode,
            bukti,
            status
        )
        VALUES(
            '$id_booking',
            '',
            '',
            'belum bayar'
        )
        ");

        $success = "Booking berhasil! Nomor antrian Anda: ".$nomor_antrian;
    }
}

// AMBIL DATA JADWAL
$jadwal = mysqli_query($conn,"
SELECT *
FROM jadwal
JOIN dokter
ON jadwal.id_dokter = dokter.id_dokter
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Booking Klinik</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Booking Klinik
    </div>

    <!-- ALERT ERROR -->
    <?php if($error != ""){ ?>
        <div class="alert-error">
            <?= $error; ?>
        </div>
    <?php } ?>

    <!-- ALERT SUCCESS -->
    <?php if($success != ""){ ?>
        <div class="alert-success">
            <?= $success; ?>
        </div>
    <?php } ?>

    <!-- FORM BOOKING -->
    <div class="card">

        <div class="title">
            Form Booking
        </div>

        <br>

        <form method="POST">

            <div class="label">
                Pilih Jadwal Dokter
            </div>

            <select name="jadwal">

                <option value="">
                    -- Pilih Jadwal --
                </option>

                <?php while($j = mysqli_fetch_assoc($jadwal)){ ?>

                    <option value="<?= $j['id_jadwal']; ?>">

                        <?= $j['nama_dokter']; ?>
                        -
                        <?= $j['spesialis']; ?>
                        -
                        <?= $j['hari']; ?>
                        -
                        <?= $j['jam']; ?>

                    </option>

                <?php } ?>

            </select>

            <button type="submit" name="booking">
                Booking Sekarang
            </button>

        </form>

    </div>

    <!-- INFORMASI -->
    <div class="card">

        <div class="title">
            Informasi Booking
        </div>

        <br>

        ✅ Nomor antrian otomatis

        <br><br>

        ✅ Status booking realtime

        <br><br>

        ✅ Pembayaran setelah booking berhasil

    </div>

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