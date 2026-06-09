<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

$error = "";
$success = "";

// UPLOAD PEMBAYARAN
if(isset($_POST['bayar'])){

    $id_pembayaran = $_POST['id_pembayaran'];
    $metode = $_POST['metode'];

    // VALIDASI
    if($metode == ""){

        $error = "Pilih metode pembayaran!";

    }else{

        // CEK FILE
        if($_FILES['bukti']['name'] == ""){

            $error = "Upload bukti pembayaran!";

        }else{

            $nama_file = time().'_'.$_FILES['bukti']['name'];
            $tmp = $_FILES['bukti']['tmp_name'];

            move_uploaded_file(
                $tmp,
                "bukti/".$nama_file
            );

            // UPDATE PEMBAYARAN
            mysqli_query($conn,"
            UPDATE pembayaran
            SET
                metode='$metode',
                bukti='$nama_file',
                status='menunggu verifikasi'
            WHERE id_pembayaran='$id_pembayaran'
            ");

            $success = "Bukti pembayaran berhasil diupload!";
        }
    }
}

// AMBIL DATA PEMBAYARAN USER
$data = mysqli_query($conn,"
SELECT
    pembayaran.*,
    booking.antrian,
    booking.status as status_booking,
    dokter.nama_dokter
FROM pembayaran

JOIN booking
ON pembayaran.id_booking = booking.id_booking

JOIN jadwal
ON booking.id_jadwal = jadwal.id_jadwal

JOIN dokter
ON jadwal.id_dokter = dokter.id_dokter

WHERE booking.id_user = '".$user['id_user']."'

ORDER BY pembayaran.id_pembayaran DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Pembayaran</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        Pembayaran
    </div>

    <!-- ALERT -->
    <?php if($error != ""){ ?>
        <div class="alert-error">
            <?= $error; ?>
        </div>
    <?php } ?>

    <?php if($success != ""){ ?>
        <div class="alert-success">
            <?= $success; ?>
        </div>
    <?php } ?>

    <!-- DATA PEMBAYARAN -->
    <?php if(mysqli_num_rows($data) > 0){ ?>

        <?php while($d = mysqli_fetch_assoc($data)){ ?>

            <div class="card">

                <div class="title">
                    Pembayaran Antrian #<?= $d['antrian']; ?>
                </div>

                <br>

                <b>Dokter :</b>
                <?= $d['nama_dokter']; ?>

                <br><br>

                <b>Total :</b>
                Rp 50.000

                <br><br>

                <b>Status :</b>

                <?php if($d['status'] == "belum bayar"){ ?>

                    <span class="status-menunggu">
                        Belum Bayar
                    </span>

                <?php } ?>

                <?php if($d['status'] == "menunggu verifikasi"){ ?>

                    <span class="status-dipanggil">
                        Menunggu Verifikasi
                    </span>

                <?php } ?>

                <?php if($d['status'] == "lunas"){ ?>

                    <span class="status-selesai">
                        Lunas
                    </span>

                <?php } ?>

                <br><br>

                <!-- FORM UPLOAD -->
                <?php if($d['status'] == "belum bayar"){ ?>

                    <form method="POST" enctype="multipart/form-data">

                        <input
                            type="hidden"
                            name="id_pembayaran"
                            value="<?= $d['id_pembayaran']; ?>"
                        >

                        <div class="label">
                            Metode Pembayaran
                        </div>

                        <select name="metode">

                            <option value="">
                                -- Pilih Metode --
                            </option>

                            <option value="Transfer Bank">
                                Transfer Bank
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                            <option value="Cash">
                                Cash
                            </option>

                        </select>

                        <div class="label">
                            Upload Bukti
                        </div>

                        <input
                            type="file"
                            name="bukti"
                        >

                        <button type="submit" name="bayar">
                            Upload Pembayaran
                        </button>

                    </form>

                <?php } ?>

                <!-- PREVIEW BUKTI -->
                <?php if($d['bukti'] != ""){ ?>

                    <br>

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

            Belum ada pembayaran.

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