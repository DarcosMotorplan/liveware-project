<div>
    <h1>Lista de Usuarios</h1>

    @if($users)
        @foreach($users as $user)
            <div class="user-card">
                <h3>{{ $user->name }}</h3>
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <button wire:click="editUser({{ $user->id }})" class="btn btn-warning">Editar</button>
            </div>
            <hr>
        @endforeach
    @else
        <p>No se encontraron usuarios.</p>
    @endif
</div>
