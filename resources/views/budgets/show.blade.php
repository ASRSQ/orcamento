@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header d-flex justify-content-between align-items-center">

<h4 class="mb-0">Orçamento #{{ $budget->id }}</h4>

<div>

<a href="{{ route('budgets.pdf',$budget->id) }}" class="btn btn-outline-primary btn-sm">
Baixar PDF
</a>

<a href="{{ route('budgets.pdfImages',$budget->id) }}" class="btn btn-outline-success btn-sm">
PDF com Imagens
</a>

<a href="{{ route('budgets.edit',$budget->id) }}" class="btn btn-warning btn-sm">
Editar
</a>

</div>

</div>

<div class="card-body">

<h5>Cliente</h5>
<p>{{ $budget->client->name }}</p>

<h5>Título</h5>
<p>{{ $budget->title }}</p>

<h5>Descrição</h5>
<p>{{ $budget->description }}</p>

<div class="row">

<div class="col-md-4">
<h6>Status</h6>
<span class="badge bg-secondary">{{ $budget->status }}</span>
</div>

<div class="col-md-4">
<h6>Data do Orçamento</h6>
{{ $budget->budget_date }}
</div>

<div class="col-md-4">
<h6>Entrega Prevista</h6>
{{ $budget->delivery_date }}
</div>

</div>

<hr>

<h5>Materiais</h5>

<div class="table-responsive">

<table class="table table-bordered">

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

</div>

<h6>Total Materiais</h6>
<p><strong>R$ {{ number_format($budget->materials_cost,2,',','.') }}</strong></p>

<h6>Mão de obra</h6>
<p>R$ {{ number_format($budget->labor_cost,2,',','.') }}</p>

<h4>Total do Orçamento</h4>
<p class="fs-4 text-success">
<strong>R$ {{ number_format($budget->total_cost,2,',','.') }}</strong>
</p>

<hr>

<h5>Fotos do Projeto</h5>

<div class="row">

@foreach($budget->images as $index => $image)

<div class="col-md-3 col-6 mb-3">

<img 
src="{{ asset('storage/'.$image->image_path) }}"
class="img-fluid rounded gallery-img"
style="cursor:pointer"
onclick="openViewer({{ $index }})">

</div>

@endforeach

</div>

</div>

</div>


<!-- Visualizador de imagem -->

<div id="imageViewer" style="
display:none;
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:black;
justify-content:center;
align-items:center;
flex-direction:column;
z-index:999;
">

<button onclick="closeViewer()" style="
position:absolute;
top:20px;
right:30px;
font-size:30px;
color:white;
background:none;
border:none;
cursor:pointer;
">✕</button>

<img id="viewerImage" style="max-width:90%; max-height:80%;">

<div style="margin-top:20px;">

<button class="btn btn-light" onclick="prevImage()">⬅</button>
<button class="btn btn-light" onclick="nextImage()">➡</button>

</div>

</div>

<script>

let images = [];

document.querySelectorAll('.gallery-img').forEach(img => {
images.push(img.src);
});

let currentIndex = 0;

function openViewer(index){

currentIndex = index;

document.getElementById('viewerImage').src = images[index];

document.getElementById('imageViewer').style.display = "flex";

}

function closeViewer(){

document.getElementById('imageViewer').style.display = "none";

}

function nextImage(){

currentIndex++;

if(currentIndex >= images.length){
currentIndex = 0;
}

document.getElementById('viewerImage').src = images[currentIndex];

}

function prevImage(){

currentIndex--;

if(currentIndex < 0){
currentIndex = images.length - 1;
}

document.getElementById('viewerImage').src = images[currentIndex];

}

</script>

@endsection