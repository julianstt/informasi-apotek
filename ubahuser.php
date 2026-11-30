<div class="modal-content">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
      <span aria-hidden="true">&times;</span>
    </button>
    <h4 class="modal-title"><i class="fa fa-pencil"></i> Change User Data</h4>
  </div>
  <form role="form" action="userproses.php" method="post">
  <?php
    include "db.php";
    $change = $_POST["id"];
    $query = "SELECT * FROM tbluser WHERE id_user = '$change'";
    $result = mysqli_query($con, $query);
    $user_data = mysqli_fetch_array($result);
  ?>
  <div class="modal-body">
    <input type="hidden" name="id_user" value="<?php echo $user_data['id_user']; ?>">
    <div class="form-group">
      <label>Name</label>
      <input type="text" class="form-control" placeholder="Name" name="name" value="<?php echo $user_data['name']; ?>" required>
    </div>
    <div class="form-group">
      <label>Email</label>
      <input type="email" class="form-control" placeholder="Email" name="email" value="<?php echo $user_data['email']; ?>" required>
    </div>
    <div class="form-group">
      <label>Username</label>
      <input type="text" class="form-control" placeholder="Username" name="username" value="<?php echo $user_data['username']; ?>" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" class="form-control" placeholder="Password" name="password" value="<?php echo $user_data['password']; ?>" required>
    </div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
    <button type="submit" class="btn btn-primary">Save changes</button>
  </div>
  </form>
</div>