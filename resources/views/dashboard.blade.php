
@include('navbar');
 <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Stats Grid -->
            <div class="grid">
                <div class="card stat-card">
                    <div class="stat-info">
                        <div class="stat-value">1,254</div>
                        <div class="stat-label">Total Penjualan</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i>
                            12.5% dari bulan lalu
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
                <div class="card stat-card">
                    <div class="stat-info">
                        <div class="stat-value">568</div>
                        <div class="stat-label">Pelanggan Baru</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i>
                            8.3% dari bulan lalu
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="customersChart"></canvas>
                    </div>
                </div>
                <div class="card stat-card">
                    <div class="stat-info">
                        <div class="stat-value">Rp 245,8 Jt</div>
                        <div class="stat-label">Pendapatan</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i>
                            15.2% dari bulan lalu
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
                <div class="card stat-card">
                    <div class="stat-info">
                        <div class="stat-value">92%</div>
                        <div class="stat-label">Kepuasan Pelanggan</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i>
                            3.7% dari bulan lalu
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="satisfactionChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Charts and Product Grid -->
            <div class="grid-2">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Statistik Penjualan</div>
                        <div class="dropdown">
                            <span>Bulan Ini</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="salesTrendChart"></canvas>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Produk Terpopuler</div>
                        <div class="dropdown">
                            <span>Lihat Semua</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                    <div class="product-item">
                        <div class="product-icon">
                            <i class="bi bi-cup-straw"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-name">Air Mineral Premium</div>
                            <div class="product-details">Terjual 245 pcs</div>
                        </div>
                        <div class="product-price">Rp 15.000</div>
                    </div>
                    <div class="product-item">
                        <div class="product-icon">
                            <i class="bi bi-droplet"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-name">Air Galon Isi Ulang</div>
                            <div class="product-details">Terjual 189 pcs</div>
                        </div>
                        <div class="product-price">Rp 18.000</div>
                    </div>
                    <div class="product-item">
                        <div class="product-icon">
                            <i class="bi bi-water"></i>
                        </div>
                        <div class="product-info">
                            <div class="product-name">Air Mineral Botol</div>
                            <div class="product-details">Terjual 156 pcs</div>
                        </div>
                        <div class="product-price">Rp 5.000</div>
                    </div>
                    <a href="#" class="show-all">
                        Lihat Semua Produk
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Progress and Storage -->
            <div class="grid-3">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Target Penjualan</div>
                    </div>
                    <div class="progress-info">
                        <div class="progress-label">Target Harian</div>
                        <div>75%</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 75%; background: var(--gradient-primary);"></div>
                    </div>
                    <div class="progress-info">
                        <div class="progress-label">Target Mingguan</div>
                        <div>60%</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 60%; background: var(--gradient-warning);"></div>
                    </div>
                    <div class="progress-info">
                        <div class="progress-label">Target Bulanan</div>
                        <div>45%</div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: 45%; background: var(--gradient-success);"></div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Penggunaan Penyimpanan</div>
                    </div>
                    <div class="storage-progress"></div>
                    <div class="storage-labels">
                        <div class="storage-label">
                            <div class="storage-color" style="background: var(--primary);"></div>
                            <span>Data Penjualan (45%)</span>
                        </div>
                        <div class="storage-label">
                            <div class="storage-color" style="background: var(--secondary);"></div>
                            <span>Data Pelanggan (20%)</span>
                        </div>
                        <div class="storage-label">
                            <div class="storage-color" style="background: var(--success);"></div>
                            <span>Data Produk (10%)</span>
                        </div>
                        <div class="storage-label">
                            <div class="storage-color" style="background: var(--light);"></div>
                            <span>Lainnya (25%)</span>
                        </div>
                    </div>
                </div>
                <div class="card warning-card">
                    <div class="warning-title">Peringatan Stok</div>
                    <div class="warning-text">
                        3 produk akan segera habis. Segera lakukan restok untuk menghindari kehabisan.
                    </div>
                    <button class="warning-btn">Lihat Detail</button>
                </div>
            </div>

            <!-- Recent Activity and Files -->
            <div class="grid-2">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Aktivitas Terbaru</div>
                        <div class="dropdown">
                            <span>Hari Ini</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">Pesanan Baru</div>
                            <div class="notification-desc">Pesanan #ORD-2456 telah diterima</div>
                            <div class="notification-time">10 menit yang lalu</div>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">Pelanggan Baru</div>
                            <div class="notification-desc">PT. Sumber Jaya terdaftar sebagai pelanggan baru</div>
                            <div class="notification-time">1 jam yang lalu</div>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">Laporan Bulanan</div>
                            <div class="notification-desc">Laporan penjualan bulan Juni telah dihasilkan</div>
                            <div class="notification-time">3 jam yang lalu</div>
                        </div>
                    </div>
                    <a href="#" class="show-all">
                        Lihat Semua Aktivitas
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">File Terbaru</div>
                        <div class="dropdown">
                            <span>Minggu Ini</span>
                            <i class="bi bi-chevron-down"></i>
                        </div>
                    </div>
                    <div class="file-item">
                        <div class="file-icon">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                        <div class="file-info">
                            <div class="file-name">Laporan_Keuangan_Q2.pdf</div>
                            <div class="file-details">2.5 MB • 2 hari yang lalu</div>
                        </div>
                    </div>
                    <div class="file-item">
                        <div class="file-icon">
                            <i class="bi bi-file-earmark-excel"></i>
                        </div>
                        <div class="file-info">
                            <div class="file-name">Data_Penjualan.xlsx</div>
                            <div class="file-details">1.8 MB • 3 hari yang lalu</div>
                        </div>
                    </div>
                    <div class="file-item">
                        <div class="file-icon">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                        <div class="file-info">
                            <div class="file-name">Daftar_Pelanggan.txt</div>
                            <div class="file-details">0.8 MB • 5 hari yang lalu</div>
                        </div>
                    </div>
                    <a href="#" class="show-all">
                        Lihat Semua File
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @include('header');
</body>
</html>
