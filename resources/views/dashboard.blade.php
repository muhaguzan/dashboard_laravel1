<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pelanggan Guzan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background-color: #f8f9fa; }
    canvas { width: 100% !important; height: 300px !important; }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="mb-4 text-center">Customer Transaction Dashboard</h2>

  <!-- Pesan sukses -->
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <!-- Baris Statistik -->
  <div class="row text-center mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5>Total Pelanggan</h5>
          <h3>{{ $totalPelanggan }}</h3>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm mb-3">
        <div class="card-body">
          <h5>Total Transaksi</h5>
          <h3>{{ $totalTransaksi }}</h3>
        </div>
      </div>
    </div>
  </div>

  <!-- Baris Chart -->
  <div class="row mb-4">
    <!-- Chart 1 -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white fw-bold text-center">
          Top 3 Pelanggan dengan Jumlah Transaksi Terbanyak
        </div>
        <div class="card-body">
          <canvas id="topPelangganChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Chart 2 -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white fw-bold text-center">
          Top 3 Pelanggan dengan Nominal Transaksi Terbesar
        </div>
        <div class="card-body">
          <canvas id="chartTopPelangganUang"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Baris Form -->
  <div class="row d-flex align-items-stretch">
    <!-- Form Tambah Transaksi -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white fw-bold">Tambah Transaksi Baru</div>
        <div class="card-body">
          <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label">Pelanggan</label>
              <select name="id_pelanggan" class="form-select" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggan as $p)
                  <option value="{{ $p->id_pelanggan }}">{{ $p->nama_pelanggan }}</option>
                @endforeach
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label">Tanggal Transaksi</label>
              <input type="date" name="tanggal_transaksi" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Total Transaksi (Rp)</label>
              <input type="number" name="total_transaksi" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-info w-100">Simpan</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Form Tambah Pelanggan -->
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm h-100">
        <div class="card-header bg-primary text-white fw-bold">Tambah Pelanggan Baru</div>
        <div class="card-body">
          <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label">Nama Pelanggan</label>
              <input type="text" name="nama_pelanggan" class="form-control" placeholder="Masukkan nama pelanggan" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Masukkan email pelanggan" required>
            </div>
            <button type="submit" class="btn btn-info w-100">Tambah Pelanggan</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabel Transaksi -->
  <div class="card shadow-sm mb-5">
    <div class="card-header bg-secondary text-center text-white fw-bold">Daftar Transaksi</div>
    <div class="card-body table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table table-secondary">
          <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Email</th>
            <th>Tanggal</th>
            <th>Total (Rp)</th>
          </tr>
        </thead>
        <tbody>
          @foreach($daftarTransaksi as $t)
          <tr>
            <td>{{ $t->id_transaksi }}</td>
            <td>{{ ucwords(strtolower($t->nama_pelanggan)) }}</td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->tanggal_transaksi }}</td>
            <td>Rp {{ number_format($t->total_transaksi, 0, ',', '.') }}</td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Script Chart -->
<script>
  // --- Data dari Controller ---
  const topPelangganLabels = {!! json_encode($topPelanggan->pluck('nama_pelanggan')) !!};
  const topPelangganData = {!! json_encode($topPelanggan->pluck('jumlah_transaksi')) !!};
  const topPelangganUang = @json($topPelangganByUang);

  const labelsUang = topPelangganUang.map(p => p.nama_pelanggan);
  const dataUang = topPelangganUang.map(p => p.total_uang);

  // --- Chart 1: Top 3 Pelanggan (Horizontal Bar) ---
  new Chart(document.getElementById('topPelangganChart'), {
    type: 'bar',
    data: {
      labels: topPelangganLabels,
      datasets: [{
        label: 'Jumlah Transaksi',
        data: topPelangganData,
        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc']
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true } }
    }
  });

  // --- Chart 2: Top 3 Pelanggan Berdasarkan Total Uang Transaksi ---
  new Chart(document.getElementById('chartTopPelangganUang'), {
    type: 'bar',
    data: {
      labels: labelsUang,
      datasets: [{
        label: 'Total Uang Transaksi (Rp)',
        data: dataUang,
        backgroundColor: ['#4caf50', '#ff9800', '#03a9f4'],
        borderRadius: 8
      }]
    },
    options: {
      indexAxis: 'y',
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(context) {
              let value = context.parsed.x || 0;
              return 'Rp ' + value.toLocaleString('id-ID');
            }
          }
        }
      },
      scales: {
        x: {
          beginAtZero: true,
          ticks: {
            callback: function(value) {
              return 'Rp ' + value.toLocaleString('id-ID');
            }
          }
        }
      }
    }
  });
</script>

</body>
</html>
