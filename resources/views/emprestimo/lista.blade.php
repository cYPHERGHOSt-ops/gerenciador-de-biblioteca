@extends('leiaute')


@section('titulo')

Gestão de empréstimos<br>

<a class="btn btn-light" href="{{ route('emprestimo.create') }}">
    Criar empréstimo
</a>

@endsection




@section('conteudo')


<form class="mb-3" method="GET" action="{{ route('emprestimo.search') }}">

<div class="input-group">


<input 
class="form-control"
name="filtro"
placeholder="Pesquisar..."
value="{{ $filtro ?? '' }}">


<button class="btn btn-primary">
Pesquisar
</button>


</div>


</form>





<table class="table table-striped table-sm">


<tr>

<th>ID</th>
<th>Aluno</th>
<th>Livro</th>
<th>Data empréstimo</th>
<th>Data devolução</th>
<th>Ações</th>

</tr>




@foreach($emprestimos as $emprestimo)


<tr>


<td>
{{ $emprestimo->id }}
</td>


<td>
{{ $emprestimo->aluno_id }}
</td>


<td>
{{ $emprestimo->livro_id }}
</td>


<td>
{{ $emprestimo->datahora }}
</td>


<td>
{{ $emprestimo->datahora_devolucao }}
</td>



<td>


<a 
class="btn btn-sm btn-secondary"
href="{{ route('emprestimo.view',$emprestimo->id) }}">
Editar
</a>



<a 
class="btn btn-sm btn-danger btn-excluir"
href="{{ route('emprestimo.destroy',$emprestimo->id) }}">
Excluir
</a>



</td>



</tr>


@endforeach



</table>



@endsection





@section('script')


<script>


document.addEventListener('DOMContentLoaded',function(){


document.querySelectorAll('.btn-excluir')
.forEach(function(botao){


botao.addEventListener('click',function(event){


if(!confirm('Excluir este empréstimo?'))
{
event.preventDefault();
}


});


});


});



</script>


@endsection