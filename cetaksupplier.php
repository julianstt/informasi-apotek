<?php 
ob_start();
?>
<html>
<head>
  <title>Print PDF</title>
    
   <style>
   table {
       border-collapse:collapse; 
       table-layout:fixed;
       width: 650px;
       text-align: center;
       margin-right: 25%; 
    }
   table td {
       word-wrap:break-word;
       width: 20%;
    }
   </style>
</head>
<body>
  
<h1 style="text-align: center;">Supplier Data <br>
Manfaat Pharmacy </h1>
<hr>
<br>
<table border="1" width="100%">
<tr>
  <th>Name</th>
  <th>Address</th>
  <th>Telp</th>
  <th>City</th>
</tr>
<?php
require("db.php");
 
$query = "SELECT * FROM tblsupplier ORDER BY Nama_Supplier"; 
$sql = mysqli_query($con, $query); 
$row = mysqli_num_rows($sql); 
 
if($row > 0){ 
    while($data = mysqli_fetch_array($sql)){ 
        echo "<tr>";
        echo "<td>".$data['Nama_Supplier']."</td>";
        echo "<td>".$data['Alamat_Supplier']."</td>";
        echo "<td>".$data['No_Telp']."</td>";
        echo "<td>".$data['Kota']."</td>";
        echo "</tr>";
    }
}else{ 
    echo "<tr><td colspan='4'>Data not found</td></tr>";
}
?>
</table>
<p style="text-align: right; "><?php echo date('d-m-Y'); ?><br>
Printed: Peter Parker</p>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('P','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('Data Supplier.pdf', 'D');
?>