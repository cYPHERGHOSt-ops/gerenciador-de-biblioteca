@extends('leiaute')


@section('titulo')

Visualizar telefone<br>

<a class="btn btn-dark" href="{{ route('telefone.index') }}">
Voltar
</a>


@endsection





@section('conteudo')


<form 
action="{{ route('telefone.update',['id'=>$telefone->id]) }}"
method="POST">


@csrf





<div class="mb-3">

<label class="form-label">
Aluno ID
</label>


<input
type="number"
class="form-control"
name="aluno_id"
value="{{ $telefone->aluno_id }}"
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
value="{{ $telefone->descricao }}"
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
value="{{ $telefone->numero }}"
required>

</div>






<button class="btn btn-primary">
Atualizar telefone
</button>



</form>


@endsection