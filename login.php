<!DOCTYPE html>
<html>

<head>

<title>Login</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center">User Login</h2>

<form action="process_login.php" method="POST">

<input class="form-control mb-3"
type="email" name="email" placeholder="Email">

<input class="form-control mb-3"
type="password" name="password" placeholder="Password">

<button class="btn btn-success w-100">
Login
</button>

</form>

</div>

</body>
</html>