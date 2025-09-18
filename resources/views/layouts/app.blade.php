<!DOCTYPE html>
<html>
<head>
    <h1>Midterm Exam</h1>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Inventory</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
      <li class="nav-item">Home</li>
        <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Books</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('authorss.index') }}">Authors</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>
        <li class="nav-item">About</li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
