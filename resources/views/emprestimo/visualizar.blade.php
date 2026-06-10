@extends('leiaute')



@section('titulo')

Visualizar empréstimo<br>


<a class="btn btn-dark" href="{{ route('emprestimo.index') }}">
Voltar
</a>


@endsection





@section('conteudo')



<form 
action="{{ route('emprestimo.update',['id'=>$emprestimo->id]) }}"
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

value="{{ old('aluno_id',$emprestimo->aluno_id) }}"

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

value="{{ old('livro_id',$emprestimo->livro_id) }}"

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

value="{{ old('data_emprestimo',$emprestimo->datahora) }}"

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

value="{{ old('data_devolucao',$emprestimo->datahora_devolucao) }}"

required>


</div>






<button class="btn btn-primary">

Atualizar empréstimo

</button>



</form>




@endsection