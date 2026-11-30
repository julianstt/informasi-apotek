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
    }
   table td {
       word-wrap:break-word;
       width: 20%;
    }
   </style>
</head>
<body>
  
<h1 style="text-align: center;">Laporan Keuangan Bulanan<br>
Manfaat Pharmacy </h1>
<hr>
<br>
<table border="1" width="100%">
<tr> 
    <th width="20%">Tanggal</th> 
    <th width="20%">Nama Obat</th> 
    <th width="20%">Harga Jual</th> 
    <th width="20%">Jumlah</th> 
    <th width="20%">Total</th>
</tr>
<?php
require("db.php");
$lmao = $_GET['tanggal'];
$query = "select * from tblpenjualan inner join detail_penjualan using (ID_Penjualan) inner join tblobat using (ID_Obat) where Tgl_Transaksi like '%$lmao%'"; 
$sql = mysqli_query($con, $query);
$row = mysqli_num_rows($sql); 
if($row > 0){ 
    $total_harga = 0;
    while($user_data = mysqli_fetch_array($sql)){ 
        $total_harga += $user_data['Subtotal'];
?>
<tr>
    <td><?php echo date('d-m-Y', strtotime($user_data['Tgl_Transaksi'])); ?></td>
    <td><?php echo $user_data['Nama_Obat']; ?></td>
    <td>Rp. <?php echo $user_data['Harga_Jual']; ?></td>
    <td><?php echo $user_data['Jumlah_Terjual']; ?></td>
    <td>Rp. <?php echo $user_data['Subtotal']; ?></td>
</tr>
    <?php }

}?>
<tr>
    <td colspan="4">Total Pemasukan </td>
    <td>Rp. <?php echo $total_harga; ?></td>
</tr>
</table>
</body>
</html>
<?php
$html = ob_get_contents();
ob_end_clean();
        
require_once('html2pdf/html2pdf.class.php');
$pdf = new HTML2PDF('L','A4','en');
$pdf->WriteHTML($html);
$pdf->Output('laporankeuanganbulan.pdf', 'D');
?>