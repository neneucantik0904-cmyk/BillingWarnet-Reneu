<?php
include "config.php";

$data=mysqli_query($conn,
"SELECT * FROM billingwarnet");
?>

<h2>Data Billing Warnet</h2>

<table border="1" width="100%" cellpadding="10">

<tr>
<th>No</th>
<th>Nama</th>
<th>PC</th>
<th>Token</th>
<th>Durasi</th>
</tr>

<?php
$no=1;
while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['pc'] ?></td>
<td><?= $d['token'] ?></td>
<td><?= $d['durasi'] ?></td>

</tr>

<?php } ?>

</table>

<script>
window.print();
</script>