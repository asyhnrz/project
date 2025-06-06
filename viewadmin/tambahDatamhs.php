<?php 
    include "header.php"; 
?>
<!doctype html>
<?php 
session_start();
include "../koneksi.php";
$target_dir = "uploads/";

if (isset($_POST['submit'])) {
  $nama           = $_POST['nama'];
  $nipd           = $_POST['nipd'];
  $tanggal_lahir  = $_POST['tanggal_lahir'];
  $alamat         = $_POST['alamat'];

  // handle gambar
  $fileName       = basename($_FILES["photoProfile"]["name"]);
  $uploadOk       = 1;
  $imageFileType  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
  $target_file    = $target_dir . $nama . "." . $imageFileType;

  // Check if file is an actual image
  $check = getimagesize($_FILES["photoProfile"]["tmp_name"]);
  if ($check === false) {
    $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            File yang di-upload bukan berupa gambar.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
    $uploadOk = 0;
  }

  // Check file size
  if ($_FILES["photoProfile"]["size"] > 5000000) {
    $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            Maaf, file terlalu besar. Maksimum 5MB.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
    $uploadOk = 0;
  }

  // Allow certain file formats
  if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
    $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                            Maaf, hanya file JPG, JPEG, PNG, dan GIF yang diperbolehkan.
                            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                          </div>";
    $uploadOk = 0;
  }

  if ($uploadOk == 1) {
    if (move_uploaded_file($_FILES["photoProfile"]["tmp_name"], $target_file)) {
      $photoProfile = $nama . "." . $imageFileType;

      $sql = "INSERT INTO mhs (namaMhs, NIPD, tanggalLahir, Alamat, photoProfile) 
              VALUES ('$nama','$nipd','$tanggal_lahir','$alamat','$photoProfile')";

      if ($conn->query($sql) === TRUE) {
        $_SESSION['alert'] = "<div class='alert alert-success alert-dismissible fade show' role='alert'>
                                Data berhasil ditambah!
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
      } else {
        $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                                Terjadi kesalahan: " . $conn->error . "
                                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                              </div>";
      }
    } else {
      $_SESSION['alert'] = "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                              Maaf, terjadi kesalahan ketika upload foto Anda.
                              <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                            </div>";
    }

    $conn->close();
    header("Location: tampilDatamhs.php");
    exit();
  } else {
    // Jika upload gagal, tetap redirect ke halaman tampil
    $conn->close();
    header("Location: tampilDatamhs.php");
    exit();
  }
}
?>

<!-- Header dengan Logout -->
<div class="header">
  <h4>Tambah Data Mahasiswa ASE10</h4>
</div>

<div class="content" style="margin-top: 70px;">
  <form action="" method="POST" class="border p-4 rounded shadow" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Nama</label>
      <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">NIPD</label>
      <input type="text" name="nipd" class="form-control" maxlength="12" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Tanggal Lahir</label>
      <input type="date" name="tanggal_lahir" class="form-control" max="2006-12-31" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Alamat</label>
      <textarea name="alamat" rows="3" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
      <label class="form-label">Photo Profile</label>
      <input name="photoProfile" type="file" class="form-control" required>
    </div>

    <div class="row">
      <div class="col-8"></div>
      <div class="col-4 text-end">
        <button type="submit" class="btn btn-primary mb-3" name="submit">Tambah Data</button>
        <button type="button" class="btn btn-secondary mb-3" onclick="window.history.back()">Kembali</button>
      </div>
    </div>
  </form>
</div>

<?php include "footer.php"; ?>