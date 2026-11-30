<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-pencil"></i> Change Customer Data</h4>
  </div>
  <form role="form" action="kategoriproses.php" method="post">
  <?php
    include "db.php";
    $change = $_POST["id"];
    $query = "SELECT * FROM tblkategori WHERE id_kategori = '$change'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
    <input type="hidden" name="id_kategori" value="<?php echo $user_data['id_kategori']; ?>">
    <div class="form-group">
      <label>Category</label>
      <input type="text" class="form-control" name="kategori_obat" value="<?php echo $user_data['kategori_obat']; ?>" required>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
</div>