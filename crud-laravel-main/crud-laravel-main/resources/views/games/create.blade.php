<div>
    <form action="/games" method="post">
        @csrf
        <input name="nome">
        <input name="preco" type="number">
        <input name="descricao" >
        <button type="submit">Criar</button>
    </form>
</div>
