@extends('leiaute')


@section('titulo')

Criar telefone<br>

<a class="btn btn-dark" href="{{ route('telefone.index') }}">
Voltar
</a>

@endsection




@section('conteudo')


<form action="{{ route('telefone.store') }}" method="POST">

@csrf



<div class="mb-3">

<label class="form-label">
Aluno ID
</label>

<input 
type="number"
class="form-control"
name="aluno_id"
required>

</div>




<div class="mb-3">

<label class="form-label">
Descrição
</label>


<input 
type="text"
class="form-control"
name="descricao"
required>

</div>





<div class="mb-3">

<label class="form-label">
Número
</label>


<input 
type="text"
class="form-control"
name="numero"
required>

</div>




<button class="btn btn-primary">
Criar telefone
</button>


</form>


@endsection