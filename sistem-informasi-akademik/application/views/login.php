<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<title><?php echo $title; ?></title>
	<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap-3.3.1/css/bootstrap.min.css')?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/bootstrap-3.3.1/css/bootstrap-theme.min.css')?>">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/style.css')?>">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
	<script src="<?php echo base_url('assets/js/jquery-2.1.1.min.js')?>"></script>
	<script src="<?php echo base_url('assets/bootstrap-3.3.1/js/bootstrap.min.js')?>"></script>
	<style>
		body.login-body {
			background: url('<?php echo base_url("backroundlogin.png"); ?>') no-repeat center center fixed;
			background-size: cover;
			font-family: 'Inter', sans-serif;
			height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			margin: 0;
		}
		.login-container {
			width: 100%;
			max-width: 400px;
			padding: 15px;
			margin: 0 auto;
		}
		.glass-panel {
			background: rgba(255, 255, 255, 0.5); /* Kurangi transparansi agar lebih nampak */
			backdrop-filter: blur(12px);
			-webkit-backdrop-filter: blur(12px);
			border: 1px solid rgba(255, 255, 255, 0.7);
			border-radius: 20px;
			padding: 30px 35px 35px; /* Mengurangi padding vertikal */
			box-shadow: 0 15px 35px 0 rgba(0, 0, 0, 0.15);
			text-align: center;
		}
		.login-logo {
			max-width: 120px; /* Ukuran logo sedikit dikecilkan */
			margin-bottom: 15px; /* Kurangi jarak bawah logo */
			height: auto;
		}
		.login-header h3 {
			color: #2c3e50; /* Warna gelap agar kontras dengan background cerah */
			font-weight: 600;
			margin-top: 0;
			margin-bottom: 20px; /* Kurangi jarak bawah judul */
			font-size: 22px; /* Ukuran font disesuaikan */
			letter-spacing: 0.5px;
		}
		.glass-panel .form-control {
			background: rgba(255, 255, 255, 0.75);
			border: 1px solid rgba(255, 255, 255, 0.9);
			color: #333;
			border-radius: 12px;
			height: 45px; /* Tinggi input dikecilkan */
			margin-bottom: 15px; /* Jarak antar input dikecilkan */
			box-shadow: inset 0 1px 3px rgba(0,0,0,0.05);
			transition: all 0.3s ease;
			font-size: 14px;
		}
		.glass-panel .form-control::-webkit-input-placeholder { color: #777; }
		.glass-panel .form-control:-moz-placeholder { color: #777; }
		.glass-panel .form-control::-moz-placeholder { color: #777; }
		.glass-panel .form-control:-ms-input-placeholder { color: #777; }
		
		.glass-panel .form-control:focus {
			background: #ffffff;
			border-color: #3498db;
			box-shadow: 0 0 10px rgba(52, 152, 219, 0.3);
			color: #333;
			outline: none;
		}
		.btn-glass {
			background: linear-gradient(135deg, #3498db, #2980b9); /* Warna tombol yang solid dan kontras */
			border: none;
			color: #fff;
			font-weight: 600;
			border-radius: 12px;
			height: 45px; /* Tinggi tombol disamakan dengan input */
			width: 100%;
			font-size: 15px;
			letter-spacing: 1px;
			transition: all 0.3s ease;
			text-transform: uppercase;
			box-shadow: 0 4px 15px rgba(41, 128, 185, 0.3);
		}
		.btn-glass:hover {
			background: linear-gradient(135deg, #2980b9, #1f618d);
			color: #fff;
			transform: translateY(-2px);
			box-shadow: 0 8px 20px rgba(41, 128, 185, 0.4);
		}
		.alert-glass {
			background: rgba(220, 53, 69, 0.9);
			color: #fff;
			border: none;
			border-radius: 12px;
			backdrop-filter: blur(5px);
		}
		.alert-glass .close {
			color: #fff;
			opacity: 1;
			text-shadow: none;
		}
		
		/* Gaya khusus untuk toggle password */
		.password-container {
			position: relative;
		}
		.password-input {
			padding-right: 40px !important; /* Ruang untuk icon mata */
		}
		.toggle-password {
			position: absolute;
			right: 15px;
			top: 15px; /* Vertically centered for 45px height (45-15)/2 */
			cursor: pointer;
			color: #777;
			font-size: 16px;
			transition: color 0.3s;
		}
		.toggle-password:hover {
			color: #333;
		}
		
		/* Gaya untuk teks copyright */
		.copyright-text {
			margin-top: 25px;
			font-size: 11px;
			color: #666; /* Warna abu-abu gelap agar tetap profesional dan tidak mencolok */
			text-align: center;
			letter-spacing: 0.5px;
		}
	</style>
</head>
<body class="login-body">
	<div class="login-container">
		<?php
			 $msg = $this->session->flashdata('admin_login_msg');
		?>
		<?php if(!empty($msg)): ?>
		<div class="alert alert-glass alert-dismissible" role="alert">
			<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
			<strong>Error!</strong> <?php echo $msg;?>
		</div>
		<?php endif; ?>
		
		<div class="glass-panel">
			<!-- Tambahkan Logo Disini -->
			<img src="<?php echo base_url('assets/images/logo-default.png'); ?>" alt="Logo" class="login-logo">
			<div class="login-header"><h3>Welcome Back</h3></div>
			<form role="form" action="<?php echo site_url("login/auth") ?>" method="POST">
				<div class="form-group">
					<input class="form-control" placeholder="Username" name="username" type="text" autofocus required>
				</div>
				<div class="form-group password-container">
					<input class="form-control password-input" id="password" placeholder="Password" name="password" type="password" required>
					<span class="glyphicon glyphicon-eye-open toggle-password"></span>
				</div>
				<div class="form-group" style="margin-bottom: 0;">
					<button type="submit" class="btn btn-glass">Login</button>
				</div>
			</form>
			<div class="copyright-text">
				&copy; 2026 Rizq Saifullah &bull; All Rights Reserved
			</div>
		</div>
	</div>
	
	<script>
		$(document).ready(function() {
			$('.toggle-password').click(function() {
				$(this).toggleClass('glyphicon-eye-open glyphicon-eye-close');
				var input = $("#password");
				if (input.attr("type") === "password") {
					input.attr("type", "text");
				} else {
					input.attr("type", "password");
				}
			});
		});
	</script>
</body>
</html>