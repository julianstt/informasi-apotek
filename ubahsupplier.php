<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-pencil"></i> Change Supplier Data</h4>
  </div>
  <form role="form" action="supplierproses.php" method="post">
  <?php
    include "db.php";
    $change = $_POST["id"];
    $query = "SELECT * FROM tblsupplier WHERE ID_Supplier = '$change'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
    <input type="hidden" name="ID_Supplier" value="<?php echo $user_data['ID_Supplier']; ?>">
    <div class="form-group">
      <label>Name</label>
      <input type="text" class="form-control" placeholder="Name" name="nama_supplier" value="<?php echo $user_data['Nama_Supplier']; ?>" required>
    </div>
    <div class="form-group">
      <label>Address</label>
      <textarea class="form-control" placeholder="Stock" name="alamat_supplier" required><?php echo $user_data['Alamat_Supplier']; ?></textarea>
    </div>
    <div class="form-group">
      <label>Telp</label>
      <input type="number" class="form-control" placeholder="Telp" name="no_telp" value="<?php echo $user_data['No_Telp']; ?>" required>
    </div>
    <div class="form-group">
      <label>City</label>
      <input type="text" class="form-control" placeholder="City" name="kota" value="<?php echo $user_data['Kota']; ?>" required>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
</div>