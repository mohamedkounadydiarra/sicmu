@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Mes commandes</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Paiement</li>
                </ol>
            </nav>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-dark text-white">
                    <h2 class="h5 mb-0"><i class="fas fa-shopping-basket me-2"></i>Récapitulatif de la commande #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-borderless">
                            <thead>
                                <tr class="border-bottom">
                                    <th>Article</th>
                                    <th class="text-end">Prix</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            @if($item->item_type == 'album')
                                                <i class="fas fa-compact-disc me-2 text-primary"></i> {{ \App\Models\Album::find($item->item_id)?->title ?? 'Album' }}
                                            @else
                                                <i class="fas fa-music me-2 text-success"></i> {{ \App\Models\Song::find($item->item_id)?->title ?? 'Chanson' }}
                                            @endif
                                        </td>
                                        <td class="text-end">{{ number_format($item->price, 0, ',', ' ') }} FCFA</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-top">
                                    <td class="fw-bold fs-5">Total à payer</td>
                                    <td class="text-end fw-bold fs-5 text-primary">{{ number_format($order->total_price, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-primary text-white text-center">
                    <h3 class="h5 mb-0">MOYENS DE PAIEMENT DISPONIBLES</h3>
                </div>
                <div class="card-body p-4">

                    <!-- ========== ORANGE MONEY MALI (EXISTANT) ========== -->
                    {{-- <div class="p-3 border rounded-3 mb-4 shadow-sm bg-light">
                        <div class="text-center mb-3">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c8/Orange_logo.svg/1200px-Orange_logo.svg.png" alt="Orange Money" style="max-height: 50px;">
                            <h5 class="mt-2 fw-bold text-dark">Orange Money Mali</h5>
                        </div>

                        <form action="{{ route('payments.initiate', $order) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="phone_number" class="form-label small fw-bold text-muted text-uppercase">Numéro de téléphone</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control border-start-0 @error('phone_number') is-invalid @enderror"
                                           id="phone_number" name="phone_number" placeholder="Ex: 70000000" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 shadow-sm text-dark">
                                <i class="fas fa-lock me-2"></i> PAYER VIA ORANGE MONEY
                            </button>
                        </form>
                    </div> --}}

                    <!-- ========== LIGDICASH (AJOUTÉ) ========== -->
                    <div class="p-3 border rounded-3 mb-4 shadow-sm bg-light">
                        <div class="text-center mb-3">

                            <h5 class="mt-2 fw-bold text-dark">Opperation de payement</h5>
                            <small class="text-muted">Paiement sécurisé via nos moyens de paiement</small>
                        </div>

                        <form action="{{ route('payments.initiate.ligdicash', $order) }}" method="POST">
                            @csrf
                            {{-- <div class="mb-3">
                                <label for="phone_number_ligdi" class="form-label small fw-bold text-muted text-uppercase">Numéro Orange Money</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="fas fa-phone"></i></span>
                                    <input type="text" class="form-control border-start-0 @error('phone_number') is-invalid @enderror"
                                           id="phone_number_ligdi" name="phone_number" placeholder="Ex: 70000000" required>
                                </div>
                            </div> --}}
                            <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">
                                <i class="fas fa-shield-alt me-2"></i> PAYER
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
