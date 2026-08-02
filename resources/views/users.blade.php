@extends('layouts.app')

@section('title', 'Usuários')

@section('content')
<h1 class="page-title"><i class="fa-solid fa-users"></i> Usuários</h1>

<div class="panel list-panel">
    @if ($users->count())
        <ul class="simple-list">
            @foreach ($users as $user)
                <li>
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
    @else
        <div class="empty-state">
            <i class="fa-solid fa-user-slash"></i>
            Nenhum usuário cadastrado ainda.
        </div>
    @endif
</div>
@endsection
