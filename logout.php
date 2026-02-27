<?php
session_start();
session_destroy(); // Hancurkan semua sesi login
header("location:login.php"); // Balikin ke halaman login
?>