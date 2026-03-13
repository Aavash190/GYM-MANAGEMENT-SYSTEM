<?php
include('include/config.php');
print_r($dbh->query('SELECT * FROM tbladdpackage')->fetchAll(PDO::FETCH_ASSOC));
print_r($dbh->query('SELECT * FROM tblcategory')->fetchAll(PDO::FETCH_ASSOC));
print_r($dbh->query('SELECT * FROM tblpackage')->fetchAll(PDO::FETCH_ASSOC));
