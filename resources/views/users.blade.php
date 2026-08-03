@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
<div class="grid-toolbar">
    <h1 class="page-title" style="margin-bottom:0;"><i class="fa-solid fa-users"></i> Usuários</h1>

    <div style="display:flex; gap:0.75rem; align-items:center; flex:1; justify-content:flex-end; flex-wrap:wrap;" class="search-and-count">
        <span class="count-badge"><i class="fa-solid fa-user-group"></i> {{ $users->count() }} {{ $users->count() === 1 ? 'usuário' : 'usuários' }}</span>

        <div class="search-bar-wrap">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" id="userSearchInput" placeholder="Buscar por nome ou e-mail...">
            <button type="button" class="clear-search" aria-label="Limpar busca"><i class="fa-solid fa-xmark"></i></button>
        </div>
    </div>
</div>

<div class="panel list-panel">
    @if ($users->count())
        <ul class="simple-list" id="userList">
            @foreach ($users as $user)
                <li data-search="{{ strtolower($user->name . ' ' . $user->email) }}">
                    <div style="display:flex; align-items:center; gap:0.85rem;">
                        @if($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}"
                                 style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--color-gold);">
                        @else
                            <span class="avatar-placeholder" style="width:42px;height:42px;border-radius:50%;background:var(--color-primary);color:#fff;display:flex;align-items:center;justify-content:center;">
                                <i class="fa-solid fa-user"></i>
                            </span>
                        @endif
                        <div>
                            <div class="list-user-name">{{ $user->name }}</div>
                            <div class="list-user-email">{{ $user->email }}</div>
                        </div>
                    </div>
                    <a href="/users/{{ $user->id }}" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-eye"></i> Ver perfil
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="empty-state no-results" id="userSearchEmpty">
            <i class="fa-solid fa-magnifying-glass"></i>
            Nenhum usuário encontrado para essa busca.
        </div>
    @else
        <div class="empty-state big-illustration">
            <i class="fa-solid fa-user-slash"></i>
            <h3>Nenhum usuário por aqui</h3>
            <p>Assim que alguém criar uma conta, aparecerá nesta lista.</p>
        </div>
    @endif
</div>

@push('scripts')
<script>
    initListFilter('userSearchInput', '#userList > li', 'userSearchEmpty');
</script>
@endpush
@endsection
