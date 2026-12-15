<tr>
    <td>
        @foreach(@config('laravel-fflch-stepper.steps') as $step => $detalhes)
            @if($step == $pedido->status)
                {!! $detalhes['icon'] !!}
            @endif
        @endforeach
    </td>

    <td>{{ $pedido->user?->name }}</td>

    <td class="text-break">{{ $pedido->assunto }}</td>

    <td class="text-break">{{ $pedido->descricao }}</td>
    
    @can('admin')
    <td class="text-center w-1">
        <a href="pedidos/{{ $pedido->id }}/edit">
            <button class="btn btn-info" name="btn-editar"><i class="fas fa-pen"></i></button>
        </a>
    </td>
    
    <td class="text-center w-1">
        <form action="pedidos/{{ $pedido->id }}" method="post">
            @csrf
            @method('delete')
            <button class="btn btn-danger" name="btn-apagar" type="submit" onclick="return confirm('Você tem certeza que quer apagar essa solicitação?')"><i class="fas fa-trash"></i></button>
        </form>
    </td>
    
    @endcan
    
    <td class="text-center w-1">
        <a href="pedidos/{{ $pedido->id }}">
            <button class="btn btn-primary" name="btn-visualizar"><i class="fas fa-eye"></i></button>
        </a>
    </td>
</tr>