<?php
include "config.php";

$id = $_GET['id'];

$data = mysqli_fetch_array(mysqli_query($conn,
"SELECT * FROM billingwarnet WHERE id='$id'"));

if(isset($_POST['update'])){

mysqli_query($conn,
"UPDATE billingwarnet SET
nama='$_POST[nama]',
pc='$_POST[pc]',
token='$_POST[token]',
durasi='$_POST[durasi]'
WHERE id='$id'
");

header("location:dashboard.php");
}
?>

<form method="POST">

<input type="text"
name="nama"
value="<?= $data['nama'] ?>">

<input type="text"
name="pc"
value="<?= $data['pc'] ?>">

<input type="text"
name="token"
value="<?= $data['token'] ?>">

<input type="number"
name="durasi"
value="<?= $data['durasi'] ?>">

<button name="update">
Update
</button>

</form>