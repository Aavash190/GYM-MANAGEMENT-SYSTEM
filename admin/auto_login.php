<?php
session_start();
$_SESSION['adminid'] = "admin";
header("Location: index.php");
