<?php

session_start();

include "config.php";

$data = mysqli_query($conn,
"SELECT * FROM billingwarnet ORDER BY id DESC");
$total_transaksi = mysqli_num_rows($data);

$pendapatan = mysqli_query($conn,
"SELECT SUM(harga) as total FROM billingwarnet");

$p = mysqli_fetch_array($pendapatan);

$total_pendapatan = $p['total'];

$tarif = 5000;
?>

<!DOCTYPE html>
<html>
<head>

<title>Billing Warnet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:#0f172a;
    font-family:Arial;
}

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    background:#020617;
}

.logo{
    color:white;
    text-align:center;
    padding:25px;
    font-size:28px;
    border-bottom:1px solid #1e293b;
}

.menu{
    margin-top:20px;
}

.menu a{
    display:block;
    color:white;
    text-decoration:none;
    padding:18px 25px;
    font-size:18px;
    transition:0.3s;
}

.menu a:hover{
    background:#1e293b;
    padding-left:35px;
}

.content{
    margin-left:250px;
    padding:25px;
}

.topbar{
    background:white;
    border-radius:15px;
    padding:15px 20px;
    margin-bottom:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.pc-card{
    border-radius:20px;
    padding:20px;
    color:white;
    margin-bottom:20px;
}

.aktif{
    background:#10b981;
}

.habis{
    background:#ef4444;
}

.timer{
    font-size:30px;
    font-weight:bold;
}

.warning{
    animation:blink 1s infinite;
}

@keyframes blink{
    50%{
        opacity:0.5;
    }
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
💻 R WARNET
</div>

<div class="menu">

<a href="dashboard.php">
🏠 Dashboard
</a>

<a href="tambah.php">
➕ Tambah Billing
</a>

<a href="print.php">
🖨️ Print Data
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

</div>

<div class="content">

<div class="topbar">

<h4>Dashboard Billing Warnet</h4>

<h5 id="jam"></h5>

</div>

<?php

$pc_aktif = mysqli_num_rows(mysqli_query($conn,
"SELECT * FROM billingwarnet WHERE status_pc='Dipakai'"));

$pc_kosong = 20 - $pc_aktif;

?>

<div class="row mb-4">

<div class="col-md-4">

<div style="
background:#3b82f6;
padding:20px;
border-radius:20px;
color:white;
">

<h5>Total Pendapatan</h5>

<h2>
Rp <?= number_format($total_pendapatan,0,",",".") ?>
</h2>

</div>

</div>

<div class="col-md-4">

<div style="
background:#10b981;
padding:20px;
border-radius:20px;
color:white;
">

<h5>Tarif Perjam</h5>

<h2>
Rp <?= number_format($tarif,0,",",".") ?>
</h2>

</div>

</div>

<div class="col-md-4">

<div style="
background:#ef4444;
padding:20px;
border-radius:20px;
color:white;
">

<h5>Total Transaksi</h5>

<h2>
<?= $total_transaksi ?>
</h2>

</div>

</div>

</div>

<div class="row mb-4">

<div class="col-md-6">

<div style="
background:#2563eb;
padding:20px;
border-radius:20px;
color:white;
">

<h5>PC Dipakai</h5>

<h2><?= $pc_aktif ?></h2>

</div>

</div>

<div class="col-md-6">

<div style="
background:#64748b;
padding:20px;
border-radius:20px;
color:white;
">

<h5>PC Kosong</h5>

<h2><?= $pc_kosong ?></h2>

</div>

</div>

</div>

<div class="row">

<?php
while($d=mysqli_fetch_array($data)){

$habis = strtotime($d['jam_mulai']) + ($d['durasi'] * 3600);

$sisa = $habis - time();

$status = "aktif";

if($sisa <= 0){
$status = "habis";
}
?>

<div class="col-md-4">

<div class="pc-card <?= $status ?>">

<h3><?= $d['pc'] ?></h3>

<p>

Status PC :

<?php
if($d['status_pc']=="Dipakai"){
echo "<span class='badge bg-dark'>
Dipakai
</span>";
}else{
echo "<span class='badge bg-light text-dark'>
Kosong
</span>";
}
?>

</p>

<h5><?= $d['nama'] ?></h5>

<p>
Token :
<?= $d['token'] ?>
</p>

<p>
Jam Mulai :
<?= $d['jam_mulai'] ?>
</p>

<p>
Durasi :
<?= $d['durasi'] ?> Jam
</p>

<p>
Harga :
Rp <?= number_format($d['harga'],0,",",".") ?>
</p>

<?php
if($sisa > 0){
?>

<div class="timer warning"
id="timer<?= $d['id'] ?>">
</div>

<?php
}else{
?>

<h4>WAKTU HABIS</h4>

<?php } ?>

<br>

<a href="edit.php?id=<?= $d['id'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="selesai.php?id=<?= $d['id'] ?>"
class="btn btn-danger btn-sm">
Selesai
</a>

<a href="hapus.php?id=<?= $d['id'] ?>"
class="btn btn-dark btn-sm"
onclick="return confirm('Yakin ingin menghapus data?')">
Hapus
</a>

<a href="print_satu.php?id=<?= $d['id'] ?>"
class="btn btn-light btn-sm">
Print
</a>

</div>

</div>

<?php } ?>

</div>

</div>

<script>

function tampilJam(){

let waktu = new Date();

let jam = waktu.getHours();
let menit = waktu.getMinutes();
let detik = waktu.getSeconds();

document.getElementById("jam").innerHTML =
jam + ":" + menit + ":" + detik;

}

setInterval(tampilJam,1000);

</script>

<script>

<?php
mysqli_data_seek($data,0);

while($d=mysqli_fetch_array($data)){

$habis = strtotime($d['jam_mulai']) + ($d['durasi'] * 3600);
?>

var countDown<?= $d['id'] ?> =
new Date("<?= date('Y-m-d H:i:s',$habis) ?>").getTime();

var x<?= $d['id'] ?> = setInterval(function(){

var now = new Date().getTime();

var distance =
countDown<?= $d['id'] ?> - now;

var hours =
Math.floor((distance % (1000 * 60 * 60 * 24))
/ (1000 * 60 * 60));

var minutes =
Math.floor((distance % (1000 * 60 * 60))
/ (1000 * 60));

var seconds =
Math.floor((distance % (1000 * 60))
/ 1000);

document.getElementById("timer<?= $d['id'] ?>")
.innerHTML =
hours + ":" + minutes + ":" + seconds;

if(distance < 0){

clearInterval(x<?= $d['id'] ?>);

document.getElementById("timer<?= $d['id'] ?>")
.innerHTML = "WAKTU HABIS";

}

},1000);

<?php } ?>

</script>

</body>
</html>