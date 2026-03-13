<?php
include('include/config.php');
ini_set('display_errors', 1);

$stmt = $dbh->query('DESCRIBE tblpackage'); 
echo "tblpackage:\n";
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

$stmt2 = $dbh->query('DESCRIBE tbladdpackage'); 
echo "\ntbladdpackage:\n";
print_r($stmt2->fetchAll(PDO::FETCH_ASSOC));
?>
