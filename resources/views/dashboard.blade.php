@extends('layouts.app', ['title' => 'Panelis'])

@section('content')
    @php($totalCases = array_sum($statusCounts))
    @php($user = auth()->user())
    <div class="grid grid-2">
        <div class="card">
            <div class="hero-title">Situācijas pārskats</div>
            <p class="muted">Aktuālais risku profils, lietu plūsmas statuss un inspektoru aktivitāte.</p>
            <div class="grid grid-3" style="margin-top: 1rem;">
                <div class="stat">
                    <span class="muted">Kopā lietas</span>
                    <strong>{{ $totalCases }}</strong>
                </div>
                <div class="stat">
                    <span class="muted">Augsts risks</span>
                    <strong>{{ $riskCounts['high'] ?? 0 }}</strong>
                </div>
                <div class="stat">
                    <span class="muted">Pārbaudes kopā</span>
                    <strong>{{ array_sum($inspectionCounts) }}</strong>
                </div>
            </div>
        </div>

        <div class="card">
            <h3>Plūsmas statuss</h3>
            <div class="grid grid-3">
                @foreach($statusCounts as $status => $count)
                    <div class="stat">
                        <span class="muted">{{ str_replace('_', ' ', ucfirst($status)) }}</span>
                        <strong>{{ $count }}</strong>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <h3>Jūsu darbības</h3>
        @if($user && $user->hasRole(\App\Models\User::ROLE_ADMIN))
            <p class="muted">Pārvaldiet lietotājus un konfigurāciju.</p>
            <div class="list">
                <a class="button-link" href="{{ route('admin.users.index') }}">Pārvaldīt lietotājus</a>
                <a class="button-link ghost" href="{{ route('cases.index') }}">Lietu reģistrs</a>
            </div>
        @elseif($user && $user->hasRole(\App\Models\User::ROLE_INSPECTOR))
            <p class="muted">Jūsu pārbaudes un kravas ievade.</p>
            <div class="list">
                <a class="button-link" href="{{ route('cases.index', ['status' => 'in_inspection']) }}">Pārbaudes rindā</a>
                <a class="button-link ghost" href="{{ route('cases.index') }}">Atvērt lietas</a>
            </div>
        @elseif($user && $user->hasRole(\App\Models\User::ROLE_ANALYST))
            <p class="muted">Augsta riska lietu analīze.</p>
            <div class="list">
                <a class="button-link secondary" href="{{ route('cases.index', ['risk' => 'high']) }}">Augsta riska lietas</a>
                <a class="button-link ghost" href="{{ route('dashboard', ['risk' => 'high']) }}">Filtrēt paneli</a>
            </div>
        @elseif($user && $user->hasRole(\App\Models\User::ROLE_BROKER))
            <p class="muted">Dokumentu iesniegšana un statusa pārskats.</p>
            <div class="list">
                <a class="button-link" href="{{ route('cases.index') }}">Iesniegt dokumentus</a>
            </div>
        @endif
    </div>

    <div class="card" style="margin-top: 1.5rem;">
        <form method="GET" action="{{ route('dashboard') }}" class="toolbar">
            <div>
                <label>Meklēšana</label>
                <input type="text" name="q" placeholder="Case ID, reference..." value="{{ request('q') }}">
            </div>
            <div>
                <label>Statuss</label>
                <select name="status">
                    <option value="">Visi</option>
                    @foreach($statusCounts as $status => $count)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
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

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Riska sadalījums</h3>
            @php($riskMax = max($riskCounts ?: [0]))
            <div class="list">
                @foreach($riskCounts as $level => $count)
                    <div>
                        <div class="muted">{{ ucfirst($level) }} ({{ $count }})</div>
                        <div class="bar">
                            <span style="width: {{ $riskMax ? ($count / $riskMax * 100) : 0 }}%"></span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h3>Top HS kodi</h3>
            <div class="list">
                @forelse($cargoStats as $row)
                    <div>
                        <div class="muted">{{ $row->hs_code }} ({{ $row->total }})</div>
                        <div class="bar">
                            <span style="width: {{ $cargoStats->first() ? ($row->total / $cargoStats->first()->total * 100) : 0 }}%"></span>
                        </div>
                    </div>
                @empty
                    <p class="muted">Nav datu par kravu pozīcijām.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Inspektoru noslodze</h3>
            <div class="list">
                @forelse($inspectorStats as $row)
                    <div>
                        <div class="muted">{{ $row->inspector?->full_name ?? 'Nezināms' }} ({{ $row->total }})</div>
                        <div class="bar">
                            <span style="width: {{ $inspectorStats->first() ? ($row->total / $inspectorStats->first()->total * 100) : 0 }}%"></span>
                        </div>
                    </div>
                @empty
                    <p class="muted">Nav reģistrētu inspektoru aktivitātes.</p>
                @endforelse
            </div>
        </div>

        <div class="card">
            <h3>Aktīvās lietas</h3>
            <table>
                <thead>
                    <tr>
                        <th>Lieta</th>
                        <th>Statuss</th>
                        <th>Risks</th>
                        <th>Transportlīdzeklis</th>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted">Nav lietu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $cases->links('pagination::simple-default') }}</div>
        </div>
    </div>
@endsection
