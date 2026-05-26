<?php

session_start();

include "config.php";

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];

$query = "SELECT * FROM users  
WHERE username='$username'
AND password='$password'";

$data = mysqli_query($conn,$query);

$cek = mysqli_num_rows($data);

if($cek > 0){

$_SESSION['login'] = true;

header("Location:dashboard.php");
exit;

}else{

echo "
<script>
alert('Username atau Password Salah');
</script>
";

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login Warnet</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#0f172a;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    width:400px;
    padding:30px;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="card shadow">

<h2 class="text-center mb-4">
LOGIN WARNET
</h2>

<form method="POST">

<div class="mb-3">

<label>Username</label>

<input type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control"
required>

</div>

<button type="submit"
name="login"
class="btn btn-primary w-100">

Login

</button>

</form>

</div>

</body>
</html>