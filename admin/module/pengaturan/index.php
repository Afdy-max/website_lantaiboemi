<?php
$successParam = filter_input(INPUT_GET, 'success', FILTER_UNSAFE_RAW, ['flags' => FILTER_FLAG_NO_ENCODE_QUOTES]);
$showSuccess = is_string($successParam) && $successParam !== '';
?>

<style>
	/* Coffee Shop Theme for Settings */
	.settings-theme .page-title {
		color: #8B4513;
		font-family: 'Playfair Display', serif;
		font-size: 1.8rem;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #D4AF37;
	}

	.settings-theme .alert-coffee {
		border: none;
		border-radius: 8px;
		border-left: 4px solid #2E7D32;
		background: #E8F5E9;
		color: #1B5E20;
		padding: 15px;
		margin-bottom: 30px;
	}

	.settings-theme .settings-card {
		border: none;
		border-radius: 12px;
		box-shadow: 0 8px 30px rgba(139, 69, 19, 0.1);
		background: white;
		overflow: hidden;
	}

	.settings-theme .settings-header {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		color: white;
		padding: 25px;
		border-bottom: 1px solid rgba(212, 175, 55, 0.3);
	}

	.settings-theme .settings-body {
		padding: 30px;
		background: #FFF8E7;
	}

	.settings-theme .form-label {
		color: #8B4513;
		font-weight: 600;
		margin-bottom: 8px;
		display: block;
		font-size: 0.95em;
	}

	.settings-theme .form-control-settings {
		border: 1px solid rgba(139, 69, 19, 0.2);
		border-radius: 6px;
		padding: 12px 15px;
		transition: all 0.3s;
		background-color: white;
		color: #5D4037;
		font-size: 1em;
	}

	.settings-theme .form-control-settings:focus {
		border-color: #8B4513;
		box-shadow: 0 0 0 0.2rem rgba(139, 69, 19, 0.25);
		background-color: white;
	}

	.settings-theme .form-control-settings::placeholder {
		color: #A1887F;
		opacity: 0.8;
	}

	.settings-theme .input-group-settings {
		position: relative;
	}

	.settings-theme .input-icon {
		position: absolute;
		left: 15px;
		top: 50%;
		transform: translateY(-50%);
		color: #8B4513;
		opacity: 0.7;
		z-index: 4;
	}

	.settings-theme .input-with-icon {
		padding-left: 45px;
	}

	.settings-theme .form-group {
		margin-bottom: 25px;
	}

	.settings-theme .btn-update {
		background: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
		border: none;
		color: white;
		border-radius: 6px;
		padding: 12px 30px;
		font-weight: 600;
		font-size: 1em;
		transition: all 0.3s;
		display: inline-flex;
		align-items: center;
		gap: 10px;
		min-width: 180px;
		justify-content: center;
	}

	.settings-theme .btn-update:hover {
		background: linear-gradient(135deg, #A0522D 0%, #8B4513 100%);
		transform: translateY(-2px);
		color: white;
		text-decoration: none;
		box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
	}

	.settings-theme .settings-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
		gap: 25px;
		margin-bottom: 30px;
	}

	.settings-theme .info-card {
		background: white;
		border-radius: 10px;
		padding: 20px;
		border: 1px solid rgba(139, 69, 19, 0.1);
		transition: all 0.3s;
	}

	.settings-theme .info-card:hover {
		border-color: #D4AF37;
		box-shadow: 0 4px 12px rgba(212, 175, 55, 0.1);
		transform: translateY(-2px);
	}

	.settings-theme .info-title {
		color: #8B4513;
		font-size: 0.9em;
		text-transform: uppercase;
		letter-spacing: 1px;
		margin-bottom: 10px;
		font-weight: 600;
	}

	.settings-theme .info-value {
		color: #5D4037;
		font-size: 1.1em;
		font-weight: 500;
		min-height: 24px;
	}

	.settings-theme .info-value:empty::after {
		content: "Belum diatur";
		color: #A1887F;
		font-style: italic;
	}

	.settings-theme .store-icon {
		display: flex;
		align-items: center;
		justify-content: center;
		width: 80px;
		height: 80px;
		background: linear-gradient(135deg, #FAF3E0 0%, #F5E9D2 100%);
		border-radius: 50%;
		margin: 0 auto 20px;
		border: 2px solid #D4AF37;
	}

	.settings-theme .store-icon i {
		font-size: 2.5em;
		color: #8B4513;
	}

	.settings-theme .settings-section {
		background: white;
		border-radius: 10px;
		padding: 25px;
		margin-bottom: 25px;
		border: 1px solid rgba(139, 69, 19, 0.1);
	}

	.settings-theme .settings-section h5 {
		color: #8B4513;
		margin-bottom: 20px;
		padding-bottom: 10px;
		border-bottom: 2px solid #FAF3E0;
		display: flex;
		align-items: center;
		gap: 10px;
	}

	@media (max-width: 768px) {
		.settings-theme .settings-grid {
			grid-template-columns: 1fr;
		}

		.settings-theme .settings-body {
			padding: 20px;
		}
	}
</style>

<div class="settings-theme">
	<!-- Header -->
	<div class="d-flex justify-content-between align-items-center mb-4">
		<div>
			<h4 class="page-title mb-0">
				<i class="fas fa-store mr-2"></i>Pengaturan Toko
			</h4>
			<small class="text-muted">Kelola informasi dan identitas toko coffee shop Anda</small>
		</div>
		<div>
			<span class="badge" style="background: #FAF3E0; color: #8B4513; padding: 8px 15px;">
				<i class="fas fa-cog mr-1"></i> Konfigurasi
			</span>
		</div>
	</div>

	<!-- Notifikasi Sukses -->
	<?php if ($showSuccess) { ?>
		<div class="alert-coffee">
			<div class="d-flex align-items-center">
				<i class="fas fa-check-circle fa-2x mr-3 text-success"></i>
				<div>
					<h5 class="mb-1">Pengaturan Berhasil Diperbarui!</h5>
					<p class="mb-0">Data toko telah berhasil disimpan.</p>
				</div>
			</div>
		</div>
	<?php } ?>

	<!-- Card Info Toko -->
	<div class="settings-card mb-4">
		<div class="settings-header">
			<div class="d-flex align-items-center">
				<div class="store-icon mr-3">
					<i class="fas fa-coffee"></i>
				</div>
				<div>
					<h5 class="mb-1">Identitas Toko</h5>
					<p class="mb-0 opacity-75">Kelola informasi dasar toko coffee shop Anda</p>
				</div>
			</div>
		</div>

		<div class="settings-body">
			<!-- Informasi Saat Ini -->
			<div class="settings-section">
				<h5><i class="fas fa-info-circle"></i> Informasi Saat Ini</h5>
				<div class="settings-grid">
					<div class="info-card">
						<div class="info-title">Nama Toko</div>
						<div class="info-value">
							<?= !empty($toko['nama_toko']) ? htmlspecialchars($toko['nama_toko'], ENT_QUOTES, 'UTF-8') : ''; ?>
						</div>
					</div>
					<div class="info-card">
						<div class="info-title">Alamat Toko</div>
						<div class="info-value">
							<?= !empty($toko['alamat_toko']) ? htmlspecialchars($toko['alamat_toko'], ENT_QUOTES, 'UTF-8') : ''; ?>
						</div>
					</div>
					<div class="info-card">
						<div class="info-title">Kontak Telepon</div>
						<div class="info-value">
							<?= !empty($toko['tlp']) ? htmlspecialchars($toko['tlp'], ENT_QUOTES, 'UTF-8') : ''; ?>
						</div>
					</div>
					<div class="info-card">
						<div class="info-title">Nama Pemilik</div>
						<div class="info-value">
							<?= !empty($toko['nama_pemilik']) ? htmlspecialchars($toko['nama_pemilik'], ENT_QUOTES, 'UTF-8') : ''; ?>
						</div>
					</div>
				</div>
			</div>

			<!-- Form Edit Pengaturan -->
			<div class="settings-section">
				<h5><i class="fas fa-edit"></i> Edit Informasi Toko</h5>
				<form method="post" action="fungsi/edit/edit.php?pengaturan=ubah">
					<?php echo csrf_field(); ?>
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">Nama Toko</label>
								<div class="input-group-settings">
									<i class="fas fa-store input-icon"></i>
									<input type="text" class="form-control-settings input-with-icon" name="namatoko"
										value="<?= htmlspecialchars($toko['nama_toko'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
										placeholder="Masukkan nama toko">
								</div>
								<small class="form-text text-muted">Nama brand coffee shop Anda</small>
							</div>

							<div class="form-group">
								<label class="form-label">Alamat Toko</label>
								<div class="input-group-settings">
									<i class="fas fa-map-marker-alt input-icon"></i>
									<input type="text" class="form-control-settings input-with-icon" name="alamat"
										value="<?= htmlspecialchars($toko['alamat_toko'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
										placeholder="Masukkan alamat lengkap">
								</div>
								<small class="form-text text-muted">Alamat fisik toko coffee shop</small>
							</div>
						</div>

						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">Kontak Telepon</label>
								<div class="input-group-settings">
									<i class="fas fa-phone input-icon"></i>
									<input type="text" class="form-control-settings input-with-icon" name="kontak"
										value="<?= htmlspecialchars($toko['tlp'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
										placeholder="Contoh: 0812-3456-7890">
								</div>
								<small class="form-text text-muted">Nomor WhatsApp atau telepon toko</small>
							</div>

							<div class="form-group">
								<label class="form-label">Nama Pemilik Toko</label>
								<div class="input-group-settings">
									<i class="fas fa-user input-icon"></i>
									<input type="text" class="form-control-settings input-with-icon" name="pemilik"
										value="<?= htmlspecialchars($toko['nama_pemilik'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
										placeholder="Masukkan nama pemilik">
								</div>
								<small class="form-text text-muted">Nama lengkap pemilik bisnis</small>
							</div>
						</div>
					</div>

					<div class="mt-4 pt-3 border-top">
						<button type="submit" class="btn-update">
							<i class="fas fa-save mr-1"></i> Simpan Perubahan
						</button>
						<button type="reset" class="btn btn-outline-secondary ml-2">
							<i class="fas fa-undo mr-1"></i> Reset Form
						</button>
					</div>
				</form>
			</div>

			<!-- Informasi Penting -->
			<div class="settings-section">
				<h5><i class="fas fa-lightbulb"></i> Informasi Penting</h5>
				<div class="alert alert-info" style="background: #E3F2FD; border-color: #2196F3; color: #1565C0;">
					<div class="d-flex align-items-start">
						<i class="fas fa-info-circle fa-lg mt-1 mr-3"></i>
						<div>
							<h6 class="alert-heading mb-2">Catatan Pengaturan</h6>
							<ul class="mb-0 pl-3">
								<li>Nama toko akan ditampilkan pada struk pembelian</li>
								<li>Alamat toko digunakan untuk informasi kontak pelanggan</li>
								<li>Nomor telepon harus aktif untuk komunikasi dengan pelanggan</li>
								<li>Pastikan semua data diisi dengan benar sebelum disimpan</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {
		// Validasi form
		$('form').on('submit', function (e) {
			var namaToko = $('input[name="namatoko"]').val().trim();
			var alamat = $('input[name="alamat"]').val().trim();
			var kontak = $('input[name="kontak"]').val().trim();
			var pemilik = $('input[name="pemilik"]').val().trim();
			var isValid = true;

			// Reset error states
			$('.form-control-settings').removeClass('is-invalid');

			// Validasi Nama Toko
			if (namaToko === '') {
				$('input[name="namatoko"]').addClass('is-invalid');
				isValid = false;
			}

			// Validasi Alamat
			if (alamat === '') {
				$('input[name="alamat"]').addClass('is-invalid');
				isValid = false;
			}

			// Validasi Kontak
			if (kontak === '') {
				$('input[name="kontak"]').addClass('is-invalid');
				isValid = false;
			}

			// Validasi Nama Pemilik
			if (pemilik === '') {
				$('input[name="pemilik"]').addClass('is-invalid');
				isValid = false;
			}

			if (!isValid) {
				e.preventDefault();
				alert('Mohon lengkapi semua field yang wajib diisi!');
				return false;
			}

			// Konfirmasi sebelum submit
			if (!confirm('Apakah Anda yakin ingin menyimpan perubahan pengaturan?')) {
				e.preventDefault();
				return false;
			}

			// Show loading state
			var submitBtn = $(this).find('button[type="submit"]');
			var originalText = submitBtn.html();
			submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...').prop('disabled', true);

			// Auto re-enable after 3 seconds in case of error
			setTimeout(function () {
				submitBtn.html(originalText).prop('disabled', false);
			}, 3000);
		});

		// Auto focus pada input pertama
		$('input[name="namatoko"]').focus();

		// Hapus class invalid saat user mulai mengetik
		$('.form-control-settings').on('input', function () {
			$(this).removeClass('is-invalid');
		});

		// Format nomor telepon
		$('input[name="kontak"]').on('input', function () {
			var value = $(this).val().replace(/\D/g, '');
			if (value.length > 3 && value.length <= 7) {
				value = value.replace(/(\d{3})(\d{0,4})/, '$1-$2');
			} else if (value.length > 7) {
				value = value.replace(/(\d{3})(\d{4})(\d{0,4})/, '$1-$2-$3');
			}
			$(this).val(value);
		});

		// Preview perubahan secara real-time
		$('input[name="namatoko"]').on('input', function () {
			var value = $(this).val().trim();
			$('.info-card:first-child .info-value').text(value || 'Belum diatur');
		});

		$('input[name="alamat"]').on('input', function () {
			var value = $(this).val().trim();
			$('.info-card:nth-child(2) .info-value').text(value || 'Belum diatur');
		});

		$('input[name="kontak"]').on('input', function () {
			var value = $(this).val().trim();
			$('.info-card:nth-child(3) .info-value').text(value || 'Belum diatur');
		});

		$('input[name="pemilik"]').on('input', function () {
			var value = $(this).val().trim();
			$('.info-card:nth-child(4) .info-value').text(value || 'Belum diatur');
		});

		// Reset form dengan preview update
		$('button[type="reset"]').on('click', function () {
			setTimeout(function () {
				$('input[name="namatoko"]').trigger('input');
				$('input[name="alamat"]').trigger('input');
				$('input[name="kontak"]').trigger('input');
				$('input[name="pemilik"]').trigger('input');
			}, 100);
		});
	});
</script>