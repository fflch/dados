@extends('pedidos')
@section('content')
    <div class="row d-flex flex-column align-items-center">
        <h1>Gerar Solicitação de Dados</h1>

        @if(!config('pedidos.habilitado'))
            <div class="alert alert-warning w-50 text-center">
                <i class="fas fa-tools"></i>
                Funcionalidade em implementação. Em breve será possível cadastrar pedidos.
            </div>
        @endif

        <form action="/pedidos" method="post" class="w-50">
            @csrf
            <fieldset @disabled(!config('pedidos.habilitado'))>
                @include('pedido.partials.form')
            </fieldset>
        </form>
    </div>
@endsection('content')
