<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Sistema de Orçamento</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f4f6f9;
}

.navbar-brand{
font-weight:bold;
}

.card{
border-radius:12px;
}

.gallery img{
border-radius:8px;
transition:0.2s;
}

.gallery img:hover{
transform:scale(1.05);
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand" href="{{ route('budgets.index') }}">
🪚 Marcenaria Orçamentos
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="menu">

<ul class="navbar-nav ms-auto">

<li class="nav-item">

<a class="nav-link" href="{{ route('budgets.index') }}">
Orçamentos
</a>

</li>

<li class="nav-item">

<a class="nav-link" href="{{ route('budgets.create') }}">
Novo Orçamento
</a>

</li>

</ul>

</div>

</div>

</nav>

<div class="container mt-4">

@yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>