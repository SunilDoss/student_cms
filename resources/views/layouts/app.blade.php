<!doctype html>
<html>
<head>
	<meta charset="utf-8">
	<title>Student CMS</title>
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
	<style>
		.error { color: #dc3545; font-size: 0.875em; }
		.table th { white-space: nowrap; }
	</style>
</head>
<body>
	<nav class="navbar navbar-expand-lg navbar-light bg-light mb-3">
		<div class="container">
			<a class="navbar-brand" href="{{ route('students.index') }}">Student CMS</a>
			<ul class="navbar-nav">
				<li class="nav-item"><a class="nav-link" href="{{ route('students.index') }}">Students</a></li>
				<li class="nav-item"><a class="nav-link" href="{{ route('students.create') }}">Register</a></li>
				<li class="nav-item"><a class="nav-link" href="{{ route('courses.index') }}">Courses</a></li>
			</ul>
		</div>
	</nav>

	<div class="container">
		@if(session('success'))
			<div class="alert alert-success">{{ session('success') }}</div>
		@endif
		@yield('content')
	</div>

	@yield('scripts')
</body>
</html>
