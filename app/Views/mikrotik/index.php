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
                                <a href="<?= base_url('test_mikrotik_connection.php') ?>" target="_blank" class="btn btn-info mb-2" title="Buka diagnostic tool untuk troubleshooting koneksi">
                                    <i class="fas fa-stethoscope"></i>&nbsp; Network Diagnostic
                                </a>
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
                                        <?php if (empty($servers)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center">Belum ada server Mikrotik. Tambahkan server baru untuk memulai.</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php $no = 1; ?>
                                            <?php foreach ($servers as $server): ?>
                                                <tr>
                                                    <th scope="row"><?= $no++ ?></th>
                                                    <td><?= esc($server['nama_server']) ?></td>
                                                    <td><?= esc($server['host']) ?>:<?= esc($server['port']) ?></td>
                                                    <td>
                                                        <?php if ($server['status'] == 'aktif'): ?>
                                                            <span class="badge badge-success">Terhubung</span>
                                                        <?php else: ?>
                                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                                        <?php endif; ?>
                                                        <?php if ($server['terakhir_koneksi']): ?>
                                                            <br><small class="text-muted"><?= date('d/m/Y H:i', strtotime($server['terakhir_koneksi'])) ?></small>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <button type="button" class="btn btn-sm btn-primary" onclick="testConnection(<?= $server['mikrotik_id'] ?>)" title="Test Koneksi">
                                                            <i class="fas fa-plug"></i>
                                                        </button>
                                                        <!-- <button type="button" class="btn btn-sm btn-info" onclick="viewServerInfo(<?= $server['mikrotik_id'] ?>)" title="Info Server">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button> -->
                                                        <button type="button" class="btn btn-sm btn-info" onclick="window.location.href='<?= site_url('mikrotik/detail') ?>/<?= $server['mikrotik_id'] ?>'" title="Info Server">
                                                            <i class="fas fa-info-circle"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-warning" onclick="editData(<?= $server['mikrotik_id'] ?>)" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="hapus(<?= $server['mikrotik_id'] ?>)" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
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
                        <div class="col-12">
                            <label for="nama_server" class="form-label">Nama Server</label>
                            <input class="form-control" type="text" name="nama_server" id="nama_server" placeholder="Main Server" required />
                            <small class="text-muted">Berikan nama yang mudah diidentifikasi untuk server</small>
                        </div>
                        <div class="col-12 col-md-9">
                            <label for="host" class="form-label">Host (IP Address)</label>
                            <input class="form-control" type="text" name="host" id="host" placeholder="192.168.88.1" required />
                            <small class="text-muted">Format wajib IP address (x.x.x.x), domain tidak diperbolehkan</small>
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="port" class="form-label">Port</label>
                            <input class="form-control" type="number" name="port" id="port" value="8728" required />
                            <small class="text-muted">Default API: 8728</small>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="username" class="form-label">Username</label>
                            <input class="form-control" type="text" name="username" id="username" placeholder="admin" required />
                            <small class="text-muted">User untuk login mikrotik via API</small>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" id="password" placeholder="Password" required />
                            <small class="text-muted">Password akan dienkripsi AES-256</small>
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
                <h5 class="modal-title" id="modalEditLabel">Edit Server Mikrotik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="mikrotik_id" id="edit_mikrotik_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="edit_nama_server" class="form-label">Nama Server</label>
                            <input class="form-control" type="text" name="nama_server" id="edit_nama_server" required />
                        </div>
                        <div class="col-12 col-md-9">
                            <label for="edit_host" class="form-label">Host (IP Address)</label>
                            <input class="form-control" type="text" name="host" id="edit_host" required />
                        </div>
                        <div class="col-12 col-md-3">
                            <label for="edit_port" class="form-label">Port</label>
                            <input class="form-control" type="number" name="port" id="edit_port" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_username" class="form-label">Username</label>
                            <input class="form-control" type="text" name="username" id="edit_username" required />
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_password" class="form-label">Password</label>
                            <input class="form-control" type="password" name="password" id="edit_password" placeholder="Kosongkan jika tidak diubah" />
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah password</small>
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
                const formData = new FormData(this);

                // Debug: Log form data
                console.log('Submitting form with data:');
                for (let pair of formData.entries()) {
                    console.log(pair[0] + ': ' + pair[1]);
                }

                fetch('<?= site_url('mikrotik/save') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        console.log('Response headers:', response.headers);
                        return response.text().then(text => {
                            console.log('Response text:', text);
                            try {
                                return JSON.parse(text);
                            } catch (e) {
                                throw new Error('Invalid JSON response: ' + text);
                            }
                        });
                    })
                    .then(data => {
                        console.log('Parsed data:', data);
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambah'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Server berhasil ditambahkan',
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            let errorMsg = data.message || 'Gagal menyimpan data';
                            if (data.errors) {
                                errorMsg += '\n' + Object.values(data.errors).join('\n');
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: errorMsg
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            html: 'Terjadi kesalahan: ' + error.message
                        });
                    });
            });
        }

        // Handle form edit submission
        const formEdit = document.getElementById('formEdit');
        if (formEdit) {
            formEdit.addEventListener('submit', function(e) {
                e.preventDefault();
                const id = document.getElementById('edit_mikrotik_id').value;
                const formData = new FormData(this);

                fetch('<?= site_url('mikrotik/update') ?>/' + id, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalEdit'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Server berhasil diupdate',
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
        fetch('<?= site_url('mikrotik/find') ?>/' + id, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    document.getElementById('edit_mikrotik_id').value = res.data.mikrotik_id;
                    document.getElementById('edit_nama_server').value = res.data.nama_server;
                    document.getElementById('edit_host').value = res.data.host;
                    document.getElementById('edit_port').value = res.data.port;
                    document.getElementById('edit_username').value = res.data.username;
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
    function hapus(mikrotik_id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Data server akan dihapus permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append('_method', 'delete');
                formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
                formData.append('mikrotik_id', mikrotik_id);

                fetch('<?= site_url('mikrotik/delete') ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Server berhasil dihapus',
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

    // Test connection function
    function testConnection(mikrotik_id) {
        Swal.fire({
            title: 'Testing Connection...',
            text: 'Mohon tunggu',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        const formData = new FormData();
        formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        formData.append('mikrotik_id', mikrotik_id);

        fetch('<?= site_url('mikrotik/testConnection') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Koneksi Berhasil',
                        text: data.message,
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Koneksi Gagal',
                        html: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Test connection error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan: ' + error.message
                });
            });
    }

    // View server info function
    function viewServerInfo(mikrotik_id) {
        Swal.fire({
            title: 'Loading Server Info...',
            text: 'Mohon tunggu',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('<?= site_url('mikrotik/getServerInfo') ?>/' + mikrotik_id, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const info = data.data;
                    let html = '<div class="text-start">';

                    if (info.identity && info.identity[0]) {
                        html += '<h6>Identity:</h6>';
                        html += '<p>' + (info.identity[0].name || '-') + '</p>';
                    }

                    if (info.resource && info.resource[0]) {
                        const res = info.resource[0];
                        html += '<h6>System Resource:</h6>';
                        html += '<ul>';
                        html += '<li>Platform: ' + (res.platform || '-') + '</li>';
                        html += '<li>Version: ' + (res.version || '-') + '</li>';
                        html += '<li>Uptime: ' + (res.uptime || '-') + '</li>';
                        html += '<li>CPU: ' + (res['cpu-load'] || '-') + '%</li>';
                        html += '<li>Memory: ' + (res['free-memory'] || '-') + ' / ' + (res['total-memory'] || '-') + '</li>';
                        html += '</ul>';
                    }

                    html += '</div>';

                    Swal.fire({
                        title: 'Server Information',
                        html: html,
                        width: '600px'
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            })
            .catch(error => {
                console.error('Get server info error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Gagal mengambil informasi server: ' + error.message
                });
            });
    }
</script>

<?= $this->endSection(); ?>