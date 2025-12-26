<?php
$successParam = filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showSuccess = is_string($successParam) && $successParam !== '';

$successEditParam = filter_input(INPUT_GET, 'success-edit', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showSuccessEdit = is_string($successEditParam) && $successEditParam !== '';

$removeParam = filter_input(INPUT_GET, 'remove', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showRemove = is_string($removeParam) && $removeParam !== '';

$uidParamRaw = filter_input(INPUT_GET, 'uid', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$uidParam = (is_string($uidParamRaw) && ctype_digit($uidParamRaw)) ? $uidParamRaw : '';
?>

<style>
    /* Coffee Shop Theme for Categories */
    .category-theme .page-title {
        color: #8B4513;
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #D4AF37;
    }

    .category-theme .alert-coffee {
        border: none;
        border-radius: 8px;
        border-left: 4px solid #D4AF37;
        background: #FFF8E7;
        color: #8B4513;
        padding: 15px;
        margin-bottom: 20px;
    }

    .category-theme .alert-success-coffee {
        border-left-color: #2E7D32;
        background: #E8F5E9;
    }

    .category-theme .alert-danger-coffee {
        border-left-color: #C62828;
        background: #FFEBEE;
    }

    .category-theme .form-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
        background: white;
        padding: 25px;
        margin-bottom: 30px;
    }

    .category-theme .form-header {
        color: #8B4513;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #FAF3E0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .category-theme .form-control-coffee {
        border: 1px solid rgba(139, 69, 19, 0.2);
        border-radius: 6px;
        padding: 12px 15px;
        transition: all 0.3s;
        background-color: white;
        color: #5D4037;
        font-size: 1em;
    }

    .category-theme .form-control-coffee:focus {
        border-color: #8B4513;
        box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
        background-color: white;
    }

    .category-theme .form-control-coffee::placeholder {
        color: #A1887F;
    }

    .category-theme .btn-primary-coffee {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 12px 25px;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-width: 150px;
        justify-content: center;
    }

    .category-theme .btn-primary-coffee:hover {
        background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(139, 69, 19, 0.2);
    }

    .category-theme .btn-warning-coffee {
        background: linear-gradient(135deg, #D4AF37 0%, #F4D03F 100%);
        border: none;
        color: #8B4513;
        border-radius: 6px;
        padding: 8px 15px;
        font-weight: 500;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.9em;
    }

    .category-theme .btn-warning-coffee:hover {
        background: linear-gradient(135deg, #F4D03F 0%, #D4AF37 100%);
        transform: translateY(-2px);
        color: #8B4513;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
    }

    .category-theme .btn-danger-coffee {
        background: linear-gradient(135deg, #C62828 0%, #E53935 100%);
        border: none;
        color: white;
        border-radius: 6px;
        padding: 8px 15px;
        font-weight: 500;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 0.9em;
    }

    .category-theme .btn-danger-coffee:hover {
        background: linear-gradient(135deg, #E53935 0%, #C62828 100%);
        transform: translateY(-2px);
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(198, 40, 40, 0.2);
    }

    .category-theme .card-coffee {
        border: none;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
        background: white;
        overflow: hidden;
    }

    .category-theme .card-header-coffee {
        background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
        color: white;
        padding: 20px;
        border-bottom: 1px solid rgba(212, 175, 55, 0.3);
    }

    .category-theme .table-coffee {
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
    }

    .category-theme .table-coffee thead th {
        background: linear-gradient(135deg, #FAF3E0 0%, #F5E9D2 100%);
        color: #8B4513;
        font-weight: 600;
        border: none;
        padding: 15px 12px;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .category-theme .table-coffee tbody tr {
        transition: all 0.2s;
        border-bottom: 1px solid rgba(139, 69, 19, 0.1);
    }

    .category-theme .table-coffee tbody tr:hover {
        background: #FFF8E7;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(139, 69, 19, 0.1);
    }

    .category-theme .table-coffee tbody td {
        padding: 12px;
        color: #5D4037;
        border: none;
        vertical-align: middle;
    }

    .category-theme .category-badge {
        background: #FFF8E7;
        color: #8B4513;
        padding: 5px 15px;
        border-radius: 20px;
        font-weight: 500;
        border: 1px solid #D4AF37;
        display: inline-block;
    }

    .category-theme .date-badge {
        background: #E8F5E9;
        color: #2E7D32;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 0.85em;
        border: 1px solid #C8E6C9;
    }

    .category-theme .edit-mode {
        background: #FFF3E0;
        border: 2px solid #D4AF37;
    }

    .category-theme .form-row {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    @media (max-width: 768px) {
        .category-theme .form-row {
            flex-direction: column;
            align-items: stretch;
        }

        .category-theme .btn-primary-coffee {
            width: 100%;
        }
    }
</style>

<div class="category-theme">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="page-title mb-0">
                <i class="fas fa-tags mr-2"></i>Kategori Barang
            </h4>
            <small class="text-muted">Kelola kategori produk coffee shop Anda</small>
        </div>
        <div>
            <span class="badge" style="background: #FAF3E0; color: #8B4513; padding: 8px 15px;">
                <i class="fas fa-layer-group mr-1"></i>
                <?php
                $total = count($lihat->kategori());
                echo $total . " Kategori";
                ?>
            </span>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if ($showSuccess) { ?>
        <div class="alert-coffee alert-success-coffee">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                <div>
                    <h5 class="mb-1">Kategori Berhasil Ditambahkan!</h5>
                    <p class="mb-0">Kategori baru telah berhasil ditambahkan ke sistem.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($showSuccessEdit) { ?>
        <div class="alert-coffee alert-success-coffee">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
                <div>
                    <h5 class="mb-1">Kategori Berhasil Diperbarui!</h5>
                    <p class="mb-0">Data kategori telah berhasil diperbarui.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if ($showRemove) { ?>
        <div class="alert-coffee alert-danger-coffee">
            <div class="d-flex align-items-center">
                <i class="fas fa-trash-alt fa-2x mr-3 text-danger"></i>
                <div>
                    <h5 class="mb-1">Kategori Berhasil Dihapus!</h5>
                    <p class="mb-0">Kategori telah berhasil dihapus dari sistem.</p>
                </div>
            </div>
        </div>
    <?php } ?>

    <!-- Form Tambah/Edit Kategori -->
    <div class="form-card <?php echo $uidParam !== '' ? 'edit-mode' : ''; ?>">
        <h5 class="form-header">
            <?php if ($uidParam !== '') { ?>
                <i class="fas fa-edit text-warning"></i> Edit Kategori
            <?php } else { ?>
                <i class="fas fa-plus-circle"></i> Tambah Kategori Baru
            <?php } ?>
        </h5>

        <?php if ($uidParam !== '') {
            $sql = "SELECT * FROM kategori WHERE id_kategori = ?";
            $row = $config->prepare($sql);
            $row->execute(array($uidParam));
            $edit = $row->fetch();
            ?>
            <form method="POST" action="fungsi/edit/edit.php?kategori=edit" class="form-row">
                <?php echo csrf_field(); ?>
                <div style="flex-grow: 1;">
                    <input type="text" class="form-control-coffee"
                        value="<?= htmlspecialchars($edit['nama_kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required
                        name="kategori" placeholder="Masukkan nama kategori baru">
                    <input type="hidden" name="id"
                        value="<?= htmlspecialchars($edit['id_kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div>
                    <button type="submit" class="btn-primary-coffee">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                    <a href="index.php?page=kategori" class="btn btn-secondary ml-2">
                        <i class="fas fa-times mr-1"></i> Batal
                    </a>
                </div>
            </form>
            <div class="mt-2 text-muted">
                <small><i class="fas fa-info-circle mr-1"></i>Sedang mengedit kategori ID:
                    <?= htmlspecialchars($edit['id_kategori'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
            </div>
        <?php } else { ?>
            <form method="POST" action="fungsi/tambah/tambah.php?kategori=tambah" class="form-row">
                <?php echo csrf_field(); ?>
                <div style="flex-grow: 1;">
                    <input type="text" class="form-control-coffee" required name="kategori"
                        placeholder="Contoh: Kopi, Teh, Snack, dll.">
                </div>
                <div>
                    <button type="submit" class="btn-primary-coffee">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Kategori
                    </button>
                </div>
            </form>
        <?php } ?>
    </div>

    <!-- Daftar Kategori -->
    <div class="card-coffee">
        <div class="card-header-coffee">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0"><i class="fas fa-list mr-2"></i>Daftar Kategori</h5>
                    <small class="opacity-75">Semua kategori yang tersedia dalam sistem</small>
                </div>
                <div class="text-right">
                    <span class="badge bg-light text-dark px-3 py-2">
                        <i class="fas fa-sort-amount-down mr-1"></i>
                        <?= count($lihat->kategori()); ?> Total
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-coffee" id="example1">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th>Kategori</th>
                            <th width="200">Tanggal Input</th>
                            <th width="180" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hasil = $lihat->kategori();
                        $no = 1;
                        foreach ($hasil as $isi) {
                            $isEditing = ($uidParam == $isi['id_kategori']);
                            ?>
                            <tr <?php echo $isEditing ? 'class="table-warning"' : ''; ?>>
                                <td class="text-center">
                                    <?php if ($isEditing) { ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-pencil-alt"></i>
                                        </span>
                                    <?php } else { ?>
                                        <?php echo $no; ?>
                                    <?php } ?>
                                </td>
                                <td>
                                    <div class="category-badge">
                                        <i class="fas fa-tag mr-2"></i>
                                        <?= htmlspecialchars($isi['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
                                    </div>
                                    <?php if ($isEditing) { ?>
                                        <small class="text-warning d-block mt-1">
                                            <i class="fas fa-exclamation-circle mr-1"></i> Sedang diedit
                                        </small>
                                    <?php } ?>
                                </td>
                                <td>
                                    <span class="date-badge">
                                        <i class="far fa-calendar-alt mr-1"></i>
                                        <?= htmlspecialchars($isi['tgl_input'], ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="index.php?page=kategori&uid=<?= urlencode($isi['id_kategori']); ?>"
                                            class="btn-warning-coffee">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="fungsi/hapus/hapus.php?kategori=hapus&id=<?= urlencode($isi['id_kategori']); ?>&csrf_token=<?= urlencode(csrf_get_token()); ?>"
                                            onclick="javascript:return confirm('Hapus Data Kategori ?');"
                                            class="btn-danger-coffee">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            $no++;
                        }

                        if (empty($hasil)) {
                            ?>
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-tags fa-3x mb-3"></i>
                                        <h5>Belum ada kategori</h5>
                                        <p>Mulai dengan menambahkan kategori pertama Anda</p>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        // DataTables initialization
        $('#example1').DataTable({
            "pageLength": 10,
            "order": [[1, 'asc']], // Sort by kategori ascending
            "language": {
                "search": "Cari kategori:",
                "lengthMenu": "Tampilkan _MENU_ kategori",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ kategori",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                },
                "emptyTable": "Belum ada data kategori"
            },
            "columnDefs": [
                { "orderable": false, "targets": [3] } // Nonaktifkan sorting untuk kolom aksi
            ]
        });

        // Auto focus pada form input
        $('input[name="kategori"]').focus();

        // Highlight kategori yang sedang diedit
        <?php if ($uidParam !== '') { ?>
            var editingRow = $('tr.table-warning');
            if (editingRow.length) {
                $('html, body').animate({
                    scrollTop: editingRow.offset().top - 100
                }, 500);

                // Scroll ke form
                $('.form-card')[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        <?php } ?>

        // Validasi form
        $('form').on('submit', function (e) {
            var kategori = $('input[name="kategori"]').val().trim();

            if (kategori === '') {
                e.preventDefault();
                alert('Nama kategori tidak boleh kosong!');
                $('input[name="kategori"]').focus().addClass('is-invalid');
                return false;
            }

            if (kategori.length < 2) {
                e.preventDefault();
                alert('Nama kategori minimal 2 karakter!');
                $('input[name="kategori"]').focus().addClass('is-invalid');
                return false;
            }

            return true;
        });

        // Hapus class invalid saat user mulai mengetik
        $('input[name="kategori"]').on('input', function () {
            $(this).removeClass('is-invalid');
        });
    });
</script>