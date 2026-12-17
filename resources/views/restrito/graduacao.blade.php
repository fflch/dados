@extends('main')
@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/restrito.css') }}">
@endsection
@section('content')

<ul class="list-group">
    @component('components.restrito-painel')
        @slot('titulo')Conclusão e Evasão por habilitação @endslot 
        @slot('nome')evs @endslot 
        @slot('form')
            <form action="{{ route('evasao-gr') }}" method="GET">
                <div class="row">
                    <div class="col-md-1">
                        <label><b>Filtrar por:</b></label>
                    </div>     
                    <div class="col-md-2">
                                        <label for="form_curso">Curso:<br/>
                            </label><select class="form-control" name="curso" id="form_curso" required>
                                @foreach ($cursos as $cod => $nom)
                                    <option value="{{ $cod }}"> {{$nom}}</option>
                                @endforeach
                            </select>
                        <div class="row">
                            <div id="filtro_inievs" class="col">
                                <label for="form_inievs">Início do Período (Ano)
                                </label><input type="number" class="form-control " name="inievs" id="form_inievs" required/>
                            </div>
                            <div id="filtro_fimevs" class="col">
                                <label for="form_fimevs">Fim do Período (Ano)
                                </label><input type="number" class="form-control " name="fimevs" id="form_fimevs" required/>
                            </div>
                       </div>
                    </div>
                    <div class="col-md-3"><button type="submit" class="btn btn-primary">Baixar</button></div>
                </div>
                <br>
                <span>* A coluna "evasão da habilitação" contabiliza qualquer tipo de encerramento sem conclusão de uma habilitação. Portanto, são computadas tanto aquelas habilitações que foram canceladas em evasões do curso quanto aquelas que foram preteridas em transferências entre habilitações.</span>
                <br>
                <span>*O arquivo pode demorar a ser baixado.</span>
            </form>
        @endslot 
    @endcomponent
    @component('components.restrito-painel')
        @slot('titulo')Planilha Estagiários @endslot 
        @slot('nome')Estagiarios @endslot 
        @slot('form')
            <form action="{{ route('estagiarios') }}" method="GET">
                <div class="row">
                    <div class="col-md-1">
                        <label><b>Filtrar por:</b></label>
                    </div>     
                    <div class="col-md-2" id="ano">
                        <select class="form-control" name="ano">
                            <option selected value="">Ano</option>
                            @for($ano = date('Y'); $ano >= 2000; $ano--)
                                <option value="{{$ano}}" @if(request()->ano == $ano) selected @endif>{{$ano}}</option>
                            @endfor
                        </select>                        
                    </div>                                   
                    <div class="col-md-3"><button type="submit" class="btn btn-primary">Baixar</button></div>
                </div>
                <br>
                <span>*O arquivo pode demorar a ser baixado.</span>
            </form>
        @endslot 
    @endcomponent

</ul>

@endsection