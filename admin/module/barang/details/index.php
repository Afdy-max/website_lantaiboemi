<?php
$barangParamRaw = filter_input(INPUT_GET, 'barang', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$idParam = (is_string($barangParamRaw) && preg_match('/^[A-Za-z0-9-]+$/', $barangParamRaw)) ? $barangParamRaw : '';
$hasil = $lihat->barang_edit($idParam);
if (!$hasil) {
	echo '<div class="alert alert-danger">Data barang tidak ditemukan.</div>';
	return;
}
?>
<style>
	/* Coffee Shop Theme for Detail Page */
	.coffee-detail-theme .page-title {
		color: #8B4513;
		font-family: 'Playfair Display', serif;
		font-size: 1.8rem;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #D4AF37;
		display: inline-block;
	}

	.coffee-detail-theme .btn-back {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		border: none;
		color: white;
		border-radius: 6px;
		padding: 10px 20px;
		transition: all 0.3s;
		display: inline-flex;
		align-items: center;
		gap: 8px;
		margin-bottom: 20px;
	}

	.coffee-detail-theme .btn-back:hover {
		background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
		transform: translateX(-5px);
		text-decoration: none;
		color: white;
		box-shadow: 0 4px 12px rgba(139, 69, 19, 0.2);
	}

	.coffee-detail-theme .alert {
		border-radius: 8px;
		border: none;
		padding: 15px 20px;
		margin-bottom: 20px;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
	}

	.coffee-detail-theme .alert-success {
		background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
		color: #2E7D32;
		border-left: 4px solid #4CAF50;
	}

	.coffee-detail-theme .alert-danger {
		background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
		color: #C62828;
		border-left: 4px solid #F44336;
	}

	.coffee-detail-theme .detail-card {
		border: none;
		border-radius: 12px;
		box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
		background: white;
		overflow: hidden;
	}

	.coffee-detail-theme .detail-card-header {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		color: white;
		padding: 20px;
		border-bottom: 1px solid rgba(212, 175, 55, 0.3);
	}

	.coffee-detail-theme .detail-card-body {
		padding: 0;
	}

	.coffee-detail-theme .detail-table {
		width: 100%;
		border-collapse: collapse;
	}

	.coffee-detail-theme .detail-table tr {
		border-bottom: 1px solid rgba(139, 69, 19, 0.1);
		transition: background-color 0.2s;
	}

	.coffee-detail-theme .detail-table tr:hover {
		background-color: rgba(250, 243, 224, 0.3);
	}

	.coffee-detail-theme .detail-table td {
		padding: 16px 20px;
		vertical-align: top;
	}

	.coffee-detail-theme .detail-table tr td:first-child {
		width: 200px;
		font-weight: 600;
		color: #8B4513;
		background-color: #FAF3E0;
	}

	.coffee-detail-theme .detail-table tr td:last-child {
		color: #5D4037;
		font-weight: 500;
	}

	.coffee-detail-theme .badge-stock {
		display: inline-block;
		padding: 6px 15px;
		border-radius: 20px;
		font-weight: 600;
		font-size: 0.9em;
		text-align: center;
		min-width: 60px;
	}

	.stock-high {
		background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
		color: #2E7D32;
		border: 1px solid #C8E6C9;
	}

	.stock-medium {
		background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
		color: #F57C00;
		border: 1px solid #FFE0B2;
	}

	.stock-low {
		background: linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%);
		color: #C62828;
		border: 1px solid #FFCDD2;
	}

	.stock-empty {
		background: linear-gradient(135deg, #F5F5F5 0%, #E0E0E0 100%);
		color: #757575;
		border: 1px solid #E0E0E0;
	}

	.price-tag {
		font-family: 'Courier New', monospace;
		font-weight: bold;
		background: linear-gradient(135deg, #FFF8E7 0%, #FAF3E0 100%);
		padding: 4px 12px;
		border-radius: 4px;
		border: 1px solid #D4AF37;
		color: #8B4513;
	}

	.id-badge {
		background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
		color: #8B4513;
		padding: 6px 15px;
		border-radius: 20px;
		font-family: 'Courier New', monospace;
		font-weight: bold;
		letter-spacing: 1px;
	}

	.action-buttons {
		display: flex;
		gap: 10px;
		margin-top: 30px;
		padding: 20px;
		background: #FAF3E0;
		border-radius: 8px;
		border-top: 1px solid rgba(139, 69, 19, 0.1);
	}

	.action-buttons .btn {
		padding: 10px 25px;
		border-radius: 6px;
		font-weight: 500;
		display: inline-flex;
		align-items: center;
		gap: 8px;
		transition: all 0.3s;
	}

	.action-buttons .btn-edit {
		background: linear-gradient(135deg, #D4AF37 0%, #B8860B 100%);
		border: none;
		color: #8B4513;
	}

	.action-buttons .btn-edit:hover {
		background: linear-gradient(135deg, #B8860B 0%, #D4AF37 100%);
		transform: translateY(-2px);
		box-shadow: 0 4px 12px rgba(212, 175, 55, 0.2);
	}

	.action-buttons .btn-delete {
		background: linear-gradient(135deg, #C62828 0%, #D32F2F 100%);
		border: none;
		color: white;
	}

	.action-buttons .btn-delete:hover {
		background: linear-gradient(135deg, #D32F2F 0%, #C62828 100%);
		transform: translateY(-2px);
		box-shadow: 0 4px 12px rgba(198, 40, 40, 0.2);
	}

	.info-section {
		background: #FFF8E7;
		padding: 20px;
		border-radius: 8px;
		margin-top: 20px;
		border-left: 4px solid #D4AF37;
	}

	.info-section h5 {
		color: #8B4513;
		margin-bottom: 15px;
		font-weight: 600;
	}

	.info-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
		gap: 15px;
	}

	.info-item {
		background: white;
		padding: 15px;
		border-radius: 6px;
		box-shadow: 0 2px 8px rgba(139, 69, 19, 0.05);
	}

	.info-item .label {
		font-size: 0.85em;
		color: #8B4513;
		font-weight: 500;
		margin-bottom: 5px;
	}

	.info-item .value {
		font-size: 1.1em;
		color: #5D4037;
		font-weight: 600;
	}
</style>

<div class="coffee-detail-theme">
	<!-- Tombol Kembali -->
	<a href="index.php?page=barang" class="btn-back">
		<i class="fas fa-arrow-left"></i> Kembali ke Daftar Barang
	</a>

	<!-- Judul Halaman -->
	<h4 class="page-title">
		<i class="fas fa-info-circle mr-2"></i> Detail Barang
	</h4>

	<!-- Notifikasi -->
	<?php if (isset($_GET['success-stok'])) { ?>
		<div class="alert alert-success">
			<i class="fas fa-check-circle mr-2"></i>
			<strong>Berhasil!</strong> Tambah stok berhasil dilakukan.
		</div>
	<?php } ?>

	<?php if (isset($_GET['success'])) { ?>
		<div class="alert alert-success">
			<i class="fas fa-check-circle mr-2"></i>
			<strong>Berhasil!</strong> Data barang berhasil diperbarui.
		</div>
	<?php } ?>

	<?php if (isset($_GET['remove'])) { ?>
		<div class="alert alert-danger">
			<i class="fas fa-trash-alt mr-2"></i>
			<strong>Berhasil!</strong> Data barang berhasil dihapus.
		</div>
	<?php } ?>

	<!-- Kartu Detail Barang -->
	<div class="detail-card">
		<div class="detail-card-header">
			<div class="d-flex justify-content-between align-items-center">
				<div>
					<h5 class="mb-1">
						<i class="fas fa-cube mr-2"></i>
						<?php echo htmlspecialchars($hasil['nama_barang'], ENT_QUOTES, 'UTF-8'); ?>
					</h5>
					<small class="opacity-75">
						<i class="fas fa-tag mr-1"></i>
						<?php echo htmlspecialchars($hasil['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
					</small>
				</div>
				<span class="id-badge">
					<?php echo htmlspecialchars($hasil['id_barang'], ENT_QUOTES, 'UTF-8'); ?>
				</span>
			</div>
		</div>

		<div class="detail-card-body">
			<!-- Tabel Detail -->
			<table class="detail-table">
				<tr>
					<td>ID Barang</td>
					<td>
						<strong><?php echo htmlspecialchars($hasil['id_barang'], ENT_QUOTES, 'UTF-8'); ?></strong>
					</td>
				</tr>
				<tr>
					<td>Kategori</td>
					<td>
						<i class="fas fa-tag mr-2 text-warning"></i>
						<?php echo htmlspecialchars($hasil['nama_kategori'], ENT_QUOTES, 'UTF-8'); ?>
					</td>
				</tr>
				<tr>
					<td>Nama Barang</td>
					<td>
						<i class="fas fa-cube mr-2 text-primary"></i>
						<strong><?php echo htmlspecialchars($hasil['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></strong>
					</td>
				</tr>
				<tr>
					<td>Merk Barang</td>
					<td>
						<i class="fas fa-industry mr-2 text-info"></i>
						<?php echo htmlspecialchars($hasil['merk'], ENT_QUOTES, 'UTF-8'); ?>
					</td>
				</tr>
				<tr>
					<td>Harga Beli</td>
					<td>
						<span class="price-tag">
							Rp <?php echo number_format($hasil['harga_beli'], 0, ',', '.'); ?>
						</span>
					</td>
				</tr>
				<tr>
					<td>Harga Jual</td>
					<td>
						<span class="price-tag">
							Rp <?php echo number_format($hasil['harga_jual'], 0, ',', '.'); ?>
						</span>
					</td>
				</tr>
				<tr>
					<td>Satuan Barang</td>
					<td>
						<i class="fas fa-weight mr-2 text-secondary"></i>
						<?php echo htmlspecialchars($hasil['satuan_barang'], ENT_QUOTES, 'UTF-8'); ?>
					</td>
				</tr>
				<tr>
					<td>Stok Tersedia</td>
					<td>
						<?php
						$stok = (int) $hasil['stok'];
						if ($stok > 10) {
							$stockClass = 'stock-high';
							$stockIcon = 'fa-boxes';
							$stockText = 'Tersedia (' . $stok . ')';
						} elseif ($stok > 3) {
							$stockClass = 'stock-medium';
							$stockIcon = 'fa-box';
							$stockText = 'Sedang (' . $stok . ')';
						} elseif ($stok > 0) {
							$stockClass = 'stock-low';
							$stockIcon = 'fa-exclamation-triangle';
							$stockText = 'Rendah (' . $stok . ')';
						} else {
							$stockClass = 'stock-empty';
							$stockIcon = 'fa-times-circle';
							$stockText = 'Habis';
						}
						?>
						<span class="badge-stock <?php echo $stockClass; ?>">
							<i class="fas <?php echo $stockIcon; ?> mr-1"></i>
							<?php echo $stockText; ?>
						</span>
					</td>
				</tr>
				<tr>
					<td>Tanggal Input</td>
					<td>
						<i class="far fa-calendar-plus mr-2 text-success"></i>
						<?php echo htmlspecialchars($hasil['tgl_input'], ENT_QUOTES, 'UTF-8'); ?>
					</td>
				</tr>
				<tr>
					<td>Tanggal Update</td>
					<td>
						<i class="far fa-calendar-check mr-2 text-info"></i>
						<?php
						if (!empty($hasil['tgl_update']) && $hasil['tgl_update'] != '0000-00-00 00:00:00') {
							echo htmlspecialchars($hasil['tgl_update'], ENT_QUOTES, 'UTF-8');
						} else {
							echo '<span class="text-muted">Belum pernah diperbarui</span>';
						}
						?>
					</td>
				</tr>
			</table>

			<!-- Section Informasi Tambahan -->
			<div class="info-section">
				<h5><i class="fas fa-chart-line mr-2"></i> Informasi Harga</h5>
				<div class="info-grid">
					<div class="info-item">
						<div class="label">Margin Keuntungan</div>
						<div class="value">
							<?php
							$margin = $hasil['harga_jual'] - $hasil['harga_beli'];
							$persentase = ($hasil['harga_beli'] > 0) ? ($margin / $hasil['harga_beli']) * 100 : 0;
							echo 'Rp ' . number_format($margin, 0, ',', '.');
							echo ' <small class="text-success">(' . number_format($persentase, 1) . '%)</small>';
							?>
						</div>
					</div>
					<div class="info-item">
						<div class="label">Nilai Stok (Harga Beli)</div>
						<div class="value">
							Rp <?php echo number_format($hasil['harga_beli'] * $stok, 0, ',', '.'); ?>
						</div>
					</div>
					<div class="info-item">
						<div class="label">Nilai Stok (Harga Jual)</div>
						<div class="value">
							Rp <?php echo number_format($hasil['harga_jual'] * $stok, 0, ',', '.'); ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Tombol Aksi -->
			<div class="action-buttons">
				<a href="index.php?page=barang/edit&barang=<?php echo urlencode($hasil['id_barang']); ?>"
					class="btn btn-edit">
					<i class="fas fa-edit"></i> Edit Barang
				</a>
				<?php if ($stok <= 3 && $stok > 0): ?>
					<form method="POST" action="fungsi/edit/edit.php?stok=edit" style="display: inline;">
						<?php echo csrf_field(); ?>
						<input type="hidden" name="id"
							value="<?php echo htmlspecialchars($hasil['id_barang'], ENT_QUOTES, 'UTF-8'); ?>">
						<div class="input-group" style="width: 200px;">
							<input type="number" name="restok" class="form-control" placeholder="Qty" min="1"
								style="border-radius: 6px 0 0 6px;">
							<button class="btn btn-primary" type="submit" style="border-radius: 0 6px 6px 0;">
								<i class="fas fa-plus"></i> Restok
							</button>
						</div>
					</form>
				<?php endif; ?>
				<a href="fungsi/hapus/hapus.php?barang=hapus&id=<?php echo urlencode($hasil['id_barang']); ?>&csrf_token=<?php echo urlencode(csrf_get_token()); ?>"
					onclick="return confirm('Yakin menghapus barang <?php echo addslashes($hasil['nama_barang']); ?>?');"
					class="btn btn-delete">
					<i class="fas fa-trash"></i> Hapus Barang
				</a>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {
		// Animasi saat load
		$('.detail-card').hide().fadeIn(500);

		// Tooltip untuk informasi
		$('[title]').tooltip();

		// Validasi form restok
		$('form[action*="stok=edit"]').on('submit', function (e) {
			var input = $(this).find('input[name="restok"]');
			var value = parseInt(input.val());

			if (isNaN(value) || value <= 0) {
				e.preventDefault();
				input.addClass('is-invalid');
				alert('Jumlah restok harus lebih dari 0');
				setTimeout(function () {
					input.removeClass('is-invalid');
				}, 2000);
			}
		});
	});
</script>