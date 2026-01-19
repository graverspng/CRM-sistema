@extends('layouts.app', ['title' => 'Lietotāju pārvaldība'])

@section('content')
    <div class="card">
        <div class="hero-title">Lietotāju pārvaldība</div>
        <p class="muted">Pievieno lomas un aktivizē lietotājus muitas CRM sistēmai.</p>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <table>
            <thead>
                <tr>
                    <th>Vārds</th>
                    <th>Lietotājvārds</th>
                    <th>E-pasts</th>
                    <th>Loma</th>
                    <th>Aktīvs</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    @php($formId = 'user-'.$user->id)
                    <tr>
                        <td>{{ $user->full_name }}</td>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email ?? '—' }}</td>
                        <td>
                            <select name="role" form="{{ $formId }}">
                                @foreach([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_INSPECTOR, \App\Models\User::ROLE_ANALYST, \App\Models\User::ROLE_BROKER] as $role)
                                    <option value="{{ $role }}" @selected($user->role === $role)>{{ $role }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <label>
                                <input type="checkbox" name="active" value="1" form="{{ $formId }}" @checked($user->active)>
                                Aktīvs
                            </label>
                        </td>
                        <td>
                            <form id="{{ $formId }}" method="POST" action="{{ route('admin.users.update', $user) }}">
                                @csrf
                            </form>
                            <button type="submit" class="ghost" form="{{ $formId }}">Saglabāt</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="pagination">{{ $users->links('pagination::simple-default') }}</div>
    </div>
@endsection
