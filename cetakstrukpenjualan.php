<?php 
ob_start();
require("db.php");
$lmao = $_GET['cetak'];
$query = "SELECT * FROM tblpenjualan INNER JOIN detail_penjualan USING (ID_Penjualan) INNER JOIN tblpelanggan USING (ID_Pelanggan) INNER JOIN tbluser USING (ID_User) WHERE ID_Penjualan = '$lmao'"; 
$sql = mysqli_query($con, $query);
$user_data = mysqli_fetch_array($sql)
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
  
<h1 style="text-align: center;">Sale Transaction<br>
Manfaat Pharmacy </h1>
<hr>
<br>
<p>Invoice Code: <?php echo $user_data['ID_Penjualan']; ?><br>
Date: <?php echo date('d-m-Y', strtotime($user_data['Tgl_Transaksi'])); ?><br>
Cashier: <?php echo $user_data['name']; ?><br>
Customer: <?php echo $user_data['Nama_Pelanggan']; ?></p>
<br>
<table border="0" width="100%">
<tr>
  <th>Name</th>
  <th style="text-align: center;">Qty</th>
  <th style="text-align: center;">Price</th>
  <th style="text-align: center;">Subtotal</th>
</tr>
<?php
    $sql = "SELECT * FROM tblpenjualan INNER JOIN detail_penjualan USING (ID_Penjualan) INNER JOIN tblobat USING (ID_Obat) WHERE ID_Penjualan = '$lmao'";
    $eau = mysqli_query($con, $sql);
    $total = mysqli_num_rows($eau);
    if($total > 0){
      while($data = mysqli_fetch_array($eau)){
?>
<tr>
    <td><?php echo $data['Nama_Obat']; ?></td>
    <td style="text-align: center;"><?php echo $data['Jumlah_Terjual']; ?></td>
    <td style="text-align: center;">Rp. <?php echo $data['Harga_Jual']; ?></td>
    <td style="text-align: center;">Rp. <?php echo $data['Subtotal']; ?></td>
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
    <td colspan="3">Cash</td>
    <td style="text-align: center;">Rp. <?php echo $user_data['Jumlah_Bayar']; ?></td>
</tr>
<tr>
    <td colspan="3">Change</td>
    <td style="text-align: center;">Rp. <?php echo $user_data['Kembali']; ?></td>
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
$pdf = new HTML2PDF('P','A5','en');
$pdf->WriteHTML($html);
$pdf->Output('strukpenjualan.pdf', 'D');
?>