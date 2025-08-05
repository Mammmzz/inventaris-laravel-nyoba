<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Inventaris Kantor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('inventaris.index') }}">Inventaris Kantor</a>
  </div>
</nav>
  
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            @yield('content')
        </div>
    </div>
</div>
   
</body>
</html>
