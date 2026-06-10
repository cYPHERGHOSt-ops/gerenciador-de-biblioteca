<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emprestimo;


class EmprestimoController extends Controller
{


    public function index()
    {

        $emprestimos = Emprestimo::all();


        return view('emprestimo.lista',
        [
            'emprestimos'=>$emprestimos,
            'filtro'=>''
        ]);

    }



    public function create()
    {
        return view('emprestimo.cria');
    }




    public function store(Request $request)
    {

        try {


            $emprestimo = new Emprestimo();


            $emprestimo->aluno_id = $request->input('aluno_id');

            $emprestimo->livro_id = $request->input('livro_id');


            // nomes do banco
            $emprestimo->datahora = $request->input('data_emprestimo');

            $emprestimo->datahora_devolucao = $request->input('data_devolucao');


            $emprestimo->save();



            session()->flash('msg','Armazenado com sucesso!');


            return redirect()->route('emprestimo.index');



        } catch(\Exception $e){


            session()->flash('erro',$e->getMessage());


            return redirect()->route('emprestimo.create');

        }

    }






    public function view($id)
    {

        $emprestimo = Emprestimo::find($id);


        return view('emprestimo.visualizar',
        [
            'emprestimo'=>$emprestimo
        ]);

    }







    public function update(Request $request,$id)
    {


        $emprestimo = Emprestimo::find($id);



        $emprestimo->aluno_id = $request->input('aluno_id');

        $emprestimo->livro_id = $request->input('livro_id');


        $emprestimo->datahora = $request->input('data_emprestimo');

        $emprestimo->datahora_devolucao = $request->input('data_devolucao');



        $emprestimo->save();



        session()->flash('msg','Atualizado com sucesso!');


        return redirect()->route('emprestimo.index');

    }







    public function destroy($id)
    {


        $emprestimo = Emprestimo::find($id);


        $emprestimo->delete();



        session()->flash('msg','Registro excluído!');


        return redirect()->route('emprestimo.index');

    }







    public function search(Request $request)
    {


        $filtro = trim((string)$request->input('filtro',''));



        $emprestimos = Emprestimo::where('id','like',"%{$filtro}%")
        ->orderBy('id')
        ->get();




        return view('emprestimo.lista',
        [
            'emprestimos'=>$emprestimos,
            'filtro'=>$filtro
        ]);

    }


}