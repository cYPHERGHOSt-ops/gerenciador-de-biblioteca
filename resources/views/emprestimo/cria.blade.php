@extends('leiaute')

@section('titulo')
    Criar novo empréstimo<br>

    <a class="btn btn-dark" href="{{ route('emprestimo.index') }}">
        Voltar
    </a>
@endsection


@section('conteudo')

<form action="{{ route('emprestimo.store') }}" method="POST">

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
Livro ID
</label>

<input 
type="number"
class="form-control"
name="livro_id"
required>

</div>



<div class="mb-3">

<label class="form-label">
Data empréstimo
</label>

<input 
type="date"
class="form-control"
name="data_emprestimo"
required>

</div>



<div class="mb-3">

<label class="form-label">
Data devolução
</label>

<input 
type="date"
class="form-control"
name="data_devolucao"
required>

</div>



<button class="btn btn-primary">
Criar empréstimo
</button>


</form>


@endsection