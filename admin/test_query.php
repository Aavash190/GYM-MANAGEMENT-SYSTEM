<?php
include('include/config.php');
ini_set('display_errors', 1);
error_reporting(E_ALL);

try {
    $sql="SELECT t1.id as packageid, t1.title_name as titlename, t1.package_duration_months as PackageDuration, t1.price as Price,
    t2.category_name, t3.package_name as PackageName FROM tbladdpackage as t1
    left join tblcategory as t2 on t1.category_id=t2.id
    left join tblpackage as t3 on t1.package_type_id=t3.id";
    $query = $dbh->prepare($sql);
    if (!$query->execute()) {
        print_r($query->errorInfo());
    } else {
        $results = $query->fetchAll(PDO::FETCH_ASSOC);
        echo "Row count: " . count($results) . "\n";
        print_r($results);
    }
} catch (PDOException $e) {
    echo "PDO Exception: " . $e->getMessage();
}
?>
