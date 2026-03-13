<?php
include('include/config.php');
ini_set('display_errors', 1);

$stmt = $dbh->query('DESCRIBE tblbooking'); 
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
