<?php

if(isset($_POST['buat'])){

$token = rand(100000,999999);

echo "
<script>
alert('Token : $token');
</script>
";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Token</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#0f172a">

<div class="container mt-5">

<div class="card p-4">

<h3>Buat Token</h3>

<form method="POST">

<div class="mb-3">
<label>Nama Pelanggan</label>
<input type="text"
class="form-control">
</div>

<button class="btn btn-success"
name="buat">
Generate Token
</button>

</form>

</div>

</div>

</body>
</html>