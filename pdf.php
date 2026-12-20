<?php
include 'db.php';
require 'vendor/autoload.php';

session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

$sql = $conn->prepare("select * from plant where user_id=?");
$sql->bind_param("i", $user_id);
$sql->execute();

$result = $sql->get_result();

$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('Times', '', 12);

$html = '<h2>My Plant Details</h2>';

$html .= '<table border="1" cellpadding="5">
<tr>
<td><b>ID</b></td>
<td><b>Plant Name</b></td>
<td><b>Botanical Name</b></td>
<td><b>Plant Category</b></td>
<td><b> Selling Price</b></td>
<td><b>Quantity</b></td>
<td><b>Sunlight Requirement</b></td>
<td><b>Watering Frequency</b></td>
<td><b> Supplier Email</b></td>
<td><b> Added Date</b></td>
</tr>';

while ($row = $result->fetch_assoc()) {

    $html .= '<tr>
    <td>'.$row["id"].'</td>
    <td>'.$row["plant_name"].'</td>
     <td>'.$row["botanical_name"].'</td>
      <td>'.$row["plant_category"].'</td>
     <td>'.$row["selling_price"].'</td>
    <td>'.$row["quantity"].'</td>
     <td>'.$row["sunlight_requirement"].'</td>
      <td>'.$row["watering_frequency"].'</td>
       <td>'.$row["supplier_email"].'</td>
        <td>'.$row["added_date"].'</td>
    </tr>';

}

$html .= '</table>';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Output("GreenLeaf.pdf", "D");

?>