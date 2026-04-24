@extends("layouts.master")

@section("title")
    Home Page
@endsection

@section('component')
    <main>

        <div class="container py-3">

            <div class="d-flex gap-2">

                <a href="{{ request()->has('showAll') ?
        route('home')
        : request()->fullUrlWithQuery(['showAll' => 1]) }}"
                    class="btn btn-sm {{ request()->has('showAll') ? 'btn-primary' : 'btn-outline-primary' }}">

                    {{ request()->has('showAll') ? 'Vedi solo oggi' : 'Vedi tutti i treni' }}

                </a>

            </div>

        </div>

        <div class="container py-4">

            <div class="card shadow-sm border-0">

                <div class="card-body">

                    <div class="row fw-bold border-bottom pb-2 mb-2 text-muted small">
                        <div class="col-4">Tratta</div>
                        <div class="col-3">Data / Orario</div>
                        <div class="col-2">Azienda</div>
                        <div class="col-1 text-center">Codice</div>
                        <div class="col-1 text-center">Carrozze</div>
                        <div class="col-1 text-end">Stato</div>
                    </div>

                    @foreach ($todayTrains as $train)

                        <div class="row py-2 border-bottom align-items-center small">

                            <div class="col-4">
                                <span class="fw-bold text-primary">
                                    {{ $train->stazione_di_partenza }}
                                </span>
                                <span class="text-muted mx-1">→</span>
                                <span class="fw-bold text-dark">
                                    {{ $train->stazione_di_arrivo }}
                                </span>
                            </div>

                            <div class="col-3">
                                {{ $train->giorno }} |
                                {{ $train->orario_di_partenza }} - {{ $train->orario_di_arrvio }}
                            </div>

                            <div class="col-2">
                                {{ $train->azienda }}
                            </div>

                            <div class="col-1 text-center">
                                {{ $train->codice_treno }}
                            </div>

                            <div class="col-1 text-center">
                                {{ $train->numero_carrozze }}
                            </div>

                            <div class="col-1 text-end">

                                @if ($train->cancellato)
                                    <span class="text-danger fw-bold">CANCELLATO</span>
                                @else
                                    @if ($train->in_orario)
                                        <span class="text-success">In Orario</span>
                                    @else
                                        <span class="text-danger">In Ritardo</span>
                                    @endif
                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

        @if(request()->has('showAll'))

            <div class="container py-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <div class="row fw-bold border-bottom pb-2 mb-2 text-muted small">
                            <div class="col-4">Tratta</div>
                            <div class="col-3">Data / Orario</div>
                            <div class="col-2">Azienda</div>
                            <div class="col-1 text-center">Codice</div>
                            <div class="col-1 text-center">Carrozze</div>
                            <div class="col-1 text-end">Stato</div>
                        </div>

                        @foreach ($allTrains as $train)

                            <div class="row py-2 border-bottom align-items-center small">

                                <div class="col-4">
                                    <span class="fw-bold text-primary">
                                        {{ $train->stazione_di_partenza }}
                                    </span>
                                    <span class="text-muted mx-1">→</span>
                                    <span class="fw-bold text-dark">
                                        {{ $train->stazione_di_arrivo }}
                                    </span>
                                </div>

                                <div class="col-3">
                                    {{ $train->giorno }} |
                                    {{ $train->orario_di_partenza }} - {{ $train->orario_di_arrvio }}
                                </div>

                                <div class="col-2">
                                    {{ $train->azienda }}
                                </div>

                                <div class="col-1 text-center">
                                    {{ $train->codice_treno }}
                                </div>

                                <div class="col-1 text-center">
                                    {{ $train->numero_carrozze }}
                                </div>

                                <div class="col-1 text-end">

                                    @if ($train->cancellato)
                                        <span class="text-danger fw-bold">CANCELLATO</span>
                                    @else
                                        @if ($train->in_orario)
                                            <span class="text-success">In Orario</span>
                                        @else
                                            <span class="text-danger">In Ritardo</span>
                                        @endif
                                    @endif

                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            </div>

        @endif

    </main>
@endsection