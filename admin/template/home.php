<!-- Dashboard Home - Caffe Lantai Bumi -->
<style>
    :root {
        --primary-brown: #8B4513;
        --light-brown: #A0522D;
        --warm-white: #FAF3E0;
        --cream-bg: #FFF8E7;
        --soft-gold: #D4AF37;
        --dark-gold: #B8860B;
        --text-dark: #3E2723;
        --text-light: #5D4037;
        --success-green: #2E7D32;
        --warning-orange: #F57C00;
        --info-blue: #0288D1;
        --shadow-light: rgba(139, 69, 19, 0.1);
        --shadow-medium: rgba(139, 69, 19, 0.15);
        --card-radius: 12px;
        --transition: all 0.3s ease;
    }

    .dashboard-container {
        padding: 20px;
        animation: fadeIn 0.6s ease-out;
    }

    .dashboard-header {
        margin-bottom: 30px;
        border-bottom: 2px solid var(--warm-white);
        padding-bottom: 20px;
    }

    .dashboard-header h3 {
        font-family: 'Merriweather', serif;
        color: var(--primary-brown);
        font-size: 1.8rem;
        margin: 0;
        display: inline-block;
        position: relative;
    }

    .dashboard-header h3::after {
        content: '';
        position: absolute;
        width: 40px;
        height: 3px;
        background: linear-gradient(to right, var(--primary-brown), var(--soft-gold));
        bottom: -10px;
        left: 0;
    }

    .welcome-message {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-top: 8px;
    }

    .current-time {
        background: var(--primary-brown);
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-block;
        margin-left: 15px;
    }

    /* Alert Stok Rendah */
    .stock-alert {
        background: linear-gradient(135deg, #FFF3E0 0%, #FFECB3 100%);
        border-left: 4px solid var(--warning-orange);
        border-radius: var(--card-radius);
        padding: 20px;
        margin-bottom: 30px;
        box-shadow: 0 4px 12px var(--shadow-light);
        display: flex;
        align-items: center;
        animation: pulseWarning 2s infinite;
    }

    .stock-alert-icon {
        background: var(--warning-orange);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 20px;
        flex-shrink: 0;
    }

    .stock-alert-icon i {
        color: white;
        font-size: 1.5rem;
    }

    .stock-alert-content {
        flex: 1;
    }

    .stock-alert-content h4 {
        color: var(--warning-orange);
        margin: 0 0 8px 0;
        font-weight: 600;
    }

    .stock-alert-content p {
        margin: 0;
        color: var(--text-dark);
        line-height: 1.5;
    }

    .stock-count {
        background: var(--warning-orange);
        color: white;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: bold;
        margin: 0 3px;
    }

    .stock-alert-link {
        color: var(--primary-brown);
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        margin-top: 10px;
        transition: var(--transition);
    }

    .stock-alert-link:hover {
        color: var(--soft-gold);
        transform: translateX(5px);
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: 0 6px 15px var(--shadow-light);
        transition: var(--transition);
        border-top: 4px solid transparent;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px var(--shadow-medium);
    }

    .stat-card-header {
        padding: 20px 20px 15px;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .stat-card-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 100%);
    }

    .stat-card-header h6 {
        margin: 0;
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .stat-card-header i {
        margin-right: 10px;
        font-size: 1.2rem;
    }

    .stat-card-body {
        padding: 25px 20px;
        text-align: center;
    }

    .stat-number {
        font-family: 'Merriweather', serif;
        font-size: 3rem;
        font-weight: 700;
        color: var(--text-dark);
        line-height: 1;
        margin-bottom: 10px;
        background: linear-gradient(to right, var(--primary-brown), var(--light-brown));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-label {
        color: var(--text-light);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .stat-card-footer {
        padding: 15px 20px;
        background: var(--warm-white);
        border-top: 1px solid rgba(139, 69, 19, 0.1);
    }

    .stat-card-footer a {
        color: var(--primary-brown);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: var(--transition);
    }

    .stat-card-footer a:hover {
        color: var(--soft-gold);
    }

    .stat-card-footer i {
        transition: var(--transition);
    }

    .stat-card-footer a:hover i {
        transform: translateX(5px);
    }

    /* Card Colors */
    .stat-card:nth-child(1) .stat-card-header {
        background: linear-gradient(135deg, var(--primary-brown) 0%, var(--light-brown) 100%);
        border-color: var(--primary-brown);
    }

    .stat-card:nth-child(2) .stat-card-header {
        background: linear-gradient(135deg, var(--success-green) 0%, #4CAF50 100%);
        border-color: var(--success-green);
    }

    .stat-card:nth-child(3) .stat-card-header {
        background: linear-gradient(135deg, var(--info-blue) 0%, #03A9F4 100%);
        border-color: var(--info-blue);
    }

    .stat-card:nth-child(4) .stat-card-header {
        background: linear-gradient(135deg, var(--soft-gold) 0%, var(--dark-gold) 100%);
        border-color: var(--soft-gold);
    }

    /* Quick Actions */
    .quick-actions {
        margin-top: 40px;
        padding-top: 30px;
        border-top: 1px solid var(--warm-white);
    }

    .quick-actions h4 {
        color: var(--primary-brown);
        font-family: 'Merriweather', serif;
        margin-bottom: 20px;
        font-size: 1.4rem;
    }

    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .action-card {
        background: white;
        border-radius: var(--card-radius);
        padding: 25px 20px;
        text-align: center;
        box-shadow: 0 4px 10px var(--shadow-light);
        transition: var(--transition);
        border: 1px solid rgba(139, 69, 19, 0.1);
    }

    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px var(--shadow-medium);
        border-color: var(--soft-gold);
    }

    .action-card i {
        font-size: 2.5rem;
        color: var(--primary-brown);
        margin-bottom: 15px;
        background: linear-gradient(135deg, var(--warm-white) 0%, #FFFFFF 100%);
        width: 70px;
        height: 70px;
        line-height: 70px;
        border-radius: 50%;
        display: inline-block;
    }

    .action-card h5 {
        color: var(--text-dark);
        margin: 0 0 10px 0;
        font-weight: 600;
    }

    .action-card p {
        color: var(--text-light);
        font-size: 0.85rem;
        margin: 0;
        line-height: 1.4;
    }

    /* Animations */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulseWarning {
        0% { box-shadow: 0 4px 12px var(--shadow-light); }
        50% { box-shadow: 0 4px 20px rgba(245, 124, 0, 0.2); }
        100% { box-shadow: 0 4px 12px var(--shadow-light); }
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stock-alert {
            flex-direction: column;
            text-align: center;
        }
        
        .stock-alert-icon {
            margin-right: 0;
            margin-bottom: 15px;
        }
        
        .current-time {
            display: block;
            margin-left: 0;
            margin-top: 10px;
            width: fit-content;
        }
    }

    @media (max-width: 480px) {
        .stat-number {
            font-size: 2.5rem;
        }
        
        .action-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h3>Dashboard Caffe Lantai Bumi</h3>
        <span class="current-time" id="currentTime"></span>
        <div class="welcome-message">
            Selamat datang di sistem POS Caffe Lantai Bumi - Kelola inventaris dan transaksi dengan mudah
        </div>
    </div>

    <?php 
        $sql = "SELECT * FROM barang WHERE stok <= 3";
        $row = $config->prepare($sql);
        $row->execute();
        $r = $row->rowCount();
        if($r > 0){
    ?>
    <div class="stock-alert">
        <div class="stock-alert-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stock-alert-content">
            <h4>Perhatian: Stok Barang Rendah!</h4>
            <p>
                Ada <span class="stock-count"><?php echo $r; ?></span> barang yang stok tersisa kurang dari 3 items. 
                Segera lakukan pemesanan ulang untuk menghindari kehabisan stok.
            </p>
            <a href="index.php?page=barang&stok=yes" class="stock-alert-link">
                Lihat Daftar Barang <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
    <?php } ?>

    <?php 
        $hasil_barang = $lihat->barang_row();
        $hasil_kategori = $lihat->kategori_row();
        $stok = $lihat->barang_stok_row();
        $jual = $lihat->jual_row();
    ?>

    <div class="stats-grid">
        <!-- Barang Card -->
        <div class="stat-card">
            <div class="stat-card-header">
                <h6><i class="fas fa-coffee"></i> Jumlah Menu</h6>
            </div>
            <div class="stat-card-body">
                <div class="stat-number"><?php echo number_format($hasil_barang); ?></div>
                <div class="stat-label">Total Menu Minuman & Makanan</div>
            </div>
            <div class="stat-card-footer">
                <a href="index.php?page=barang">
                    Kelola Menu
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Stok Card -->
        <div class="stat-card">
            <div class="stat-card-header">
                <h6><i class="fas fa-boxes"></i> Total Stok</h6>
            </div>
            <div class="stat-card-body">
                <div class="stat-number"><?php echo number_format($stok['jml']); ?></div>
                <div class="stat-label">Item Tersedia di Inventaris</div>
            </div>
            <div class="stat-card-footer">
                <a href="index.php?page=barang">
                    Lihat Inventaris
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Penjualan Card -->
        <div class="stat-card">
            <div class="stat-card-header">
                <h6><i class="fas fa-chart-line"></i> Terjual</h6>
            </div>
            <div class="stat-card-body">
                <div class="stat-number"><?php echo number_format($jual['stok']); ?></div>
                <div class="stat-label">Item Terjual Bulan Ini</div>
            </div>
            <div class="stat-card-footer">
                <a href="index.php?page=laporan">
                    Analisis Penjualan
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>

        <!-- Kategori Card -->
        <div class="stat-card">
            <div class="stat-card-header">
                <h6><i class="fas fa-tags"></i> Kategori</h6>
            </div>
            <div class="stat-card-body">
                <div class="stat-number"><?php echo number_format($hasil_kategori); ?></div>
                <div class="stat-label">Kategori Menu</div>
            </div>
            <div class="stat-card-footer">
                <a href="index.php?page=kategori">
                    Kelola Kategori
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <h4>Aksi Cepat</h4>
        <div class="action-grid">
            <a href="index.php?page=transaksi" class="action-card">
                <i class="fas fa-cash-register"></i>
                <h5>Transaksi Baru</h5>
                <p>Buat transaksi penjualan baru untuk pelanggan</p>
            </a>
            
            <a href="index.php?page=barang&tambah=yes" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <h5>Tambah Menu</h5>
                <p>Tambah menu makanan/minuman baru ke sistem</p>
            </a>
            
            <a href="index.php?page=laporan" class="action-card">
                <i class="fas fa-chart-pie"></i>
                <h5>Laporan</h5>
                <p>Lihat laporan penjualan dan analisis data</p>
            </a>
            
            <a href="index.php?page=member" class="action-card">
                <i class="fas fa-users"></i>
                <h5>Pelanggan</h5>
                <p>Kelola data pelanggan dan member tetap</p>
            </a>
        </div>
    </div>
</div>

<script>
    // Update waktu real-time
    function updateTime() {
        const now = new Date();
        const options = { 
            weekday: 'long', 
            year: 'numeric', 
            month: 'long', 
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        const timeString = now.toLocaleDateString('id-ID', options);
        document.getElementById('currentTime').textContent = timeString;
    }
    
    // Update waktu setiap detik
    updateTime();
    setInterval(updateTime, 1000);
    
    // Tambahkan efek hover untuk stat cards
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Animasi untuk action cards
        const actionCards = document.querySelectorAll('.action-card');
        actionCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.style.animation = 'fadeIn 0.5s ease-out forwards';
        });
    });
</script>