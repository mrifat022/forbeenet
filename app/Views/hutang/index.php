<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Data Hutang</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Hutang</li>
                        <li class="breadcrumb-item active">Data Hutang</li>
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid starts-->
    <div class="container-fluid basic_table">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="fas fa-plus"></i>&nbsp; Tambah Hutang
                        </button>
                    </div>
                    <div class="card-block row">
                        <div class="col-sm-12 col-lg-12 col-xl-12">
                            <div class="table-responsive custom-scrollbar">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Nama Hutang</th>
                                            <th scope="col">Penerimaan</th>
                                            <th scope="col">Angsuran</th>
                                            <th scope="col">Tenor</th>
                                            <th scope="col">Total Hutang</th>
                                            <th scope="col">Sisa</th>
                                            <th scope="col">Status</th>
                                            <th scope="col" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $i = 1; ?>
                                        <?php foreach ($hutang as $key => $value) :
                                            $total_hutang = $value->total_hutang ?? 0; // Use total_hutang from database
                                            $sisa = $value->sisa ?? 0; // Use sisa from database
                                        ?>
                                            <tr>
                                                <th scope="row"><?= $i++; ?></th>
                                                <td><?= $value->tanggal ?></td>
                                                <td><?= $value->nama_hutang ?></td>
                                                <td><?= format_rupiah($value->penerimaan) ?></td>
                                                <td><?= format_rupiah($value->angsuran) ?></td>
                                                <td><?= $value->tenor ?> Bulan</td>
                                                <td><?= format_rupiah($total_hutang) ?></td>
                                                <td><?= format_rupiah($sisa) ?></td>
                                                <td>
                                                    <?php if ($sisa == 0) : ?>
                                                        <span class="badge bg-success">Lunas</span>
                                                    <?php else : ?>
                                                        <span class="badge bg-danger">Belum Lunas</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <button class="btn btn-warning btn-sm" onclick="editData(<?= $value->hutang_id ?>)"><i class="fas fa-edit"></i></button>
                                                    <button type="button" class="btn btn-danger btn-sm first" onclick="hapus('<?= $value->hutang_id; ?>')"><i class="fas fa-trash-alt"></i></button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Nama Hutang</th>
                                            <th scope="col">Penerimaan</th>
                                            <th scope="col">Angsuran</th>
                                            <th scope="col">Tenor</th>
                                            <th scope="col">Total Hutang</th>
                                            <th scope="col">Sisa</th>
                                            <th scope="col">Status</th>
                                            <th scope="col" class="text-center">Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid Ends-->
</div>
<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">Tambah Data Hutang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <div class="input-group mb-3">
                                <input type="date" class="form-control" name="tanggal" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="nama_hutang" class="form-label">Nama Hutang</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_hutang" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="penerimaan" class="form-label">Penerimaan</label>
                                <input type="text" class="form-control" id="penerimaan_tambah_display" required>
                                <input type="hidden" name="penerimaan" id="penerimaan_tambah">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="angsuran" class="form-label">Angsuran</label>
                                <input type="text" class="form-control" id="angsuran_tambah_display" required>
                                <input type="hidden" name="angsuran" id="angsuran_tambah">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="tenor" class="form-label">Tenor</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control" name="tenor" id="tenor_tambah" required>
                                <span class="input-group-text" id="inputGroup-sizing-default">Bulan</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="total_hutang" class="form-label">Total Hutang</label>
                                <input type="text" class="form-control" id="total_hutang_tambah_display" readonly style="background-color: #e9ecef;">
                                <input type="hidden" name="total_hutang" id="total_hutang_tambah">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalEditLabel">Edit Data Hutang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="hutang_id" id="edit_hutang_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_tanggal" class="form-label">Tanggal</label>
                            <div class="input-group mb-3">
                                <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_nama_hutang" class="form-label">Nama Hutang</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_hutang" id="edit_nama_hutang" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_penerimaan" class="form-label">Penerimaan</label>
                                <input type="text" class="form-control" id="edit_penerimaan_display" required>
                                <input type="hidden" name="penerimaan" id="edit_penerimaan">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_angsuran" class="form-label">Angsuran</label>
                                <input type="text" class="form-control" id="edit_angsuran_display" required>
                                <input type="hidden" name="angsuran" id="edit_angsuran">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_tenor" class="form-label">Tenor</label>
                            <div class="input-group mb-3">
                                <input type="number" class="form-control" name="tenor" id="edit_tenor" required>
                                <span class="input-group-text" id="inputGroup-sizing-default">Bulan</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_total_hutang" class="form-label">Total Hutang</label>
                                <input type="text" class="form-control" id="edit_total_hutang_display" readonly style="background-color: #e9ecef;">
                                <input type="hidden" name="total_hutang" id="edit_total_hutang">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Format number to Rupiah
    function formatRupiah(angka) {
        if (!angka) return '';
        const numberString = angka.toString().replace(/[^,\d]/g, '');
        const split = numberString.split(',');
        const sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            const separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return rupiah;
    }

    // Parse Rupiah format to number
    function parseRupiah(rupiah) {
        return parseInt(rupiah.replace(/\./g, '').replace(/,/g, '')) || 0;
    }

    // Auto calculate total hutang for tambah form
    function calculateTotalHutangTambah() {
        const angsuran = parseRupiah(document.getElementById('angsuran_tambah_display').value);
        const tenor = parseFloat(document.getElementById('tenor_tambah').value) || 0;
        const total = angsuran * tenor;

        // Set hidden field with numeric value
        document.getElementById('angsuran_tambah').value = angsuran;
        document.getElementById('total_hutang_tambah').value = total;

        // Set display field with formatted value
        document.getElementById('total_hutang_tambah_display').value = formatRupiah(total);
    }

    // Auto calculate total hutang for edit form
    function calculateTotalHutangEdit() {
        const angsuran = parseRupiah(document.getElementById('edit_angsuran_display').value);
        const tenor = parseFloat(document.getElementById('edit_tenor').value) || 0;
        const total = angsuran * tenor;

        // Set hidden field with numeric value
        document.getElementById('edit_angsuran').value = angsuran;
        document.getElementById('edit_total_hutang').value = total;

        // Set display field with formatted value
        document.getElementById('edit_total_hutang_display').value = formatRupiah(total);
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Attach calculation events for tambah modal
        const penerimaanTambahDisplay = document.getElementById('penerimaan_tambah_display');
        const angsuranTambahDisplay = document.getElementById('angsuran_tambah_display');
        const tenorTambah = document.getElementById('tenor_tambah');

        if (penerimaanTambahDisplay) {
            penerimaanTambahDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                // Set hidden field
                document.getElementById('penerimaan_tambah').value = parseRupiah(value);
            });
        }

        if (angsuranTambahDisplay) {
            angsuranTambahDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                calculateTotalHutangTambah();
            });
            angsuranTambahDisplay.addEventListener('change', calculateTotalHutangTambah);
        }

        if (tenorTambah) {
            tenorTambah.addEventListener('keyup', calculateTotalHutangTambah);
            tenorTambah.addEventListener('change', calculateTotalHutangTambah);
        }

        // Attach calculation events for edit modal
        const penerimaanEditDisplay = document.getElementById('edit_penerimaan_display');
        const angsuranEditDisplay = document.getElementById('edit_angsuran_display');
        const tenorEdit = document.getElementById('edit_tenor');

        if (penerimaanEditDisplay) {
            penerimaanEditDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                // Set hidden field
                document.getElementById('edit_penerimaan').value = parseRupiah(value);
            });
        }

        if (angsuranEditDisplay) {
            angsuranEditDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                // Set hidden field only, don't recalculate total
                document.getElementById('edit_angsuran').value = parseRupiah(value);
            });
        }

        if (tenorEdit) {
            // Don't recalculate on edit, total_hutang is from database
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                fetch('<?= site_url('hutang/save') ?>', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response:', data);
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambah'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Data berhasil ditambahkan',
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Gagal menyimpan data'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan: ' + error.message
                        });
                    });
            });
        }

        // Handle form edit submission
        const formEdit = document.getElementById('formEdit');
        if (formEdit) {
            formEdit.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Edit submitted');
                const id = document.getElementById('edit_hutang_id').value;
                const formData = new FormData(this);

                console.log('Hutang ID:', id);

                fetch('<?= site_url('hutang/update') ?>/' + id, {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => {
                        console.log('Update response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Update response:', data);
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdit'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Data berhasil diupdate',
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Gagal mengupdate data'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Update error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat mengupdate data: ' + error.message
                        });
                    });
            });
        }
    });

    // Edit data function
    function editData(id) {
        console.log('Edit data called with id:', id);
        fetch('<?= site_url('hutang/getData') ?>/' + id, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Data received:', data);
                document.getElementById('edit_hutang_id').value = data.hutang_id;
                document.getElementById('edit_tanggal').value = data.tanggal;
                document.getElementById('edit_nama_hutang').value = data.nama_hutang;

                // Set penerimaan with formatted display
                document.getElementById('edit_penerimaan').value = data.penerimaan;
                document.getElementById('edit_penerimaan_display').value = formatRupiah(data.penerimaan);

                // Set angsuran with formatted display
                document.getElementById('edit_angsuran').value = data.angsuran;
                document.getElementById('edit_angsuran_display').value = formatRupiah(data.angsuran);

                document.getElementById('edit_tenor').value = data.tenor;

                // Set total hutang with formatted display
                document.getElementById('edit_total_hutang').value = data.total_hutang;
                document.getElementById('edit_total_hutang_display').value = formatRupiah(data.total_hutang);

                const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
                modalEdit.show();
            })
            .catch(error => {
                console.error('Error fetching data:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal mengambil data: ' + error.message
                });
            });
    }

    // Delete function
    function hapus(hutang_id) {
        console.log('Delete called with id:', hutang_id);
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log('Delete confirmed');
                const formData = new FormData();
                formData.append('_method', 'delete');
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                formData.append('hutang_id', hutang_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('hutang/delete') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('Delete response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Delete response:', data);
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Data berhasil dihapus',
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message || 'Gagal menghapus data'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Delete error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat menghapus data: ' + error.message
                        });
                    });
            }
        });
    }
</script>

<?= $this->endSection(); ?>