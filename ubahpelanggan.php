<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-pencil"></i> Change Customer Data</h4>
  </div>
  <form role="form" action="pelangganproses.php" method="post">
  <?php
    include "db.php";
    $change = $_POST["id"];
    $query = "SELECT * FROM tblpelanggan WHERE ID_Pelanggan = '$change'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
    <input type="hidden" name="ID_Pelanggan" value="<?php echo $user_data['ID_Pelanggan']; ?>">
    <div class="form-group">
      <label>Name</label>
      <input type="text" class="form-control" placeholder="Name" name="nama_pelanggan" value="<?php echo $user_data['Nama_Pelanggan']; ?>" required>
    </div>
    <div class="form-group">
      <label>Address</label>
      <textarea class="form-control" placeholder="Stock" name="alamat_pelanggan" required><?php echo $user_data['Alamat_Pelanggan']; ?></textarea>
    </div>
    <div class="form-group">
      <label>Phone</label>
      <input type="number" class="form-control" placeholder="Phone" name="no_hp" value="<?php echo $user_data['No_HP']; ?>" required>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
</div>