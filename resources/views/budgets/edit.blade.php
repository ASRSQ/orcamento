@extends('layouts.app')

@section('content')

<h1>Editar Orçamento</h1>

<form method="POST" action="{{ route('budgets.update',$budget->id) }}" enctype="multipart/form-data">

@csrf
@method('PUT')

<h3>Cliente</h3>

<select name="client_id">

@foreach($clients as $client)

<option value="{{ $client->id }}" 
@if($budget->client_id == $client->id) selected @endif>

{{ $client->name }}

</option>

@endforeach

</select>

<br><br>

<h3>Informações do Projeto</h3>

<label>Título</label>

<br>

<input type="text" name="title" value="{{ $budget->title }}">

<br><br>

<label>Descrição</label>

<br>

<textarea name="description">{{ $budget->description }}</textarea>

<br><br>

<label>Status</label>

<br>

<select name="status">

<option value="draft" @if($budget->status=='draft') selected @endif>Rascunho</option>
<option value="sent" @if($budget->status=='sent') selected @endif>Enviado</option>
<option value="approved" @if($budget->status=='approved') selected @endif>Aprovado</option>
<option value="rejected" @if($budget->status=='rejected') selected @endif>Recusado</option>
<option value="in_production" @if($budget->status=='in_production') selected @endif>Em Produção</option>
<option value="delivered" @if($budget->status=='delivered') selected @endif>Entregue</option>

</select>

<br><br>

<label>Data do Orçamento</label>

<br>

<input type="date" name="budget_date" value="{{ $budget->budget_date }}">

<br><br>

<label>Data Prevista de Entrega</label>

<br>

<input type="date" name="delivery_date" value="{{ $budget->delivery_date }}">

<br><br>

<h3>Mão de Obra</h3>

<input type="number" step="0.01" name="labor_cost" value="{{ $budget->labor_cost }}">

<br><br>

<h3>Fotos do Projeto</h3>

<input type="file" name="images[]" multiple>

<br><br>

<button>

Atualizar Orçamento

</button>

</form>

@endsection