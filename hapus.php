<?php

include "config.php";

$id = $_GET['id'];

mysqli_query($conn,
"DELETE FROM billingwarnet
WHERE id='$id'");

header("location:dashboard.php");

?>