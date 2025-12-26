<?php
$bulan_tes = array(
	'01' => "Januari",
	'02' => "Februari",
	'03' => "Maret",
	'04' => "April",
	'05' => "Mei",
	'06' => "Juni",
	'07' => "Juli",
	'08' => "Agustus",
	'09' => "September",
	'10' => "Oktober",
	'11' => "November",
	'12' => "Desember"
);

$cariParamRaw = filter_input(INPUT_GET, 'cari', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$cariActive = is_string($cariParamRaw) && $cariParamRaw !== '';

$hariParamRaw = filter_input(INPUT_GET, 'hari', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$hariActive = ($hariParamRaw === 'cek');

$bulanPostRaw = filter_input(INPUT_POST, 'bln', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$bulanPost = (is_string($bulanPostRaw) && preg_match('/^(0[1-9]|1[0-2])$/', $bulanPostRaw)) ? $bulanPostRaw : '';

$tahunPostRaw = filter_input(INPUT_POST, 'thn', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$tahunPost = (is_string($tahunPostRaw) && preg_match('/^\d{4}$/', $tahunPostRaw)) ? $tahunPostRaw : '';

$hariPostRaw = filter_input(INPUT_POST, 'hari', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$hariPost = is_string($hariPostRaw) ? trim($hariPostRaw) : '';
?>

<style>
	/* Coffee Shop Theme for Reports */
	.report-theme .page-title {
		color: #8B4513;
		font-family: 'Playfair Display', serif;
		font-size: 1.8rem;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #D4AF37;
	}

	.report-theme .period-badge {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		color: white;
		padding: 5px 15px;
		border-radius: 20px;
		font-size: 0.9em;
		display: inline-block;
		margin-left: 10px;
	}

	.report-theme .card-report {
		border: none;
		border-radius: 12px;
		box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
		background: white;
		overflow: hidden;
		margin-bottom: 20px;
	}

	.report-theme .card-header-report {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		color: white;
		padding: 20px;
		border-bottom: 1px solid rgba(212, 175, 55, 0.3);
	}

	.report-theme .form-control-report {
		border: 1px solid rgba(139, 69, 19, 0.2);
		border-radius: 6px;
		padding: 10px 15px;
		transition: all 0.3s;
		background-color: white;
	}

	.report-theme .form-control-report:focus {
		border-color: #8B4513;
		box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
	}

	.report-theme .btn-search {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		border: none;
		color: white;
		border-radius: 6px;
		padding: 10px 20px;
		transition: all 0.3s;
		display: inline-flex;
		align-items: center;
		gap: 8px;
	}

	.report-theme .btn-search:hover {
		background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
		transform: translateY(-2px);
		color: white;
		box-shadow: 0 4px 12px rgba(139, 69, 19, 0.2);
	}

	.report-theme .btn-excel {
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

	.report-theme .btn-excel:hover {
		background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
		transform: translateY(-2px);
		color: white;
		text-decoration: none;
		box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
	}

	.report-theme .btn-refresh {
		background: linear-gradient(135deg, #0288D1 0%, #03A9F4 100%);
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

	.report-theme .btn-refresh:hover {
		background: linear-gradient(135deg, #03A9F4 0%, #0288D1 100%);
		transform: translateY(-2px);
		color: white;
		text-decoration: none;
		box-shadow: 0 4px 12px rgba(3, 169, 244, 0.2);
	}

	.report-theme .table-report {
		border-collapse: separate;
		border-spacing: 0;
		width: 100%;
	}

	.report-theme .table-report thead th {
		background: linear-gradient(135deg, #FAF3E0 0%, #F5E9D2 100%);
		color: #8B4513;
		font-weight: 600;
		border: none;
		padding: 15px 12px;
		position: sticky;
		top: 0;
		z-index: 10;
	}

	.report-theme .table-report tbody tr {
		transition: all 0.2s;
		border-bottom: 1px solid rgba(139, 69, 19, 0.1);
	}

	.report-theme .table-report tbody tr:hover {
		background: #FFF8E7;
		transform: translateY(-1px);
		box-shadow: 0 2px 8px rgba(139, 69, 19, 0.1);
	}

	.report-theme .table-report tbody td {
		padding: 12px;
		color: #5D4037;
		border: none;
		vertical-align: middle;
	}

	.report-theme .table-report tfoot th {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		color: white;
		font-weight: 600;
		padding: 15px;
	}

	.report-theme .profit-cell {
		background: linear-gradient(135deg, #2E7D32 0%, #4CAF50 100%);
		color: white;
		font-weight: bold;
		font-size: 1.1em;
	}

	.report-theme .total-cell {
		background: #FFF8E7;
		color: #8B4513;
		font-weight: 600;
	}

	.report-theme .search-tabs {
		display: flex;
		border-bottom: 2px solid #D4AF37;
		margin-bottom: 20px;
	}

	.report-theme .search-tab {
		padding: 10px 20px;
		background: #FAF3E0;
		color: #8B4513;
		border: none;
		border-radius: 8px 8px 0 0;
		margin-right: 5px;
		cursor: pointer;
		transition: all 0.3s;
		font-weight: 500;
	}

	.report-theme .search-tab.active {
		background: #8B4513;
		color: white;
	}

	.report-theme .search-tab:hover:not(.active) {
		background: #F5E9D2;
	}

	.report-theme .stat-card {
		background: white;
		border-radius: 10px;
		padding: 20px;
		box-shadow: 0 4px 15px rgba(139, 69, 19, 0.1);
		margin-bottom: 20px;
		text-align: center;
	}

	.report-theme .stat-value {
		font-size: 2em;
		font-weight: bold;
		color: #8B4513;
		margin: 10px 0;
	}

	.report-theme .stat-label {
		color: #795548;
		font-size: 0.9em;
		text-transform: uppercase;
		letter-spacing: 1px;
	}

	.report-theme .modalitas-badge {
		background: #FFF8E7;
		color: #8B4513;
		padding: 3px 10px;
		border-radius: 4px;
		font-size: 0.8em;
		border: 1px solid #D4AF37;
	}

	.report-theme .period-info {
		background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
		border: 1px solid #4CAF50;
		border-radius: 8px;
		padding: 15px;
		margin-bottom: 20px;
	}

	.report-theme .period-info h5 {
		color: #2E7D32;
		margin-bottom: 10px;
	}
</style>

<div class="report-theme">
	<!-- Header Laporan -->
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h4 class="page-title mb-0">
				<i class="fas fa-chart-line mr-2"></i>
				<?php if ($cariActive && $bulanPost !== '' && $tahunPost !== '') { ?>
					Laporan Penjualan <?= htmlspecialchars($bulan_tes[$bulanPost] ?? $bulanPost, ENT_QUOTES, 'UTF-8'); ?>
					<?= htmlspecialchars($tahunPost, ENT_QUOTES, 'UTF-8'); ?>
				<?php } elseif ($hariActive && $hariPost !== '') { ?>
					Laporan Penjualan <?= htmlspecialchars($hariPost, ENT_QUOTES, 'UTF-8'); ?>
				<?php } else { ?>
					Laporan Penjualan <?= htmlspecialchars($bulan_tes[date('m')], ENT_QUOTES, 'UTF-8'); ?> 	<?= date('Y'); ?>
				<?php } ?>
			</h4>
			<div class="mt-2">
				<span class="period-badge">
					<i class="fas fa-calendar-alt mr-1"></i>
					<?php
					if ($cariActive && $bulanPost !== '' && $tahunPost !== '') {
						echo "Periode: " . htmlspecialchars($bulan_tes[$bulanPost] ?? $bulanPost, ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($tahunPost, ENT_QUOTES, 'UTF-8');
					} elseif ($hariActive && $hariPost !== '') {
						echo "Tanggal: " . htmlspecialchars($hariPost, ENT_QUOTES, 'UTF-8');
					} else {
						echo "Bulan Berjalan";
					}
					?>
				</span>
			</div>
		</div>
	</div>

	<!-- Tabs Pencarian -->
	<div class="search-tabs mb-4">
		<button class="search-tab active" onclick="showSearchForm('month')">
			<i class="fas fa-calendar mr-1"></i> Cari per Bulan
		</button>
		<button class="search-tab" onclick="showSearchForm('day')">
			<i class="fas fa-calendar-day mr-1"></i> Cari per Hari
		</button>
	</div>

	<!-- Form Pencarian Per Bulan -->
	<div class="card-report" id="monthSearchForm">
		<div class="card-header-report">
			<h5 class="mb-0"><i class="fas fa-search mr-2"></i>Cari Laporan Per Bulan</h5>
		</div>
		<div class="card-body">
			<form method="post" action="index.php?page=laporan&cari=ok">
				<?php echo csrf_field(); ?>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group mb-3">
							<label class="form-label text-coffee">Pilih Bulan</label>
							<select name="bln" class="form-control-report" required>
								<option value="">Pilih Bulan</option>
								<?php
								$bulan = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
								$bln1 = array('01', '02', '03', '04', '05', '06', '07', '08', '09', '10', '11', '12');
								for ($c = 0; $c < count($bulan); $c++) {
									$selected = ($bulanPost == $bln1[$c]) ? 'selected' : '';
									echo "<option value='$bln1[$c]' $selected>" . htmlspecialchars($bulan[$c], ENT_QUOTES, 'UTF-8') . "</option>";
								}
								?>
							</select>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group mb-3">
							<label class="form-label text-coffee">Pilih Tahun</label>
							<?php
							$now = date('Y');
							echo "<select name='thn' class='form-control-report' required>";
							echo '<option value="">Pilih Tahun</option>';
							for ($a = 2017; $a <= $now; $a++) {
								$selected = ($tahunPost == $a) ? 'selected' : '';
								echo "<option value='$a' $selected>" . htmlspecialchars((string) $a, ENT_QUOTES, 'UTF-8') . "</option>";
							}
							echo "</select>";
							?>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group mb-3">
							<label class="form-label text-coffee" style="opacity:0;">Aksi</label>
							<div class="d-flex gap-2">
								<input type="hidden" name="periode" value="ya">
								<button type="submit" class="btn-search">
									<i class="fas fa-search"></i> Cari Laporan
								</button>
								<a href="index.php?page=laporan" class="btn-refresh">
									<i class="fas fa-sync-alt"></i> Refresh
								</a>
								<?php if ($cariActive && $bulanPost !== '' && $tahunPost !== '') { ?>
									<a href="excel.php?cari=yes&bln=<?= urlencode($bulanPost); ?>&thn=<?= urlencode($tahunPost); ?>"
										class="btn-excel">
										<i class="fas fa-file-excel"></i> Export Excel
									</a>
								<?php } else { ?>
									<a href="excel.php" class="btn-excel">
										<i class="fas fa-file-excel"></i> Export Excel
									</a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- Form Pencarian Per Hari -->
	<div class="card-report" id="daySearchForm" style="display: none;">
		<div class="card-header-report">
			<h5 class="mb-0"><i class="fas fa-calendar-day mr-2"></i>Cari Laporan Per Hari</h5>
		</div>
		<div class="card-body">
			<form method="post" action="index.php?page=laporan&hari=cek">
				<?php echo csrf_field(); ?>
				<div class="row">
					<div class="col-md-8">
						<div class="form-group mb-3">
							<label class="form-label text-coffee">Pilih Tanggal</label>
							<input type="date"
								value="<?= $hariPost ? htmlspecialchars($hariPost, ENT_QUOTES, 'UTF-8') : date('Y-m-d'); ?>"
								class="form-control-report" name="hari" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group mb-3">
							<label class="form-label text-coffee" style="opacity:0;">Aksi</label>
							<div class="d-flex gap-2">
								<input type="hidden" name="periode" value="ya">
								<button type="submit" class="btn-search">
									<i class="fas fa-search"></i> Cari Laporan
								</button>
								<a href="index.php?page=laporan" class="btn-refresh">
									<i class="fas fa-sync-alt"></i> Refresh
								</a>
								<?php if ($hariActive && $hariPost !== '') { ?>
									<a href="excel.php?hari=cek&tgl=<?= urlencode($hariPost); ?>" class="btn-excel">
										<i class="fas fa-file-excel"></i> Export Excel
									</a>
								<?php } else { ?>
									<a href="excel.php" class="btn-excel">
										<i class="fas fa-file-excel"></i> Export Excel
									</a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- Statistik Ringkasan -->
	<?php
	if ($cariActive && $bulanPost !== '' && $tahunPost !== '') {
		$periode = $bulanPost . '-' . $tahunPost;
		$hasil = $lihat->periode_jual($periode);
	} elseif ($hariActive && $hariPost !== '') {
		$hari = $hariPost;
		$hasil = $lihat->hari_jual($hari);
	} else {
		$hasil = $lihat->jual();
	}

	$bayar = 0;
	$jumlah = 0;
	$modal = 0;
	foreach ($hasil as $isi) {
		$bayar += $isi['total'];
		$modal += $isi['harga_beli'] * $isi['jumlah'];
		$jumlah += $isi['jumlah'];
	}
	$keuntungan = $bayar - $modal;
	?>

	<div class="row mb-4">
		<div class="col-md-3">
			<div class="stat-card">
				<div class="stat-label">Total Penjualan</div>
				<div class="stat-value"><?= number_format($jumlah); ?></div>
				<small class="text-muted">Item Terjual</small>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card">
				<div class="stat-label">Total Modal</div>
				<div class="stat-value">Rp<?= number_format($modal); ?></div>
				<small class="text-muted">Biaya Pembelian</small>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card">
				<div class="stat-label">Total Pendapatan</div>
				<div class="stat-value">Rp<?= number_format($bayar); ?></div>
				<small class="text-muted">Pendapatan Kotor</small>
			</div>
		</div>
		<div class="col-md-3">
			<div class="stat-card">
				<div class="stat-label">Keuntungan</div>
				<div class="stat-value" style="color: <?= $keuntungan >= 0 ? '#2E7D32' : '#C62828'; ?>">
					Rp<?= number_format($keuntungan); ?>
				</div>
				<small class="text-muted">Laba Bersih</small>
			</div>
		</div>
	</div>

	<!-- Tabel Detail Laporan -->
	<div class="card-report">
		<div class="card-header-report">
			<div class="d-flex justify-content-between align-items-center">
				<h5 class="mb-0"><i class="fas fa-list mr-2"></i>Detail Transaksi Penjualan</h5>
				<div class="text-right">
					<span class="modalitas-badge">
						<i class="fas fa-chart-pie mr-1"></i>
						<?= count($hasil); ?> Transaksi
					</span>
				</div>
			</div>
		</div>
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-report" id="example1">
					<thead>
						<tr>
							<th width="60">No.</th>
							<th>ID Barang</th>
							<th>Nama Barang</th>
							<th width="100">Jumlah</th>
							<th width="120">Modal</th>
							<th width="120">Total</th>
							<th>Kasir</th>
							<th width="150">Tanggal Input</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($hasil as $isi) {
							$itemModal = $isi['harga_beli'] * $isi['jumlah'];
							$itemProfit = $isi['total'] - $itemModal;
							?>
							<tr>
								<td class="text-center"><?= htmlspecialchars((string) $no, ENT_QUOTES, 'UTF-8'); ?></td>
								<td>
									<span class="badge" style="background: #E3F2FD; color: #1565C0;">
										<?= htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</td>
								<td><strong><?= htmlspecialchars($isi['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
								<td class="text-center">
									<span class="badge" style="background: #F3E5F5; color: #7B1FA2;">
										<?= htmlspecialchars($isi['jumlah'], ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</td>
								<td>
									<div class="text-success">
										<small class="text-muted d-block">Modal:</small>
										Rp<?= number_format($itemModal); ?>
									</div>
								</td>
								<td>
									<div class="text-primary">
										<small class="text-muted d-block">Jual:</small>
										Rp<?= number_format($isi['total']); ?>
										<small class="text-success d-block mt-1">
											+Rp<?= number_format($itemProfit); ?>
										</small>
									</div>
								</td>
								<td>
									<span class="badge" style="background: #E8F5E9; color: #2E7D32;">
										<?= htmlspecialchars($isi['nm_member'], ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</td>
								<td>
									<span class="text-muted">
										<i class="far fa-clock mr-1"></i>
										<?= htmlspecialchars($isi['tanggal_input'], ENT_QUOTES, 'UTF-8'); ?>
									</span>
								</td>
							</tr>
							<?php $no++;
						} ?>
					</tbody>
					<tfoot>
						<tr>
							<th colspan="3" class="text-right total-cell">TOTAL</th>
							<th class="total-cell text-center"><?= number_format($jumlah); ?></th>
							<th class="total-cell">Rp<?= number_format($modal); ?></th>
							<th class="total-cell">Rp<?= number_format($bayar); ?></th>
							<th class="profit-cell text-center">KEUNTUNGAN</th>
							<th class="profit-cell">Rp<?= number_format($keuntungan); ?></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {
		// DataTables initialization
		$('#example1').DataTable({
			"pageLength": 25,
			"order": [[7, 'desc']], // Sort by tanggal input descending
			"language": {
				"search": "Cari transaksi:",
				"lengthMenu": "Tampilkan _MENU_ transaksi",
				"info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ transaksi",
				"paginate": {
					"first": "Pertama",
					"last": "Terakhir",
					"next": "Selanjutnya",
					"previous": "Sebelumnya"
				}
			}
		});

		// Set active tab based on current search
		<?php if ($hariActive): ?>
			showSearchForm('day');
		<?php else: ?>
			showSearchForm('month');
		<?php endif; ?>

		// Auto focus on search input
		$('input[name="hari"]').on('focus', function () {
			$(this).select();
		});
	});

	function showSearchForm(formType) {
		if (formType === 'month') {
			$('#monthSearchForm').show();
			$('#daySearchForm').hide();
			$('.search-tab').removeClass('active');
			$('.search-tab:first-child').addClass('active');
		} else {
			$('#monthSearchForm').hide();
			$('#daySearchForm').show();
			$('.search-tab').removeClass('active');
			$('.search-tab:last-child').addClass('active');
		}
	}
</script>