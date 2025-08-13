<?php 
session_start();
if(!isset($_SESSION["user"])) {
    header("Location: form.php");
    exit;
}

$page = $_GET['page'] ?? 'home'; // default halaman
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard Sidebar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f4f4;
            display: flex;
        }
        nav {
            background: #2c3e50;
            width: 200px;
            height: 100vh;
            padding: 20px 10px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
        }
        nav a {
            color: white;
            padding: 10px;
            margin-bottom: 5px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 4px;
            display: block;
        }
        nav a:hover {
            background: #34495e;
        }
        
        .container {
            flex: 1;
            padding: 20px;
            background: white;
            margin-left: 220px;
            margin-top: 20px;
            border-radius: 5px;
            min-height: calc(100vh - 40px);
        }

        .logout {
            margin-top: auto;
            color: white;
            background: #e74c3c;
            text-align: center;
        }
        .logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>


<nav>
    <a href="?page=home">Home</a>
    <a href="?page=nilai">Nilai</a>
    <a href="?page=kehadiran">Kehadiran</a>
    <a href="?page=jadwal">Jadwal</a>
    <a href="?page=pengaturan">Pengaturan</a>
    <a href="?page=laporan">Laporan</a>
    <a href="logout.php" class="logout">Logout</a>
</nav>


<div class="container">
<?php
switch($page) {
    case 'home':
        echo "<h2>Selamat Datang, ".$_SESSION['user']."</h2>
              <p>Ini adalah halaman Home.</p>;
              <p>Nama saya Azzam Arditia Reymizar, lahir di Makassar pada 6 Juli 2009. Saat ini saya merupakan siswa di Ibnul Qayyim Islamic School. Saya memiliki minat besar di bidang olahraga, khususnya futsal, dan sering mengikuti berbagai turnamen antar sekolah. Selain itu, saya juga tertarik pada bahasa Arab karena keindahan dan makna mendalam yang terkandung di dalamnya.

Di luar kegiatan akademik, saya senang mempelajari hal baru, terutama yang berhubungan dengan keterampilan komunikasi dan pengembangan diri. Saya bercita-cita menjadi guru bahasa Arab yang mampu menginspirasi generasi muda untuk mencintai bahasa ini.</p>";
        break;

    case 'nilai':
        echo "<h2>Data Nilai</h2>
              <p>Daftar nilai akan tampil di sini.</p>";
        break;

    case 'kehadiran':
        echo "<h2>Kehadiran</h2>
              <p>Data kehadiran akan tampil di sini.</p>";
        break;

    case 'jadwal':
        echo "<h2>Jadwal</h2>
              <p>Jadwal kegiatan akan tampil di sini.</p>";
        break;

    case 'pengaturan':
        echo "<h2>Pengaturan Akun</h2>
              <p>Ubah data akun Anda di sini.</p>";
        break;

    case 'laporan':
        echo "<h2>Laporan</h2>
              <p>Laporan akan tampil di sini.</p>";
        break;

    default:
        echo "<h2>404 - Halaman tidak ditemukan</h2>";
}
?>
</div>

</body>
</html>
