<div class="modal-content">
              <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-pencil"></i> Change Medicine Data</h4>
              </div>
              <form role="form" action="obatproses.php" method="post">
              <?php
              include "db.php";
              $change = $_POST["id"];
              $query = "SELECT * FROM tblobat INNER JOIN tblkategori USING (id_kategori) WHERE ID_Obat = '$change'";
              $result = mysqli_query($con, $query);
              $user_data = mysqli_fetch_array($result);
              ?>
              <div class="modal-body">
              <input type="hidden" name="ID_Obat" value="<?php echo $user_data['ID_Obat']; ?>">
                <div class="form-group">
                  <label>Name</label>
                  <input type="text" class="form-control" placeholder="Name" name="nama_obat" value="<?php echo $user_data['Nama_Obat']; ?>" required>
                </div>
                <div class="form-group">
                <label>Category</label>
                <?php
                  mysql_connect("localhost","root","");  
                  mysql_select_db("informasi_apotek");  
                  $result = mysql_query("select * from tblkategori");
                  $jsArray = "var prdName = new Array();\n";
                  echo '<select name="id_kategori" class="form-control" onchange="document.getElementById(\'prd_name\').value = prdName[this.value]">';
                  echo '<option disabled>Pilih Kategori</option>';
                  while ($row = mysql_fetch_array($result)) {
                    $selected = '';
                    if ($user_data['ID_Kategori'] == $row['id_kategori']) {
                      $selected = 'selected';
                    }
                      echo '<option value="' . $row['id_kategori'] . '" '.$selected.'>' . $row['kategori_obat'] . '</option>';
                          $jsArray .= "prdName['" . $row['id_kategori'] . "'] = '" . addslashes($row['kategori_obat']) . "';\n";
                  }
                  echo '</select>';
                ?>
                  </div>
                <div class="form-group">
                  <label>Sale Price</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_jual" value="<?php echo $user_data['Harga_Jual']; ?>" required>
                </div>
                <div class="form-group">
                  <label>Buy Price</label>
                  <input type="number" class="form-control" placeholder="Rp. " name="harga_beli" value="<?php echo $user_data['Harga_Beli']; ?>" required>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Stock</label>
                    <input type="number" class="form-control" placeholder="Stock" name="stok" value="<?php echo $user_data['Stok']; ?>" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>Unit</label>
                    <select name="satuan" class="form-control">
                      <option selected disabled><?php echo $user_data['Satuan']; ?></option>
                      <option value="Rim">Rim</option>
                      <option value="Sachet">Sachet</option>
                      <option value="Pack">Pack</option>
                      <option value="Box">Box</option>
                      <option value="Bottle">Bottle</option>
                    </select>
                  </div>
                </div>
                <!-- <div class="form-group">
                  <label>Expired date</label>
                  <input type="date" class="form-control" placeholder="Expired Date" name="tgl_expired" value="<?php echo $user_data['Tgl_Expired']; ?>" required>
                </div> -->
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
              </div>
              </form>
            </div>