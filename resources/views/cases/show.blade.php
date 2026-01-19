@extends('layouts.app', ['title' => 'Lieta'])

@section('content')
    @php($user = auth()->user())
    <div class="card">
        <div class="hero-title">{{ $case->external_ref ?? $case->id }}</div>
        <p class="muted">Statuss: <strong>{{ $case->status }}</strong> · Risks: <span class="tag {{ $case->risk_level }}">{{ $case->risk_level }}</span> · Score: {{ $case->risk_score }}</p>
        <p class="muted">Ierašanās: {{ $case->arrival_ts?->toIso8601String() ?? '—' }} · Punkts: {{ $case->checkpoint_id }}</p>
        @if($case->summary)
            <p>{{ $case->summary }}</p>
        @endif
        @if($case->risk_flags)
            <div class="list">
                <div class="muted">Riska karogi:</div>
                <div>
                    @foreach($case->risk_flags as $flag)
                        <span class="tag">{{ $flag }}</span>
                    @endforeach
                </div>
            </div>
        @endif
        @if($user && $user->hasRole([\App\Models\User::ROLE_ANALYST, \App\Models\User::ROLE_ADMIN]))
            <form method="POST" action="{{ route('cases.risk', $case) }}" style="margin-top: 0.8rem;">
                @csrf
                <button type="submit" class="ghost">Pārrēķināt risku</button>
            </form>
        @endif
    </div>

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Maršruts un uzņēmumi</h3>
            <div class="list">
                <div><strong>Izcelsme:</strong> {{ $case->origin_country }}</div>
                <div><strong>Galamērķis:</strong> {{ $case->destination_country }}</div>
                <div><strong>Prioritāte:</strong> {{ $case->priority }}</div>
                <div><strong>Deklarants:</strong> {{ $case->declarant?->name ?? '—' }}</div>
                <div><strong>Saņēmējs:</strong> {{ $case->consignee?->name ?? '—' }}</div>
            </div>
        </div>

        <div class="card">
            <h3>Transportlīdzeklis</h3>
            <div class="list">
                <div><strong>Numurs:</strong> {{ $case->vehicle?->plate_no ?? '—' }}</div>
                <div><strong>Valsts:</strong> {{ $case->vehicle?->country ?? '—' }}</div>
                <div><strong>Marka:</strong> {{ $case->vehicle?->make ?? '—' }}</div>
                <div><strong>Modelis:</strong> {{ $case->vehicle?->model ?? '—' }}</div>
            </div>
        </div>
    </div>

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Statusa maiņa</h3>
            @can('manage-cases')
                @if($statusOptions)
                    <form method="POST" action="{{ route('cases.status', $case) }}" class="list">
                        @csrf
                        <div>
                            <label>Jaunais statuss</label>
                            <select name="status" required>
                                @foreach($statusOptions as $status)
                                    <option value="{{ $status }}">{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Piezīme</label>
                            <textarea name="message" rows="2"></textarea>
                        </div>
                        <button type="submit">Saglabāt</button>
                    </form>
                @else
                    <p class="muted">Šai lietai nav pieejamu statusa pāreju.</p>
                @endif
            @else
                <p class="muted">Statusu var mainīt tikai inspektors vai analītiķis.</p>
            @endcan
        </div>

        <div class="card">
            <h3>Atbildīgais</h3>
            <p class="muted">Pašlaik: {{ $case->assignedTo?->full_name ?? 'Nav piešķirts' }}</p>
            @can('manage-users')
                <form method="POST" action="{{ route('cases.assign', $case) }}" class="list">
                    @csrf
                    <div>
                        <label>Piešķirt lietu</label>
                        <select name="assigned_to">
                            <option value="">—</option>
                            @foreach($assignableUsers as $user)
                                <option value="{{ $user->id }}" @selected($case->assigned_to === $user->id)>
                                    {{ $user->full_name }} ({{ $user->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="ghost">Atjaunināt</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Kravas pozīcijas</h3>
            <table>
                <thead>
                    <tr>
                        <th>HS kods</th>
                        <th>Apraksts</th>
                        <th>Svars</th>
                        <th>Vērtība</th>
                        <th>Daudzums</th>
                        <th>Izcelsme</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($case->cargoItems as $item)
                        <tr>
                            <td>{{ $item->hs_code }}</td>
                            <td>{{ $item->description ?? '—' }}</td>
                            <td>{{ $item->weight_kg ?? '—' }}</td>
                            <td>{{ $item->value_amount ? $item->value_amount.' '.$item->currency : '—' }}</td>
                            <td>{{ $item->quantity ? $item->quantity.' '.$item->unit : '—' }}</td>
                            <td>{{ $item->origin_country ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="muted">Nav kravas pozīciju.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if($user && $user->hasRole([\App\Models\User::ROLE_INSPECTOR, \App\Models\User::ROLE_ADMIN]))
                <form method="POST" action="{{ route('cases.cargo.store', $case) }}" class="list" style="margin-top: 1rem;">
                    @csrf
                    <div>
                        <label>HS kods</label>
                        <input type="text" name="hs_code" required placeholder="1234567890">
                    </div>
                    <div>
                        <label>Apraksts</label>
                        <input type="text" name="description">
                    </div>
                    <div class="grid grid-2">
                        <div>
                            <label>Svars (kg)</label>
                            <input type="number" step="0.01" name="weight_kg">
                        </div>
                        <div>
                            <label>Vērtība</label>
                            <input type="number" step="0.01" name="value_amount">
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div>
                            <label>Valūta</label>
                            <input type="text" name="currency" placeholder="EUR">
                        </div>
                        <div>
                            <label>Izcelsmes valsts</label>
                            <input type="text" name="origin_country" placeholder="LV">
                        </div>
                    </div>
                    <div class="grid grid-2">
                        <div>
                            <label>Daudzums</label>
                            <input type="number" step="0.01" name="quantity">
                        </div>
                        <div>
                            <label>Vienība</label>
                            <input type="text" name="unit" placeholder="kg / pcs">
                        </div>
                    </div>
                    <button type="submit">Pievienot kravu</button>
                </form>
            @elseif($user && $user->hasRole(\App\Models\User::ROLE_ANALYST))
                <p class="muted" style="margin-top: 1rem;">Kravas ievadi veic inspektors.</p>
            @endif
        </div>

        <div class="card">
            <h3>Pārbaudes</h3>
            <div class="list">
                @forelse($case->inspections->sortByDesc('created_at') as $inspection)
                    <div>
                        <strong>{{ $inspection->type }}</strong> · {{ $inspection->status }}
                        <div class="muted">Lokācija: {{ $inspection->location ?? '—' }}</div>
                        <div class="muted">Inspektors: {{ $inspection->inspector?->full_name ?? '—' }}</div>
                        @if($inspection->decision)
                            <div class="muted">Lēmums: {{ $inspection->decision }} · {{ $inspection->decision_reason }}</div>
                        @endif
                        @if($user && $user->hasRole([\App\Models\User::ROLE_INSPECTOR, \App\Models\User::ROLE_ADMIN]))
                            @if(!$inspection->decision)
                                <form method="POST" action="{{ route('inspections.decision', $inspection) }}" class="list" style="margin-top: 0.5rem;">
                                    @csrf
                                    <div class="grid grid-2">
                                        <div>
                                            <label>Lēmums</label>
                                            <select name="decision">
                                                <option value="release">release</option>
                                                <option value="hold">hold</option>
                                                <option value="reject">reject</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label>Pamatojums</label>
                                            <input type="text" name="decision_reason" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="ghost">Saglabāt lēmumu</button>
                                </form>
                            @endif
                        @endif
                    </div>
                @empty
                    <p class="muted">Nav pārbaudes uzdevumu.</p>
                @endforelse
            </div>

            @can('manage-inspections')
                <form method="POST" action="{{ route('inspections.store', $case) }}" class="list" style="margin-top: 1rem;">
                    @csrf
                    <div class="grid grid-2">
                        <div>
                            <label>Veids</label>
                            <select name="type">
                                <option value="document">document</option>
                                <option value="xray">xray</option>
                                <option value="physical">physical</option>
                            </select>
                        </div>
                        <div>
                            <label>Lokācija</label>
                            <input type="text" name="location" required>
                        </div>
                    </div>
                    <button type="submit">Izveidot pārbaudi</button>
                </form>
            @endcan
        </div>
    </div>

    <div class="grid grid-2" style="margin-top: 1.5rem;">
        <div class="card">
            <h3>Dokumenti</h3>
            <div class="list">
                @forelse($case->documents->sortByDesc('created_at') as $doc)
                    <div>
                        <strong>{{ $doc->original_name ?? $doc->filename }}</strong>
                        <div class="muted">{{ $doc->category }} · {{ $doc->mime_type }} · {{ $doc->pages }} lpp</div>
                    </div>
                @empty
                    <p class="muted">Nav dokumentu.</p>
                @endforelse
            </div>

            @can('manage-documents')
                <form method="POST" action="{{ $signedUploadUrl }}" enctype="multipart/form-data" class="list" style="margin-top: 1rem;">
                    @csrf
                    <div>
                        <label>Kategorija</label>
                        <input type="text" name="category" required placeholder="coo / invoice">
                    </div>
                    <div>
                        <label>Fails</label>
                        <input type="file" name="document" required>
                    </div>
                    <div>
                        <label>Lapu skaits</label>
                        <input type="number" name="pages" min="1" placeholder="1">
                    </div>
                    <button type="submit">Augšupielādēt</button>
                </form>
            @endcan
        </div>

        <div class="card">
            <h3>Notikumu vēsture</h3>
            <div class="list">
                @forelse($case->events->sortByDesc('created_at') as $event)
                    <div>
                        <strong>{{ $event->event_type }}</strong>
                        <div class="muted">{{ $event->created_at?->toIso8601String() }} · {{ $event->creator?->full_name ?? 'Sistēma' }}</div>
                        @if($event->message)
                            <div>{{ $event->message }}</div>
                        @endif
                    </div>
                @empty
                    <p class="muted">Nav notikumu.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
