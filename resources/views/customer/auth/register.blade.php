<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Laravel Shop :: Customer Register</title>
	<!-- Google Font: Source Sans Pro -->
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<!-- Font Awesome -->
	<link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
	<!-- Theme style -->
	<link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
	<link rel="stylesheet" href="{{ asset('admin-assets/css/css/custom.css') }}">
</head>
<body class="hold-transition login-page">
	<div class="login-box">
		<div class="card card-outline card-success">
			<div class="card-header text-center">
				<a href="#" class="h3"><b>Customer Register</b></a>
			</div>
			<div class="card-body">
				<p class="login-box-msg">Create your account</p>

				<form action="{{ route('customer.register') }}" method="POST">
					@csrf

					<div class="input-group mb-3">
						<input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Full Name" value="{{ old('name') }}" required>
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-user"></span>
							</div>
						</div>
						@error('name')
						<p class="invalid-feedback">{{ $message }}</p>
						@enderror
					</div>

					<div class="input-group mb-3">
						<input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required>
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-envelope"></span>
							</div>
						</div>
						@error('email')
						<p class="invalid-feedback">{{ $message }}</p>
						@enderror
					</div>

					<div class="input-group mb-3">
						<input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-lock"></span>
							</div>
						</div>
						@error('password')
						<p class="invalid-feedback">{{ $message }}</p>
						@enderror
					</div>

					<div class="input-group mb-3">
						<input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
						<div class="input-group-append">
							<div class="input-group-text">
								<span class="fas fa-lock"></span>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-6">
							<a href="{{ route('customer.login') }}" class="btn btn-outline-success btn-block">Login</a>
						</div>
