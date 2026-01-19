@extends('layouts.app', ['title' => 'Reģistrācija', 'showNav' => false])

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <h1 class="hero-title">Reģistrācija</h1>
            <p class="muted">Pievieno brokeri vai analītiķi muitas CRM sistēmai.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ url('/register') }}" class="list">
                @csrf
                <div>
                    <label>Vārds, uzvārds</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required>
                </div>

                <div>
                    <label>Lietotājvārds</label>
                    <input type="text" name="username" value="{{ old('username') }}" required>
                </div>

                <div>
                    <label>E-pasts</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label>Parole</label>
                    <input type="password" name="password" required>
                </div>

                <div>
                    <label>Parole vēlreiz</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit">Reģistrēties</button>
                <p class="muted">Jau ir lietotājs? <a href="{{ route('login') }}">Ieiet</a></p>
            </form>
        </div>
    </div>
@endsection
