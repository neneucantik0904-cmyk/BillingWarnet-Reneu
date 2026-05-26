<?php

include "config.php";

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE billingwarnet
SET status_pc='Kosong'
WHERE id='$id'");

header("location:dashboard.php");

?>