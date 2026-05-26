<?php

include "config.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn,
"SELECT * FROM billingwarnet WHERE id='$id'"));

?>

<!DOCTYPE html>
<html>
<head>

<title>Print Billing</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    padding:40px;
    font-family:Arial;
}

.judul{
    text-align:center;
    margin-bottom:30px;
}

table{
    width:100%;
}

</style>

</head>

<body>

<div class="judul">

<h2>R WARNET</h2>

<p>Data Billing Pelanggan</p>

</div>

<table class="table table-bordered">

<tr>
<th width="30%">Nama Pelanggan</th>
<td><?= $data['nama'] ?></td>
</tr>

<tr>
<th>PC</th>
<td><?= $data['pc'] ?></td>
</tr>

<tr>
<th>Token</th>
<td><?= $data['token'] ?></td>
</tr>

<tr>
<th>Jam Mulai</th>
<td><?= $data['jam_mulai'] ?></td>
</tr>

<tr>
<th>Durasi</th>
<td><?= $data['durasi'] ?> Jam</td>
</tr>

<tr>
<th>Harga</th>
<td>Rp. <?= number_format($data['harga']) ?></td>
</tr>

<tr>
<th>Status</th>
<td><?= $data['status'] ?></td>
</tr>

</table>

<br>

<div class="text-end">

<p>
Admin Warnet
</p>

<br><br><br>

____________________

</div>

<script>

window.print();

</script>

</body>
</html>