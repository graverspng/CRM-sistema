@extends('layouts.app', ['title' => 'Pieslēgšanās', 'showNav' => false])

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <h1 class="hero-title">Pieslēgšanās</h1>
            <p class="muted">Drošs piekļuves punkts muitas CRM sistēmai.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ url('/login') }}" class="list">
                @csrf
                <div>
                    <label>E-pasts vai lietotājvārds</label>
                    <input type="text" name="login" value="{{ old('login') }}" required>
                </div>

                <div>
                    <label>Parole</label>
                    <input type="password" name="password" required>
                </div>

                <label>
                    <input type="checkbox" name="remember">
                    Atcerēties mani
                </label>

                <button type="submit">Ieiet</button>
                <p class="muted">Nav lietotāja? <a href="{{ route('register') }}">Reģistrēties</a></p>
            </form>
        </div>
    </div>
@endsection
