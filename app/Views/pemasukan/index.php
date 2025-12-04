<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<style>
    .btn-status {
        width: 150px;
    }

    .btn-status[data-status="belum"] {
        background-color: #dc3545;
        color: white;
    }

    .btn-status[data-status="lunas"] {
        background-color: #28a745;
        color: white;
    }
</style>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Data Pemasukan Pelanggan</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Pemasukan</li>
                        <li class="breadcrumb-item active">Data Pemasukan Pelanggan</li>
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
                        <div class="dt-ext table-responsive custom-scrollbar html-expert-table">
                            <div class="row g-3">
                                <div class="col-12 col-md-6 col-lg-3">
                                    <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                        <h6 class="sub-title">Filter Data Bulanan</h6>
                                        <form class="row g-2" method="get">
                                            <div class="col-sm-5">
                                                <label class="col-form-label" for="cleave-number-format">Bulan</label>
                                                <select name="bulan" class="form-control">
                                                    <?php
                                                    $bulan_indonesia = [
                                                        1 => 'Januari',
                                                        'Februari',
                                                        'Maret',
                                                        'April',
                                                        'Mei',
                                                        'Juni',
                                                        'Juli',
                                                        'Agustus',
                                                        'September',
                                                        'Oktober',
                                                        'November',
                                                        'Desember'
                                                    ];

                                                    // Show all months
                                                    for ($i = 1; $i <= 12; $i++):
                                                    ?>
                                                        <option value="<?= $i ?>"
                                                            <?= $bulan_selected == $i ? 'selected' : '' ?>>
                                                            <?= $bulan_indonesia[$i] ?>
                                                        </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-3">
                                                <label class="col-form-label" for="cleave-type-prefix">Tahun</label>
                                                <select name="tahun" class="form-control">
                                                    <?php
                                                    $year_start = 2024; // or any starting year you want
                                                    $year_end = date('Y') + 1; // allow one year in advance
                                                    for ($i = $year_start; $i <= $year_end; $i++):
                                                    ?>
                                                        <option value="<?= $i ?>"
                                                            <?= $tahun_selected == $i ? 'selected' : '' ?>>
                                                            <?= $i ?>
                                                        </option>
                                                    <?php endfor; ?>
                                                </select>
                                            </div>
                                            <div class="col-sm-3">
                                                <label class="col-form-label">&nbsp;</label>
                                                <button class="btn btn-primary w-150" type="submit">Filter</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="card height-equal">
                                        <div class="card-header bg-info">
                                            <h5 class="txt-light">Jumlah Pelanggan Bulan Ini</h5>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="pb-2"><?= $jumlah_pelanggan ?> Pelanggan</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="card height-equal">
                                        <div class="card-header bg-success">
                                            <h5 class="txt-light">Pembayaran Bulan Ini</h5>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="pb-2">Rp <?= number_format($pembayaran_lunas, 0, ',', '.') ?></h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-3">
                                    <div class="card height-equal">
                                        <div class="card-header bg-danger">
                                            <h5 class="txt-light">Pembayaran Terhutang</h5>
                                        </div>
                                        <div class="card-body">
                                            <h6 class="pb-2">Rp <?= number_format($pembayaran_terhutang, 0, ',', '.') ?></h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <br>
                            <table class="display table-striped" id="export-button">
                                <thead>
                                    <tr>
                                        <th scope="col" style="width: 100px;">ID Customer</th>
                                        <th scope="col" style="width: 100px;">Nama Pelanggan</th>
                                        <th scope="col" style="width: 100px;">Paket</th>
                                        <th scope="col" style="width: 100px;">Harga</th>
                                        <th scope="col" style="width: 50px;" class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pembayaran as $value) : ?>
                                        <tr>
                                            <td><?= $value->pelanggan_id ?></td>
                                            <td><?= $value->nama_pelanggan ?></td>
                                            <td><?= $value->nama_paket ?> Mbps</td>
                                            <td>Rp <?= number_format($value->harga, 0, ',', '.') ?></td>
                                            <td class="text-center">
                                                <button
                                                    class="btn btn-sm <?= $value->status_bayar ? 'btn-success' : 'btn-danger' ?> btn-status"
                                                    data-id="<?= $value->pelanggan_id ?>"
                                                    data-status="<?= $value->status_bayar ? 'lunas' : 'belum' ?>"
                                                    onclick="togglePaymentStatus(this)">
                                                    <?= $value->status_bayar ? 'Lunas' : 'Belum Lunas' ?>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th scope="col" style="width: 100px;">ID Customer</th>
                                        <th scope="col" style="width: 100px;">Nama Pelanggan</th>
                                        <th scope="col" style="width: 100px;">Paket</th>
                                        <th scope="col" style="width: 100px;">Harga</th>
                                        <th scope="col" style="width: 50px;" class="text-center">Status</th>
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

<script>
    function togglePaymentStatus(button) {
        const pelangganId = button.getAttribute('data-id');
        const currentStatus = button.getAttribute('data-status');
        const newStatus = currentStatus === 'belum' ? 'lunas' : 'belum';
        const bulan = <?= $bulan_selected ?>;
        const tahun = <?= $tahun_selected ?>;

        const confirmMessage = newStatus === 'lunas' ?
            'Apakah Anda yakin ingin menambahkan pembayaran?' :
            'Apakah Anda yakin ingin membatalkan pembayaran? Data pemasukan akan dihapus.';

        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: confirmMessage,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: newStatus === 'lunas' ? '#28a745' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: newStatus === 'lunas' ? 'Ya, Tambahkan' : 'Ya, Batalkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = $('meta[name="<?= csrf_token() ?>"]').attr('content');

                $.ajax({
                    url: '<?= site_url('pemasukan/updatePaymentStatus') ?>',
                    type: 'POST',
                    data: {
                        '<?= csrf_token() ?>': csrfToken,
                        pelanggan_id: pelangganId,
                        status: newStatus,
                        bulan: bulan,
                        tahun: tahun
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            $('meta[name="<?= csrf_token() ?>"]').attr('content', response.csrf_token);

                            if (newStatus === 'lunas') {
                                button.innerHTML = 'Lunas';
                                button.setAttribute('data-status', 'lunas');
                                button.classList.remove('btn-danger');
                                button.classList.add('btn-success');
                            } else {
                                button.innerHTML = 'Belum Lunas';
                                button.setAttribute('data-status', 'belum');
                                button.classList.remove('btn-success');
                                button.classList.add('btn-danger');
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: response.message
                            }).then(() => {
                                // Auto refresh halaman setelah klik OK
                                window.location.reload();
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error:', xhr.responseText);

                        let errorMessage = 'Terjadi kesalahan saat memproses permintaan';
                        if (xhr.status === 403) {
                            errorMessage = 'Sesi telah berakhir. Silakan muat ulang halaman.';
                        } else if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: errorMessage
                        });

                        // If CSRF token is invalid, reload the page
                        if (xhr.status === 403) {
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    },
                    beforeSend: function(xhr) {
                        // Add CSRF token to headers
                        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                    }
                });
            }
        });
    }
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<?= $this->endSection(); ?>