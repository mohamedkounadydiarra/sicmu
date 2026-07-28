@extends('layouts.admin')

@section('title', 'Détails du paiement #' . $order->id)

@section('content')
<div class="container-fluid px-3 px-md-4">
    <h1 class="mt-3 mt-md-4 fs-4 fs-md-2">Détails du paiement #{{ $order->id }}</h1>
    <ol class="breadcrumb mb-3 mb-md-4 small">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.payments.index') }}">Paiements</a></li>
        <li class="breadcrumb-item active">Paiement #{{ $order->id }}</li>
    </ol>

    @if(session('admin_success'))
        <div class="alert alert-success alert-dismissible fade show small">
            {{ session('admin_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('admin_error'))
        <div class="alert alert-danger alert-dismissible fade show small">
            {{ session('admin_error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('admin_info'))
        <div class="alert alert-info alert-dismissible fade show small">
            {{ session('admin_info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 g-md-4">
        <!-- Colonne principale -->
        <div class="col-lg-8">
            <!-- Infos paiement -->
            <div class="card mb-3 mb-md-4 shadow-sm">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <div><i class="fas fa-credit-card me-1"></i> Informations de paiement</div>
                    <div class="d-flex gap-2">
                        <form action="{{ route('admin.payments.check', $order) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-sync-alt d-md-none"></i>
                                <span class="d-none d-md-inline"><i class="fas fa-sync-alt"></i> Vérifier</span>
                            </button>
                        </form>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-shopping-cart d-md-none"></i>
                            <span class="d-none d-md-inline"><i class="fas fa-shopping-cart"></i> Commande</span>
                        </a>
                    </div>
                </div>
                <div class="card-body small">
                    <div class="row g-3">
                        <div class="col-6 col-md-4"><strong>Transaction</strong><br>{{ $order->transaction_id }}</div>
                        <div class="col-6 col-md-4"><strong>Méthode</strong><br>{{ $order->payment_method ?? '—' }}</div>
                        <div class="col-6 col-md-4"><strong>Statut</strong><br>
                            @php $status = $order->status; @endphp
                            <span class="badge bg-{{ $status == 'paid' ? 'success' : ($status == 'pending' ? 'warning' : ($status == 'failed' ? 'danger' : ($status == 'refunded' ? 'info' : 'secondary'))) }}">
                                {{ $status == 'paid' ? 'Payé' : ($status == 'pending' ? 'En attente' : ($status == 'failed' ? 'Échoué' : ($status == 'refunded' ? 'Remboursé' : $status))) }}
                            </span>
                        </div>
                        <div class="col-6 col-md-4"><strong>Création</strong><br>{{ $order->created_at->format('d/m/Y H:i') }}</div>
                        <div class="col-6 col-md-4"><strong>Paiement</strong><br>{{ $order->paid_at?->format('d/m/Y H:i') ?? '—' }}</div>
                        <div class="col-6 col-md-4"><strong>Remboursement</strong><br>{{ $order->refunded_at?->format('d/m/Y H:i') ?? '—' }}</div>
                        <div class="col-6 col-md-4"><strong>Montant</strong><br>{{ number_format($order->total_price, 2, ',', ' ') }} F</div>
                        <div class="col-12 col-md-8"><strong>Raison remboursement</strong><br>{{ $order->refund_reason ?? '—' }}</div>
                    </div>
                </div>
            </div>

            <!-- Articles -->
            <div class="card mb-3 mb-md-4 shadow-sm">
                <div class="card-header small"><i class="fas fa-list me-1"></i> Articles commandés</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped small mb-0">
                            <thead>
                                <tr><th>Produit</th><th>Type</th><th>Prix</th></tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td>{{ $item->item?->title ?? 'Produit supprimé' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->item_type == App\Models\Song::class ? 'primary' : ($item->item_type == App\Models\Album::class ? 'info' : 'secondary') }}">
                                                {{ $item->item_type == App\Models\Song::class ? 'Chanson' : ($item->item_type == App\Models\Album::class ? 'Album' : $item->item_type) }}
                                            </span>
                                        </td>
                                        <td>{{ number_format($item->price, 2, ',', ' ') }} F</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr><th colspan="2" class="text-end">Total</th><th>{{ number_format($order->total_price, 2, ',', ' ') }} F</th></tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Historique -->
            @if(count($paymentLogs) > 0)
                <div class="card mb-3 mb-md-4 shadow-sm">
                    <div class="card-header small"><i class="fas fa-history me-1"></i> Historique</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped small mb-0">
                                <thead><tr><th>Date</th><th>Statut</th><th>Message</th></tr></thead>
                                <tbody>
                                    @foreach($paymentLogs as $log)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $log->status == 'paid' ? 'success' : ($log->status == 'pending' ? 'warning' : ($log->status == 'failed' ? 'danger' : ($log->status == 'refunded' ? 'info' : 'secondary'))) }}">
                                                    {{ $log->status == 'paid' ? 'Payé' : ($log->status == 'pending' ? 'En attente' : ($log->status == 'failed' ? 'Échoué' : ($log->status == 'refunded' ? 'Remboursé' : $log->status))) }}
                                                </span>
                                            </td>
                                            <td>{{ $log->message }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Client -->
            <div class="card mb-3 mb-md-4 shadow-sm">
                <div class="card-header small"><i class="fas fa-user me-1"></i> Client</div>
                <div class="card-body small">
                    <p class="mb-2"><strong>Nom</strong><br>{{ $order->user->name }}</p>
                    <p class="mb-2"><strong>Email</strong><br>{{ $order->user->email }}</p>
                    <p class="mb-3"><strong>Inscrit le</strong><br>{{ $order->user->created_at->format('d/m/Y') }}</p>
                    <a href="{{ route('admin.users.show', $order->user) }}" class="btn btn-sm btn-primary w-100">Voir le profil</a>
                </div>
            </div>

            <!-- Actions -->
            <div class="card mb-3 mb-md-4 shadow-sm">
                <div class="card-header small"><i class="fas fa-cogs me-1"></i> Actions</div>
                <div class="card-body small">
                    @if($order->status == 'paid')
                        <div class="alert alert-info small mb-3">Vous pouvez rembourser ce paiement.</div>
                        <form action="{{ route('admin.payments.refund', $order) }}" method="POST" onsubmit="return confirm('Confirmer le remboursement ?');">
                            @csrf
                            <textarea class="form-control form-control-sm mb-2" name="reason" rows="2" placeholder="Raison..." required></textarea>
                            <button type="submit" class="btn btn-sm btn-danger w-100"><i class="fas fa-undo"></i> Rembourser</button>
                        </form>
                    @elseif($order->status == 'pending')
                        <div class="alert alert-warning small mb-3">Paiement en attente.</div>
                        <form action="{{ route('admin.orders.status.update', $order) }}" method="POST" class="mb-2">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="paid">
                            <button class="btn btn-sm btn-success w-100"><i class="fas fa-check"></i> Marquer payé</button>
                        </form>
                        <form action="{{ route('admin.orders.status.update', $order) }}" method="POST">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="failed">
                            <button class="btn btn-sm btn-danger w-100"><i class="fas fa-times"></i> Marquer échoué</button>
                        </form>
                    @elseif($order->status == 'refunded')
                        <div class="alert alert-info small mb-0">Déjà remboursé.</div>
                    @else
                        <div class="alert alert-danger small mb-0">Paiement échoué ou annulé.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
