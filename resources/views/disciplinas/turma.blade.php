@extends('main')

@section('content')

<div class="card">
    <div class="card-header">
        <b> {{ $prefix }} </b>
    </div>
    
    <form action="{{ route('turmas-grad',$prefix) }}" method="GET">
        <div class="row m-1">
            <div class="col-md-2">
                <select class="form-control col-auto" name="semestre">
                    @foreach ($semestres as $sem)
                        <option value="{{$sem}}" @selected($sem == $semestre)>{{$sem}}</option>
                    @endforeach
                </select> 
            </div>
            
            <input type="submit" class="btn btn-primary col-auto" value="buscar">
        </div>
        
    </form>

    <div class="m-1">
        Semestre: <b>{{ $semestre }}</b> |
        <a href="{{ route('turmas-grad-concat', [$prefix, $semestre]) }}">Versão Concatenada</a> |
        <a href="{{ route('turmas-grad-xlsx', [$prefix, 'semestre' => $semestre]) }}">Baixar planilha (.xlsx)</a> |
        <a href="{{ route('turmas-grad-txt', [$prefix, 'semestre' => $semestre]) }}">Baixar versão concatenada (.txt)</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th scope="col">Disciplina</th>
                    <th scope="col">Turma</th>
                    <th scope="col">Nome</th>
                    <th scope="col">Horário</th>
                    <th scope="col">Professor(a)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($turmas as $turma)
                    <tr>
                        <td>{{ $turma['coddis'] }} </td>
                        <td>{{ $turma['codtur'] }} </td>
                        <td>{{ $turma['nomdis']}} </td>
                        <td>{{ $turma['horario'] }} </td>
                        <td>{{ $turma['nompes'] }} </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
