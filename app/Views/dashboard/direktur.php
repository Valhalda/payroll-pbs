<?php

use App\Core\View;
use App\Helpers\FormatHelper;
use App\Helpers\SecurityHelper;

$divisions = $overview['divisions'] ?? [];
$batchStatusSummary = $overview['batch_status_summary'] ?? [];
$recentBatches = $overview['recent_batches'] ?? [];
$periods = $overview['periods'] ?? [];
?>
<div class="row g-3 mb-4">
  <div class="col-12 col-md-4">
    <div class="card pbs-kpi-card h-100">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <div>
            <div class="text-muted small fw-semibold">Total Karyawan Perusahaan</div>
            <div class="fs-3 fw-bold mt-1"><?= (int)($overview['active_employees'] ?? 0) ?></div>
            <div class="small text-muted">Total terdaftar semua divisi: <?= (int)($overview['total_employees'] ?? 0) ?></div>
          </div>
          <span class="badge bg-dark-subtle text-dark p-2"><i class="bi bi-buildings fs-5"></i></span>
        </div>
      </div>
    </div>
  </div>

  <?php foreach ($divisions as $div): ?>
    <div class="col-12 col-md-4">
      <div class="card pbs-kpi-card h-100">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="text-muted small fw-semibold"><?= SecurityHelper::e($div['name']) ?></div>
              <div class="fs-3 fw-bold mt-1"><?= (int)$div['active_employees'] ?> <span class="fs-6 fw-normal text-muted">aktif</span></div>
              <div class="small text-muted">Periode terbuka: <?= (int)$div['open_periods'] ?></div>
            </div>
            <a href="<?= SecurityHelper::e(View::url('/division/' . strtolower($div['code']) . '/overview')) ?>" class="btn btn-outline-primary btn-sm">
              Buka Divisi
            </a>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
  <div class="col-12 col-lg-7">
    <div class="card pbs-card h-100">
      <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 mb-0 fw-bold"><i class="bi bi-clipboard-check me-2 text-primary"></i>Ringkasan Status Payroll Batch</h2>
        <span class="badge bg-dark">Akses Penuh Direktur</span>
      </div>
      <div class="card-body">
        <?php if (empty($batchStatusSummary)): ?>
          <div class="alert alert-light border mb-0 small text-muted">
            Belum ada batch penggajian yang dibuat. Modul pemrosesan payroll akan diaktifkan pada Phase 6.
          </div>
        <?php else: ?>
          <div class="d-flex flex-wrap gap-2 mb-3">
            <?php foreach ($batchStatusSummary as $st): ?>
              <span class="badge <?= SecurityHelper::e(FormatHelper::batchStatusBadgeClass($st['status'])) ?> fs-6 px-3 py-2">
                <?= SecurityHelper::e($st['status']) ?>: <?= (int)$st['total_batches'] ?>
              </span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($recentBatches)): ?>
          <div class="table-responsive mt-3">
            <table class="table table-sm table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Divisi</th>
                  <th>Periode</th>
                  <th>Revisi</th>
                  <th>Status</th>
                  <th>Total Net</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentBatches as $b): ?>
                  <tr>
                    <td><?= SecurityHelper::e($b['division_code']) ?></td>
                    <td><?= SecurityHelper::e($b['period_label']) ?></td>
                    <td>#<?= (int)$b['current_revision_no'] ?></td>
                    <td><span class="badge <?= SecurityHelper::e(FormatHelper::batchStatusBadgeClass($b['status'])) ?>"><?= SecurityHelper::e($b['status']) ?></span></td>
                    <td><?= SecurityHelper::e(FormatHelper::rupiah($b['total_net_pay'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-12 col-lg-5">
    <div class="card pbs-card h-100">
      <div class="card-header bg-white py-3">
        <h2 class="h6 mb-0 fw-bold"><i class="bi bi-gear-wide-connected me-2 text-dark"></i>Menu Pengelolaan Perusahaan</h2>
      </div>
      <div class="card-body">
        <div class="list-group list-group-flush">
          <a href="<?= SecurityHelper::e(View::url('/employees')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-person-badge me-2"></i>Data Karyawan Seluruh Divisi</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/direktur/policies')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-sliders me-2"></i>Kebijakan Payroll (BPJS, Pembulatan, Lembur)</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/direktur/users')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-people-fill me-2"></i>Daftar Akun Pengguna Sistem</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/direktur/audit-logs')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-journal-text me-2"></i>Audit Log Aktivitas Keamanan</span>
            <span class="badge bg-success">Aktif</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/division/interior/overview')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-building me-2"></i>Lihat Ringkasan Divisi Interior</span>
            <span class="badge bg-primary">Divisi</span>
          </a>
          <a href="<?= SecurityHelper::e(View::url('/division/eksterior/overview')) ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
            <span><i class="bi bi-bricks me-2"></i>Lihat Ringkasan Divisi Eksterior</span>
            <span class="badge bg-info text-dark">Divisi</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card pbs-card">
  <div class="card-header bg-white py-3">
    <h2 class="h6 mb-0 fw-bold"><i class="bi bi-calendar3 me-2 text-primary"></i>Daftar Periode Kerja Seluruh Divisi (Menit Kerja Dinamis)</h2>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>Divisi</th>
            <th>Periode</th>
            <th>Hari Kerja</th>
            <th>Jam Kerja/Hari</th>
            <th>Total Menit Kerja</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($periods)): ?>
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada periode terdaftar.</td></tr>
          <?php else: ?>
            <?php foreach ($periods as $p): ?>
              <tr>
                <td><span class="badge <?= $p['division_code'] === 'INTERIOR' ? 'bg-primary' : 'bg-info text-dark' ?>"><?= SecurityHelper::e($p['division_code']) ?></span></td>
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
