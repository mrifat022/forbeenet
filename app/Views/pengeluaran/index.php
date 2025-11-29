<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Data Pengeluaran</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html"> <svg class="stroke-icon">
                                    <use href="<?= base_url(); ?>assets/svg/icon-sprite.svg#stroke-home"></use>
                                </svg></a></li>
                        <li class="breadcrumb-item">Pengeluaran</li>
                        <li class="breadcrumb-item active">Data Pengeluaran</li>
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
                        <div class="row g-3">
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="card-wrapper border rounded-3 light-card checkbox-checked">
                                    <h6 class="sub-title">Filter Data Bulanan</h6>
                                    <form class="row g-2" method="get" action="<?= site_url('pengeluaran') ?>">
                                        <div class="col-sm-5">
                                            <label class="col-form-label" for="bulan">Bulan</label>
                                            <select name="bulan" id="bulan" class="form-control" required>
                                                <option value="1" <?= $bulan == 1 ? 'selected' : '' ?>>Januari</option>
                                                <option value="2" <?= $bulan == 2 ? 'selected' : '' ?>>Februari</option>
                                                <option value="3" <?= $bulan == 3 ? 'selected' : '' ?>>Maret</option>
                                                <option value="4" <?= $bulan == 4 ? 'selected' : '' ?>>April</option>
                                                <option value="5" <?= $bulan == 5 ? 'selected' : '' ?>>Mei</option>
                                                <option value="6" <?= $bulan == 6 ? 'selected' : '' ?>>Juni</option>
                                                <option value="7" <?= $bulan == 7 ? 'selected' : '' ?>>Juli</option>
                                                <option value="8" <?= $bulan == 8 ? 'selected' : '' ?>>Agustus</option>
                                                <option value="9" <?= $bulan == 9 ? 'selected' : '' ?>>September</option>
                                                <option value="10" <?= $bulan == 10 ? 'selected' : '' ?>>Oktober</option>
                                                <option value="11" <?= $bulan == 11 ? 'selected' : '' ?>>November</option>
                                                <option value="12" <?= $bulan == 12 ? 'selected' : '' ?>>Desember</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-3">
                                            <label class="col-form-label" for="tahun">Tahun</label>
                                            <select name="tahun" id="tahun" class="form-control" required>
                                                <?php
                                                $currentYear = date('Y');
                                                for ($y = $currentYear - 2; $y <= $currentYear + 1; $y++) :
                                                ?>
                                                    <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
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
                            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                                <div class="card height-equal h-100">
                                    <div class="card-header bg-danger">
                                        <h5 class="text-white">Pengeluaran Bulan Ini</h5>
                                    </div>
                                    <div class="card-body">
                                        <h4 class="text-danger" id="pengeluaran_bulan_ini">Rp <?= number_format($total_pengeluaran, 0, ',', '.') ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <br>
                        <button type="button" class="btn btn-success mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="fas fa-plus"></i>&nbsp; Tambah Pengeluaran
                        </button>
                        <div class="dt-ext table-responsive custom-scrollbar html-expert-table">
                            <table class="display table-striped" id="export-button">
                                <thead>
                                    <tr>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Nama Pengeluaran</th>
                                        <th scope="col">Jenis Pengeluaran</th>
                                        <th scope="col">Harga Satuan</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">Satuan</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pengeluaran as $key => $value) : ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($value->tanggal)) ?></td>
                                            <td><?= $value->nama_pengeluaran ?></td>
                                            <td><?= $value->jenis_pengeluaran ?></td>
                                            <td>Rp <?= number_format($value->harga_satuan, 0, ',', '.') ?></td>
                                            <td><?= $value->qty ?></td>
                                            <td><?= $value->satuan ?></td>
                                            <td>Rp <?= number_format($value->total_harga, 0, ',', '.') ?></td>
                                            <td class="center">
                                                <button type="button" class="btn btn-warning btn-sm" onclick="editData(<?= $value->pengeluaran_id ?>)">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm first" onclick="hapus('<?= $value->pengeluaran_id; ?>')"><i class="fas fa-trash-alt"></i></button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th scope="col">Tanggal</th>
                                        <th scope="col">Nama Pengeluaran</th>
                                        <th scope="col">Jenis Pengeluaran</th>
                                        <th scope="col">Harga Satuan</th>
                                        <th scope="col">Qty</th>
                                        <th scope="col">Satuan</th>
                                        <th scope="col">Total Harga</th>
                                        <th scope="col">Action</th>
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
                <h5 class="modal-title" id="modalTambahLabel">Tambah Data Pengeluaran</h5>
                <button type="reset" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formTambah">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="jenis_pengeluaran" class="form-label">Jenis Pengeluaran</label>
                                <select class="form-select" name="jenis_pengeluaran" id="jenis_pengeluaran_tambah" required>
                                    <option value="">Pilih jenis pengeluaran....</option>
                                    <option value="Alat">Alat</option>
                                    <option value="Jasa">Jasa</option>
                                    <option value="Deviden">Deviden</option>
                                    <option value="Tagihan">Tagihan</option>
                                    <option value="Hutang">Hutang</option>
                                    <option value="Lain-lain">Lain-lain</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="nama_pengeluaran" class="form-label">Nama Pengeluaran</label>
                                <input type="text" class="form-control" name="nama_pengeluaran" id="nama_pengeluaran_tambah" required>
                                <select class="form-select d-none" name="hutang_id" id="dropdown_hutang_tambah">
                                    <option value="">Pilih hutang....</option>
                                    <?php foreach ($hutang as $h) : ?>
                                        <option value="<?= $h->hutang_id ?>" data-angsuran="<?= $h->angsuran ?>"><?= $h->nama_hutang ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="form-select d-none" name="tagihan_id" id="dropdown_tagihan_tambah">
                                    <option value="">Pilih tagihan....</option>
                                    <?php foreach ($tagihan as $t) : ?>
                                        <option value="<?= $t->tagihan_id ?>" data-nominal="<?= $t->nominal ?>" data-provider="<?= $t->provider ?>"><?= $t->nama_tagihan ?> <?= $t->provider ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="form-select d-none" name="deviden_id" id="dropdown_deviden_tambah">
                                    <option value="">Pilih deviden....</option>
                                    <?php foreach ($deviden as $d) : ?>
                                        <option value="<?= $d->deviden_id ?>" data-nilai="<?= $d->nilai_deviden ?>">Deviden <?= $d->nama_investor ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="harga_satuan" class="form-label">Harga Satuan</label>
                                <input type="text" class="form-control" name="harga_satuan_display" id="harga_satuan_tambah_display" required>
                                <input type="hidden" name="harga_satuan" id="harga_satuan_tambah">
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="qty" class="form-label">Qty</label>
                                <input type="number" class="form-control" name="qty" id="qty_tambah" required>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="satuan" class="form-label">Satuan</label>
                                <input type="text" class="form-control" name="satuan" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="mb-3">
                                <label for="total_harga" class="form-label">Total Harga</label>
                                <input type="text" class="form-control" name="total_harga_display" id="total_harga_tambah_display" readonly>
                                <input type="hidden" name="total_harga" id="total_harga_tambah">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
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
                <h5 class="modal-title" id="modalEditLabel">Edit Data Pengeluaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formEdit">
                <?= csrf_field(); ?>
                <input type="hidden" name="_method" value="PUT">
                <input type="hidden" name="pengeluaran_id" id="edit_pengeluaran_id">
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_tanggal" class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_jenis_pengeluaran" class="form-label">Jenis Pengeluaran</label>
                                <select class="form-select" name="jenis_pengeluaran" id="edit_jenis_pengeluaran" required>
                                    <option value="Alat">Alat</option>
                                    <option value="Jasa">Jasa</option>
                                    <option value="Deviden">Deviden</option>
                                    <option value="Tagihan">Tagihan</option>
                                    <option value="Hutang">Hutang</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_nama_pengeluaran" class="form-label">Nama Pengeluaran</label>
                                <input type="text" class="form-control" name="nama_pengeluaran" id="edit_nama_pengeluaran" required>
                                <select class="form-select d-none" name="hutang_id" id="dropdown_hutang_edit">
                                    <option value="">Pilih hutang....</option>
                                    <?php foreach ($hutang as $h) : ?>
                                        <option value="<?= $h->hutang_id ?>" data-angsuran="<?= $h->angsuran ?>"><?= $h->nama_hutang ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="form-select d-none" name="tagihan_id" id="dropdown_tagihan_edit">
                                    <option value="">Pilih tagihan....</option>
                                    <?php foreach ($tagihan as $t) : ?>
                                        <option value="<?= $t->tagihan_id ?>" data-nominal="<?= $t->nominal ?>" data-provider="<?= $t->provider ?>"><?= $t->nama_tagihan ?> <?= $t->provider ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <select class="form-select d-none" name="deviden_id" id="dropdown_deviden_edit">
                                    <option value="">Pilih deviden....</option>
                                    <?php foreach ($deviden as $d) : ?>
                                        <option value="<?= $d->deviden_id ?>" data-nilai="<?= $d->nilai_deviden ?>">Deviden <?= $d->nama_investor ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_harga_satuan" class="form-label">Harga Satuan</label>
                                <input type="text" class="form-control" name="harga_satuan_display" id="edit_harga_satuan_display" required>
                                <input type="hidden" name="harga_satuan" id="edit_harga_satuan">
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="edit_qty" class="form-label">Qty</label>
                                <input type="number" class="form-control" name="qty" id="edit_qty" required>
                            </div>
                        </div>
                        <div class="col-6 col-sm-4">
                            <div class="mb-3">
                                <label for="edit_satuan" class="form-label">Satuan</label>
                                <input type="text" class="form-control" name="satuan" id="edit_satuan" required>
                            </div>
                        </div>
                        <div class="col-12 col-sm-4">
                            <div class="mb-3">
                                <label for="edit_total_harga" class="form-label">Total Harga</label>
                                <input type="text" class="form-control" name="total_harga_display" id="edit_total_harga_display" readonly>
                                <input type="hidden" name="total_harga" id="edit_total_harga">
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

    // Toggle nama pengeluaran field based on jenis pengeluaran
    function toggleNamaPengeluaranTambah() {
        const jenisSelect = document.getElementById('jenis_pengeluaran_tambah');
        const namaInput = document.getElementById('nama_pengeluaran_tambah');
        const hutangDropdown = document.getElementById('dropdown_hutang_tambah');
        const tagihanDropdown = document.getElementById('dropdown_tagihan_tambah');
        const devidenDropdown = document.getElementById('dropdown_deviden_tambah');

        if (jenisSelect.value === 'Hutang') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            hutangDropdown.classList.remove('d-none');
            hutangDropdown.setAttribute('required', 'required');
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        } else if (jenisSelect.value === 'Tagihan') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            tagihanDropdown.classList.remove('d-none');
            tagihanDropdown.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        } else if (jenisSelect.value === 'Deviden') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            devidenDropdown.classList.remove('d-none');
            devidenDropdown.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
        } else {
            namaInput.classList.remove('d-none');
            namaInput.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        }
    }

    function toggleNamaPengeluaranEdit() {
        const jenisSelect = document.getElementById('edit_jenis_pengeluaran');
        const namaInput = document.getElementById('edit_nama_pengeluaran');
        const hutangDropdown = document.getElementById('dropdown_hutang_edit');
        const tagihanDropdown = document.getElementById('dropdown_tagihan_edit');
        const devidenDropdown = document.getElementById('dropdown_deviden_edit');

        if (jenisSelect.value === 'Hutang') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            hutangDropdown.classList.remove('d-none');
            hutangDropdown.setAttribute('required', 'required');
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        } else if (jenisSelect.value === 'Tagihan') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            tagihanDropdown.classList.remove('d-none');
            tagihanDropdown.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        } else if (jenisSelect.value === 'Deviden') {
            namaInput.classList.add('d-none');
            namaInput.removeAttribute('required');
            namaInput.value = '';
            devidenDropdown.classList.remove('d-none');
            devidenDropdown.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
        } else {
            namaInput.classList.remove('d-none');
            namaInput.setAttribute('required', 'required');
            hutangDropdown.classList.add('d-none');
            hutangDropdown.removeAttribute('required');
            hutangDropdown.value = '';
            tagihanDropdown.classList.add('d-none');
            tagihanDropdown.removeAttribute('required');
            tagihanDropdown.value = '';
            devidenDropdown.classList.add('d-none');
            devidenDropdown.removeAttribute('required');
            devidenDropdown.value = '';
        }
    }

    // Auto calculate total harga for tambah form
    function calculateTotalTambah() {
        let harga = parseRupiah(document.getElementById('harga_satuan_tambah_display').value);
        let qty = parseFloat(document.getElementById('qty_tambah').value) || 0;
        let total = harga * qty;

        // Set hidden field with numeric value
        document.getElementById('harga_satuan_tambah').value = harga;
        document.getElementById('total_harga_tambah').value = total;

        // Set display field with formatted value
        document.getElementById('total_harga_tambah_display').value = formatRupiah(total);
    }

    // Auto calculate total harga for edit form
    function calculateTotalEdit() {
        let harga = parseRupiah(document.getElementById('edit_harga_satuan_display').value);
        let qty = parseFloat(document.getElementById('edit_qty').value) || 0;
        let total = harga * qty;

        // Set hidden field with numeric value
        document.getElementById('edit_harga_satuan').value = harga;
        document.getElementById('edit_total_harga').value = total;

        // Set display field with formatted value
        document.getElementById('edit_total_harga_display').value = formatRupiah(total);
    }

    // Attach event listeners when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle for jenis pengeluaran (Tambah)
        const jenisTambah = document.getElementById('jenis_pengeluaran_tambah');
        if (jenisTambah) {
            jenisTambah.addEventListener('change', toggleNamaPengeluaranTambah);
        }

        // Toggle for jenis pengeluaran (Edit)
        const jenisEdit = document.getElementById('edit_jenis_pengeluaran');
        if (jenisEdit) {
            jenisEdit.addEventListener('change', toggleNamaPengeluaranEdit);
        }

        // When hutang dropdown changes, set the nama_pengeluaran
        const hutangDropdownTambah = document.getElementById('dropdown_hutang_tambah');
        if (hutangDropdownTambah) {
            hutangDropdownTambah.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaHutang = selectedOption.text;
                const angsuran = selectedOption.getAttribute('data-angsuran');

                document.getElementById('nama_pengeluaran_tambah').value = namaHutang;

                // Set harga satuan with angsuran value
                if (angsuran) {
                    document.getElementById('harga_satuan_tambah').value = angsuran;
                    document.getElementById('harga_satuan_tambah_display').value = formatRupiah(angsuran);
                    // Trigger calculation
                    calculateTotalTambah();
                }
            });
        }

        const hutangDropdownEdit = document.getElementById('dropdown_hutang_edit');
        if (hutangDropdownEdit) {
            hutangDropdownEdit.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaHutang = selectedOption.text;
                const angsuran = selectedOption.getAttribute('data-angsuran');

                document.getElementById('edit_nama_pengeluaran').value = namaHutang;

                // Set harga satuan with angsuran value
                if (angsuran) {
                    document.getElementById('edit_harga_satuan').value = angsuran;
                    document.getElementById('edit_harga_satuan_display').value = formatRupiah(angsuran);
                    // Trigger calculation
                    calculateTotalEdit();
                }
            });
        }

        // When tagihan dropdown changes on tambah form
        const tagihanDropdownTambah = document.getElementById('dropdown_tagihan_tambah');
        if (tagihanDropdownTambah) {
            tagihanDropdownTambah.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaTagihan = selectedOption.text.trim(); // Already contains 'nama_tagihan provider'
                const nominal = selectedOption.getAttribute('data-nominal');

                document.getElementById('nama_pengeluaran_tambah').value = namaTagihan;

                // Set harga satuan with nominal value
                if (nominal) {
                    document.getElementById('harga_satuan_tambah').value = nominal;
                    document.getElementById('harga_satuan_tambah_display').value = formatRupiah(nominal);
                    // Trigger calculation
                    calculateTotalTambah();
                }
            });
        }

        // When deviden dropdown changes on tambah form
        const devidenDropdownTambah = document.getElementById('dropdown_deviden_tambah');
        if (devidenDropdownTambah) {
            devidenDropdownTambah.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaDeviden = selectedOption.text.trim(); // 'Deviden [Nama Investor]'
                const nilaiDeviden = selectedOption.getAttribute('data-nilai');

                document.getElementById('nama_pengeluaran_tambah').value = namaDeviden;

                // Set harga satuan with nilai deviden
                if (nilaiDeviden) {
                    document.getElementById('harga_satuan_tambah').value = nilaiDeviden;
                    document.getElementById('harga_satuan_tambah_display').value = formatRupiah(nilaiDeviden);
                    // Trigger calculation
                    calculateTotalTambah();
                }
            });
        }

        // When tagihan dropdown changes on edit form
        const tagihanDropdownEdit = document.getElementById('dropdown_tagihan_edit');
        if (tagihanDropdownEdit) {
            tagihanDropdownEdit.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaTagihan = selectedOption.text.trim(); // Already contains 'nama_tagihan provider'
                const nominal = selectedOption.getAttribute('data-nominal');

                document.getElementById('edit_nama_pengeluaran').value = namaTagihan;

                // Set harga satuan with nominal value
                if (nominal) {
                    document.getElementById('edit_harga_satuan').value = nominal;
                    document.getElementById('edit_harga_satuan_display').value = formatRupiah(nominal);
                    // Trigger calculation
                    calculateTotalEdit();
                }
            });
        }

        // When deviden dropdown changes on edit form
        const devidenDropdownEdit = document.getElementById('dropdown_deviden_edit');
        if (devidenDropdownEdit) {
            devidenDropdownEdit.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const namaDeviden = selectedOption.text.trim(); // 'Deviden [Nama Investor]'
                const nilaiDeviden = selectedOption.getAttribute('data-nilai');

                document.getElementById('edit_nama_pengeluaran').value = namaDeviden;

                // Set harga satuan with nilai deviden
                if (nilaiDeviden) {
                    document.getElementById('edit_harga_satuan').value = nilaiDeviden;
                    document.getElementById('edit_harga_satuan_display').value = formatRupiah(nilaiDeviden);
                    // Trigger calculation
                    calculateTotalEdit();
                }
            });
        }

        // Attach calculation events for tambah modal
        const hargaTambahDisplay = document.getElementById('harga_satuan_tambah_display');
        const qtyTambah = document.getElementById('qty_tambah');

        if (hargaTambahDisplay) {
            hargaTambahDisplay.addEventListener('keyup', function(e) {
                // Format as user types
                let value = e.target.value;
                e.target.value = formatRupiah(value);
                calculateTotalTambah();
            });
            hargaTambahDisplay.addEventListener('change', calculateTotalTambah);
        }

        if (qtyTambah) {
            qtyTambah.addEventListener('keyup', calculateTotalTambah);
            qtyTambah.addEventListener('change', calculateTotalTambah);
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();

                console.log('Form submitted');
                const formData = new FormData(this);

                // Convert FormData to URLSearchParams for logging
                const params = new URLSearchParams(formData);
                console.log('Form data:', params.toString());

                fetch('<?= site_url('pengeluaran/save') ?>', {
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
                            // Close modal using Bootstrap 5
                            const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambah'));
                            if (modal) {
                                modal.hide();
                            }

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: data.message || 'Data berhasil ditambahkan',
                            }).then(() => {
                                // Maintain filter parameters
                                const urlParams = new URLSearchParams(window.location.search);
                                window.location.href = window.location.pathname + '?' + urlParams.toString();
                            });
                        } else {
                            console.log('Errors:', data.errors);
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
                console.log('Edit form submitted');
                const id = document.getElementById('edit_pengeluaran_id').value;
                const formData = new FormData(this);

                console.log('Pengeluaran ID:', id);
                console.log('Form data:', new URLSearchParams(formData).toString());

                fetch('<?= site_url('pengeluaran') ?>/' + id, {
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
                                // Maintain filter parameters
                                const urlParams = new URLSearchParams(window.location.search);
                                window.location.href = window.location.pathname + '?' + urlParams.toString();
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
        } // Attach calculation events for edit modal when shown
        const modalEdit = document.getElementById('modalEdit');
        if (modalEdit) {
            modalEdit.addEventListener('shown.bs.modal', function() {
                const hargaEditDisplay = document.getElementById('edit_harga_satuan_display');
                const qtyEdit = document.getElementById('edit_qty');

                if (hargaEditDisplay) {
                    hargaEditDisplay.addEventListener('keyup', function(e) {
                        // Format as user types
                        let value = e.target.value;
                        e.target.value = formatRupiah(value);
                        calculateTotalEdit();
                    });
                    hargaEditDisplay.addEventListener('change', calculateTotalEdit);
                }

                if (qtyEdit) {
                    qtyEdit.addEventListener('keyup', calculateTotalEdit);
                    qtyEdit.addEventListener('change', calculateTotalEdit);
                }
            });
        }
    });

    // Edit data function
    function editData(id) {
        console.log('Edit data called with id:', id);
        fetch('<?= site_url('pengeluaran/getData') ?>/' + id, {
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
                document.getElementById('edit_pengeluaran_id').value = data.pengeluaran_id;
                document.getElementById('edit_tanggal').value = data.tanggal;
                document.getElementById('edit_jenis_pengeluaran').value = data.jenis_pengeluaran;

                // Set harga satuan with formatted display
                document.getElementById('edit_harga_satuan').value = data.harga_satuan;
                document.getElementById('edit_harga_satuan_display').value = formatRupiah(data.harga_satuan);

                document.getElementById('edit_qty').value = data.qty;
                document.getElementById('edit_satuan').value = data.satuan;

                // Set total harga with formatted display
                document.getElementById('edit_total_harga').value = data.total_harga;
                document.getElementById('edit_total_harga_display').value = formatRupiah(data.total_harga);

                // Handle Hutang type
                if (data.jenis_pengeluaran === 'Hutang' && data.hutang_id) {
                    // Hide nama input and other dropdowns, show hutang dropdown
                    document.getElementById('edit_nama_pengeluaran').classList.add('d-none');
                    document.getElementById('edit_nama_pengeluaran').removeAttribute('required');
                    document.getElementById('dropdown_hutang_edit').classList.remove('d-none');
                    document.getElementById('dropdown_hutang_edit').setAttribute('required', 'required');
                    document.getElementById('dropdown_tagihan_edit').classList.add('d-none');
                    document.getElementById('dropdown_tagihan_edit').removeAttribute('required');
                    document.getElementById('dropdown_deviden_edit').classList.add('d-none');
                    document.getElementById('dropdown_deviden_edit').removeAttribute('required');

                    // Set hutang dropdown value
                    document.getElementById('dropdown_hutang_edit').value = data.hutang_id;

                    // Set harga satuan if angsuran is available
                    if (data.angsuran) {
                        document.getElementById('edit_harga_satuan').value = data.angsuran;
                        document.getElementById('edit_harga_satuan_display').value = formatRupiah(data.angsuran);
                    }
                } else if (data.jenis_pengeluaran === 'Tagihan' && data.tagihan_id) {
                    // Hide nama input and other dropdowns, show tagihan dropdown
                    document.getElementById('edit_nama_pengeluaran').classList.add('d-none');
                    document.getElementById('edit_nama_pengeluaran').removeAttribute('required');
                    document.getElementById('dropdown_tagihan_edit').classList.remove('d-none');
                    document.getElementById('dropdown_tagihan_edit').setAttribute('required', 'required');
                    document.getElementById('dropdown_hutang_edit').classList.add('d-none');
                    document.getElementById('dropdown_hutang_edit').removeAttribute('required');
                    document.getElementById('dropdown_deviden_edit').classList.add('d-none');
                    document.getElementById('dropdown_deviden_edit').removeAttribute('required');

                    // Set tagihan dropdown value
                    document.getElementById('dropdown_tagihan_edit').value = data.tagihan_id;

                    // Set harga satuan if nominal is available
                    if (data.nominal) {
                        document.getElementById('edit_harga_satuan').value = data.nominal;
                        document.getElementById('edit_harga_satuan_display').value = formatRupiah(data.nominal);
                    }
                } else if (data.jenis_pengeluaran === 'Deviden' && data.deviden_id) {
                    // Hide nama input and other dropdowns, show deviden dropdown
                    document.getElementById('edit_nama_pengeluaran').classList.add('d-none');
                    document.getElementById('edit_nama_pengeluaran').removeAttribute('required');
                    document.getElementById('dropdown_deviden_edit').classList.remove('d-none');
                    document.getElementById('dropdown_deviden_edit').setAttribute('required', 'required');
                    document.getElementById('dropdown_hutang_edit').classList.add('d-none');
                    document.getElementById('dropdown_hutang_edit').removeAttribute('required');
                    document.getElementById('dropdown_tagihan_edit').classList.add('d-none');
                    document.getElementById('dropdown_tagihan_edit').removeAttribute('required');

                    // Set deviden dropdown value
                    document.getElementById('dropdown_deviden_edit').value = data.deviden_id;

                    // Set harga satuan if nilai_deviden is available
                    if (data.nilai_deviden) {
                        document.getElementById('edit_harga_satuan').value = data.nilai_deviden;
                        document.getElementById('edit_harga_satuan_display').value = formatRupiah(data.nilai_deviden);
                    }
                } else {
                    // Show nama input, hide all dropdowns
                    document.getElementById('edit_nama_pengeluaran').classList.remove('d-none');
                    document.getElementById('edit_nama_pengeluaran').setAttribute('required', 'required');
                    document.getElementById('dropdown_hutang_edit').classList.add('d-none');
                    document.getElementById('dropdown_hutang_edit').removeAttribute('required');
                    document.getElementById('dropdown_tagihan_edit').classList.add('d-none');
                    document.getElementById('dropdown_tagihan_edit').removeAttribute('required');
                    document.getElementById('dropdown_deviden_edit').classList.add('d-none');
                    document.getElementById('dropdown_deviden_edit').removeAttribute('required');

                    // Set nama pengeluaran value
                    document.getElementById('edit_nama_pengeluaran').value = data.nama_pengeluaran;
                }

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
    function hapus(pengeluaran_id) {
        console.log('Delete called with id:', pengeluaran_id);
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
                formData.append('pengeluaran_id', pengeluaran_id);

                console.log('Sending delete request...');
                fetch('<?= site_url('pengeluaran/delete') ?>', {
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
                                text: 'Data Pengeluaran Berhasil Dihapus',
                            }).then(() => {
                                // Maintain filter parameters
                                const urlParams = new URLSearchParams(window.location.search);
                                window.location.href = window.location.pathname + '?' + urlParams.toString();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Gagal menghapus data'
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