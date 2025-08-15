<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $game->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Detalhes do Jogo</h1>
        <a href="/games" class="btn btn-secondary">Voltar para a Lista</a>
    </div>

    <div class="card mb-4">
        <div class="row g-0">
    
                <div class="card-body">
                    <h5 class="card-title">{{ $game->nome }}</h5>
                    <p class="card-title">{{ $game->descricao }}</p>

                    <p class="card-text"><strong>Preço:</strong> R$ {{ number_format($game->price, 2, ',', '.') }}</p>
                    <p class="card-text"><small class="text-muted">Criado em: {{ $game->created_at->format('d/m/Y H:i') }}</small></p>
                    <p class="card-text"><small class="text-muted">Última atualização: {{ $game->updated_at->format('d/m/Y H:i') }}</small></p>

  <div class="mt-4">
                        <a href="{{ route('games.edit', $game->id) }}" class="btn btn-warning">Editar</a>
                        
                        <form action="{{ route('games.destroy', $game->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir este jogo?')">Excluir</button>
                        </form>
                    </div> 
            </div>
        </div>
    </div>
</div>

</body>
</html>