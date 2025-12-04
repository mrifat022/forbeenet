<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h4>Laporan</h4>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="../assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Laporan</li>
                        <li class="breadcrumb-item active">Laporan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div><!-- Container-fluid starts-->
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-3 g-md-4 justify-content-center">
                            <div class="col-12 col-md-6 col-lg-5">
                                <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                    <h6 class="sub-title">Filter Per Periode</h6>
                                    <form class="row g-3" method="get" id="formPeriode">
                                        <input type="hidden" name="filter_type" value="periode">
                                        <div class="col-sm-7">
                                            <label class="col-form-label" for="bulan">Bulan</label>
                                            <select name="bulan" id="bulan" class="form-control" required>
                                                <option value="">Pilih Bulan</option>
                                                <option value="1" <?= isset($bulan) && $bulan == 1 ? 'selected' : '' ?>>Januari</option>
                                                <option value="2" <?= isset($bulan) && $bulan == 2 ? 'selected' : '' ?>>Februari</option>
                                                <option value="3" <?= isset($bulan) && $bulan == 3 ? 'selected' : '' ?>>Maret</option>
                                                <option value="4" <?= isset($bulan) && $bulan == 4 ? 'selected' : '' ?>>April</option>
                                                <option value="5" <?= isset($bulan) && $bulan == 5 ? 'selected' : '' ?>>Mei</option>
                                                <option value="6" <?= isset($bulan) && $bulan == 6 ? 'selected' : '' ?>>Juni</option>
                                                <option value="7" <?= isset($bulan) && $bulan == 7 ? 'selected' : '' ?>>Juli</option>
                                                <option value="8" <?= isset($bulan) && $bulan == 8 ? 'selected' : '' ?>>Agustus</option>
                                                <option value="9" <?= isset($bulan) && $bulan == 9 ? 'selected' : '' ?>>September</option>
                                                <option value="10" <?= isset($bulan) && $bulan == 10 ? 'selected' : '' ?>>Oktober</option>
                                                <option value="11" <?= isset($bulan) && $bulan == 11 ? 'selected' : '' ?>>November</option>
                                                <option value="12" <?= isset($bulan) && $bulan == 12 ? 'selected' : '' ?>>Desember</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-5">
                                            <label class="col-form-label" for="tahun">Tahun</label>
                                            <select name="tahun" id="tahun" class="form-control" required>
                                                <option value="">Pilih Tahun</option>
                                                <?php for ($y = date('Y'); $y >= 2020; $y--): ?>
                                                    <option value="<?= $y ?>" <?= isset($tahun) && $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-5">
                                <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                    <h6 class="sub-title">Filter Per Tanggal</h6>
                                    <form class="row g-3" method="get" id="formTanggal">
                                        <input type="hidden" name="filter_type" value="tanggal">
                                        <div class="col-sm-6">
                                            <label class="col-form-label" for="dari_tanggal">Dari Tanggal</label>
                                            <input class="form-control digits" type="date" name="dari_tanggal" id="dari_tanggal" value="<?= $dari_tanggal ?? '' ?>" required>
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="col-form-label" for="sampai_tanggal">Sampai Tanggal</label>
                                            <input class="form-control digits" type="date" name="sampai_tanggal" id="sampai_tanggal" value="<?= $sampai_tanggal ?? '' ?>" required>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <div class="row justify-content-center">
                            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                                <button class="btn btn-success me-2" type="button" id="btnTerapkan">Terapkan</button>
                                <button class="btn btn-danger me-2" type="button" id="btnReset">Reset</button>
                                <button class="btn btn-primary" type="button" id="btnCetak" <?= !$showResult ? 'disabled' : '' ?>>Cetak</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card" id="cardHasil" <?= !$showResult ? 'style="display: none;"' : '' ?>>
                    <div class="card-header text-center">
                        <h3>PT. Forbee Indonesia Jaya</h3>
                        <h5>Laporan Periode <?= $periodText ?></h5>
                    </div>
                    <div class="card-body" id="printableArea">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <td colspan="4"><b>RANGKUMAN</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td width="50"><b>No</b></td>
                                        <td width="200"><b>Jenis</b></td>
                                        <td colspan="2"><b>Jumlah</b></td>
                                    </tr>
                                    <tr>
                                        <td width="50">1</td>
                                        <td width="200">Pelanggan</td>
                                        <td colspan="2"><?= $total_pelanggan ?></td>
                                    </tr>
                                    <tr>
                                        <td width="50">2</td>
                                        <td>Pemasukan</td>
                                        <td colspan="2"><?= format_rupiah($total_pemasukan) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="50">3</td>
                                        <td>Pengeluaran</td>
                                        <td colspan="2"><?= format_rupiah($total_pengeluaran) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-hover table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <td colspan="4"><b>RINCIAN</b></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td width="50"><b>No</b></td>
                                        <td width="200"><b>Jenis</b></td>
                                        <td width="200"><b>Kategori</b></td>
                                        <td><b>Jumlah</b></td>
                                    </tr>
                                    <tr>
                                        <td width="50" rowspan="5" style="vertical-align: top;">1</td>
                                        <td rowspan="4" style="vertical-align: top;">Pemasukan</td>
                                        <td width="200">Pelanggan</td>
                                        <td><?= format_rupiah($pemasukan_by_kategori['Pelanggan']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Penerimaan Hutang</td>
                                        <td><?= format_rupiah($total_penerimaan_hutang ?? 0) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Investasi</td>
                                        <td><?= format_rupiah($pemasukan_by_kategori['Investasi']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Lain-Lain</td>
                                        <td><?= format_rupiah($pemasukan_by_kategori['Lain-Lain']) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Total Pemasukan</b></td>
                                        <td><b><?= format_rupiah($total_pemasukan) ?></b></td>
                                    </tr>
                                    <tr>
                                        <td width="50" rowspan="6" style="vertical-align: top;">2</td>
                                        <td rowspan="5" style="vertical-align: top;">Pengeluaran</td>
                                        <td width="200">Belanja Alat</td>
                                        <td><?= format_rupiah($pengeluaran_by_jenis['Alat']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Tagihan</td>
                                        <td><?= format_rupiah($pengeluaran_by_jenis['Tagihan']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Pembayaran Hutang</td>
                                        <td><?= format_rupiah($pengeluaran_by_jenis['Hutang']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Deviden</td>
                                        <td><?= format_rupiah($pengeluaran_by_jenis['Deviden']) ?></td>
                                    </tr>
                                    <tr>
                                        <td width="200">Lain-Lain</td>
                                        <td><?= format_rupiah($pengeluaran_by_jenis['Lain-Lain']) ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><b>Total Pengeluaran</b></td>
                                        <td><b><?= format_rupiah($total_pengeluaran) ?></b></td>
                                    </tr>
                                </tbody>
                            </table>
                            <!-- FORMAT LAIN -->
                            <!-- <table class="table table-striped table-hover table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th colspan="2">Rangkuman Bulanan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Saldo Kas Awal</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Total Pemasukan</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Total Pengeluaran Usaha</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Total Belanja Alat</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr class="table-primary fw-bold">
                                        <td>Saldo Kas Akhir</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-striped table-hover table-bordered mt-4">
                                <thead class="table-light">
                                    <tr>
                                        <th colspan="2">Laporan Laba Rugi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Pendapatan dari Pelanggan</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Biaya Operasional Usaha</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr class="table-success fw-bold">
                                        <td>Laba / Rugi Bersih</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table table-striped table-hover table-bordered mt-4">
                                <thead class="table-light">
                                    <tr>
                                        <th colspan="2">Laporan Arus Kas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Uang Masuk dari Pelanggan</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Uang Masuk dari Hutang</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Uang Masuk dari Investor</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Belanja Alat</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Pembayaran Tagihan</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Pembayaran Hutang</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Pembayaran Deviden</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr>
                                        <td>Gaji Teknisi</td>
                                        <td>Rp. 0</td>
                                    </tr>

                                    <tr class="fw-bold table-info">
                                        <td>Total Arus Kas Masuk</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                    <tr class="fw-bold table-warning">
                                        <td>Total Arus Kas Keluar</td>
                                        <td>Rp. 0</td>
                                    </tr>
                                </tbody>
                            </table> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Container-fluid Ends-->
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnTerapkan = document.getElementById('btnTerapkan');
        const formPeriode = document.getElementById('formPeriode');
        const formTanggal = document.getElementById('formTanggal');
        const bulan = document.getElementById('bulan');
        const tahun = document.getElementById('tahun');
        const dariTanggal = document.getElementById('dari_tanggal');
        const sampaiTanggal = document.getElementById('sampai_tanggal');

        // Reset other form when one is filled
        bulan.addEventListener('change', function() {
            if (this.value) {
                dariTanggal.value = '';
                sampaiTanggal.value = '';
            }
        });

        tahun.addEventListener('change', function() {
            if (this.value) {
                dariTanggal.value = '';
                sampaiTanggal.value = '';
            }
        });

        dariTanggal.addEventListener('change', function() {
            if (this.value) {
                bulan.value = '';
                tahun.value = '';
            }
        });

        sampaiTanggal.addEventListener('change', function() {
            if (this.value) {
                bulan.value = '';
                tahun.value = '';
            }
        });

        // Handle Terapkan button
        btnTerapkan.addEventListener('click', function() {
            // Check which filter is filled
            if (bulan.value && tahun.value) {
                // Submit periode form
                formPeriode.submit();
            } else if (dariTanggal.value && sampaiTanggal.value) {
                // Validate date range
                if (new Date(dariTanggal.value) > new Date(sampaiTanggal.value)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir'
                    });
                    return;
                }
                // Submit tanggal form
                formTanggal.submit();
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    text: 'Silakan pilih salah satu filter (Per Periode atau Per Tanggal)'
                });
            }
        });

        // Handle Cetak button
        const btnCetak = document.getElementById('btnCetak');
        if (btnCetak) {
            btnCetak.addEventListener('click', function() {
                // Get printable content
                const printContents = document.getElementById('cardHasil').innerHTML;
                const originalContents = document.body.innerHTML;

                // Replace body with printable content
                document.body.innerHTML = printContents;

                // Print
                window.print();

                // Restore original content
                document.body.innerHTML = originalContents;

                // Reload to restore event listeners
                window.location.reload();
            });
        }

        // Handle Reset button
        const btnReset = document.getElementById('btnReset');
        if (btnReset) {
            btnReset.addEventListener('click', function() {
                // Reset all form fields
                bulan.value = '';
                tahun.value = '';
                dariTanggal.value = '';
                sampaiTanggal.value = '';

                // Redirect to base URL without query parameters
                window.location.href = '<?= site_url('laporan') ?>';
            });
        }
    });
</script>

<?= $this->endSection(); ?>