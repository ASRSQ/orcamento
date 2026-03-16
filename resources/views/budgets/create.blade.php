@extends('layouts.app')

@section('content')

<div class="card shadow">

<div class="card-header">

<h4>Novo Orçamento</h4>

</div>

<div class="card-body">

<form method="POST" action="{{ route('budgets.store') }}" enctype="multipart/form-data">

@csrf

<div class="row">

<div class="col-md-6">

<label class="form-label">Cliente</label>

<select name="client_id" class="form-select" required>

@foreach($clients as $client)

<option value="{{ $client->id }}">
{{ $client->name }}
</option>

@endforeach

</select>

</div>

<div class="col-md-6">

<label class="form-label">Título</label>

<input type="text" name="title" class="form-control" required>

</div>

</div>

<br>

<div class="mb-3">

<label class="form-label">Descrição</label>

<textarea name="description" class="form-control"></textarea>

</div>

<div class="row">

<div class="col-md-4">

<label class="form-label">Data do Orçamento</label>

<input type="date" name="budget_date" class="form-control">

</div>

<div class="col-md-4">

<label class="form-label">Entrega Prevista</label>

<input type="date" name="delivery_date" class="form-control">

</div>

<div class="col-md-4">

<label class="form-label">Status</label>

<select name="status" class="form-select">

<option value="draft">Rascunho</option>
<option value="sent">Enviado</option>
<option value="approved">Aprovado</option>
<option value="rejected">Recusado</option>
<option value="in_production">Em Produção</option>
<option value="delivered">Entregue</option>

</select>

</div>

</div>

<hr>

<h5>Materiais</h5>

<div class="table-responsive">

<table class="table table-bordered" id="materials-table">

<thead class="table-light">

<tr>

<th>Material</th>
<th width="120">Quantidade</th>
<th width="150">Preço</th>
<th width="150">Total</th>
<th width="60"></th>

</tr>

</thead>

<tbody>

<tr>

<td>
<input type="text" name="materials[0][name]" class="form-control" required>
</td>

<td>
<input type="number" name="materials[0][quantity]" class="form-control" oninput="calculateRow(this)">
</td>

<td>
<input type="number" step="0.01" name="materials[0][unit_price]" class="form-control" oninput="calculateRow(this)">
</td>

<td>
<input type="text" name="materials[0][total]" class="form-control" readonly>
</td>

<td>
<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
</td>

</tr>

</tbody>

</table>

</div>

<button type="button" class="btn btn-outline-primary" onclick="addMaterial()">
+ Adicionar Material
</button>

<hr>

<div class="row">

<div class="col-md-4">

<label class="form-label">Mão de Obra</label>

<input type="number" step="0.01" name="labor_cost" id="labor_cost" class="form-control" oninput="calculateTotal()">

</div>

<div class="col-md-4">

<label class="form-label">Total do Orçamento</label>

<input type="text" id="total_budget" class="form-control" readonly>

</div>

</div>

<hr>

<div class="mb-3">

<label class="form-label">Fotos do Projeto</label>

<input type="file" name="images[]" class="form-control" multiple>

</div>

<button class="btn btn-success">

Salvar Orçamento

</button>

</form>

</div>

</div>

<script>

let materialIndex = 1;

function addMaterial(){

let table = document.querySelector('#materials-table tbody');

let row = table.insertRow();

row.innerHTML = `

<td>
<input type="text" name="materials[${materialIndex}][name]" class="form-control">
</td>

<td>
<input type="number" name="materials[${materialIndex}][quantity]" class="form-control" oninput="calculateRow(this)">
</td>

<td>
<input type="number" step="0.01" name="materials[${materialIndex}][unit_price]" class="form-control" oninput="calculateRow(this)">
</td>

<td>
<input type="text" name="materials[${materialIndex}][total]" class="form-control" readonly>
</td>

<td>
<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
</td>

`;

materialIndex++;

}

function removeRow(button){

button.closest('tr').remove();

calculateTotal();

}

function calculateRow(input){

let row = input.closest('tr');

let quantity = row.querySelector('[name*="[quantity]"]').value;

let price = row.querySelector('[name*="[unit_price]"]').value;

let totalField = row.querySelector('[name*="[total]"]');

let total = quantity * price;

if(!isNaN(total)){

totalField.value = total.toFixed(2);

}

calculateTotal();

}

function calculateTotal(){

let totals = document.querySelectorAll('[name*="[total]"]');

let materialsTotal = 0;

totals.forEach(function(field){

let value = parseFloat(field.value);

if(!isNaN(value)){

materialsTotal += value;

}

});

let labor = parseFloat(document.getElementById('labor_cost').value);

if(isNaN(labor)){
labor = 0;
}

let total = materialsTotal + labor;

document.getElementById('total_budget').value = total.toFixed(2);

}

</script>

@endsection