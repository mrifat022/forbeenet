<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<style>
    .form-space {
        margin-bottom: 20px;
        /* Atur jarak vertikal antar field */
    }

    /* Tagify dropdown custom styles */
    .tagify__dropdown__header {
        padding: 10px;
        border-bottom: 1px solid #e0e0e0;
        background: #f8f9fa;
    }

    .tagify__dropdown__input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .tagify__dropdown__input:focus {
        outline: none;
        border-color: #7366ff;
        box-shadow: 0 0 0 0.2rem rgba(115, 102, 255, 0.25);
    }

    .tagify__dropdown__count {
        font-size: 12px;
        color: #6c757d;
        display: block;
        margin-top: 5px;
    }

    .tagify__dropdown__item {
        cursor: pointer !important;
        padding: 10px 15px !important;
        pointer-events: auto !important;
    }

    .tagify__dropdown__item:hover {
        background: #e9ecef !important;
    }

    .tagify__dropdown__wrapper {
        pointer-events: auto !important;
    }

    .tagify__dropdown__item strong {
        display: block;
        color: #2b2b2b;
        font-size: 14px;
    }

    .tagify__dropdown__item small {
        color: #6c757d;
        font-size: 12px;
        margin-top: 3px;
    }

    .pppoe-dropdown {
        max-height: 400px !important;
    }

    /* Google Maps Styles */
    #map,
    #edit_map {
        height: 350px;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    .map-container {
        margin-bottom: 15px;
    }

    .location-info {
        font-size: 12px;
        color: #6c757d;
        margin-top: 5px;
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
                                        <th scope="col">PPPoE</th>
                                        <th scope="col">Status</th>
                                        <th scope="col" class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $i = 1; ?>
                                    <?php foreach ($pelanggan as $key => $value) : ?>
                                        <tr>
                                            <td><?= $value->pelanggan_id ?></td>
                                            <td><?= $value->nama_pelanggan ?></td>
                                            <td><?= $value->nama_paket ?> Mbps</td>
                                            <td><?= format_rupiah($value->harga) ?></td>
                                            <td><?= $value->pppoe_user ?? '-' ?></td>
                                            <td>
                                                <span class="badge rounded-pill badge-<?= $value->status == 1 ? 'success' : 'danger' ?>">
                                                    <?= $value->status == 1 ? 'Aktif' : 'Tidak Aktif' ?>
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-sm" onclick="editData(<?= $value->pelanggan_id ?>)"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-secondary btn-sm" onclick="showDetail('<?= $value->pelanggan_id ?>')"><i class="fas fa-eye"></i></button>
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
                                        <th scope="col">PPPoE</th>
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
                                <label for="harga" class="form-label">Harga</label>
                                <input type="text" class="form-control" name="harga" id="harga" readonly required>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="no_hp" class="form-label">No. Handphone</label>
                                <input type="text" class="form-control" name="no_hp" id="no_hp" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="2" placeholder="Alamat akan terisi otomatis dari peta"></textarea>
                                <small class="text-muted">Klik pada peta di bawah untuk memilih lokasi</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="map-container">
                                <label class="form-label">Lokasi Pelanggan <span class="text-danger">*</span></label>
                                <div id="map"></div>
                                <div class="location-info mt-2">
                                    <i class="fa fa-map-marker"></i>
                                    <span id="location_display">Klik pada peta untuk memilih lokasi pelanggan</span>
                                </div>
                                <input type="hidden" name="latitude" id="latitude">
                                <input type="hidden" name="longitude" id="longitude">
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
                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="mikrotik_id" class="form-label">Server <span class="text-danger">*</span></label>
                                <select class="form-control" name="mikrotik_id" id="mikrotik_id" required>
                                    <option value="" hidden>Pilih Server Mikrotik...</option>
                                    <?php foreach ($mikrotik_servers as $server) : ?>
                                        <option value="<?= $server->mikrotik_id ?>"><?= $server->nama_server ?> (<?= $server->host ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="model_koneksi" class="form-label">Model Koneksi</label>
                                <input type="text" class="form-control" name="model_koneksi" id="model_koneksi" value="PPPoE" readonly>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="pppoe_user" class="form-label">User <span class="text-danger">*</span></label>
                                <input class="form-control" id="pppoe_user" name="pppoe_user" placeholder="Pilih server terlebih dahulu..." required />
                                <small class="text-muted">Pilih PPPoE Secret dari Mikrotik</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="pppoe_password" class="form-label">Password</label>
                                <input type="text" class="form-control" name="pppoe_password" id="pppoe_password" readonly>
                                <small class="text-muted">Otomatis terisi dari PPPoE Secret</small>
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
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="edit_alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="edit_alamat" rows="2" placeholder="Alamat akan terisi otomatis dari peta"></textarea>
                                <small class="text-muted">Klik pada peta di bawah untuk memilih lokasi</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="map-container">
                                <label class="form-label">Lokasi Pelanggan <span class="text-danger">*</span></label>
                                <div id="edit_map"></div>
                                <div class="location-info mt-2">
                                    <i class="fa fa-map-marker"></i>
                                    <span id="edit_location_display">Klik pada peta untuk memilih lokasi pelanggan</span>
                                </div>
                                <input type="hidden" name="latitude" id="edit_latitude">
                                <input type="hidden" name="longitude" id="edit_longitude">
                            </div>
                        </div>
                        <div class="col-4">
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
                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_mikrotik_id" class="form-label">Server <span class="text-danger">*</span></label>
                                <select class="form-control" name="mikrotik_id" id="edit_mikrotik_id" required>
                                    <option value="" hidden>Pilih Server Mikrotik...</option>
                                    <?php foreach ($mikrotik_servers as $server) : ?>
                                        <option value="<?= $server->mikrotik_id ?>"><?= $server->nama_server ?> (<?= $server->host ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_model_koneksi" class="form-label">Model Koneksi</label>
                                <input type="text" class="form-control" name="model_koneksi" id="edit_model_koneksi" value="PPPoE" readonly>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_pppoe_user" class="form-label">User <span class="text-danger">*</span></label>
                                <input class="form-control" id="edit_pppoe_user" name="pppoe_user" placeholder="Pilih server terlebih dahulu..." required />
                                <small class="text-muted">Pilih PPPoE Secret dari Mikrotik</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="mb-3">
                                <label for="edit_pppoe_password" class="form-label">Password</label>
                                <input type="text" class="form-control" name="pppoe_password" id="edit_pppoe_password" readonly>
                                <small class="text-muted">Otomatis terisi dari PPPoE Secret</small>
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
<div class="modal fade bd-example-modal-xl" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fa-solid fa-user me-2"></i>
                <h4 class="modal-title" id="myLargeModalLabel">Detail Pelanggan</h4><button class="btn-close py-0" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body dark-modal main-divider">
                <div class="divider-body divider-body-1 divider-secondary">
                    <div class="divider-p-secondary"><span class="txt-secondary">Informasi Pelanggan</span></div>
                </div>
                <div class="row g-2">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th>ID Costumer</th>
                                    <td id="detail_pelanggan_id">-</td>
                                    <th>No. Handphone</th>
                                    <td id="detail_no_hp">-</td>
                                </tr>
                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td id="detail_nama_pelanggan">-</td>
                                    <th>Paket / Harga</th>
                                    <td id="detail_paket_harga">-</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td id="detail_status">-</td>
                                    <th></th>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="divider-body divider-body-1 divider-secondary">
                    <div class="divider-p-secondary"><span class="txt-secondary">Detail Koneksi</span></div>
                </div>
                <div class="row g-2">
                    <div class="table-responsive custom-scrollbar">
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th>Server</th>
                                    <td id="detail_server">-</td>
                                    <th>Tipe Koneksi</th>
                                    <td id="detail_tipe_koneksi">-</td>
                                </tr>
                                <tr>
                                    <th>PPPoE User</th>
                                    <td id="detail_pppoe_user">-</td>
                                    <th>Status Koneksi</th>
                                    <td id="detail_status_koneksi">-</td>
                                </tr>
                                <tr>
                                    <th>Password</th>
                                    <td id="detail_pppoe_password">-</td>
                                    <th>IP Address</th>
                                    <td id="detail_ip_address">-</td>
                                </tr>
                                <tr>
                                    <th>Profile</th>
                                    <td id="detail_profile">-</td>
                                    <th>Uptime</th>
                                    <td id="detail_uptime">-</td>
                                </tr>
                                <tr>
                                    <th>MAC Address</th>
                                    <td id="detail_mac_address">-</td>
                                    <th>Last Update</th>
                                    <td id="detail_last_update">-</td>
                                </tr>
                                <tr>
                                    <th>Ping Status</th>
                                    <td id="detail_ping_status" colspan="3">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <br>
                <div class="divider-body divider-body-1 divider-secondary">
                    <div class="divider-p-secondary"><span class="txt-secondary">Traffic Monitor</span></div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="card" style="background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); border: none; border-radius: 12px;">
                            <div class="card-body text-center py-4">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <span style="width: 12px; height: 12px; background-color: #4caf50; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                                    <small class="text-muted" style="font-weight: 500;">Download</small>
                                </div>
                                <h3 id="detail_download" class="mb-0" style="color: #2e7d32; font-weight: 600;">-</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card" style="background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%); border: none; border-radius: 12px;">
                            <div class="card-body text-center py-4">
                                <div class="d-flex align-items-center justify-content-center mb-2">
                                    <span style="width: 12px; height: 12px; background-color: #f44336; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                                    <small class="text-muted" style="font-weight: 500;">Upload</small>
                                </div>
                                <h3 id="detail_upload" class="mb-0" style="color: #c62828; font-weight: 600;">-</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    // Declare variables in global scope
    var pppoeUserTagify = null;
    var pppoeSecretData = {}; // Store full secret data
    var editPppoeUserTagify = null;
    var editPppoeSecretData = {}; // Store full secret data for edit

    // Google Maps variables
    var map, editMap;
    var marker, editMarker;
    var geocoder;

    // Initialize Google Maps - dipanggil oleh Google Maps API callback
    window.initMap = function() {
        try {
            geocoder = new google.maps.Geocoder();

            // Default location (Indonesia center or your preferred location)
            const defaultLocation = {
                lat: -6.887020,
                lng: 112.616665
            };

            // Check if map elements exist
            const mapElement = document.getElementById('map');
            const editMapElement = document.getElementById('edit_map');

            if (!mapElement || !editMapElement) {
                console.warn('Map elements not found yet, will initialize when modal opens');
                return;
            }

            // Initialize map for Add Modal
            map = new google.maps.Map(mapElement, {
                center: defaultLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false
            });

            marker = new google.maps.Marker({
                map: map,
                draggable: true,
                position: defaultLocation
            });

            // Add click event to map
            map.addListener('click', function(event) {
                placeMarker(event.latLng, map, marker, 'location_display', 'latitude', 'longitude', 'alamat');
            });

            // Add drag event to marker
            marker.addListener('dragend', function(event) {
                placeMarker(event.latLng, map, marker, 'location_display', 'latitude', 'longitude', 'alamat');
            });

            // Initialize map for Edit Modal
            editMap = new google.maps.Map(editMapElement, {
                center: defaultLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false
            });

            editMarker = new google.maps.Marker({
                map: editMap,
                draggable: true,
                position: defaultLocation
            });

            // Add click event to edit map
            editMap.addListener('click', function(event) {
                placeMarker(event.latLng, editMap, editMarker, 'edit_location_display', 'edit_latitude', 'edit_longitude', 'edit_alamat');
            });

            // Add drag event to edit marker
            editMarker.addListener('dragend', function(event) {
                placeMarker(event.latLng, editMap, editMarker, 'edit_location_display', 'edit_latitude', 'edit_longitude', 'edit_alamat');
            });

            // Try to get user's current location
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const userLocation = {
                            lat: position.coords.latitude,
                            lng: position.coords.longitude
                        };
                        if (map) {
                            map.setCenter(userLocation);
                            marker.setPosition(userLocation);
                            placeMarker(userLocation, map, marker, 'location_display', 'latitude', 'longitude', 'alamat');
                        }
                    },
                    function(error) {
                        console.log('Geolocation error:', error.message);
                    }
                );
            }

            console.log('Google Maps initialized successfully');
        } catch (error) {
            console.error('Error initializing Google Maps:', error);
            alert('Error initializing Google Maps: ' + error.message);
        }
    }

    // Place marker and get address
    function placeMarker(location, mapObj, markerObj, displayId, latId, lngId, alamatId) {
        markerObj.setPosition(location);
        mapObj.panTo(location);

        const lat = location.lat();
        const lng = location.lng();

        document.getElementById(latId).value = lat;
        document.getElementById(lngId).value = lng;

        // Get address from coordinates
        geocoder.geocode({
            location: location
        }, function(results, status) {
            if (status === 'OK' && results[0]) {
                const address = results[0].formatted_address;
                document.getElementById(displayId).textContent =
                    `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)} - ${address}`;
                document.getElementById(alamatId).value = address;
            } else {
                document.getElementById(displayId).textContent =
                    `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)}`;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        var input = document.querySelector("input[name=tags-select-mode]");
        tagify = new Tagify(input, {
            enforceWhitelist: true,
            mode: "select",
            whitelist: ["Mofi", "Roxo", "Tivo", "Rifat"],
            blacklist: ["foo", "bar"],
        });

        // Initialize Tagify for PPPoE User select (Tambah)
        const pppoeUserInput = document.getElementById('pppoe_user');

        // Initialize Tagify for PPPoE User select (Edit)
        const editPppoeUserInput = document.getElementById('edit_pppoe_user');

        if (pppoeUserInput) {
            pppoeUserTagify = new Tagify(pppoeUserInput, {
                enforceWhitelist: true,
                mode: "select",
                whitelist: [],
                blacklist: []
            });

            // Listen to Tagify change event
            pppoeUserTagify.on('change', function(e) {
                const detail = e.detail;
                if (detail.value) {
                    const data = JSON.parse(detail.value);
                    if (data.length > 0) {
                        const selectedUser = data[0].value;
                        // Get password from stored data
                        if (pppoeSecretData[selectedUser]) {
                            document.getElementById('pppoe_password').value = pppoeSecretData[selectedUser].password || '';
                        }
                    }
                }
            });
        }

        // Initialize Tagify for Edit form
        if (editPppoeUserInput) {
            editPppoeUserTagify = new Tagify(editPppoeUserInput, {
                enforceWhitelist: true,
                mode: "select",
                whitelist: [],
                blacklist: []
            });

            // Listen to Tagify change event
            editPppoeUserTagify.on('change', function(e) {
                const detail = e.detail;
                if (detail.value) {
                    const data = JSON.parse(detail.value);
                    if (data.length > 0) {
                        const selectedUser = data[0].value;
                        // Get password from stored data
                        if (editPppoeSecretData[selectedUser]) {
                            document.getElementById('edit_pppoe_password').value = editPppoeSecretData[selectedUser].password || '';
                        }
                    }
                }
            });
        }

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

        // Load PPPoE secrets when Mikrotik server is selected
        const mikrotikSelect = document.getElementById('mikrotik_id');
        const pppoePasswordInput = document.getElementById('pppoe_password');

        if (mikrotikSelect) {
            mikrotikSelect.addEventListener('change', function() {
                const mikrotikId = this.value;
                console.log('Server dipilih, ID:', mikrotikId);

                if (!mikrotikId) {
                    if (pppoeUserTagify) {
                        pppoeUserTagify.settings.whitelist = [];
                        pppoeUserTagify.loading(false);
                        pppoeUserInput.disabled = true;
                    }
                    pppoePasswordInput.value = '';
                    return;
                }

                // Show loading
                if (pppoeUserTagify) {
                    console.log('Tagify loading start...');
                    pppoeUserTagify.loading(true);
                    pppoeUserInput.disabled = true;
                }
                pppoePasswordInput.value = '';

                // Fetch PPPoE secrets
                const url = '<?= site_url('pelanggan/getPPPoESecrets') ?>/' + mikrotikId;
                console.log('Fetching PPPoE from:', url);

                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Response dari server:', data);
                        if (data.success) {
                            // Store full secret data
                            pppoeSecretData = {};
                            data.data.forEach(secret => {
                                pppoeSecretData[secret.name] = {
                                    password: secret.password,
                                    profile: secret.profile || '',
                                    service: secret.service || 'pppoe'
                                };
                            });

                            // Format data for Tagify - simple format like template
                            const whitelist = data.data.map(secret => secret.name);

                            console.log('Whitelist Tagify:', whitelist);
                            console.log('Secret Data:', pppoeSecretData);

                            if (pppoeUserTagify) {
                                pppoeUserTagify.settings.whitelist = whitelist;
                                pppoeUserTagify.loading(false);
                                pppoeUserInput.disabled = false;

                                console.log('Tagify enabled dengan', whitelist.length, 'items');
                            }
                        } else {
                            console.error('Error dari server:', data.message);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                            if (pppoeUserTagify) {
                                pppoeUserTagify.loading(false);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat memuat PPPoE secrets'
                        });
                        if (pppoeUserTagify) {
                            pppoeUserTagify.loading(false);
                        }
                    });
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

        // Load PPPoE secrets when Mikrotik server is selected (Edit)
        const editMikrotikSelect = document.getElementById('edit_mikrotik_id');
        const editPppoePasswordInput = document.getElementById('edit_pppoe_password');

        if (editMikrotikSelect) {
            editMikrotikSelect.addEventListener('change', function() {
                const mikrotikId = this.value;
                console.log('Edit - Server dipilih, ID:', mikrotikId);

                if (!mikrotikId) {
                    if (editPppoeUserTagify) {
                        editPppoeUserTagify.settings.whitelist = [];
                        editPppoeUserTagify.loading(false);
                        editPppoeUserInput.disabled = true;
                    }
                    editPppoePasswordInput.value = '';
                    return;
                }

                // Show loading
                if (editPppoeUserTagify) {
                    console.log('Edit - Tagify loading start...');
                    editPppoeUserTagify.loading(true);
                    editPppoeUserInput.disabled = true;
                }
                editPppoePasswordInput.value = '';

                // Fetch PPPoE secrets
                const url = '<?= site_url('pelanggan/getPPPoESecrets') ?>/' + mikrotikId;
                console.log('Edit - Fetching PPPoE from:', url);

                fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        console.log('Edit - Response dari server:', data);
                        if (data.success) {
                            // Store full secret data
                            editPppoeSecretData = {};
                            data.data.forEach(secret => {
                                editPppoeSecretData[secret.name] = {
                                    password: secret.password,
                                    profile: secret.profile || '',
                                    service: secret.service || 'pppoe'
                                };
                            });

                            // Format data for Tagify - simple format like template
                            const whitelist = data.data.map(secret => secret.name);

                            console.log('Edit - Whitelist Tagify:', whitelist);
                            console.log('Edit - Secret Data:', editPppoeSecretData);

                            if (editPppoeUserTagify) {
                                editPppoeUserTagify.settings.whitelist = whitelist;
                                editPppoeUserTagify.loading(false);
                                editPppoeUserInput.disabled = false;

                                console.log('Edit - Tagify enabled dengan', whitelist.length, 'items');
                            }
                        } else {
                            console.error('Edit - Error dari server:', data.message);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.message
                            });
                            if (editPppoeUserTagify) {
                                editPppoeUserTagify.loading(false);
                            }
                        }
                    })
                    .catch(error => {
                        console.error('Edit - Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat memuat PPPoE secrets'
                        });
                        if (editPppoeUserTagify) {
                            editPppoeUserTagify.loading(false);
                        }
                    });
            });
        }

        // Handle form tambah submission
        const formTambah = document.getElementById('formTambah');
        if (formTambah) {
            formTambah.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Form Tambah submitted');
                const formData = new FormData(this);

                // Get Tagify value and add to formData
                if (pppoeUserTagify) {
                    const tagifyValue = pppoeUserTagify.value;
                    if (tagifyValue && tagifyValue.length > 0) {
                        const userData = tagifyValue[0];
                        const selectedUser = userData.value;

                        // Set username
                        formData.set('pppoe_user', selectedUser);

                        // Get password from stored secret data
                        if (pppoeSecretData[selectedUser]) {
                            formData.set('pppoe_password', pppoeSecretData[selectedUser].password);
                            console.log('Password set:', pppoeSecretData[selectedUser].password);
                        } else {
                            console.warn('Password not found for user:', selectedUser);
                        }
                    }
                }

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

                // Get Tagify value and add to formData
                if (editPppoeUserTagify) {
                    const tagifyValue = editPppoeUserTagify.value;
                    if (tagifyValue && tagifyValue.length > 0) {
                        const userData = tagifyValue[0];
                        const selectedUser = userData.value;

                        // Set username
                        formData.set('pppoe_user', selectedUser);

                        // Get password from stored secret data
                        if (editPppoeSecretData[selectedUser]) {
                            formData.set('pppoe_password', editPppoeSecretData[selectedUser].password);
                            console.log('Edit - Password set:', editPppoeSecretData[selectedUser].password);
                        } else {
                            console.warn('Edit - Password not found for user:', selectedUser);
                        }
                    }
                }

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
                    document.getElementById('edit_no_hp').value = res.data.no_hp;

                    // Set Mikrotik fields
                    if (res.data.mikrotik_id) {
                        document.getElementById('edit_mikrotik_id').value = res.data.mikrotik_id;

                        // Load PPPoE secrets for the selected server
                        const editMikrotikId = res.data.mikrotik_id;
                        const editPppoeUserInput = document.getElementById('edit_pppoe_user');
                        const editPppoePasswordInput = document.getElementById('edit_pppoe_password');

                        if (editPppoeUserTagify) {
                            editPppoeUserTagify.loading(true);
                            editPppoeUserInput.disabled = true;
                        }

                        // Fetch PPPoE secrets
                        const url = '<?= site_url('pelanggan/getPPPoESecrets') ?>/' + editMikrotikId;

                        fetch(url, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    // Store full secret data
                                    editPppoeSecretData = {};
                                    data.data.forEach(secret => {
                                        editPppoeSecretData[secret.name] = {
                                            password: secret.password,
                                            profile: secret.profile || '',
                                            service: secret.service || 'pppoe'
                                        };
                                    });

                                    // Format data for Tagify
                                    const whitelist = data.data.map(secret => secret.name);

                                    if (editPppoeUserTagify) {
                                        editPppoeUserTagify.settings.whitelist = whitelist;
                                        editPppoeUserTagify.loading(false);
                                        editPppoeUserInput.disabled = false;

                                        // Set the current PPPoE user
                                        if (res.data.pppoe_user) {
                                            editPppoeUserTagify.removeAllTags();
                                            editPppoeUserTagify.addTags([res.data.pppoe_user]);
                                        }
                                    }

                                    console.log('Edit - PPPoE secrets loaded for server:', editMikrotikId);
                                } else {
                                    if (editPppoeUserTagify) {
                                        editPppoeUserTagify.loading(false);
                                    }
                                }
                            })
                            .catch(error => {
                                console.error('Edit - Error loading PPPoE secrets:', error);
                                if (editPppoeUserTagify) {
                                    editPppoeUserTagify.loading(false);
                                }
                            });
                    }

                    if (res.data.model_koneksi) {
                        document.getElementById('edit_model_koneksi').value = res.data.model_koneksi;
                    }

                    // Set PPPoE Password
                    if (res.data.pppoe_password) {
                        document.getElementById('edit_pppoe_password').value = res.data.pppoe_password;
                    }

                    // Set status radio button
                    if (res.data.status == 1) {
                        document.getElementById('edit_status_aktif').checked = true;
                    } else {
                        document.getElementById('edit_status_nonaktif').checked = true;
                    }

                    // Set location data
                    if (res.data.alamat) {
                        document.getElementById('edit_alamat').value = res.data.alamat;
                    }

                    if (res.data.latitude && res.data.longitude) {
                        const lat = parseFloat(res.data.latitude);
                        const lng = parseFloat(res.data.longitude);
                        const location = {
                            lat: lat,
                            lng: lng
                        };

                        document.getElementById('edit_latitude').value = lat;
                        document.getElementById('edit_longitude').value = lng;

                        // Update marker and map position
                        setTimeout(() => {
                            google.maps.event.trigger(editMap, 'resize');
                            editMarker.setPosition(location);
                            editMap.setCenter(location);
                            editMap.setZoom(15);

                            document.getElementById('edit_location_display').textContent =
                                `Lat: ${lat.toFixed(6)}, Lng: ${lng.toFixed(6)} - ${res.data.alamat || ''}`;
                        }, 300);
                    }

                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEdit'));
                    modalEdit.show();

                    // Resize map when modal is shown
                    document.getElementById('modalEdit').addEventListener('shown.bs.modal', function() {
                        google.maps.event.trigger(editMap, 'resize');
                        if (res.data.latitude && res.data.longitude) {
                            const location = {
                                lat: parseFloat(res.data.latitude),
                                lng: parseFloat(res.data.longitude)
                            };
                            editMap.setCenter(location);
                        }
                    }, {
                        once: true
                    });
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

    // Show detail function
    var trafficMonitorInterval = null;

    function showDetail(pelanggan_id) {
        console.log('Show detail for pelanggan_id:', pelanggan_id);

        // Clear previous interval if exists
        if (trafficMonitorInterval) {
            clearInterval(trafficMonitorInterval);
        }

        // Helper function to safely set text content
        function safeSetText(id, text) {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = text;
            }
        }

        function safeSetHTML(id, html) {
            const element = document.getElementById(id);
            if (element) {
                element.innerHTML = html;
            }
        }

        // Show loading state
        safeSetText('detail_pelanggan_id', 'Loading...');
        safeSetText('detail_nama_pelanggan', 'Loading...');
        safeSetText('detail_no_hp', 'Loading...');
        safeSetText('detail_paket_harga', 'Loading...');
        safeSetText('detail_status', 'Loading...');
        safeSetText('detail_server', 'Loading...');
        safeSetText('detail_tipe_koneksi', 'Loading...');
        safeSetText('detail_pppoe_user', 'Loading...');
        safeSetText('detail_status_koneksi', 'Loading...');
        safeSetText('detail_pppoe_password', 'Loading...');
        safeSetText('detail_ip_address', 'Loading...');
        safeSetText('detail_profile', 'Loading...');
        safeSetText('detail_uptime', 'Loading...');
        safeSetText('detail_mac_address', 'Loading...');
        safeSetText('detail_last_update', 'Loading...');
        safeSetText('detail_upload', 'Loading...');
        safeSetText('detail_download', 'Loading...');
        safeSetText('detail_ping_status', 'Loading...');

        // Show modal
        const modalDetail = new bootstrap.Modal(document.querySelector('.bd-example-modal-xl'));
        modalDetail.show();

        // Function to load detail data
        function loadDetailData() {
            fetch('<?= site_url('pelanggan/getDetail') ?>/' + pelanggan_id, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(res => {
                    console.log('Detail data received:', res);
                    if (res.success) {
                        const data = res.data;

                        // Fill informasi pelanggan (only on first load)
                        const pelangganIdElement = document.getElementById('detail_pelanggan_id');
                        if (pelangganIdElement && pelangganIdElement.textContent === 'Loading...') {
                            safeSetText('detail_pelanggan_id', data.pelanggan_id);
                            safeSetText('detail_nama_pelanggan', data.nama_pelanggan);
                            safeSetText('detail_no_hp', data.no_hp);
                            safeSetText('detail_paket_harga', data.paket + ' / ' + data.harga);
                            safeSetHTML('detail_status', '<span class="badge rounded-pill badge-' + (data.status === 'Aktif' ? 'success' : 'danger') + '">' + data.status + '</span>');
                        }

                        // Fill detail koneksi (update realtime)
                        safeSetText('detail_server', data.server);
                        safeSetText('detail_tipe_koneksi', data.tipe_koneksi);
                        safeSetText('detail_pppoe_user', data.pppoe_user);
                        safeSetHTML('detail_status_koneksi', '<span class="badge rounded-pill badge-' + (data.status_koneksi === 'Online' ? 'success' : 'danger') + '">' + data.status_koneksi + '</span>');
                        safeSetText('detail_pppoe_password', data.pppoe_password);
                        safeSetText('detail_ip_address', data.ip_address);
                        safeSetText('detail_profile', data.profile);
                        safeSetText('detail_uptime', data.uptime);
                        safeSetText('detail_mac_address', data.mac_address);
                        safeSetText('detail_last_update', data.last_update);

                        // Update traffic monitor (realtime)
                        safeSetText('detail_upload', data.upload || '-');
                        safeSetText('detail_download', data.download || '-');
                        safeSetText('detail_ping_status', data.ping_status || '-');
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: res.message || 'Gagal mengambil data detail'
                        });
                        modalDetail.hide();
                        clearInterval(trafficMonitorInterval);
                    }
                })
                .catch(error => {
                    console.error('Error fetching detail:', error);
                    const pelangganIdElement = document.getElementById('detail_pelanggan_id');
                    if (pelangganIdElement && pelangganIdElement.textContent === 'Loading...') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Terjadi kesalahan saat mengambil data detail'
                        });
                        modalDetail.hide();
                    }
                    clearInterval(trafficMonitorInterval);
                });
        }

        // Load data immediately
        loadDetailData();

        // Set interval for realtime updates every 2 seconds
        trafficMonitorInterval = setInterval(loadDetailData, 2000);

        // Clear interval when modal is closed
        document.querySelector('.bd-example-modal-xl').addEventListener('hidden.bs.modal', function() {
            if (trafficMonitorInterval) {
                clearInterval(trafficMonitorInterval);
                trafficMonitorInterval = null;
            }
        });
    }

    // Event listener for modal Add shown - resize map or initialize if needed
    document.getElementById('modalTambah').addEventListener('shown.bs.modal', function() {
        // Initialize map if not yet initialized
        if (!map && typeof google !== 'undefined') {
            const defaultLocation = {
                lat: -6.887020,
                lng: 112.616665
            };

            map = new google.maps.Map(document.getElementById('map'), {
                center: defaultLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false
            });

            marker = new google.maps.Marker({
                map: map,
                draggable: true,
                position: defaultLocation
            });

            map.addListener('click', function(event) {
                placeMarker(event.latLng, map, marker, 'location_display', 'latitude', 'longitude', 'alamat');
            });

            marker.addListener('dragend', function(event) {
                placeMarker(event.latLng, map, marker, 'location_display', 'latitude', 'longitude', 'alamat');
            });

            console.log('Map initialized on modal open');
        }

        // Resize map if already initialized
        if (map) {
            google.maps.event.trigger(map, 'resize');
            const center = map.getCenter();
            map.setCenter(center);
        }
    });

    // Event listener for modal Edit shown - resize map or initialize if needed
    document.getElementById('modalEdit').addEventListener('shown.bs.modal', function() {
        // Initialize edit map if not yet initialized
        if (!editMap && typeof google !== 'undefined') {
            const defaultLocation = {
                lat: -6.887020,
                lng: 112.616665
            };

            editMap = new google.maps.Map(document.getElementById('edit_map'), {
                center: defaultLocation,
                zoom: 13,
                mapTypeControl: true,
                streetViewControl: false
            });

            editMarker = new google.maps.Marker({
                map: editMap,
                draggable: true,
                position: defaultLocation
            });

            editMap.addListener('click', function(event) {
                placeMarker(event.latLng, editMap, editMarker, 'edit_location_display', 'edit_latitude', 'edit_longitude', 'edit_alamat');
            });

            editMarker.addListener('dragend', function(event) {
                placeMarker(event.latLng, editMap, editMarker, 'edit_location_display', 'edit_latitude', 'edit_longitude', 'edit_alamat');
            });

            console.log('Edit map initialized on modal open');
        }

        // Resize map if already initialized
        if (editMap) {
            google.maps.event.trigger(editMap, 'resize');
            const center = editMap.getCenter();
            editMap.setCenter(center);
        }
    });

    // Handle Google Maps loading errors
    window.gm_authFailure = function() {
        console.error('Google Maps authentication failed!');

        // Show detailed error with instructions
        const errorMsg = document.createElement('div');
        errorMsg.style.cssText = 'position:fixed;top:20px;right:20px;background:#f44336;color:white;padding:20px;border-radius:8px;z-index:10000;max-width:400px;box-shadow:0 4px 6px rgba(0,0,0,0.3);';
        errorMsg.innerHTML = `
            <h4 style="margin:0 0 10px 0;">⚠️ Google Maps API Error</h4>
            <p style="margin:5px 0;"><strong>Authentication Failed!</strong></p>
            <p style="margin:5px 0;font-size:13px;">Kemungkinan penyebab:</p>
            <ol style="margin:5px 0;padding-left:20px;font-size:12px;">
                <li>API Key belum aktif (tunggu 5-10 menit)</li>
                <li>Billing belum di-enable dengan benar</li>
                <li>API Key di-restrict untuk domain lain</li>
                <li>Project tidak memiliki akses ke API</li>
            </ol>
            <p style="margin:10px 0 5px 0;font-size:12px;"><strong>Solusi:</strong></p>
            <ol style="margin:0;padding-left:20px;font-size:11px;">
                <li>Buat API Key BARU di Google Cloud Console</li>
                <li>Set restrictions ke "None" (sementara)</li>
                <li>Pastikan billing account sudah linked</li>
                <li>Tunggu 5-10 menit setelah membuat key baru</li>
            </ol>
            <button onclick="this.parentElement.remove()" style="margin-top:10px;background:white;color:#f44336;border:none;padding:5px 15px;border-radius:4px;cursor:pointer;">Tutup</button>
        `;
        document.body.appendChild(errorMsg);
    };
</script>

<!-- Google Maps API - Load with proper error handling -->
<script>
    // Google Maps API Key Configuration
    const GOOGLE_MAPS_CONFIG = {
        // PENTING: Ganti dengan API Key Anda yang BARU
        // Cara mendapatkan API Key baru:
        // 1. https://console.cloud.google.com/apis/credentials
        // 2. CREATE CREDENTIALS > API Key
        // 3. Set restriction ke "None" untuk testing
        // 4. Pastikan billing enabled
        apiKey: 'AIzaSyAcoY52P01UFCH3mADMMPKKhYeqZkWuaz4',

        // Jika API Key di atas tidak work, coba generate yang baru dan ganti di sini
        // apiKey: 'PASTE_API_KEY_BARU_DISINI',

        version: 'weekly',
        libraries: ['places']
    };

    // Alternative loading method with better error handling
    (function() {
        const script = document.createElement('script');
        const params = new URLSearchParams({
            key: GOOGLE_MAPS_CONFIG.apiKey,
            callback: 'initMap',
            libraries: GOOGLE_MAPS_CONFIG.libraries.join(','),
            v: GOOGLE_MAPS_CONFIG.version
        });

        script.src = `https://maps.googleapis.com/maps/api/js?${params.toString()}`;
        script.async = true;
        script.defer = true;

        script.onerror = function() {
            console.error('Failed to load Google Maps API script');
            alert('❌ Gagal memuat Google Maps!\n\n' +
                'Kemungkinan penyebab:\n' +
                '1. Tidak ada koneksi internet\n' +
                '2. API Key tidak valid\n' +
                '3. Google Maps API di-block\n\n' +
                'Silakan check console browser (F12) untuk detail error.');
        };

        script.onload = function() {
            console.log('✅ Google Maps API script loaded successfully');
        };

        document.head.appendChild(script);
    })();
</script>

<?= $this->endSection(); ?>