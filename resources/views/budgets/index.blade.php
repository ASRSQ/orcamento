@extends('layouts.app')

@section('content')

<h1 class="mb-3">Orçamentos</h1>

<a href="{{ route('budgets.create') }}">
<button class="btn btn-primary">Novo Orçamento</button>
</a>

<br><br>

<div class="table-responsive">

<table class="table table-bordered table-striped table-hover">

<tr>

<th>ID</th>
<th>Cliente</th>
<th>Título</th>
<th>Total</th>
<th>Status</th>
<th>Ações</th>

</tr>

@foreach($budgets as $budget)

<tr>

<td>{{ $budget->id }}</td>

<td>{{ $budget->client->name }}</td>

<td>{{ $budget->title }}</td>

<td>R$ {{ number_format($budget->total_cost,2,',','.') }}</td>

<td>
<span class="badge bg-secondary">
{{ $budget->status }}
</span>
</td>

<td>

<a href="{{ route('budgets.show',$budget->id) }}" class="btn btn-sm btn-info">
Ver
</a>

<a href="{{ route('budgets.edit',$budget->id) }}" class="btn btn-sm btn-warning">
Editar
</a>

<form action="{{ route('budgets.destroy',$budget->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger"
onclick="return confirm('Deseja excluir este orçamento?')">

Excluir

</button>

</form>

</td>

</tr>

@endforeach

</table>

</div>

@endsection