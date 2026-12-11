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
                    <option selected value="">Semestre</option>

                    @foreach ($semestres as $sem)
                        <option value="{{$sem}}">{{$sem}}</option>
                    @endforeach
                </select> 
            </div>
            
            <input type="submit" class="btn btn-primary col-auto" value="buscar">
        </div>
        
    </form>

    <br>
    <a href="{{ route('turmas-grad-concat',[$prefix,20271]) }}">Versão Concatenada</a>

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
