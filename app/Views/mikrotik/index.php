<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Manajemen Mikrotik</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Mikrotik</li>
                        <li class="breadcrumb-item active">Manajemen Mikrotik</li>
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
                        <div class="row">
                            <div class="col-sm-6">
                                <h5>Daftar Server Mikrotik</h5>
                            </div>
                            <div class="col-sm-6 text-end">
                                <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                    <i class="fas fa-plus"></i>&nbsp; Tambah Mikrotik
                                </button>
                            </div>
                        </div>
                        <p class="f-m-light mt-1">
                            Kelola server Mikrotik, monitor status, dan atur konfigurasi jaringan
                        </p>
                    </div>
                    <div class="card-block row">
                        <div class="col-sm-12 col-lg-12 col-xl-12">
                            <div class="table-responsive custom-scrollbar">
                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Server</th>
                                            <th scope="col">Host</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>server pusat</td>
                                            <td>10.25.2.106</td>
                                            <td class="font-success">Terhubung</td>
                                            <td>0</td>
                                        </tr>
                                    </tbody>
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
                <h5 class="modal-title" id="modalTambahLabel">Tambah Server Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="nama_server" class="form-label">Nama Server</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_server" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="host" class="form-label">Host</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="host" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="username" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group mb-3">
                                <input type="password" class="form-control" name="password" required>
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
                <h5 class="modal-title" id="modalEditLabel">Edit Data Tagihan Provider</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="tagihan_id" id="edit_tagihan_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_nama_tagihan" class="form-label">Nama Tagihan</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_tagihan" id="edit_nama_tagihan" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_provider" class="form-label">Provider</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="provider" id="edit_provider" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_nominal" class="form-label">Nominal</label>
                                <input type="text" class="form-control" id="edit_nominal_display" required>
                                <input type="hidden" name="nominal" id="edit_nominal">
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

    document.addEventListener('DOMContentLoaded', function() {
        // Format nominal on tambah modal
        const nominalDisplay = document.getElementById('nominal_display');
        if (nominalDisplay) {
            nominalDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('nominal').value = parseRupiah(value);
            });
        }

        // Format nominal on edit modal
        const editNominalDisplay = document.getElementById('edit_nominal_display');
        if (editNominalDisplay) {
            editNominalDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('edit_nominal').value = parseRupiah(value);
            });
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                fetch('<?= site_url('tagihan/save') ?>', {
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
                const id = document.getElementById('edit_tagihan_id').value;
                const formData = new FormData(this);

                console.log('Tagihan ID:', id);

                fetch('<?= site_url('tagihan') ?>/' + id, {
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
        fetch('<?= site_url('tagihan/find') ?>/' + id, {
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
                    document.getElementById('edit_tagihan_id').value = res.data.tagihan_id;
                    document.getElementById('edit_nama_tagihan').value = res.data.nama_tagihan;
                    document.getElementById('edit_provider').value = res.data.provider;
                    document.getElementById('edit_nominal').value = res.data.nominal;
                    document.getElementById('edit_nominal_display').value = formatRupiah(res.data.nominal);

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
    function hapus(tagihan_id) {
        console.log('Delete called with id:', tagihan_id);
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
                formData.append('tagihan_id', tagihan_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('tagihan/delete') ?>', {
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