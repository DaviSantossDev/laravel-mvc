<div>
<a href="/games/create">Criar</a>
    @foreach($games as $game)
        <p>{{$game->nome}}</p>
        <p>{{$game->preco}}</p>
        <a href="/games/{{ $game->id }}"> Detalhes </a>
    @endforeach
</div>
