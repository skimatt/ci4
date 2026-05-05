<?= $this->extend('layout/templates') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h4 class="py-4 mb-6">Dashboard</h4>

<div class="row g-6 mb-6">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-secondary text-uppercase fs-tiny fw-medium">Total Pengguna</span>
          <h4 class="mb-0 mt-2 fw-bold text-dark">1,248</h4>
          <small class="text-success mt-1 d-block"><i class="ti ti-trending-up me-1"></i>+4.2% dari bulan lalu</small>
        </div>
        <div class="avatar p-2 bg-label-primary rounded">
          <i class="ti ti-users ti-28px text-primary"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-secondary text-uppercase fs-tiny fw-medium">Total Produk</span>
          <h4 class="mb-0 mt-2 fw-bold text-dark">320</h4>
          <small class="text-success mt-1 d-block"><i class="ti ti-trending-up me-1"></i>+12.5% dari bulan lalu</small>
        </div>
        <div class="avatar p-2 bg-label-success rounded">
          <i class="ti ti-shopping-bag ti-28px text-success"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-secondary text-uppercase fs-tiny fw-medium">Total Transaksi</span>
          <h4 class="mb-0 mt-2 fw-bold text-dark">850</h4>
          <small class="text-warning mt-1 d-block"><i class="ti ti-trending-up me-1"></i>+5.8% dari bulan lalu</small>
        </div>
        <div class="avatar p-2 bg-label-warning rounded">
          <i class="ti ti-file-dollar ti-28px text-warning"></i>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body d-flex justify-content-between align-items-center">
        <div>
          <span class="text-secondary text-uppercase fs-tiny fw-medium">Pendapatan Kotor</span>
          <h4 class="mb-0 mt-2 fw-bold text-dark">Rp 42.5 Jt</h4>
          <small class="text-info mt-1 d-block"><i class="ti ti-trending-up me-1"></i>+8.8% dari bulan lalu</small>
        </div>
        <div class="avatar p-2 bg-label-danger rounded">
          <i class="ti ti-currency-dollar ti-28px text-danger"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row g-6 mb-6">
  <div class="col-12 col-xl-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center border-bottom border-light">
        <h5 class="card-title mb-0 fw-semibold text-dark">Statistik Pendapatan Tahunan</h5>
        <div class="dropdown">
          <button class="btn btn-sm btn-label-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            2026
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="javascript:void(0);">2026</a></li>
            <li><a class="dropdown-item" href="javascript:void(0);">2025</a></li>
            <li><a class="dropdown-item" href="javascript:void(0);">2024</a></li>
          </ul>
        </div>
      </div>
      <div class="card-body pt-6" style="height: 330px;">
        <canvas id="revenueChart"></canvas>
      </div>
    </div>
  </div>

  <div class="col-12 col-xl-4">
    <div class="card h-100">
      <div class="card-header border-bottom border-light d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0 fw-semibold text-dark">Aktivitas Terakhir</h5>
        <a href="#" class="btn btn-sm btn-label-primary">Semua</a>
      </div>
      <div class="table-responsive text-nowrap" style="max-height: 355px;">
        <table class="table table-borderless">
          <thead>
            <tr>
              <th>User</th>
              <th>Status</th>
              <th class="text-end">Jumlah</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <span class="avatar-initial rounded-circle bg-label-primary">JD</span>
                  </div>
                  <span class="fw-medium text-dark">John Doe</span>
                </div>
              </td>
              <td><span class="badge bg-label-success">Success</span></td>
              <td class="text-end fw-semibold text-dark">Rp 1.250.000</td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <span class="avatar-initial rounded-circle bg-label-info">AS</span>
                  </div>
                  <span class="fw-medium text-dark">Anna Smith</span>
                </div>
              </td>
              <td><span class="badge bg-label-warning">Pending</span></td>
              <td class="text-end fw-semibold text-dark">Rp 3.100.000</td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <span class="avatar-initial rounded-circle bg-label-success">MK</span>
                  </div>
                  <span class="fw-medium text-dark">Maulana</span>
                </div>
              </td>
              <td><span class="badge bg-label-success">Success</span></td>
              <td class="text-end fw-semibold text-dark">Rp 750.000</td>
            </tr>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    <span class="avatar-initial rounded-circle bg-label-danger">RN</span>
                  </div>
                  <span class="fw-medium text-dark">Rahmat</span>
                </div>
              </td>
              <td><span class="badge bg-label-danger">Failed</span></td>
              <td class="text-end fw-semibold text-dark">Rp 425.000</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
  const ctx = document.getElementById('revenueChart').getContext('2d');
  const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Agt', 'Sep', 'Okt', 'Nov', 'Des'],
      datasets: [{
        label: 'Pendapatan (Juta Rp)',
        data: [12, 19, 15, 25, 22, 30, 28, 35, 32, 38, 40, 42],
        backgroundColor: 'rgba(115, 103, 240, 0.12)',
        borderColor: '#7367F0',
        borderWidth: 2,
        fill: true,
        tension: 0.35,
        pointBackgroundColor: '#7367F0',
        pointBorderColor: '#fff',
        pointHoverRadius: 7,
        pointRadius: 4
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(200, 200, 200, 0.15)',
          },
          ticks: {
            color: '#6e6b7b'
          }
        },
        x: {
          grid: {
            display: false
          },
          ticks: {
            color: '#6e6b7b'
          }
        }
      }
    }
  });
});
</script>
<?= $this->endSection() ?>