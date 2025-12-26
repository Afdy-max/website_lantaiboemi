<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kasir - Coffee Shop Premium</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
	<!-- Bootstrap 5 CDN (opsional, tapi disarankan untuk kompatibilitas class) -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

	<!-- ✨ COFFEE SHOP PREMIUM THEME STYLING -->
	<style>
		:root {
			--primary: #8B4513;
			--primary-dark: #6B350F;
			--background: #FFF8E7;
			--accent: #D4AF37;
			--secondary: #FAF3E0;
			--text-dark: #3E2723;
			--text-light: #F5F5F5;
			--border-radius: 8px;
			--shadow: 0 4px 12px rgba(139, 69, 19, 0.12);
			--border-light: #E0D6C8;
		}

		body {
			background-color: var(--background) !important;
			color: var(--text-dark) !important;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
		}

		h4,
		h5 {
			color: var(--primary) !important;
			font-weight: 700;
		}

		.card {
			border: none !important;
			border-radius: var(--border-radius) !important;
			box-shadow: var(--shadow) !important;
			background-color: var(--secondary) !important;
			margin-bottom: 1.25rem !important;
		}

		.card-header {
			background: linear-gradient(135deg, var(--primary), var(--primary-dark)) !important;
			color: var(--text-light) !important;
			border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
			font-weight: 600 !important;
		}

		.form-control {
			background-color: #FFFFFF !important;
			border: 1px solid var(--border-light) !important;
			border-radius: 6px !important;
			padding: 0.6rem !important;
			color: var(--text-dark) !important;
		}

		.form-control:focus {
			border-color: var(--accent) !important;
			box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25) !important;
		}

		.btn {
			border-radius: 6px !important;
			font-weight: 600 !important;
			padding: 0.5rem 1rem !important;
			transition: all 0.3s ease !important;
		}

		.btn-primary {
			background-color: var(--primary) !important;
			border-color: var(--primary) !important;
		}

		.btn-primary:hover {
			background-color: var(--primary-dark) !important;
			border-color: var(--primary-dark) !important;
		}

		.btn-success {
			background-color: #5A8F4C !important;
			border-color: #4E7A41 !important;
		}

		.btn-success:hover {
			background-color: #4A703C !important;
		}

		.btn-warning {
			background-color: #C68642 !important;
			border-color: #B0763A !important;
			color: white !important;
		}

		.btn-warning:hover {
			background-color: #A06B35 !important;
		}

		.btn-danger {
			background-color: #A63D2E !important;
			border-color: #923629 !important;
		}

		.btn-danger:hover {
			background-color: #853226 !important;
		}

		.btn-secondary {
			background-color: var(--secondary) !important;
			color: var(--text-dark) !important;
			border: 1px solid var(--border-light) !important;
		}

		.btn-secondary:hover {
			background-color: #F1E9D2 !important;
		}

		.alert-success {
			background-color: #E8F5E9 !important;
			border-left: 4px solid #4CAF50 !important;
			color: #2E7D32 !important;
		}

		.alert-danger {
			background-color: #FDEDEC !important;
			border-left: 4px solid #E53935 !important;
			color: #C62828 !important;
		}

		.table {
			background-color: #FFFFFF !important;
			border-radius: var(--border-radius) !important;
		}

		.table thead th {
			background-color: var(--primary) !important;
			color: var(--text-light) !important;
			font-weight: 600 !important;
		}

		.table tbody tr:nth-of-type(even) {
			background-color: #FCFAF7 !important;
		}

		.table tbody tr:hover {
			background-color: #F8F4ED !important;
		}

		.table-bordered th,
		.table-bordered td {
			border: 1px solid #E9E2D4 !important;
		}

		.fa {
			margin-right: 6px !important;
			color: var(--accent) !important;
			opacity: 0.9;
		}

		.btn:hover .fa,
		.form-control:focus+.fa {
			color: var(--accent) !important;
		}

		@media (max-width: 767px) {
			.float-right {
				float: none !important;
				display: block !important;
				margin-top: 0.5rem !important;
				width: 100% !important;
			}

			.card-header h5 {
				font-size: 1.1rem !important;
			}
		}

		.table-responsive {
			overflow-x: auto;
		}
	</style>
</head>

<body>

	<!--sidebar end-->
	<!-- **********************************************************************************************************************************************************
MAIN CONTENT
*********************************************************************************************************************************************************** -->
	<!--main content start-->
	<?php
	$id = $_SESSION['admin']['id_member'];
	$hasil = $lihat->member_edit($id);

	$successParam = filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
	$showSuccess = is_string($successParam) && $successParam !== '';

	$removeParam = filter_input(INPUT_GET, 'remove', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
	$showRemove = is_string($removeParam) && $removeParam !== '';

	$notaParamRaw = filter_input(INPUT_GET, 'nota', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
	$notaAction = is_string($notaParamRaw) ? trim($notaParamRaw) : '';
	$isNotaYes = ($notaAction === 'yes');
	?>

	<h4>Keranjang Penjualan</h4>
	<br>

	<?php if ($showSuccess) { ?>
		<div class="alert alert-success">
			<p>Edit Data Berhasil !</p>
		</div>
	<?php } ?>

	<?php if ($showRemove) { ?>
		<div class="alert alert-danger">
			<p>Hapus Data Berhasil !</p>
		</div>
	<?php } ?>

	<div class="row">
		<div class="col-sm-4">
			<div class="card card-primary mb-3">
				<div class="card-header">
					<h5><i class="fa fa-search"></i> Cari Barang</h5>
				</div>
				<div class="card-body">
					<input type="text" id="cari" class="form-control" name="cari"
						placeholder="Masukan : Kode / Nama Barang [ENTER]">
				</div>
			</div>
		</div>

		<div class="col-sm-8">
			<div class="card card-primary mb-3">
				<div class="card-header">
					<h5><i class="fa fa-list"></i> Hasil Pencarian</h5>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<div id="hasil_cari"></div>
						<div id="tunggu"></div>
					</div>
				</div>
			</div>
		</div>

		<div class="col-sm-12">
			<div class="card card-primary">
				<div class="card-header">
					<h5>
						<i class="fa fa-shopping-cart"></i> KASIR
						<a class="btn btn-danger float-right"
							onclick="javascript:return confirm('Apakah anda ingin reset keranjang ?');"
							href="fungsi/hapus/hapus.php?penjualan=jual&csrf_token=<?php echo urlencode(csrf_get_token()); ?>">
							<b>RESET KERANJANG</b>
						</a>
					</h5>
				</div>
				<div class="card-body">
					<div id="keranjang" class="table-responsive">
						<table class="table table-bordered">
							<tr>
								<td><b>Tanggal</b></td>
								<td>
									<input type="text" readonly="readonly" class="form-control"
										value="<?= htmlspecialchars(date('j F Y, G:i'), ENT_QUOTES, 'UTF-8'); ?>"
										name="tgl">
								</td>
							</tr>
						</table>

						<table class="table table-bordered w-100" id="example1">
							<thead>
								<tr>
									<td>No</td>
									<td>Nama Barang</td>
									<td style="width:10%;">Jumlah</td>
									<td style="width:20%;">Total</td>
									<td>Kasir</td>
									<td>Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$total_bayar = 0;
								$no = 1;
								$hasil_penjualan = $lihat->penjualan();
								?>
								<?php foreach ($hasil_penjualan as $isi) { ?>
									<tr>
										<td><?= htmlspecialchars((string) $no, ENT_QUOTES, 'UTF-8'); ?></td>
										<td><?= htmlspecialchars($isi['nama_barang'], ENT_QUOTES, 'UTF-8'); ?></td>
										<td>
											<form method="POST" action="fungsi/edit/edit.php?jual=jual">
												<?php echo csrf_field(); ?>
												<input type="number" name="jumlah"
													value="<?= htmlspecialchars($isi['jumlah'], ENT_QUOTES, 'UTF-8'); ?>"
													class="form-control">
												<input type="hidden" name="id"
													value="<?= htmlspecialchars($isi['id_penjualan'], ENT_QUOTES, 'UTF-8'); ?>"
													class="form-control">
												<input type="hidden" name="id_barang"
													value="<?= htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?>"
													class="form-control">
										</td>
										<td>Rp.<?php echo number_format($isi['total']); ?>,-</td>
										<td><?= htmlspecialchars($isi['nm_member'], ENT_QUOTES, 'UTF-8'); ?></td>
										<td>
											<button type="submit" class="btn btn-warning">Update</button>
											</form>
											<a href="fungsi/hapus/hapus.php?jual=jual&id=<?= htmlspecialchars($isi['id_penjualan'], ENT_QUOTES, 'UTF-8'); ?>&brg=<?= htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?>&jml=<?= urlencode($isi['jumlah']); ?>&csrf_token=<?php echo urlencode(csrf_get_token()); ?>"
												class="btn btn-danger">
												<i class="fa fa-times"></i>
											</a>
										</td>
									</tr>
									<?php $no++;
									$total_bayar += $isi['total'];
								} ?>
							</tbody>
						</table>
						<br />

						<?php $hasil = $lihat->jumlah(); ?>

						<div id="kasirnya">
							<table class="table table-stripped">
								<?php
								$total = 0.0;
								$bayar = 0.0;
								$hitung = 0.0;

								if ($isNotaYes && $_SERVER['REQUEST_METHOD'] === 'POST') {
									$totalInput = filter_input(INPUT_POST, 'total', FILTER_SANITIZE_NUMBER_FLOAT, ['flags' => FILTER_FLAG_ALLOW_FRACTION]);
									$bayarInput = filter_input(INPUT_POST, 'bayar', FILTER_SANITIZE_NUMBER_FLOAT, ['flags' => FILTER_FLAG_ALLOW_FRACTION]);

									if ($totalInput !== null && $totalInput !== false && $totalInput !== '') {
										$total = (float) $totalInput;
									}
									if ($bayarInput !== null && $bayarInput !== false && $bayarInput !== '') {
										$bayar = (float) $bayarInput;
									}

									if ($bayar > 0.0) {
										$hitung = $bayar - $total;
										if ($bayar >= $total) {
											$idBarangList = filter_input(INPUT_POST, 'id_barang', FILTER_DEFAULT, ['flags' => FILTER_REQUIRE_ARRAY]);
											$idMemberList = filter_input(INPUT_POST, 'id_member', FILTER_DEFAULT, ['flags' => FILTER_REQUIRE_ARRAY]);
											$jumlahList = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT, ['flags' => FILTER_REQUIRE_ARRAY]);
											$totalList = filter_input(INPUT_POST, 'total1', FILTER_SANITIZE_NUMBER_FLOAT, ['flags' => FILTER_REQUIRE_ARRAY | FILTER_FLAG_ALLOW_FRACTION]);
											$tglInputList = filter_input(INPUT_POST, 'tgl_input', FILTER_UNSAFE_RAW, ['flags' => FILTER_REQUIRE_ARRAY | FILTER_FLAG_NO_ENCODE_QUOTES]);
											$periodeList = filter_input(INPUT_POST, 'periode', FILTER_UNSAFE_RAW, ['flags' => FILTER_REQUIRE_ARRAY | FILTER_FLAG_NO_ENCODE_QUOTES]);

											$jumlahDipilih = is_array($idBarangList) ? count($idBarangList) : 0;
											for ($x = 0; $x < $jumlahDipilih; $x++) {
												$barangId = '';
												if (is_array($idBarangList) && isset($idBarangList[$x]) && is_string($idBarangList[$x]) && preg_match('/^[A-Za-z0-9-]+$/', $idBarangList[$x])) {
													$barangId = $idBarangList[$x];
												}
												$memberId = (is_array($idMemberList) && isset($idMemberList[$x])) ? (int) $idMemberList[$x] : 0;
												$jumlahItem = (is_array($jumlahList) && isset($jumlahList[$x]) && $jumlahList[$x] !== false) ? (int) $jumlahList[$x] : 0;
												$totalItem = (is_array($totalList) && isset($totalList[$x]) && $totalList[$x] !== false && $totalList[$x] !== '') ? (float) $totalList[$x] : 0.0;
												$tglInputItem = (is_array($tglInputList) && isset($tglInputList[$x])) ? trim((string) $tglInputList[$x]) : '';
												$periodeItem = (is_array($periodeList) && isset($periodeList[$x])) ? trim((string) $periodeList[$x]) : '';

												if ($barangId === '' || $memberId <= 0 || $jumlahItem <= 0 || $tglInputItem === '' || $periodeItem === '') {
													continue;
												}

												$d = array($barangId, $memberId, $jumlahItem, $totalItem, $tglInputItem, $periodeItem);
												$sql = "INSERT INTO nota (id_barang,id_member,jumlah,total,tanggal_input,periode) VALUES(?,?,?,?,?,?)";
												$row = $config->prepare($sql);
												$row->execute($d);

												$sql_barang = "SELECT * FROM barang WHERE id_barang = ?";
												$row_barang = $config->prepare($sql_barang);
												$row_barang->execute(array($barangId));
												$hsl = $row_barang->fetch();
												if ($hsl) {
													$stok = (int) $hsl['stok'];
													$idb = $hsl['id_barang'];
													$total_stok = $stok - $jumlahItem;
													$sql_stok = "UPDATE barang SET stok = ? WHERE id_barang = ?";
													$row_stok = $config->prepare($sql_stok);
													$row_stok->execute(array($total_stok, $idb));
												}
											}
											echo '<script>alert("Belanjaan Berhasil Di Bayar !");</script>';
										} else {
											echo '<script>alert("Uang Kurang ! Rp.' . number_format($hitung, 0, ',', '.') . '");</script>';
										}
									}
								}
								?>

								<!-- aksi ke table nota -->
								<form method="POST" action="index.php?page=jual&nota=yes#kasirnya">
									<?php echo csrf_field(); ?>
									<?php foreach ($hasil_penjualan as $isi) { ?>
										<input type="hidden" name="id_barang[]"
											value="<?= htmlspecialchars($isi['id_barang'], ENT_QUOTES, 'UTF-8'); ?>">
										<input type="hidden" name="id_member[]"
											value="<?= htmlspecialchars($isi['id_member'], ENT_QUOTES, 'UTF-8'); ?>">
										<input type="hidden" name="jumlah[]"
											value="<?= htmlspecialchars($isi['jumlah'], ENT_QUOTES, 'UTF-8'); ?>">
										<input type="hidden" name="total1[]"
											value="<?= htmlspecialchars($isi['total'], ENT_QUOTES, 'UTF-8'); ?>">
										<input type="hidden" name="tgl_input[]"
											value="<?= htmlspecialchars($isi['tanggal_input'], ENT_QUOTES, 'UTF-8'); ?>">
										<input type="hidden" name="periode[]"
											value="<?= htmlspecialchars(date('m-Y'), ENT_QUOTES, 'UTF-8'); ?>">
									<?php } ?>

									<tr>
										<td>Total Semua</td>
										<td>
											<input type="text" class="form-control" name="total"
												value="<?= htmlspecialchars((string) $total_bayar, ENT_QUOTES, 'UTF-8'); ?>">
										</td>
										<td>Bayar</td>
										<td>
											<input type="text" class="form-control" name="bayar"
												value="<?= htmlspecialchars((string) $bayar, ENT_QUOTES, 'UTF-8'); ?>">
										</td>
										<td>
											<button class="btn btn-success">
												<i class="fa fa-shopping-cart"></i> Bayar
											</button>
											<?php if ($isNotaYes) { ?>
												<a class="btn btn-danger"
													href="fungsi/hapus/hapus.php?penjualan=jual&csrf_token=<?php echo urlencode(csrf_get_token()); ?>">
													<b>RESET</b>
												</a>
											<?php } ?>
										</td>
									</tr>
								</form>
								<!-- end aksi ke table nota -->

								<tr>
									<td>Kembali</td>
									<td>
										<input type="text" class="form-control"
											value="<?= htmlspecialchars((string) $hitung, ENT_QUOTES, 'UTF-8'); ?>">
									</td>
									<td></td>
									<td>
										<a href="print.php?nm_member=<?php echo urlencode($_SESSION['admin']['nm_member']); ?>&bayar=<?php echo urlencode($bayar); ?>&kembali=<?php echo urlencode($hitung); ?>"
											target="_blank">
											<button class="btn btn-secondary">
												<i class="fa fa-print"></i> Print Bukti Pembayaran
											</button>
										</a>
									</td>
								</tr>
							</table>
							<br /><br />
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

	<script>
		// AJAX call for autocomplete
		$(document).ready(function () {
			$("#cari").on('change keyup', function (e) {
				if (e.type === 'keyup' && e.which !== 13) return; // Only trigger on Enter or change
				$.ajax({
					type: "POST",
					url: "fungsi/edit/edit.php?cari_barang=yes",
					data: {
						keyword: $(this).val(),
						csrf_token: '<?php echo csrf_get_token(); ?>'
					},
					beforeSend: function () {
						$("#hasil_cari").hide();
						$("#tunggu").html('<p style="color:#8B4513;"><i class="fa fa-coffee"></i> Sedang mencari...</p>');
					},
					success: function (html) {
						$("#tunggu").html('');
						$("#hasil_cari").show();
						$("#hasil_cari").html(html);
					},
					error: function () {
						$("#tunggu").html('<p style="color:#A63D2E;"><i class="fa fa-exclamation-triangle"></i> Terjadi kesalahan.</p>');
					}
				});
			});
		});
	</script>

</body>

</html>