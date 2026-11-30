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
    $query = "SELECT * FROM tblpembelian INNER JOIN detail_pembelian USING (ID_Pembelian) INNER JOIN tblsupplier USING (ID_Supplier) INNER JOIN tbluser USING (ID_User) WHERE ID_Pembelian = '$data'";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    $user_data = mysqli_fetch_array($result);
    ?>
    <div class="modal-body">
    <p>Invoice Code: <?php echo $user_data['ID_Pembelian']; ?><br>
    Date: <?php echo date('d-m-Y', strtotime($user_data['Tgl_Pembelian']));?><br>
    Cashier: <?php echo $user_data['name']; ?><br>
    Supplier: <?php echo $user_data['Nama_Supplier'];?></p>
    <table class="table table-hover">
      <tr>
        <th>Name</th>
        <th>Qty</th>
        <th>Expired Date</th>
        <th>Buy Price</th>
      </tr>
      <?php
      $sql = "SELECT * FROM tblpembelian INNER JOIN detail_pembelian USING (ID_Pembelian) INNER JOIN tblobat USING (ID_Obat) WHERE ID_Pembelian = '$data'";
      $eau = mysqli_query($con, $sql) or die(mysqli_error($con));
      $total = mysqli_num_rows($eau);
      if($total > 0){
        while($data = mysqli_fetch_array($eau)){
      ?>
      <tr>
        <td><?php echo $data['Nama_Obat']; ?></td>
        <td><?php echo $data['Jumlah_Beli']; ?></td>
        <td><?php echo $data['Tgl_Expired']; ?></td>
        <td>Rp. <?php echo $data['Harga_Beli']; ?></td>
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
      <td colspan="3">Note</td>
      <td><?php echo $user_data['Keterangan']; ?></td>
    </tr>
    </table>
  </div>
  
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
  </div>
</div>