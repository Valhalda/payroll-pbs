<?php

use App\Core\View;
use App\Helpers\FormatHelper;
use App\Helpers\SecurityHelper;

$periods = $summary['periods'] ?? [];
$batches = $summary['batches'] ?? [];
?>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4">
    <div class="card pbs-kpi-card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small fw-semibold">Karyawan Divisi Eksterior</div>
            <div class="fs-3 fw-bold mt-1"><?= (int)($summary['active_employees'] ?? 0) ?></div>
            <div class="small text-muted">Total terdaftar: <?= (int)($summary['total_employees'] ?? 0) ?></div>
          </div>
          <span class="badge bg-info-subtle text-info p-2"><i class="bi bi-people fs-5"></i></span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card pbs-kpi-card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small fw-semibold">Periode Terbuka (Eksterior)</div>
            <div class="fs-3 fw-bold mt-1"><?= (int)($summary['open_periods_count'] ?? 0) ?></div>
            <div class="small text-muted">Menit kerja dihitung dinamis</div>
          </div>
          <span class="badge bg-primary-subtle text-primary p-2"><i class="bi bi-calendar3 fs-5"></i></span>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-md-4">
    <div class="card pbs-kpi-card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small fw-semibold">Kebijakan Aktif</div>
            <div class="fs-6 fw-bold mt-2">Pembulatan: <?= SecurityHelper::e((string)($policy['rounding_mode'] ?? 'NONE')) ?></div>
            <div class="small text-muted">
              BPJS TK: <?= !empty($policy['bpjs_tk_enabled']) ? 'Aktif' : 'Belum Aktif (0)' ?> |
              BPJS Kes: <?= !empty($policy['bpjs_kes_enabled']) ? 'Aktif' : 'Belum Aktif (0)' ?>
            </div>
          </div>
          <span class="badge bg-secondary-subtle text-secondary p-2"><i class="bi bi-sliders fs-5"></i></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-3">
  <div class="col-12 col-lg-8">
    <div class="card pbs-card">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold"><i class="bi bi-calendar-range me-2 text-info"></i>Ringkasan Periode Divisi Eksterior</h2>
        <span class="badge bg-info text-dark">Scope: EKSTERIOR</span>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Periode</th>
                <th>Hari Kerja</th>
                <th>Jam/Hari</th>
                <th>Total Menit Kerja</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($periods)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada periode penggajian untuk Divisi Eksterior.</td></tr>
              <?php else: ?>
                <?php foreach ($periods as $p): ?>
                  <tr>
                    <td class="fw-semibold"><?= SecurityHelper::e($p['period_label']) ?></td>
                    <td><?= (int)$p['working_days'] ?> hari</td>
                    <td><?= SecurityHelper::e((string)$p['work_hours_per_day']) ?> jam</td>
                    <td><?= number_format((int)$p['total_work_minutes'], 0, ',', '.') ?> menit</td>
                    <td><span class="badge <?= $p['status'] === 'OPEN' ? 'bg-success' : 'bg-secondary' ?>"><?= SecurityHelper::e($p['status']) ?></span></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-4">
    <div class="card pbs-card h-100">
      <div class="card-header bg-white py-3">
        <h2 class="h6 mb-0 fw-bold"><i class="bi bi-signpost-split me-2 text-info"></i>Navigasi Divisi Eksterior</h2>
      </div>
      <div class="card-body">
        <div class="list-group list-group-flush">
          <a href="<?= SecurityHelper::e(View::url('/division/eksterior/overview')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-bricks me-2"></i>Ringkasan Divisi Eksterior</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/account/profile')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-shield-lock me-2"></i>Profil &amp; Ubah Password</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/employees')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people me-2"></i>Data Karyawan Eksterior</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" data-next-phase="Phase 6" data-module-name="Penggajian Divisi Eksterior">
            <span><i class="bi bi-calculator me-2"></i>Proses Payroll Eksterior</span>
            <span class="badge bg-secondary">Phase 6</span>
          </a>
        </div>

        <hr>
        <div class="small text-muted">
          <strong>Status Batch Terbaru:</strong>
          <?php if (empty($batches)): ?>
            Belum ada batch payroll pada periode ini.
          <?php else: ?>
            <?php foreach ($batches as $b): ?>
              <div class="mt-2 d-flex justify-content-between">
                <span><?= SecurityHelper::e($b['period_label']) ?> (Rev #<?= (int)$b['current_revision_no'] ?>)</span>
                <span class="badge <?= SecurityHelper::e(FormatHelper::batchStatusBadgeClass($b['status'])) ?>"><?= SecurityHelper::e($b['status']) ?></span>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
