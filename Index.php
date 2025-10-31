<?php
include("koneksi.php");


$query = "SELECT * FROM mahasiswa";
$result = $connection->query($query);
$search = $_GET ['search'] ?? '';


if (!empty($search)) {
    $query = "SELECT * FROM mahasiswa WHERE nama LIKE ? or nim LIKE ?";
    $stmt = $connection -> prepare ($query);
    $like = "%$search%";
    $stmt->bind_param ("ss",$like,$like);
    $stmt->execute ();
    $result = $stmt ->get_result();
} else {
    $query = "SELECT * FROM MAHASISWA";
}
$results = [];
while ($row = $result->fetch_assoc()) {
    $results[] = $row;
}
?>

<!doctype html>
<html lang="en">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BZ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    </head>

   
  
  <body>
    <style>
        .navbar{
            background-color: #2B3034;
            
        }

        .TextBar{
            display:flex;
            
            margin-left:220px;
            font-size: 14px;
           
        }
        .TextBar2{
            display:flex;
            gap:10px;


        }
        .Search{
            display:flex;
            
            padding-right:150px;
        }

        .Mahasiswa{
            
            margin-top: 20px;
            margin-left: 230px;
            ;
        }

        .Tabel{
            margin-top: 20px;
            margin-left: 230px;
            padding-right:150px;
            
        }
        .btn btn-danger{
          font-size: 20px;
        }
    </style>


    <nav class="navbar " >
        <div class="container-fluid " style="margin-left: 200px;">
            <div class="d-flex justify-content-start align-items-center gap-3 " style="padding-left: 20px;">
             <img src="https://png.pngtree.com/element_our/png/20180905/real-estate-simple-logo-design-png_87528.jpg"
                alt="ini logo upn" style = "width:70px; height:50px;">
            <span style="color:white;">Speda</span>
            <span style="color:white;">Home</span>
            <a href="TambahMahasiswa.php" style="color:white; text-decoration:none;">Tambah Mahasiswa</a>
            </div>
 
         </div>
 
   
        </nav>
        
        <div class="Mahasiswa">
  <h4>Daftar Mahasiswa</h4>
  <div class="Search">
    <form action="index.php" method="GET" class="d-flex" role="search">
      <input 
        class="form-control me-2" 
        type="search" 
        placeholder="Cari Mahasiswa" 
        name="search" 
        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
      >
      <button class="btn btn-outline-success" type="submit">Cari</button>
    </form>
  </div>
</div>


            
            
        </form>
        </nav>

      <div class="Tabel">
  <table class="table table-hover table-dark table-striped">
    <thead>
      <tr>
        <th scope="col">No</th>
        <th scope="col">NIM</th>
        <th scope="col">Nama</th>
        <th scope="col">Jenis Kelamin</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
           <?php if (empty($results)): ?>

            <tr>
                <td colspan = "5" style="text-align:center;">Masih Kosong</td>
           </tr>
        
            <?php else: ?>
                <?php foreach ($results as $result): ?>
                    <tr>
                        <th scope="row"><?= $result ['id']?> </th>
                        <td> <?= $result['nim'] ?></td>
                        <td> <?= $result['nama'] ?></td>
                        <td> <?= $result['jenis_kelamin'] ?></td>
                        <th>
                            <div class="action" style="display: flex; ; gap: 10px;">
                                <form action="update.php?id=<?=$result ['id']?>" method ="POST">
                                    <button type="submit" class = "btn btn-primary">Update </button>
                                </form>
                    <button type="button" 
                      class="btn btn-danger delete-btn"
                      data-bs-toggle="modal"
                      data-bs-target="#removeModal"
                      data-id="<?= $result['id'] ?>" 
                      data-name="<?= htmlspecialchars($result['nama']) ?>">
                      Delete
                    </button>

                            </div>
                        </th>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
    </tbody>
  </table>
</div>

    <div class="modal fade" id="removeModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin menghapus data ini?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" id="confirmDelete" class="btn btn-danger">Hapus</button>
      </div>
    </div>
  </div>
</div>


    
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

 <script>
  document.addEventListener('DOMContentLoaded', function () {
    const deleteModal = document.getElementById('removeModal');
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    let currentId = null;

    deleteModal.addEventListener('show.bs.modal', function (event) {
      const button = event.relatedTarget; // tombol yang diklik
      const id = button.getAttribute('data-id');
      const name = button.getAttribute('data-name');
      currentId = id;

      const modalBody = deleteModal.querySelector('.modal-body');
      modalBody.innerHTML = `Apakah kamu yakin ingin menghapus <strong>${name}</strong>?`;
    });

    confirmDeleteBtn.addEventListener('click', function () {
      if (currentId) {
        window.location.href = 'delete.php?id=' + currentId;
      }
    });
  });
</script>


</body>



</html>