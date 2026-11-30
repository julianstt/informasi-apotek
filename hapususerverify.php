<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-trash"></i> Delete User Data</h4>
  </div>
  <form role="form" action="hapususer.php" method="post">
  <?php
    include "db.php";
    $delete = $_POST["id"];
    $query = "SELECT * FROM tbluser WHERE id_user = '$delete'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
  <p>Are you sure to delete this data? </p>
    <input type="hidden" name="id_user" value="<?php echo $user_data['id_user']; ?>">
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-danger">Delete</button>
  </div>
  </form>
</div>