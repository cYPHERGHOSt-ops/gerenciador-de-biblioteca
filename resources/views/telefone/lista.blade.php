@extends('leiaute')


@section('titulo')

Gestão de telefones<br>


<a class="btn btn-light" href="{{ route('telefone.create') }}">
Criar telefone
</a>


@endsection




@section('conteudo')


<form method="GET" action="{{ route('telefone.search') }}" class="mb-3">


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
<th>Descrição</th>
<th>Número</th>
<th>Ações</th>

</tr>




@foreach($telefones as $telefone)


<tr>


<td>
{{ $telefone->id }}
</td>


<td>
{{ $telefone->aluno_id }}
</td>


<td>
{{ $telefone->descricao }}
</td>


<td>
{{ $telefone->numero }}
</td>



<td>


<a class="btn btn-sm btn-secondary"
href="{{ route('telefone.view',$telefone->id) }}">
Editar
</a>



<a class="btn btn-sm btn-danger btn-excluir"
href="{{ route('telefone.destroy',$telefone->id) }}">
Excluir
</a>



</td>


</tr>



@endforeach



</table>



@endsection




@section('script')

<script>

document.querySelectorAll('.btn-excluir')
.forEach(botao=>{

botao.onclick=function(){

return confirm('Excluir telefone?');

}

});

</script>

@endsection