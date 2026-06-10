<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Telefone;


class TelefoneController extends Controller
{


    public function index()
    {

        $telefones = Telefone::all();


        return view('telefone.lista',
        [
            'telefones'=>$telefones,
            'filtro'=>''
        ]);

    }




    public function create()
    {
        return view('telefone.cria');
    }






    public function store(Request $request)
    {

        try {


            $telefone = new Telefone();


            $telefone->aluno_id = $request->input('aluno_id');
            $telefone->descricao = $request->input('descricao');
            $telefone->numero = $request->input('numero');


            $telefone->save();



            session()->flash('msg','Armazenado com sucesso!');


            return redirect()->route('telefone.index');



        }catch(\Exception $e){


            session()->flash('erro',$e->getMessage());


            return redirect()->route('telefone.create');

        }

    }







    public function view($id)
    {

        $telefone = Telefone::find($id);



        return view('telefone.visualizar',
        [
            'telefone'=>$telefone
        ]);

    }







    public function update(Request $request,$id)
    {


        $telefone = Telefone::find($id);



        $telefone->aluno_id = $request->input('aluno_id');

        $telefone->descricao = $request->input('descricao');

        $telefone->numero = $request->input('numero');



        $telefone->save();



        session()->flash('msg','Atualizado com sucesso!');


        return redirect()->route('telefone.index');

    }








    public function destroy($id)
    {


        $telefone = Telefone::find($id);


        $telefone->delete();



        session()->flash('msg','Registro excluído!');


        return redirect()->route('telefone.index');

    }







    public function search(Request $request)
    {


        $filtro = trim((string)$request->input('filtro',''));



        $telefones = Telefone::where('numero','like',"%{$filtro}%")
        ->orderBy('id')
        ->get();



        return view('telefone.lista',
        [
            'telefones'=>$telefones,
            'filtro'=>$filtro
        ]);

    }



}