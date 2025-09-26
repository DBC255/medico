<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class MedicoController extends Controller
{
    public function index(){
        $medicos = Medico::all('nome', 'especialidade', 'crm');

        return response()->json($medicos);
    }

    public function store(Request $request){
        $medico = Medico::create([
        'nome' => $request->nome,
        'especialidade' => $request->especialidade,
        'crm' => $request->crm,
        'data_nascimento' => $request->data_nascimento,
        'cpf' => $request->cpf,
        'email' => $request->email,
        'telefone' => $request->telefone,
        'horarios_consultas' => $request->horarios_consultas
        ]);

        return response()->json($medico);
    }

    public function show($id){
        $medico = Medico::find($id);
        if(!$medico){
            return response()->json('medico não encontrado');
        }else{
            return response()->json($medico);
        }
    }

    public function update(Request $request){
        $medico = Medico::find($request->id);

        if(!$medico){
            return response()->json('medico não emcontrado');
        }

        if(isset($request->nome)){
            $medico->nome = $request->nome;
        }

        if(isset($request->especialidade)){
            $medico->especialidade = $request->especialidade;
        }

        if(isset($request->crm)){
            $medico->crm = $request->crm;
        }

        if(isset($request->data_nascimento)){
            $medico->data_nascimento = $request->data_nascimento;
        }

        if(isset($request->cpf)){
            $medico->cpf = $request->cpf;
        }

        if(isset($request->email)){
            $medico->email = $request->email;
        }

        if(isset($request->telefone)){
            $medico->telefone = $request->telefone;
        }

        if(isset($request->horarios_consultas)){
            $medico->horarios_consultas = $request->horarios_consultas;
        }
        
        $medico->update();

        return response()->json($medico);
    }

    public function delete($id){
        $medico = Medico::find($id);
        if(!$medico){
        return response()->json('medico não encontrado');
        }

        $medico->delete();
        
        return response()->json('medico deletado com sucesso');
        
    }

    public function especialista(Request $request){
        $medicos = Medico::where('especialidade',$request->especialidade)->get();

        if(!$medicos){
            return response()->json('medicos não encontrados');
        }

        return response()->json($medicos);

    }

    public function cpf(Request $request){
        $medicos = medico::where('cpf', $request->cpf)->get();

        if(!$medicos){
            return response()->json('medico(s) não encontrado(s)');
        }

        return response()->json($medicos);
    }
}
