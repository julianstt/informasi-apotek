<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-trash"></i> Delete Supplier Data</h4>
  </div>
  <form role="form" action="hapussupplier.php" method="post">
  <?php
    include "db.php";
    $delete = $_POST["id"];
    $query = "SELECT * FROM tblsupplier WHERE ID_Supplier = '$delete'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
  <p>Are you sure to delete this data? </p>
    <input type="hidden" name="ID_Supplier" value="<?php echo $user_data['ID_Supplier']; ?>">
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-danger">Delete</button>
  </div>
  </form>
</div>