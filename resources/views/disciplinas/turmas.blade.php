@extends('main')

@section('content')

<div class="card">
  <div class="card-header">
    <b> Disciplinas/Turmas oferecidas </b>
  </div>

  <div class="card-body">
    <ul>
      @foreach ($departamentos as $sigla => $nome)
        <li><a href="{{ route('turmas-grad', $sigla) }}">{{ $nome }}</a></li>
      @endforeach
    </ul>

    <hr>
    <b>Baixar todos os departamentos</b>
    <form method="GET" class="form-inline mt-2">
      <select class="form-control mr-2" name="semestre">
        @foreach ($semestres as $sem)
          <option value="{{ $sem }}">{{ $sem }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-success mr-2" formaction="{{ route('turmas-todos-xlsx') }}">
        Planilha (.xlsx) – uma aba por departamento
      </button>
      <button type="submit" class="btn btn-secondary" formaction="{{ route('turmas-todos-txt') }}">
        Versão concatenada (.txt)
      </button>
    </form>
  </div>
</div>

@endsection
