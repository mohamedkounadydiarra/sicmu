@extends('layouts.admin')

@section('title', 'Gestion des paiements')

@section('content')
<div class="container-fluid px-3 px-md-4">
    <h1 class="mt-3 mt-md-4 fs-4 fs-md-2">Gestion des paiements</h1>
    <ol class="breadcrumb mb-3 mb-md-4 small">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
        <li class="breadcrumb-item active">Paiements</li>
    </ol>

    <!-- Stats -->
    <div class="row g-2 g-md-3 mb-3 mb-md-4">
        <div class="col-6 col-md-3">
            <div class="card bg-primary text-white shadow-sm h-100">
                <div class="card-body p-3 small">
                    Total paiements
                    <h4 class="mb-0 mt-1">{{ $stats['total'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-success text-white shadow-sm h-100">
                <div class="card-body p-3 small">
                    Réussis
                    <h4 class="mb-0 mt-1">{{ $stats['successful'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-danger text-white shadow-sm h-100">
                <div class="card-body p-3 small">
                    Échoués
                    <h4 class="mb-0 mt-1">{{ $stats['failed'] }}</h4>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card bg-info text-white shadow-sm h-100">
                <div class="card-body p-3 small">
                    Revenu
                    <h4 class="mb-0 mt-1">{{ number_format($stats['total_revenue'], 0, ',', ' ') }} F</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="card mb-3 mb-md-4 shadow-sm">
        <div class="card-header small"><i class="fas fa-filter me-1"></i> Filtrer</div>
        <div class="card-body small">
            <form action="{{ route('admin.payments.index') }}" method="GET" class="row g-2">
                <div class="col-6 col-md-3">
                    <label for="status" class="form-label small">Statut</label>
                    <select name="status" id="status" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>En attente</option>
                        <option value="paid" {{ $status == 'paid' ? 'selected' : '' }}>Payé</option>
                        <option value="failed" {{ $status == 'failed' ? 'selected' : '' }}>Échoué</option>
                        <option value="refunded" {{ $status == 'refunded' ? 'selected' : '' }}>Remboursé</option>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label for="user" class="form-label small">Client</label>
                    <select name="user" id="user" class="form-select form-select-sm">
                        <option value="">Tous</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $userId == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label for="start_date" class="form-label small">Début</label>
                    <input type="date" class="form-control form-control-sm" id="start_date" name="start_date" value="{{ $startDate ?? '' }}">
                </div>
                <div class="col-6 col-md-2">
                    <label for="end_date" class="form-label small">Fin</label>
                    <input type="date" class="form-control form-control-sm" id="end_date" name="end_date" value="{{ $endDate ?? '' }}">
                </div>
                <div class="col-6 col-md-2 d-flex align-items-end gap-1">
                    <button type="submit" class="btn btn-sm btn-primary">Filtrer</button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2 small">
            <div><i class="fas fa-table me-1"></i> Liste des paiements</div>
            <a href="{{ route('admin.payments.report', request()->query()) }}" class="btn btn-sm btn-success">
                <i class="fas fa-file-csv"></i> <span class="d-none d-md-inline">Exporter CSV</span>
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover small mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th class="d-none d-md-table-cell">Date</th>
                            <th>Client</th>
                            <th class="d-none d-lg-table-cell">Transaction</th>
                            <th class="d-none d-md-table-cell">Méthode</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td class="d-none d-md-table-cell">{{ $payment->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $payment->user->name }}</td>
                                <td class="d-none d-lg-table-cell">{{ $payment->transaction_id }}</td>
                                <td class="d-none d-md-table-cell">{{ $payment->payment_method ?? '—' }}</td>
                                <td>{{ number_format($payment->total_price, 0, ',', ' ') }} F</td>
                                <td>
                                    <span class="badge bg-{{ $payment->status == 'paid' ? 'success' : ($payment->status == 'pending' ? 'warning' : ($payment->status == 'failed' ? 'danger' : ($payment->status == 'refunded' ? 'info' : 'secondary'))) }}">
                                        {{ $payment->status == 'paid' ? 'Payé' : ($payment->status == 'pending' ? 'Attente' : ($payment->status == 'failed' ? 'Échoué' : ($payment->status == 'refunded' ? 'Remboursé' : $payment->status))) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-primary" title="Détails">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-3 text-muted">Aucun paiement trouvé</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center py-3">
                {{ $payments->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
