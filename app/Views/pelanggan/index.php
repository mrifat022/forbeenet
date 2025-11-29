<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<style>
    .form-space {
        margin-bottom: 20px;
        /* Atur jarak vertikal antar field */
    }
</style>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Data Pelanggan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Pelanggan</li>
                        <li class="breadcrumb-item active">Data Pelanggan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid starts-->
    <div class="container-fluid autofill-data-tables">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="fas fa-plus"></i>&nbsp; Tambah Pelanggan
                        </button>
                        <div class="dt-ext table-responsive custom-scrollbar html-expert-table">
                            <table class="display table-striped" id="export-button">
                                <thead>
                                    <tr>
                                        <th scope="col">ID Customer</th>
                                        <th scope="col">Nama Pelanggan</th>
                                        <th scope="col">Paket</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($pelanggan as $key => $value) : ?>
                                        <tr>
                                            <td><?= $value->ppoe ?></td>
                                            <td><?= $value->nama_pelanggan ?></td>
                                            <td><?= $value->nama_paket ?> Mbps</td>
                                            <td><?= format_rupiah($value->harga) ?></td>
                                            <td>
                                                <span class="badge rounded-pill badge-<?= $value->status == 1 ? 'success' : 'danger' ?>">
                                                    <?= $value->status == 1 ? 'Aktif' : 'Tidak Aktif' ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-sm" onclick="editData(<?= $value->pelanggan_id ?>)"><i class="fas fa-edit"></i></button>
                                                <button type="button" class="btn btn-danger btn-sm first" onclick="hapus('<?= $value->pelanggan_id; ?>')"><i class="fas fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th scope="col">ID Customer</th>
                                        <th scope="col">Nama Pelanggan</th>
                                        <th scope="col">Paket</th>
                                        <th scope="col">Harga</th>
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
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahLabel">Tambah Data Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="id_paket" class="form-label">Paket</label>
                                <select class="form-control" name="id_paket" id="id_paket" required>
                                    <option value="" hidden>Pilih paket...</option>
                                    <?php foreach ($paket as $p) : ?>
                                        <option value="<?= $p->paket_id ?>"><?= $p->nama_paket ?> Mbps | <?= format_rupiah($p->harga) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="text" class="form-control" name="harga" id="harga" readonly required>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="ppoe" class="form-label">ID PEL</label>
                                <input type="number" class="form-control" name="ppoe" id="ppoe" required>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="status_aktif" value="1" checked>
                                        <label class="form-check-label" for="status_aktif">Aktif</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="status_nonaktif" value="0">
                                        <label class="form-check-label" for="status_nonaktif">Tidak Aktif</label>
                                    </div>
                                </div>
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
                <h5 class="modal-title" id="modalEditLabel">Edit Data Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="pelanggan_id" id="edit_pelanggan_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_nama_pelanggan" class="form-label">Nama Pelanggan</label>
                                <input type="text" class="form-control" name="nama_pelanggan" id="edit_nama_pelanggan" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_id_paket" class="form-label">Paket</label>
                                <select class="form-control" name="id_paket" id="edit_id_paket" required>
                                    <option value="" hidden>Pilih paket...</option>
                                    <?php foreach ($paket as $p) : ?>
                                        <option value="<?= $p->paket_id ?>"><?= $p->nama_paket ?> Mbps | <?= format_rupiah($p->harga) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_no_hp" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control" name="no_hp" id="edit_no_hp" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_harga" class="form-label">Harga</label>
                                <input type="text" class="form-control" name="harga" id="edit_harga" readonly required>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="edit_ppoe" class="form-label">ID PEL</label>
                                <input type="number" class="form-control" name="ppoe" id="edit_ppoe" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-8">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="edit_status_aktif" value="1">
                                        <label class="form-check-label" for="edit_status_aktif">Aktif</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" id="edit_status_nonaktif" value="0">
                                        <label class="form-check-label" for="edit_status_nonaktif">Tidak Aktif</label>
                                    </div>
                                </div>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-fill harga when paket is selected (Tambah)
        const idPaket = document.getElementById('id_paket');
        if (idPaket) {
            idPaket.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const text = selectedOption.text;
                if (text.includes('|')) {
                    const harga = text.split('|')[1].trim().replace('Rp ', '').replace(/\./g, '');
                    document.getElementById('harga').value = harga;
                }
            });
        }

        // Auto-fill harga when paket is selected (Edit)
        const editIdPaket = document.getElementById('edit_id_paket');
        if (editIdPaket) {
            editIdPaket.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const text = selectedOption.text;
                if (text.includes('|')) {
                    const harga = text.split('|')[1].trim().replace('Rp ', '').replace(/\./g, '');
                    document.getElementById('edit_harga').value = harga;
                }
            });
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                fetch('<?= site_url('pelanggan/save') ?>', {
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
                const id = document.getElementById('edit_pelanggan_id').value;
                const formData = new FormData(this);

                console.log('Pelanggan ID:', id);

                fetch('<?= site_url('pelanggan') ?>/' + id, {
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
        fetch('<?= site_url('pelanggan/find') ?>/' + id, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(res => {
                console.log('Data received:', res);
                if (res.success) {
                    document.getElementById('edit_pelanggan_id').value = res.data.pelanggan_id;
                    document.getElementById('edit_nama_pelanggan').value = res.data.nama_pelanggan;
                    document.getElementById('edit_id_paket').value = res.data.id_paket;
                    document.getElementById('edit_harga').value = res.data.harga;
                    document.getElementById('edit_ppoe').value = res.data.ppoe;
                    document.getElementById('edit_no_hp').value = res.data.no_hp;

                    // Set status radio button
                    if (res.data.status == 1) {
                        document.getElementById('edit_status_aktif').checked = true;
                    } else {
                        document.getElementById('edit_status_nonaktif').checked = true;
                    }

                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
                    modalEdit.show();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: res.message || 'Data tidak ditemukan'
                    });
                }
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
    function hapus(pelanggan_id) {
        console.log('Delete called with id:', pelanggan_id);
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
                formData.append('pelanggan_id', pelanggan_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('pelanggan/delete') ?>', {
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