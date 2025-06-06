<?php include "header.php"; ?>

    <!-- Header dengan Logout -->
    <div class="header">
        <h4>Data Dosen ASE10</h4>
    </div>

    <!-- Body Content -->
    <div class="content" style="margin-top: 70px;">
        <!-- <h1 class='text-center'>Data Dosen ASE10</h1> -->
        <?php
        if (isset($_SESSION['alert'])) {
            echo $_SESSION['alert']; // Display the alert message
            unset($_SESSION['alert']); // Remove message after displaying
        }
        ?>
        <table class="table table-striped">
            <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nama</th>
                <th scope="col">NID</th>
                <th scope="col">Mata Kuliah</th>
                <th scope="col">Alamat</th>
            </tr>
            </thead>
            <tbody>
                <?php 
                    include "../koneksi.php";
                    $sql = "SELECT id, nama, NID, MataKuliah, Alamat FROM dosen";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        $i = 1;
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<th scope='row'>" . $i++ . "</th>";
                        echo "<td>" . $row['nama'] . "</td>";
                        echo "<td>" . $row['NID'] . "</td>";
                        echo "<td>" . $row['MataKuliah'] . "</td>";
                        echo "<td>" . $row['Alamat'] . "</td>";
                        echo "<td>
                        <div class='d-flex gap-2'>
                            <a href='ubahDatamhs.php?id=".$row['id']."'>
                                <button class='btn btn-primary btn-sm'>Ubah</button></a> |
                            <a href='prosesHapusdosen.php?id=".$row['id']."'>
                                <button class='btn btn-danger btn-sm'>Hapus</button></a>
                        </div>
                      </td>";
                
                            echo "</tr>";
                        }
                    }    
                ?>
            </tbody>
        </table>
        <a href="tambahDatadosen.php"><button type="button" class="form-control btn btn-success mb-3" name="submit">Tambah Data</button></a>
    </div>

<?php include "footer.php"; ?>