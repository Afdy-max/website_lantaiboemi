<?php
@ob_start();
session_start();
if (isset($_POST['proses'])) {
	require 'config.php';

	$user = strip_tags($_POST['user']);
	$pass = strip_tags($_POST['pass']);

	$sql = 'select member.*, login.user, login.pass
				from member inner join login on member.id_member = login.id_member
				where user =? and pass = md5(?)';
	$row = $config->prepare($sql);
	$row->execute(array($user, $pass));
	$jum = $row->rowCount();
	if ($jum > 0) {
		$hasil = $row->fetch();
		$_SESSION['admin'] = $hasil;
		echo '<script>alert("Login Sukses");window.location="index.php"</script>';
	} else {
		echo '<script>alert("Login Gagal");history.go(-1);</script>';
	}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="description" content="Login System - Caffe Lantai Bumi">
	<meta name="author" content="">
	<title>Login - Caffe Lantai Bumi</title>

	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link
		href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&family=Merriweather:wght@400;700&display=swap"
		rel="stylesheet">

	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
			--shadow-light: rgba(139, 69, 19, 0.1);
			--shadow-medium: rgba(139, 69, 19, 0.2);
		}

		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
		}

		body {
			font-family: 'Inter', sans-serif;
			background-color: var(--cream-bg);
			background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><path fill="%238B4513" fill-opacity="0.03" d="M0,0 L100,0 L100,100 L0,100 Z M20,20 Q50,0 80,20 T100,50 Q80,80 50,100 T20,80 Q0,50 20,20 Z"/></svg>');
			color: var(--text-dark);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 20px;
		}

		.container {
			width: 100%;
			max-width: 1200px;
			margin: 0 auto;
		}

		.login-wrapper {
			display: flex;
			flex-direction: row;
			background-color: var(--warm-white);
			border-radius: 20px;
			overflow: hidden;
			box-shadow: 0 15px 30px var(--shadow-medium);
			min-height: 600px;
		}

		.login-left {
			flex: 1;
			background: linear-gradient(rgba(139, 69, 19, 0.85), rgba(139, 69, 19, 0.9)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80');
			background-size: cover;
			background-position: center;
			padding: 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
			color: white;
			position: relative;
		}

		.login-left::after {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: linear-gradient(to bottom, transparent, rgba(0, 0, 0, 0.2));
		}

		.brand-info {
			position: relative;
			z-index: 2;
		}

		.cafe-name {
			font-family: 'Playfair Display', serif;
			font-size: 2.8rem;
			font-weight: 700;
			margin-bottom: 10px;
			color: var(--soft-gold);
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
		}

		.cafe-tagline {
			font-size: 1.2rem;
			font-weight: 300;
			margin-bottom: 30px;
			opacity: 0.9;
		}

		.feature-list {
			list-style: none;
			margin-top: 30px;
		}

		.feature-list li {
			margin-bottom: 15px;
			display: flex;
			align-items: center;
			font-size: 1rem;
		}

		.feature-list i {
			margin-right: 12px;
			color: var(--soft-gold);
			font-size: 1.2rem;
		}

		.login-right {
			flex: 1;
			padding: 50px 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.login-header {
			text-align: center;
			margin-bottom: 40px;
		}

		.login-header h1 {
			font-family: 'Merriweather', serif;
			font-size: 2.2rem;
			color: var(--primary-brown);
			margin-bottom: 10px;
			position: relative;
			display: inline-block;
		}

		.login-header h1::after {
			content: '';
			position: absolute;
			width: 60px;
			height: 3px;
			background-color: var(--soft-gold);
			bottom: -10px;
			left: 50%;
			transform: translateX(-50%);
		}

		.login-header p {
			color: var(--text-light);
			font-size: 1rem;
			margin-top: 20px;
		}

		.form-login {
			width: 100%;
		}

		.form-group {
			margin-bottom: 25px;
			position: relative;
		}

		.form-group label {
			display: block;
			margin-bottom: 8px;
			font-weight: 500;
			color: var(--primary-brown);
		}

		.input-with-icon {
			position: relative;
		}

		.input-with-icon i {
			position: absolute;
			left: 15px;
			top: 50%;
			transform: translateY(-50%);
			color: var(--light-brown);
			z-index: 2;
		}

		.form-control {
			width: 100%;
			padding: 15px 15px 15px 45px;
			border: 2px solid #E0D6C9;
			border-radius: 10px;
			font-size: 1rem;
			font-family: 'Inter', sans-serif;
			background-color: white;
			color: var(--text-dark);
			transition: all 0.3s ease;
		}

		.form-control:focus {
			outline: none;
			border-color: var(--primary-brown);
			box-shadow: 0 0 0 3px var(--shadow-light);
		}

		.form-control::placeholder {
			color: #B0A18E;
		}

		.btn-login {
			width: 100%;
			padding: 16px;
			background: linear-gradient(to right, var(--primary-brown), var(--light-brown));
			border: none;
			border-radius: 10px;
			color: white;
			font-size: 1.1rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.3s ease;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-top: 10px;
			box-shadow: 0 4px 15px var(--shadow-medium);
		}

		.btn-login i {
			margin-right: 10px;
			font-size: 1.2rem;
		}

		.btn-login:hover {
			background: linear-gradient(to right, var(--light-brown), #8B5A2B);
			transform: translateY(-2px);
			box-shadow: 0 6px 20px var(--shadow-medium);
		}

		.btn-login:active {
			transform: translateY(0);
		}

		.forgot-link {
			text-align: center;
			margin-top: 20px;
		}

		.forgot-link a {
			color: var(--primary-brown);
			text-decoration: none;
			font-size: 0.95rem;
			transition: color 0.3s ease;
		}

		.forgot-link a:hover {
			color: var(--soft-gold);
			text-decoration: underline;
		}

		.coffee-decoration {
			text-align: center;
			margin-top: 30px;
			color: var(--text-light);
			font-size: 2.5rem;
		}

		/* Responsive Design */
		@media (max-width: 992px) {
			.login-wrapper {
				flex-direction: column;
				max-width: 600px;
			}

			.login-left {
				padding: 30px;
				min-height: 300px;
			}

			.cafe-name {
				font-size: 2.2rem;
			}
		}

		@media (max-width: 576px) {
			body {
				padding: 10px;
			}

			.login-wrapper {
				border-radius: 15px;
			}

			.login-left,
			.login-right {
				padding: 25px 20px;
			}

			.cafe-name {
				font-size: 1.8rem;
			}

			.login-header h1 {
				font-size: 1.8rem;
			}

			.form-control {
				padding: 12px 12px 12px 40px;
			}

			.btn-login {
				padding: 14px;
			}
		}

		@media (max-width: 400px) {
			.cafe-name {
				font-size: 1.6rem;
			}

			.login-header h1 {
				font-size: 1.6rem;
			}
		}

		/* Animation */
		@keyframes fadeIn {
			from {
				opacity: 0;
				transform: translateY(20px);
			}

			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.login-right {
			animation: fadeIn 0.8s ease-out;
		}

		/* Focus accessibility */
		.form-control:focus,
		.btn-login:focus {
			outline: 2px solid var(--soft-gold);
			outline-offset: 2px;
		}
	</style>
</head>

<body>
	<div class="container">
		<div class="login-wrapper">
			<!-- Left side with brand information -->
			<div class="login-left">
				<div class="brand-info">
					<h1 class="cafe-name">Caffe Lantai Boemi</h1>
					<p class="cafe-tagline">Premium Coffee Experience Since 2025</p>

					<ul class="feature-list">
						<li><i class="fas fa-coffee"></i> Specialty Coffee Beans</li>
						<li><i class="fas fa-bolt"></i> Fast POS System for Busy Cashiers</li>
						<li><i class="fas fa-shield-alt"></i> Secure Login System</li>
						<li><i class="fas fa-mug-hot"></i> Cozy Ambiance</li>
					</ul>
				</div>
			</div>

			<!-- Right side with login form -->
			<div class="login-right">
				<div class="login-header">
					<h1>POS Login</h1>
					<p>Access the Point of Sale system for Caffe Lantai Boemi staff</p>
				</div>

				<form class="form-login" method="POST">
					<div class="form-group">
						<label for="user">User ID</label>
						<div class="input-with-icon">
							<i class="fas fa-user"></i>
							<input type="text" class="form-control" id="user" name="user"
								placeholder="Enter your user ID" autofocus required>
						</div>
					</div>

					<div class="form-group">
						<label for="pass">Password</label>
						<div class="input-with-icon">
							<i class="fas fa-lock"></i>
							<input type="password" class="form-control" id="pass" name="pass"
								placeholder="Enter your password" required>
						</div>
					</div>

					<button class="btn-login" name="proses" type="submit">
						<i class="fas fa-sign-in-alt"></i> SIGN IN TO DASHBOARD
					</button>

					<div class="forgot-link">
						<a href="#"><i class="fas fa-question-circle"></i> Forgot your password? Contact Manager</a>
					</div>
				</form>

				<div class="coffee-decoration">
					<i class="fas fa-mug-hot"></i>
				</div>
			</div>
		</div>
	</div>

	<!-- JavaScript for enhanced UX -->
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			// Form validation
			const form = document.querySelector('.form-login');
			const userInput = document.getElementById('user');
			const passInput = document.getElementById('pass');

			form.addEventListener('submit', function (e) {
				if (!userInput.value.trim() || !passInput.value.trim()) {
					e.preventDefault();
					alert('Please fill in both User ID and Password fields.');

					if (!userInput.value.trim()) {
						userInput.focus();
					} else {
						passInput.focus();
					}
				}
			});

			// Add focus effects
			const inputs = document.querySelectorAll('.form-control');
			inputs.forEach(input => {
				input.addEventListener('focus', function () {
					this.parentElement.parentElement.classList.add('focused');
				});

				input.addEventListener('blur', function () {
					this.parentElement.parentElement.classList.remove('focused');
				});
			});

			// Auto-capitalize first letter of username
			userInput.addEventListener('blur', function () {
				if (this.value) {
					this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1);
				}
			});
		});
	</script>
</body>

</html>