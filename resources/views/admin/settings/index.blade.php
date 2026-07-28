@extends('layouts.admin')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <h2 class="fs-5 fw-bold mb-3"><i class="fas fa-cogs me-2"></i>Paramètres du Site</h2>

    @if(session('admin_success'))
        <div class="alert alert-success alert-dismissible fade show small">
            <i class="fas fa-check-circle me-1"></i>{{ session('admin_success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('admin_error'))
        <div class="alert alert-danger alert-dismissible fade show small">
            <i class="fas fa-exclamation-circle me-1"></i>{{ session('admin_error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        <!-- Général -->
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light small fw-bold">Paramètres généraux</div>
                <div class="card-body p-2 p-md-3">
                    <form action="{{ route('admin.settings.update') }}" method="POST">
                        @csrf @method('PUT')
                        <div class="row g-2">
                            <div class="col-12 col-md-6">
                                <label class="form-label small mb-1">Nom du site</label>
                                <input type="text" class="form-control @error('site_name') is-invalid @enderror" name="site_name" value="{{ old('site_name', $settings['site_name']->value ?? 'Supreme Musique') }}">
                                @error('site_name')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label small mb-1">Email de contact</label>
                                <input type="email" class="form-control @error('contact_email') is-invalid @enderror" name="contact_email" value="{{ old('contact_email', $settings['contact_email']->value ?? 'contact@suprememusique.com') }}">
                                @error('contact_email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label small mb-1">Description</label>
                                <textarea class="form-control @error('site_description') is-invalid @enderror" name="site_description" rows="2">{{ old('site_description', $settings['site_description']->value ?? 'Votre plateforme de musique en ligne') }}</textarea>
                                @error('site_description')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-6 col-md-3">
                                <label class="form-label small mb-1">Devise</label>
                                <select class="form-select @error('default_currency') is-invalid @enderror" name="default_currency">
                                    <option value="XOF" {{ (old('default_currency', $settings['default_currency']->value ?? 'XOF') == 'XOF') ? 'selected' : '' }}>FCFA</option>
                                    <option value="EUR" {{ (old('default_currency', $settings['default_currency']->value ?? 'XOF') == 'EUR') ? 'selected' : '' }}>EUR (€)</option>
                                    <option value="USD" {{ (old('default_currency', $settings['default_currency']->value ?? 'XOF') == 'USD') ? 'selected' : '' }}>USD ($)</option>
                                </select>
                                @error('default_currency')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="row g-2 mt-1">
                            <div class="col-12 col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="enable_user_registration" name="enable_user_registration" value="1" {{ old('enable_user_registration', $settings['enable_user_registration']->value ?? '1') ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="enable_user_registration">Inscriptions</label>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="enable_guest_checkout" name="enable_guest_checkout" value="1" {{ old('enable_guest_checkout', $settings['enable_guest_checkout']->value ?? '0') ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="enable_guest_checkout">Achats sans compte</label>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1" {{ old('maintenance_mode', $settings['maintenance_mode']->value ?? '0') ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="maintenance_mode">Maintenance</label>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-sm btn-primary px-3"><i class="fas fa-save me-1"></i> Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Système -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-header bg-light small fw-bold">Système</div>
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Laravel</span><span class="badge bg-info">{{ $appInfo['laravel_version'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>PHP</span><span class="badge bg-info">{{ $appInfo['php_version'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Environnement</span><span class="badge bg-{{ $appInfo['environment'] == 'production' ? 'success' : 'warning' }}">{{ $appInfo['environment'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Cache</span><span class="badge bg-secondary">{{ $appInfo['cache_driver'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Session</span><span class="badge bg-secondary">{{ $appInfo['session_driver'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1"><span>Base</span><span class="badge bg-secondary">{{ $appInfo['database'] }}</span></div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-light small fw-bold">Stockage</div>
                <div class="card-body p-2">
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Disque public</span><span class="badge bg-info">{{ $storageInfo['public_disk_size'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Fichiers média</span><span class="badge bg-info">{{ $storageInfo['total_media_files'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Taille médias</span><span class="badge bg-info">{{ $storageInfo['total_media_size'] }}</span></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span>Audio</span><span class="badge bg-primary">{{ $storageInfo['audio_files'] }} ({{ $storageInfo['audio_size'] }})</span></div>
                    <div class="d-flex justify-content-between small py-1"><span>Images</span><span class="badge bg-success">{{ $storageInfo['cover_files'] }} ({{ $storageInfo['cover_size'] }})</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Maintenance -->
    <div class="card shadow-sm border-0 mt-3">
        <div class="card-header bg-light small fw-bold">Maintenance</div>
        <div class="card-body p-2 p-md-3">
            <div class="row g-2">
                <div class="col-6 col-md-4">
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="clear_cache">
                        <button class="btn btn-sm btn-outline-primary w-100"><i class="fas fa-trash-alt me-1"></i> Vider cache</button>
                    </form>
                </div>
                <div class="col-6 col-md-4">
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="clear_view_cache">
                        <button class="btn btn-sm btn-outline-primary w-100"><i class="fas fa-trash-alt me-1"></i> Vider vues</button>
                    </form>
                </div>
                <div class="col-6 col-md-4">
                    <form action="{{ route('admin.settings.maintenance') }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="optimize">
                        <button class="btn btn-sm btn-outline-primary w-100"><i class="fas fa-bolt me-1"></i> Optimiser</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
