<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<style>

body{
font-family: DejaVu Sans;
font-size:14px;
}

h1{
text-align:center;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table, th, td{
border:1px solid #000;
}

th, td{
padding:8px;
text-align:left;
}

.total{
margin-top:15px;
font-size:16px;
font-weight:bold;
}

.images{
margin-top:30px;
}

.images img{
width:250px;
margin:10px;
}

</style>

</head>

<body>

<h1>Orçamento</h1>

<p><strong>Cliente:</strong> {{ $budget->client->name }}</p>

<p><strong>Título:</strong> {{ $budget->title }}</p>

<p><strong>Descrição:</strong> {{ $budget->description }}</p>

<p><strong>Data do orçamento:</strong> {{ $budget->budget_date }}</p>

<p><strong>Entrega prevista:</strong> {{ $budget->delivery_date }}</p>

<h3>Materiais</h3>

<table>

<tr>

<th>Material</th>
<th>Quantidade</th>
<th>Preço</th>
<th>Total</th>

</tr>

@foreach($budget->materials as $material)

<tr>

<td>{{ $material->name }}</td>
<td>{{ $material->quantity }}</td>
<td>R$ {{ number_format($material->unit_price,2,',','.') }}</td>
<td>R$ {{ number_format($material->total_price,2,',','.') }}</td>

</tr>

@endforeach

</table>

<p class="total">

Total Materiais: R$ {{ number_format($budget->materials_cost,2,',','.') }}

</p>

<p class="total">

Mão de obra: R$ {{ number_format($budget->labor_cost,2,',','.') }}

</p>

<p class="total">

TOTAL: R$ {{ number_format($budget->total_cost,2,',','.') }}

</p>


@if($budget->images->count())

<div class="images">

<h3>Fotos do Projeto</h3>

@foreach($budget->images as $image)

<img src="{{ public_path('storage/'.$image->image_path) }}">

@endforeach

</div>

@endif

</body>

</html>