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
       width:100%;
    }
   table td {
       word-wrap:break-word;
       width: 15%;
    }
    table th{
        text-align: center;
    }
   </style>
</head>
<body>
<h1 style="text-align: center;">Medicine Data <br>
Manfaat Pharmacy
</h1>
<hr>
<br>
<table border="1">
<tr>
  <th>Name</th>
  <th>Category</th>
  <th>Sale Price</th>
  <th>Stock</th>
  <th>Unit</th>
  <th>Expired Date</th>
</tr>
<?php
require("db.php");
include('auth.php');
$query = "SELECT * FROM tblobat INNER JOIN tblkategori USING (id_kategori)"; 
$sql = mysqli_query($con, $query); 
$row = mysqli_num_rows($sql); 
 
if($row > 0){ 
    while($data = mysqli_fetch_array($sql)){ 
        echo "<tr>";
        echo "<td>".$data['Nama_Obat']."</td>";
        echo "<td>".$data['kategori_obat']."</td>";
        echo "<td>".$data['Harga_Jual']."</td>";
        echo "<td>".$data['Stok']."</td>";
        echo "<td>".$data['Satuan']."</td>";
        echo "<td>".date('d-m-Y', strtotime($data['Tgl_Expired']))."</td>";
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
$pdf = new HTML2PDF('L','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('Medicinedata.pdf', 'D');
?>