<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Manajemen User</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">User</li>
                        <li class="breadcrumb-item active">Manajemen User</li>
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid starts-->
    <div class="container-fluid basic_table">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-no-border text-end">
                        <div class="card-header-right-icon">
                            <button type="button" class="btn btn-primary f-w-500" data-bs-toggle="modal" data-bs-target="#modalTambah">
                                <i class="fa-solid fa-plus pe-2"></i>Tambah User
                            </button>
                        </div>
                    </div>
                    <div class="card-body pt-0 px-0">
                        <div class="table-responsive custom-scrollbar">
                            <table class="table table-borderless">
                                <thead>
                                    <tr>
                                        <th> </th>
                                        <th> <span class="c-o-light f-w-600">Nama Lengkap</span></th>
                                        <th> <span class="c-o-light f-w-600">No Handphone</span></th>
                                        <th> <span class="c-o-light f-w-600">Email</span></th>
                                        <th> <span class="c-o-light f-w-600">Username</span></th>
                                        <th> <span class="c-o-light f-w-600">Role</span></th>
                                        <th> <span class="c-o-light f-w-600">Status</span></th>
                                        <th> <span class="c-o-light f-w-600">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- <tr class="product-removes inbox-data">
                                            <td></td>
                                            <td> <a href="user-profile.html">Holly Snow</a></td>
                                            <td>
                                                <p>holly.snow@gmail.com</p>
                                            </td>
                                            <td>
                                                <p>Consumer</p>
                                            </td>
                                            <td>
                                                <p>15 Feb 2024,04:20 AM</p>
                                            </td>
                                            <td> <span class="badge badge-light-success">Active</span></td>
                                            <td>
                                                <div class="common-align gap-2 justify-content-start"> <a class="square-white" href="add-user.html"><svg>
                                                            <use href="../assets/svg/icon-sprite.svg#edit-content"></use>
                                                        </svg></a><a class="square-white trash-7" href="#!"><svg>
                                                            <use href="../assets/svg/icon-sprite.svg#trash1"></use>
                                                        </svg></a></div>
                                            </td>
                                        </tr> -->
                                    <?php foreach ($users as $key => $value) : ?>
                                        <tr>
                                            <td> </td>
                                            <td><?= $value->full_name ?></td>
                                            <td><?= $value->telp ?></td>
                                            <td><?= $value->email ?></td>
                                            <td><?= $value->username ?></td>
                                            <td>
                                                <?php if ($value->role == 1) : ?>
                                                    <span class="badge bg-success">Admin</span>
                                                <?php else : ?>
                                                    <span class="badge bg-warning">Teknisi</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($value->status == 1) : ?>
                                                    <span class="badge badge-light-success">Aktif</span>
                                                <?php else : ?>
                                                    <span class="badge badge-light-danger">Tidak Aktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-sm" onclick="editData(<?= $value->user_id ?>)"><i class="fas fa-edit"></i></button>
                                                <button type="button" class="btn btn-danger btn-sm first" onclick="hapus('<?= $value->user_id; ?>')"><i class="fas fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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
                <h5 class="modal-title" id="modalTambahLabel">Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="telp" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control" name="telp" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required minlength="6">
                                <small class="text-muted">Minimal 6 karakter</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-control" name="role" required>
                                    <option value="" hidden>Pilih Role...</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Teknisi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" name="status" required>
                                    <option value="" hidden>Pilih Status...</option>
                                    <option value="1">Aktif</option>
                                    <option value="2">Tidak Aktif</option>
                                </select>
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
                <h5 class="modal-title" id="modalEditLabel">Edit Data User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="user_id" id="edit_user_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="full_name" id="edit_full_name" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_telp" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control" name="telp" id="edit_telp" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="edit_email" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_username" class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" id="edit_username" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" name="password" id="edit_password" minlength="6">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_role" class="form-label">Role</label>
                                <select class="form-control" name="role" id="edit_role" required>
                                    <option value="" hidden>Pilih Role...</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Teknisi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_status" class="form-label">Status</label>
                                <select class="form-control" name="status" id="edit_status" required>
                                    <option value="" hidden>Pilih Status...</option>
                                    <option value="1">Aktif</option>
                                    <option value="2">Tidak Aktif</option>
                                </select>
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

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                fetch('<?= site_url('user/save') ?>', {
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
                const id = document.getElementById('edit_user_id').value;
                const formData = new FormData(this);

                console.log('User ID:', id);

                fetch('<?= site_url('user/update') ?>/' + id, {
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
        fetch('<?= site_url('user/find') ?>/' + id, {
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
                    document.getElementById('edit_user_id').value = res.data.user_id;
                    document.getElementById('edit_full_name').value = res.data.full_name;
                    document.getElementById('edit_telp').value = res.data.telp;
                    document.getElementById('edit_email').value = res.data.email;
                    document.getElementById('edit_username').value = res.data.username;
                    document.getElementById('edit_role').value = res.data.role;
                    document.getElementById('edit_status').value = res.data.status;
                    // Password field dibiarkan kosong
                    document.getElementById('edit_password').value = '';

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
    function hapus(user_id) {
        console.log('Delete called with id:', user_id);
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
                formData.append('user_id', user_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('user/delete') ?>', {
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