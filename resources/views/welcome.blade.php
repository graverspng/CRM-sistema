@extends('layouts.app', ['title' => 'Muita CRM', 'showNav' => false])

@section('content')
    <div class="grid grid-2">
        <div class="card">
            <div class="hero-title">Muita pārbaudes CRM</div>
            <p class="muted">Vienota informācijas vide transportlīdzekļiem, kravām, dokumentiem un riska analīzei.</p>
            <p><a href="{{ route('login') }}">Ieiet sistēmā</a></p>
        </div>
        <div class="card">
            <h3>Galvenās funkcijas</h3>
            <div class="list">
                <div>• Lietu plūsma ar statusiem un auditu</div>
                <div>• Riska analīze pēc HS kodiem, maršruta un vērtības</div>
                <div>• Dokumentu, RTG un fizisko pārbažu pārvaldība</div>
            </div>
        </div>
    </div>
@endsection
