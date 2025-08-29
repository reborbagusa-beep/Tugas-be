<!DOCTYPE html>
<html lang="en">
<head>
          <meta charset="UTF-8">
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <title>Document</title>
</head>
<body>
 <?php
include 'header.php';
?>
<h2>Hubungi Kami</h2>
<form>
    <label>Nama:</label><br>
    <input type="text" name="nama"><br><br>

    <label>Pesan:</label><br>
    <textarea name="pesan"></textarea><br><br>

    <button type="submit">Kirim</button>
</form>
<?php
require 'footer.php';
?>
</body>
</html>