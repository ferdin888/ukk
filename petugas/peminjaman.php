<?php include 'layout/header.php'; ?>
<?php include 'layout/sidebar.php'; ?>

<h3 class="mb-4">Approval Peminjaman</h3>

<div class="card card-modern p-4">
<table id="tabel" class="table table-striped">
<thead>
<tr>
    <th>User</th>
    <th>Barang</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$data = mysqli_query($koneksi,"
SELECT p.*, u.nama, b.nama_barang
FROM peminjaman p
JOIN user u ON p.user_id=u.id
JOIN barang b ON p.barang_id=b.id
WHERE p.status='pending'
");

while($row = mysqli_fetch_assoc($data)) {
?>

<tr>
    <td><?= $row['nama'] ?></td>
    <td><?= $row['nama_barang'] ?></td>
    <td><span class="badge bg-warning">Pending</span></td>
    <td>
        <button class="btn btn-success btn-sm"
        onclick="konfirmasi(<?= $row['id'] ?>,'approve')">
        <i class="fa-solid fa-check"></i>
        </button>

        <button class="btn btn-danger btn-sm"
        onclick="konfirmasi(<?= $row['id'] ?>,'tolak')">
        <i class="fa-solid fa-xmark"></i>
        </button>
    </td>
</tr>

<?php } ?>

</tbody>
</table>
</div>

<!-- Modal -->
<div class="modal fade" id="modalKonfirmasi">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-body text-center">
        <h5>Yakin ingin memproses?</h5>
        <a id="btnProses" class="btn btn-primary mt-3">Ya, Lanjut</a>
      </div>
    </div>
  </div>
</div>

<script>
function konfirmasi(id, aksi){
    document.getElementById('btnProses').href =
        "proses_peminjaman.php?id="+id+"&aksi="+aksi;

    var myModal = new bootstrap.Modal(document.getElementById('modalKonfirmasi'));
    myModal.show();
}
</script>

<?php include 'layout/footer.php'; ?>