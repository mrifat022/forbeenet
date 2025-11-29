<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Data Deviden Bulan <?= date('F Y'); ?></h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Deviden</li>
                        <li class="breadcrumb-item active">Data Deviden</li>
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
                            <i class="fas fa-plus"></i>&nbsp; Tambah Deviden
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
                                            <th scope="col">Nama Investor</th>
                                            <th scope="col">Nomor MoU</th>
                                            <th scope="col">Nominal Investasi</th>
                                            <th scope="col">Nilai Deviden</th>
                                            <th scope="col">Status</th>
                                            <th scope="col" class="text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($deviden)) : ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted mb-0">Belum ada data deviden terinput</p>
                                                </td>
                                            </tr>
                                        <?php else : ?>
                                            <?php $i = 1; ?>
                                            <?php foreach ($deviden as $key => $value) : ?>
                                                <tr>
                                                    <th scope="row"><?= $i++; ?></th>
                                                    <td><?= $value->tanggal ?></td>
                                                    <td><?= $value->nama_investor ?></td>
                                                    <td><?= $value->no_mou ?></td>
                                                    <td><?= format_rupiah($value->nominal_invest) ?></td>
                                                    <td><?= format_rupiah($value->nilai_deviden) ?></td>
                                                    <td>
                                                        <?php if ($value->status == 0) : ?>
                                                            <span class="badge bg-success">Terbayar</span>
                                                        <?php else : ?>
                                                            <span class="badge bg-danger">Belum Terbayar</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-warning btn-sm" onclick="editData(<?= $value->deviden_id ?>)"><i class="fas fa-edit"></i></button>
                                                        <button type="button" class="btn btn-danger btn-sm first" onclick="hapus('<?= $value->deviden_id; ?>')"><i class="fas fa-trash-alt"></i></button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Nama Investor</th>
                                            <th scope="col">Nomor MoU</th>
                                            <th scope="col">Nominal Investasi</th>
                                            <th scope="col">Nilai Deviden</th>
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
                <h5 class="modal-title" id="modalTambahLabel">Tambah Data Deviden</h5>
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
                            <label for="nama_investor" class="form-label">Nama Investor</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_investor" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="no_mou" class="form-label">Nomor MoU</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="no_mou" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="nominal_invest" class="form-label">Nominal Investasi</label>
                                <input type="text" class="form-control" id="nominal_invest_display" required>
                                <input type="hidden" name="nominal_invest" id="nominal_invest">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="nilai_deviden" class="form-label">Nilai Deviden</label>
                                <input type="text" class="form-control" id="nilai_deviden_display" required>
                                <input type="hidden" name="nilai_deviden" id="nilai_deviden">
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
                <h5 class="modal-title" id="modalEditLabel">Edit Data Deviden</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="deviden_id" id="edit_deviden_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="edit_tanggal" class="form-label">Tanggal</label>
                            <div class="input-group mb-3">
                                <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_nama_investor" class="form-label">Nama Investor</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="nama_investor" id="edit_nama_investor" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="edit_no_mou" class="form-label">Nomor MoU</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" name="no_mou" id="edit_no_mou" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_nominal_invest" class="form-label">Nominal Investasi</label>
                                <input type="text" class="form-control" id="edit_nominal_invest_display" required>
                                <input type="hidden" name="nominal_invest" id="edit_nominal_invest">
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_nilai_deviden" class="form-label">Nilai Deviden</label>
                                <input type="text" class="form-control" id="edit_nilai_deviden_display" required>
                                <input type="hidden" name="nilai_deviden" id="edit_nilai_deviden">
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
        const nominalInvestDisplay = document.getElementById('nominal_invest_display');
        if (nominalInvestDisplay) {
            nominalInvestDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('nominal_invest').value = parseRupiah(value);
            });
        }

        const nilaiDevidenDisplay = document.getElementById('nilai_deviden_display');
        if (nilaiDevidenDisplay) {
            nilaiDevidenDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('nilai_deviden').value = parseRupiah(value);
            });
        }

        // Format nominal on edit modal
        const editNominalInvestDisplay = document.getElementById('edit_nominal_invest_display');
        if (editNominalInvestDisplay) {
            editNominalInvestDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('edit_nominal_invest').value = parseRupiah(value);
            });
        }

        const editNilaiDevidenDisplay = document.getElementById('edit_nilai_deviden_display');
        if (editNilaiDevidenDisplay) {
            editNilaiDevidenDisplay.addEventListener('keyup', function(e) {
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                document.getElementById('edit_nilai_deviden').value = parseRupiah(value);
            });
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                fetch('<?= site_url('deviden/save') ?>', {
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
                const id = document.getElementById('edit_deviden_id').value;
                const formData = new FormData(this);

                console.log('Deviden ID:', id);

                fetch('<?= site_url('deviden') ?>/' + id, {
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
        fetch('<?= site_url('deviden/find') ?>/' + id, {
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
                    document.getElementById('edit_deviden_id').value = res.data.deviden_id;
                    document.getElementById('edit_nama_investor').value = res.data.nama_investor;
                    document.getElementById('edit_no_mou').value = res.data.no_mou;
                    document.getElementById('edit_nominal_invest').value = res.data.nominal_invest;
                    document.getElementById('edit_nominal_invest_display').value = formatRupiah(res.data.nominal_invest);
                    document.getElementById('edit_nilai_deviden').value = res.data.nilai_deviden;
                    document.getElementById('edit_nilai_deviden_display').value = formatRupiah(res.data.nilai_deviden);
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
    function hapus(deviden_id) {
        console.log('Delete called with id:', deviden_id);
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
                formData.append('deviden_id', deviden_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('deviden/delete') ?>', {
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