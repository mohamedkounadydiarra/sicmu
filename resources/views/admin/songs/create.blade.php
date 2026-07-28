@extends('layouts.admin')

@section('content')
<div class="container-fluid px-2 px-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fs-5 fw-bold mb-0">Ajouter une chanson</h2>
        <a href="{{ route('admin.songs.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Retour
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-2 p-md-4">
            <form action="{{ route('admin.songs.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-2 g-md-3">
                    <!-- Titre -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Titre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title') }}" required>
                        @error('title')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                    </div>
                    <!-- Album -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Album</label>
                        <select class="form-select @error('album_id') is-invalid @enderror" name="album_id">
                            <option value="">-- Aucun --</option>
                            @foreach($albums as $album)
                                <option value="{{ $album->id }}" {{ old('album_id') == $album->id ? 'selected' : '' }}>{{ $album->title }}</option>
                            @endforeach
                        </select>
                        @error('album_id')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                    </div>
                    <!-- Artiste -->
                    <div class="col-12 col-md-6">
                        <label class="form-label small fw-bold mb-1">Artiste</label>
                        <input type="text" class="form-control @error('artist') is-invalid @enderror" name="artist" value="{{ old('artist') }}">
                        @error('artist')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                    </div>
                    <!-- Prix + Durée + Année -->
                    <div class="col-12 col-md-6">
                        <div class="row g-2">
                            <div class="col-4">
                                <label class="form-label small fw-bold mb-1">Prix <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" min="0" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', '0.99') }}" required>
                                @error('price')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold mb-1">Durée</label>
                                <input type="text" class="form-control @error('duration') is-invalid @enderror" name="duration" value="{{ old('duration') }}" placeholder="3:45">
                                @error('duration')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold mb-1">Année</label>
                                <input type="number" min="1900" max="{{ date('Y') }}" class="form-control @error('year') is-invalid @enderror" name="year" value="{{ old('year') }}">
                                @error('year')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <!-- Fichier audio -->
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Fichier audio <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('audio_file') is-invalid @enderror" name="audio_file" accept="audio/*" required>
                        <div class="form-text small">MP3, WAV, OGG — 15 MB max</div>
                        @error('audio_file')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                    </div>
                    <!-- Description -->
                    <div class="col-12">
                        <label class="form-label small fw-bold mb-1">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="2">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3 mt-md-4">
                    <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save me-1"></i> Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
