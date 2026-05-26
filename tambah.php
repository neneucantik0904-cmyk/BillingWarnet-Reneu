<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

include "config.php";

if(isset($_POST['simpan'])){

$pc = $_POST['pc'];

$cek_pc = mysqli_query($conn,
"SELECT * FROM billingwarnet
WHERE pc='$pc'
AND status_pc='Dipakai'");

$cek = mysqli_num_rows($cek_pc);

if($cek > 0){

echo "
<script>
alert('PC Sedang Digunakan!');
window.location='tambah.php';
</script>
";

}else{

$harga_total =
$_POST['durasi'] * $_POST['harga'];

mysqli_query($conn,
"INSERT INTO billingwarnet VALUES(
'',
'$_POST[nama]',
'$_POST[pc]',
'$_POST[token]',
'$_POST[jam]',
'$_POST[durasi]',
'$harga_total',
'Aktif',
'Dipakai'
)");

header("location:dashboard.php");

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
}

.card{
    border-radius:20px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="mb-4">
Tambah Billing Warnet
</h3>

<form method="POST">

<div class="mb-3">

<label>Nama Pelanggan</label>

<input type="text"
name="nama"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Nomor PC</label>

<select name="pc"
class="form-control"
required>

<option value="">
-- Pilih PC --
</option>

<option>PC 1</option>
<option>PC 2</option>
<option>PC 3</option>
<option>PC 4</option>
<option>PC 5</option>
<option>PC 6</option>
<option>PC 7</option>
<option>PC 8</option>
<option>PC 9</option>
<option>PC 10</option>
<option>PC 11</option>
<option>PC 12</option>
<option>PC 13</option>
<option>PC 14</option>
<option>PC 15</option>
<option>PC 16</option>
<option>PC 17</option>
<option>PC 18</option>
<option>PC 19</option>
<option>PC 20</option>
</select>

</div>

<div class="mb-3">

<label>Token</label>

<input type="text"
name="token"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Jam Mulai</label>

<input type="datetime-local"
name="jam"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Durasi (Jam)</label>

<input type="number"
name="durasi"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Tarif Perjam</label>

<input type="number"
name="harga"
class="form-control"
value="5000"
readonly>

</div>

<button type="submit"
name="simpan"
class="btn btn-primary">

Simpan

</button>

<a href="dashboard.php"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</body>
</html>