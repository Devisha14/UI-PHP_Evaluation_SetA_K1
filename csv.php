
<?php
include 'db.php';
header("Content-type:text/csv");
header("Content-disposition:attachment;filename=product.csv");
$output=fopen("php://output","w");
fputcsv($output,array("Plant ID","Plant Name","Botanical Name","Plant Category"," Selling Price","Quantity","Sunlight Requirement","Watering Frequency","Supplier Email","Added Date"));
$result=$conn->query("select *from plant");
while ($row=$result->fetch_assoc()) {
   fputcsv($output,$row);
}
?>