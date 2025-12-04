<?= $this->extend('template/index'); ?>

<?= $this->section('content'); ?>
<div class="page-body">
    <div class="container-fluid">
        <div class="page-title">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Detail Server Mikrotik</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">
                                <svg class="stroke-icon">
                                    <use href="<?= base_url('assets/svg/icon-sprite.svg#stroke-home') ?>"></use>
                                </svg>
                            </a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('mikrotik') ?>">Mikrotik</a></li>
                        <li class="breadcrumb-item active">Detail Server</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5><?= esc($server['nama_server']) ?></h5>
                            <a href="<?= site_url('mikrotik') ?>" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <button type="button" class="btn btn-primary mb-3" onclick="loadServerInfo(<?= $server['mikrotik_id'] ?>)">
                            <i class="fas fa-sync-alt"></i> Refresh Server Info
                        </button>

                        <div id="serverInfoContainer">
                            <div class="text-center py-5">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                                <p class="mt-3">Memuat informasi server...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function loadServerInfo(mikrotik_id) {
        // Show loading
        document.getElementById('serverInfoContainer').innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-3">Memuat informasi server...</p>
        </div>
    `;

        fetch('<?= site_url('mikrotik/getServerInfo') ?>/' + mikrotik_id, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const info = data.data;
                    const identity = info.identity && info.identity[0] ? info.identity[0] : {};
                    const resource = info.resource && info.resource[0] ? info.resource[0] : {};

                    // Calculate percentages
                    const totalMemory = parseInt(resource['total-memory']) || 1;
                    const freeMemory = parseInt(resource['free-memory']) || 0;
                    const usedMemory = totalMemory - freeMemory;
                    const memoryUsagePercent = ((usedMemory / totalMemory) * 100).toFixed(2);

                    const totalHdd = parseInt(resource['total-hdd-space']) || 1;
                    const freeHdd = parseInt(resource['free-hdd-space']) || 0;
                    const usedHdd = totalHdd - freeHdd;
                    const storageUsagePercent = ((usedHdd / totalHdd) * 100).toFixed(2);

                    const cpuLoad = parseInt(resource['cpu-load']) || 0;

                    // Format bytes
                    function formatBytes(bytes) {
                        if (bytes >= 1073741824) {
                            return (bytes / 1073741824).toFixed(2) + ' GB';
                        } else if (bytes >= 1048576) {
                            return (bytes / 1048576).toFixed(2) + ' MB';
                        } else {
                            return (bytes / 1024).toFixed(2) + ' KB';
                        }
                    }

                    let html = `
                <div class="row">
                    <!-- Informasi Server -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Server</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150" class="text-muted">Server Name</td>
                                        <td><strong>${identity.name || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Host</td>
                                        <td><strong><?= esc($server['host']) ?>:<?= esc($server['port']) ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Uptime</td>
                                        <td><strong>${resource.uptime || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Version</td>
                                        <td><strong>${resource.version || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Build Time</td>
                                        <td><strong>${resource['build-time'] || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Board Name</td>
                                        <td><strong>${resource['board-name'] || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Platform</td>
                                        <td><strong>${resource.platform || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Architecture</td>
                                        <td><strong>${resource['architecture-name'] || '-'}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Resource Monitoring -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Resource Monitoring</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150" class="text-muted">CPU</td>
                                        <td><strong>${resource.cpu || 'AMD'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">CPU Count</td>
                                        <td><strong>${resource['cpu-count'] || '-'}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">CPU Frequency</td>
                                        <td><strong>${resource['cpu-frequency'] || '-'} Hz</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">CPU Load</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    <div class="progress-bar ${cpuLoad > 80 ? 'bg-danger' : cpuLoad > 50 ? 'bg-warning' : 'bg-success'}" 
                                                         role="progressbar" 
                                                         style="width: ${cpuLoad}%;" 
                                                         aria-valuenow="${cpuLoad}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100"></div>
                                                </div>
                                                <span class="ms-2"><strong>${cpuLoad}%</strong></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Memory Used</td>
                                        <td><strong>${formatBytes(usedMemory)}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Memory Total</td>
                                        <td><strong>${formatBytes(totalMemory)}</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Memory Usage</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    <div class="progress-bar ${memoryUsagePercent > 80 ? 'bg-danger' : memoryUsagePercent > 50 ? 'bg-warning' : 'bg-success'}" 
                                                         role="progressbar" 
                                                         style="width: ${memoryUsagePercent}%;" 
                                                         aria-valuenow="${memoryUsagePercent}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100"></div>
                                                </div>
                                                <span class="ms-2"><strong>${memoryUsagePercent}%</strong></span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Storage Usage</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1" style="height: 20px;">
                                                    <div class="progress-bar ${storageUsagePercent > 80 ? 'bg-danger' : storageUsagePercent > 50 ? 'bg-warning' : 'bg-info'}" 
                                                         role="progressbar" 
                                                         style="width: ${storageUsagePercent}%;" 
                                                         aria-valuenow="${storageUsagePercent}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100"></div>
                                                </div>
                                                <span class="ms-2"><strong>${storageUsagePercent}%</strong></span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                    document.getElementById('serverInfoContainer').innerHTML = html;
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                    document.getElementById('serverInfoContainer').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> ${data.message}
                </div>
            `;
                }
            })
            .catch(error => {
                console.error('Get server info error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memuat informasi server'
                });
                document.getElementById('serverInfoContainer').innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> Terjadi kesalahan saat memuat informasi server
            </div>
        `;
            });
    }

    // Auto load server info on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadServerInfo(<?= $server['mikrotik_id'] ?>);
    });
</script>

<?= $this->endSection(); ?>