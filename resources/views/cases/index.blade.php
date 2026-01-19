@extends('layouts.app', ['title' => 'Lietu reģistrs'])

@section('content')
    <div class="card">
        <div class="hero-title">Lietu reģistrs</div>
        <p class="muted">Pilns pārskats par deklarācijām, transportiem un riska statusu.</p>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <form method="GET" action="{{ route('cases.index') }}" class="toolbar">
            <div>
                <label>Meklēšana</label>
                <input type="text" name="q" placeholder="Case ID, reference..." value="{{ request('q') }}">
            </div>
            <div>
                <label>Statuss</label>
                <input type="text" name="status" placeholder="screening, released..." value="{{ request('status') }}">
            </div>
            <div>
                <label>Risks</label>
                <select name="risk">
                    <option value="">Visi</option>
                    <option value="low" @selected(request('risk') === 'low')>low</option>
                    <option value="medium" @selected(request('risk') === 'medium')>medium</option>
                    <option value="high" @selected(request('risk') === 'high')>high</option>
                </select>
            </div>
            <div>
                <label>Transportlīdzeklis</label>
                <input type="text" name="plate" placeholder="AA-1234" value="{{ request('plate') }}">
            </div>
            <div>
                <label>HS kods</label>
                <input type="text" name="hs_code" placeholder="1234567890" value="{{ request('hs_code') }}">
            </div>
            <div>
                <label>Uzņēmums</label>
                <input type="text" name="party" placeholder="Deklarants / saņēmējs" value="{{ request('party') }}">
            </div>
            <div>
                <button type="submit">Filtrēt</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <table>
            <thead>
                <tr>
                    <th>Lieta</th>
                    <th>Statuss</th>
                    <th>Risks</th>
                    <th>Transportlīdzeklis</th>
                    <th>Deklarants</th>
                    <th>Saņēmējs</th>
                    <th>Atbildīgais</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cases as $case)
                    <tr>
                        <td>
                            <a href="{{ route('cases.show', $case) }}">{{ $case->external_ref ?? $case->id }}</a>
                            <div class="muted">{{ $case->checkpoint_id }}</div>
                        </td>
                        <td>{{ $case->status }}</td>
                        <td><span class="tag {{ $case->risk_level }}">{{ $case->risk_level }}</span></td>
                        <td>{{ $case->vehicle?->plate_no ?? '—' }}</td>
                        <td>{{ $case->declarant?->name ?? '—' }}</td>
                        <td>{{ $case->consignee?->name ?? '—' }}</td>
                        <td>{{ $case->assignedTo?->full_name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="muted">Nav lietu.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="pagination">{{ $cases->links('pagination::simple-default') }}</div>
    </div>
@endsection
