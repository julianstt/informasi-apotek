<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-info"></i> &nbsp &nbsp Detail Transaction</h4>
  </div>
  <?php
    include "db.php";
    $data = $_POST["id"];
    $query = "SELECT * FROM tblpenjualan INNER JOIN detail_penjualan USING (ID_Penjualan) INNER JOIN tblpelanggan USING (ID_Pelanggan) INNER JOIN tbluser USING (ID_User) WHERE ID_Penjualan = '$data'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
    ?>
    <div class="modal-body">
    <p>Invoice Code: <?php echo $user_data['ID_Penjualan']; ?><br>
    Date: <?php echo date('d-m-Y', strtotime($user_data['Tgl_Transaksi']));?><br>
    Cashier: <?php echo $user_data['name']; ?><br>
    Customer: <?php echo $user_data['Nama_Pelanggan'];?></p>
    <table class="table table-hover">
      <tr>
        <th>Name</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
      </tr>
      <?php
      $sql = "SELECT * FROM tblpenjualan INNER JOIN detail_penjualan USING (ID_Penjualan) INNER JOIN tblobat USING (ID_Obat) WHERE ID_Penjualan = '$data'";
      $eau = mysqli_query($con, $sql);
      $total = mysqli_num_rows($eau);
      if($total > 0){
        while($data = mysqli_fetch_array($eau)){
      ?>
      <tr>
        <td><?php echo $data['Nama_Obat']; ?></td>
        <td><?php echo $data['Jumlah_Terjual']; ?></td>
        <td>Rp. <?php echo $data['Harga_Jual']; ?></td>
        <td>Rp. <?php echo $data['Subtotal'] ?></td>
      </tr>
    <?php
      }
    }
  ?>
    <tr>
      <td colspan="3">Total</td>
      <td>Rp. <?php echo $user_data['Total_Bayar']; ?></td>
    </tr>
    <tr>
      <td colspan="3">Cash</td>
      <td>Rp. <?php echo $user_data['Jumlah_Bayar']; ?></td>
    </tr>
    <tr>
      <td colspan="3">Change</td>
      <td>Rp. <?php echo $user_data['Kembali']; ?></td>
    </tr>
    <tr>
      <td colspan="3">Note</td>
      <td><?php echo $user_data['Keterangan']; ?></td>
    </tr>
    </table>
  </div>
  
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
  </div>
</div>