<?php
if (!isset($_COOKIE["pesanAdmin"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>
<body>

<h2>Halaman Index</h2>

<?php
echo "<p class='msg'>" . $_COOKIE["pesanAdmin"] . "</p>";
?>

<p><a href="login.php">Logout</a></p>

</body>
</html>
