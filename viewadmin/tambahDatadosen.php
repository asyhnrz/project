<!doctype html>
<?php 
    session_start();
    include "../koneksi.php";

if (isset($_POST['submit'])) {
    $nama           = $_POST['nama'];
    $nid            = $_POST['NID'];
    $mata_kuliah    = $_POST['Matakuliah'];
    $alamat         = $_POST['Alamat'];

    $sql = "INSERT INTO dosen (nama,NID,MataKuliah,Alamat) VALUES('$nama','$nid','$Matakuliah','$alamat')";

      if ($conn->query($sql) === TRUE) {
          $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                  Data berhasil di Tambah!
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampildosen.php");
          exit();
      } else {
          $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                  Error: ".$sql." - " . $conn->error . "
                                  <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                                </div>";
          $conn->close();
          header("Location: tampildosen.php");
          exit();
      }
    }
?>
    <?php include "header.php"; ?>

      <!-- Header dengan Logout -->
      <div class="header">
        <h4>Tambah Data Dosen ASE10</h4>
      </div>

      <div class="content" style="margin-top: 70px;">
        <form action="" method="POST" class="border p-4 rounded shadow">
            <div class="mb-3">
            <label for="" class="form-label">Nama</label>
            <input type="nama" for="" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">NID</label>
            <input type="NID" for="" name="NID" class="form-control" required>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">Mata Kuliah</label>
            <select type="MataKuliah" for="" name="MataKuliah" class="form-control" cols="4" required>
                <option>Database Administration</option>
                <option>Web Programming</option>
                <option>Algorithm & Basic Programming</option>
                <option>Technique Presentation</option>
                <option>Personality Development & Communication Skill</option>
            </select>
            </div>

            <div class="mb-3">
            <label for="" class="form-label">Alamat</label>
            <textarea name="Alamat" id="" cols="3" class="form-control" required></textarea>
            </div>

              <div class="row">
                <div class="col-8"></div> <!-- Div kosong di sebelah kiri -->
                <div class="col-4 text-end"> <!-- Div berisi tombol di sebelah kanan -->
                    <button type="submit" class="btn btn-primary mb-3" name="submit">Tambah Data</button>
                    <button type="button" class="btn btn-secondary mb-3" onclick="window.history.back()">Kembali</button>
                </div>
              </div>
            </form>
        </div>

    <?php include "footer.php"; ?>