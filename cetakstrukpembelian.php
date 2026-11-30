<?php 
ob_start();
require("db.php");
$lmao = $_GET['cetak'];
$query = "SELECT * FROM tblpembelian INNER JOIN detail_pembelian USING (ID_Pembelian) INNER JOIN tblobat USING (ID_Obat) INNER JOIN tblsupplier USING (ID_Supplier) INNER JOIN tbluser USING (ID_User) WHERE ID_Pembelian = '$lmao'"; 
$sql = mysqli_query($con, $query);
$user_data = mysqli_fetch_array($sql);
?>
<html>
<head>
  <title>Print PDF</title>
        
   <style>
   table {
       border-collapse:collapse;
       table-layout:fixed;
    }
   table td {
       word-wrap:break-word;
       width: 25%;
    }
   </style>
</head>
<body>
  
<h1 style="text-align: center;">Buy Transaction<br>
Manfaat Pharmacy </h1>
<hr>
<br>
<p>Invoice Code: <?php echo $user_data['ID_Pembelian']; ?><br>
Date: <?php echo date('d-m-Y', strtotime($user_data['Tgl_Pembelian'])); ?><br>
Cashier: <?php echo $user_data['name']; ?><br>
Supplier: <?php echo $user_data['Nama_Supplier']; ?></p>
<br>
<table border="0" width="100%">
<tr>
  <th>Name</th>
  <th style="text-align: center;">Qty</th>
  <th style="text-align: center;">Expired Date</th>
  <th style="text-align: center;">Price</th>
</tr>
<?php
    $sql = "SELECT * FROM tblpembelian INNER JOIN detail_pembelian USING (ID_Pembelian) INNER JOIN tblobat USING (ID_Obat) WHERE ID_Pembelian = '$lmao'";
    $eau = mysqli_query($con, $sql);
    $total = mysqli_num_rows($eau);
    if($total > 0){
      while($data = mysqli_fetch_array($eau)){
?>
<tr>
    <td><?php echo $data['Nama_Obat']; ?></td>
    <td style="text-align: center;"><?php echo $data['Jumlah_Beli']; ?></td>
    <td style="text-align: center;"><?php echo $data['Tgl_expired']; ?></td>
    <td style="text-align: center;">Rp. <?php echo $data['Harga_Beli']; ?></td>
</tr>
<?php
    }
  }
?>
<tr>
    <td colspan="3"><br>Total</td>
    <td style="text-align: center;"><br>Rp. <?php echo $user_data['Total_Bayar']; ?></td>
</tr>
<tr>
    <td colspan="3">Note</td>
    <td style="text-align: center;"><?php echo $user_data['Keterangan']; ?></td>
</tr>
</table>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('L','A5','en');
$pdf->WriteHTML($html);
$pdf->Output('strukpembelian.pdf', 'D');
?>