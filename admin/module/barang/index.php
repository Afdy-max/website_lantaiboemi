<?php
$successStokParam = filter_input(INPUT_GET, 'success-stok', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showSuccessStok = is_string($successStokParam) && $successStokParam !== '';

$successParam = filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showSuccess = is_string($successParam) && $successParam !== '';

$removeParam = filter_input(INPUT_GET, 'remove', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showRemove = is_string($removeParam) && $removeParam !== '';

$stokParam = filter_input(INPUT_GET, 'stok', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$stokFilter = ($stokParam === 'yes');
?>

<style>
    /* Coffee Shop Theme */
    .coffee-theme .page-title {
        color: #8B4513;
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #D4AF37;
    }

    .coffee-theme .btn-coffee {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 10px 20px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .coffee-theme .btn-coffee:hover {
        background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.2);
    }

    .coffee-theme .btn-warning-coffee {
        background: linear-gradient(135deg, #D4AF37 0%, #F4D03F 100%);
        border: none;
        color: #8B4513;
        border-radius: 6px;
        padding: 10px 20px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .coffee-theme .btn-warning-coffee:hover {
        background: linear-gradient(135deg, #F4D03F 0%, #D4AF37 100%);
        transform: translateY(-2px);
        color: #8B4513;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    }

    .coffee-theme .btn-success-coffee {
        background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 10px 20px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .coffee-theme .btn-success-coffee:hover {
        background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
    }

    .coffee-theme .alert-coffee {
        border: none;
        border-radius: 8px;
        border-left: 4px solid #D4AF37;
        background: #FFF8E7;
        color: #8B4513;
    }

    .coffee-theme .alert-coffee-success {
        border-left-color: #2E7D32;
        background: #E8F5E9;
    }

    .coffee-theme .alert-coffee-danger {
        border-left-color: #C62828;
        background: #FFEBEE;
    }

    .coffee-theme .alert-coffee-warning {
        border-left-color: #F57C00;
        background: #FFF3E0;
    }

    .coffee-theme .card-coffee {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
        background: white;
        overflow: hidden;
    }

    .coffee-theme .card-header-coffee {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        color: white;
        padding: 20px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    }

    .coffee-theme .table-coffee {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .coffee-theme .table-coffee thead th {
        background: linear-gradient(135deg, #FAF3E0 0%, #F5E9D2 100%);
        color: #8B4513;
        font-weight: 600;
        border: none;
        padding: 15px 12px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .coffee-theme .table-coffee tbody tr {
        transition: all 0.2s;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
    }

    .coffee-theme .table-coffee tbody tr:hover {
        background: #FFF8E7;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(139, 69, 19, 0.1);
    }

    .coffee-theme .table-coffee tbody td {
        padding: 12px;
        color: #5D4037;
        border: none;
        vertical-align: middle;
    }

    .coffee-theme .table-coffee tfoot th {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        color: white;
        font-weight: 600;
        padding: 15px;
    }

    .coffee-theme .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 500;
    }

    .coffee-theme .badge-danger {
        background: linear-gradient(135deg, #C62828 0%, #E53935 100%);
        color: white;
    }

    .coffee-theme .badge-warning {
        background: linear-gradient(135deg, #F57C00 0%, #FF9800 100%);
        color: white;
    }

    .coffee-theme .badge-success {
        background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%);
        color: white;
    }

    .coffee-theme .btn-action {
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 0.85em;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .coffee-theme .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .coffee-theme .btn-details {
        background: linear-gradient(135deg, #2196F3 0%, #21CBF3 100%);
        color: white;
    }

    .coffee-theme .btn-edit {
        background: linear-gradient(135deg, #FF9800 0%, #FFB74D 100%);
        color: white;
    }

    .coffee-theme .btn-delete {
        background: linear-gradient(135deg, #C62828 0%, #E53935 100%);
        color: white;
    }

    .coffee-theme .btn-restock {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        color: white;
        font-size: 0.8em;
        padding: 4px 10px;
    }

    .coffee-theme .stok-form {
        display: flex;
        gap: 5px;
        align-items: center;
        margin-bottom: 5px;
    }

    .coffee-theme .stok-form input[type="text"] {
        width: 80px;
        padding: 4px 8px;
        border: 1px solid rgba(139, 69, 19, 0.2);
        border-radius: 4px;
        font-size: 0.9em;
    }

    .coffee-theme .modal-coffee .modal-header {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        color: white;
        border-radius: 0;
    }

    .coffee-theme .modal-coffee .modal-body {
        background: #FFF8E7;
    }

    .coffee-theme .modal-coffee .form-control {
        border: 1px solid rgba(139, 69, 19, 0.2);
        border-radius: 6px;
        padding: 10px 12px;
    }

    .coffee-theme .modal-coffee .form-control:focus {
        border-color: #8B4513;
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
    }

    .coffee-theme .total-row {
        font-weight: 600;
        color: #8B4513;
        background: #FFF8E7 !important;
    }

    .coffee-theme .low-stock {
        background: #FFF3E0;
    }

    .coffee-theme .out-of-stock {
        background: #FFEBEE;
    }
</style>

<div class="coffee-theme">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-0">
                <i class="fas fa-coffee mr-2"></i>Data Barang Coffee Shop
            </h4>
            <small class="text-muted">Manajemen inventaris barang coffee shop</small>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-coffee" data-toggle="modal" data-target="#myModal">
                <i class="fas fa-plus-circle"></i> Tambah Barang
            </button>
            <a href="index.php?page=barang&stok=yes" class="btn-warning-coffee">
                <i class="fas fa-exclamation-triangle"></i> Stok Rendah
            </a>
            <a href="index.php?page=barang" class="btn-success-coffee">
                <i class="fas fa-sync-alt"></i> Refresh
            </a>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if ($showSuccessStok) { ?>
        <div class="alert alert-coffee alert-coffee-success mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                <div>
                    <h5 class="mb-1">Stok Berhasil Ditambahkan!</h5>
                    <p class="mb-0">Stok barang telah berhasil diperbarui.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($showSuccess) { ?>
        <div class="alert alert-coffee alert-coffee-success mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                <div>
                    <h5 class="mb-1">Data Barang Berhasil Ditambahkan!</h5>
                    <p class="mb-0">Barang baru telah berhasil ditambahkan ke database.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($showRemove) { ?>
        <div class="alert alert-coffee alert-coffee-danger mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-trash-alt fa-2x mr-3 text-danger"></i>
                <div>
                    <h5 class="mb-1">Data Berhasil Dihapus!</h5>
                    <p class="mb-0">Barang telah berhasil dihapus dari database.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <!-- Peringatan Stok Rendah -->
    <?php
    $sql = "SELECT * FROM barang WHERE stok <= 3";
    $row = $config->prepare($sql);
    $row->execute();
    $r = (int) $row->rowCount();
    if ($r > 0) {
        $rSafe = htmlspecialchars((string) $r, ENT_QUOTES, 'UTF-8');
        echo "
        <div class='alert alert-coffee alert-coffee-warning mb-4'>
            <div class='d-flex justify-content-between align-items-center'>
                <div class='d-flex align-items-center'>
                    <i class='fas fa-exclamation-triangle fa-2x mr-3 text-warning'></i>
                    <div>
                        <h5 class='mb-1'>Peringatan Stok Rendah!</h5>
                        <p class='mb-0'>Ada <span class='badge badge-danger'>$rSafe</span> barang dengan stok kurang dari 3 item.</p>
                    </div>
                </div>
                <a href='index.php?page=barang&stok=yes' class='btn btn-sm btn-warning'>
                    Lihat Detail <i class='fas fa-arrow-right ml-1'></i>
                </a>
            </div>
        </div>
        ";
    }
    ?>

    <!-- Tabel Data Barang -->
    <div class="card-coffee">
        <div class="card-header-coffee">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Daftar Barang</h5>
                    <?php if ($stokFilter) { ?>
                        <small class="opacity-75">Menampilkan barang dengan stok rendah (≤ 3 item)</small>
                    <?php } else { ?>
                        <small class="opacity-75">Total semua barang yang tersedia</small>
                    <?php } ?>
                </div>
                <div class="text-right">
                    <span class="badge bg-light text-dark px-3 py-2">
                        <i class="fas fa-filter mr-1"></i>
                        <?php echo $stokFilter ? 'Filter: Stok Rendah' : 'Semua Barang'; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-coffee" id="example1">
                    <thead>
                        <tr>
                            <th width="50">No.</th>
                            <th>ID Barang</th>
                            <th>Kategori</th>
                            <th>Nama Barang</th>
                            <th>Merk</th>
                            <th width="100">Stok</th>
                            <th>Harga Beli</th>
                            <th>Harga Jual</th>
                            <th width="100">Satuan</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalBeli = 0;
                        $totalJual = 0;
                        $totalStok = 0;

                        if ($stokFilter) {
                            $hasil = $lihat->barang_stok();
                        } else {
                            $hasil = $lihat->barang();
                        }

                        $no = 1;
                        foreach ($hasil as $isi) {
                            $rowClass = '';
                            if ($isi['stok'] == 0) {
                                $rowClass = 'out-of-stock';
                            } elseif ($isi['stok'] <= 3) {
                                $rowClass = 'low-stock';
                            }
                            ?>
                            <tr class="<?php echo $rowClass; ?>">
                                <td class="text-center"><?php echo $no; ?></td>
                                <td>
                                    <span
                                        class="badge bg-light text-dark"><?php echo htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </td>
                                <td>
                                    <span class="badge" style="background: #FAF3E0; color: #8B4513;">
                                        <?php echo htmlspecialchars($isi['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td><strong><?php echo htmlspecialchars($isi['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                </td>
                                <td><?php echo htmlspecialchars($isi['merk'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <?php if ($isi['stok'] == '0') { ?>
                                        <span class="badge-danger status-badge">HABIS</span>
                                    <?php } elseif ($isi['stok'] <= 3) { ?>
                                        <span
                                            class="badge-warning status-badge"><?php echo htmlspecialchars($isi['stok'], ENT_QUOTES, 'UTF-8'); ?>
                                            (RENDAH)</span>
                                    <?php } else { ?>
                                        <span
                                            class="badge-success status-badge"><?php echo htmlspecialchars($isi['stok'], ENT_QUOTES, 'UTF-8'); ?></span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <div class="text-success">
                                        <small class="text-muted d-block">Beli:</small>
                                        Rp<?php echo number_format($isi['harga_beli']); ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-primary">
                                        <small class="text-muted d-block">Jual:</small>
                                        Rp<?php echo number_format($isi['harga_jual']); ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="background: #E8F5E9; color: #2E7D32;">
                                        <?php echo htmlspecialchars($isi['satuan_barang'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($isi['stok'] <= '3') { ?>
                                        <div class="stok-form mb-2">
                                            <form method="POST" action="fungsi/edit/edit.php?stok=edit"
                                                class="d-flex align-items-center gap-2">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="restok" class="form-control form-control-sm"
                                                    placeholder="Qty" style="width: 60px;">
                                                <input type="hidden" name="id"
                                                    value="<?php echo htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?>">
                                                <button type="submit" class="btn-restock btn-sm">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </form>
                                        </div>
                                        <div>
                                            <a href="fungsi/hapus/hapus.php?barang=hapus&id=<?php echo urlencode($isi['id_barang']); ?>&csrf_token=<?php echo urlencode(csrf_get_token()); ?>"
                                                onclick="javascript:return confirm('Hapus Data barang ?');"
                                                class="btn-delete btn-action">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    <?php } else { ?>
                                        <div class="d-flex flex-column gap-2">
                                            <a href="index.php?page=barang/details&barang=<?php echo urlencode($isi['id_barang']); ?>"
                                                class="btn-details btn-action">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                            <a href="index.php?page=barang/edit&barang=<?php echo urlencode($isi['id_barang']); ?>"
                                                class="btn-edit btn-action">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <a href="fungsi/hapus/hapus.php?barang=hapus&id=<?php echo urlencode($isi['id_barang']); ?>&csrf_token=<?php echo urlencode(csrf_get_token()); ?>"
                                                onclick="javascript:return confirm('Hapus Data barang ?');"
                                                class="btn-delete btn-action">
                                                <i class="fas fa-trash"></i> Hapus
                                            </a>
                                        </div>
                                    <?php } ?>
                                </td>
                            </tr>
                            <?php
                            $no++;
                            $totalBeli += $isi['harga_beli'] * $isi['stok'];
                            $totalJual += $isi['harga_jual'] * $isi['stok'];
                            $totalStok += $isi['stok'];
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="total-row">
                            <th colspan="5" class="text-right">TOTAL</th>
                            <th><?php echo $totalStok; ?> item</th>
                            <th>Rp<?php echo number_format($totalBeli); ?></th>
                            <th>Rp<?php echo number_format($totalJual); ?></th>
                            <th colspan="2">
                                <?php
                                $profit = $totalJual - $totalBeli;
                                $profitClass = $profit >= 0 ? 'text-success' : 'text-danger';
                                ?>
                                <span class="<?php echo $profitClass; ?>">
                                    Profit: Rp<?php echo number_format($profit); ?>
                                </span>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Barang -->
<div id="myModal" class="modal fade modal-coffee" role="dialog">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <i class="fas fa-coffee fa-2x mr-3"></i>
                    <div>
                        <h5 class="modal-title mb-0">Tambah Barang Baru</h5>
                        <small class="opacity-75">Tambah produk baru ke inventaris coffee shop</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="fungsi/tambah/tambah.php?barang=tambah" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <?php $format = $lihat->barang_id(); ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">ID Barang</label>
                                <input type="text" readonly required
                                    value="<?= htmlspecialchars($format, ENT_QUOTES, 'UTF-8'); ?>"
                                    class="form-control bg-light" name="id">
                                <small class="form-text text-muted">ID otomatis dibuat oleh sistem</small>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Kategori</label>
                                <select name="kategori" class="form-control" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php $kat = $lihat->kategori();
                                    foreach ($kat as $isi) { ?>
                                        <option value="<?= htmlspecialchars($isi['id_kategori'], ENT_QUOTES, 'UTF-8'); ?>">
                                            <?= htmlspecialchars($isi['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Nama Barang</label>
                                <input type="text" placeholder="Nama Barang" required class="form-control" name="nama">
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Merk Barang</label>
                                <input type="text" placeholder="Merk Barang" required class="form-control" name="merk">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Harga Beli</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" placeholder="Harga beli" required class="form-control"
                                        name="beli" min="0">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Harga Jual</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp</span>
                                    </div>
                                    <input type="number" placeholder="Harga Jual" required class="form-control"
                                        name="jual" min="0">
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Satuan Barang</label>
                                <select name="satuan" class="form-control" required>
                                    <option value="">Pilih Satuan</option>
                                    <option value="PCS">PCS</option>
                                    <option value="CUP">CUP</option>
                                    <option value="BOTOL">BOTOL</option>
                                    <option value="PACK">PACK</option>
                                    <option value="KG">KG</option>
                                    <option value="GRAM">GRAM</option>
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Stok Awal</label>
                                <input type="number" required placeholder="Stok awal" class="form-control" name="stok"
                                    min="0">
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label text-coffee">Tanggal Input</label>
                                <input type="text" required readonly class="form-control bg-light"
                                    value="<?php echo date("j F Y, G:i"); ?>" name="tgl">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                    <button type="submit" class="btn-coffee">
                        <i class="fas fa-plus-circle mr-1"></i> Simpan Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // DataTables initialization
        $('#example1').DataTable({
            "pageLength": 10,
            "language": {
                "search": "Cari barang:",
                "lengthMenu": "Tampilkan _MENU_ barang",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ barang",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "columnDefs": [
                { "orderable": false, "targets": [9] } // Nonaktifkan sorting untuk kolom aksi
            ]
        });

        // Validasi form tambah barang
        $('form').on('submit', function () {
            var hargaBeli = parseInt($('input[name="beli"]').val()) || 0;
            var hargaJual = parseInt($('input[name="jual"]').val()) || 0;

            if (hargaJual <= hargaBeli) {
                alert('Harga jual harus lebih besar dari harga beli!');
                return false;
            }

            return true;
        });

        // Auto focus pada input pertama di modal
        $('#myModal').on('shown.bs.modal', function () {
            $('input[name="nama"]').focus();
        });

        // Highlight row dengan stok rendah
        $('.low-stock').hover(
            function () {
                $(this).css('background', '#FFF3E0');
            },
            function () {
                $(this).css('background', '');
            }
        );

        // Validasi input restok
        $('input[name="restok"]').on('input', function () {
            var value = $(this).val();
            if (value < 0) {
                $(this).val('');
                alert('Jumlah restok tidak boleh negatif');
            }
        });
    });
</script>