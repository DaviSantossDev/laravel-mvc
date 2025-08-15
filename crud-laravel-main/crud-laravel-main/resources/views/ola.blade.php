<h1> Título página </h1>
<b>Blah vlah</b>
@if($logado)
    {{$username}}
@endif

<ul>
@foreach($filmes as $filme)
    <li>{{$filme}}</li>

@endforeach
</ul>
