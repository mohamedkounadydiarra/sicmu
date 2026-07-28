@extends('layouts.admin')

@section('content')
<div class="container-fluid px-3 px-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="fs-4 fs-md-2 mb-0"><i class="fas fa-compact-disc me-2"></i>Liste des Albums</h2>
        <a href="{{ route('admin.albums.create') }}" class="btn btn-primary btn-sm btn-md">
            <i class="fas fa-plus me-1"></i> Ajouter
        </a>
    </div>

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

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover small mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titre</th>
                            <th class="d-none d-md-table-cell">Pochette</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($albums as $album)
                            <tr>
                                <td>{{ $album->id }}</td>
                                <td>{{ $album->title }}</td>
                                <td class="d-none d-md-table-cell">
                                    @if($album->hasCoverImage())
                                        <img src="{{ $album->getCoverImageUrl() }}" width="50" class="rounded">
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.albums.edit', $album) }}" class="btn btn-sm btn-outline-warning me-1" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.albums.destroy', $album) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ?')" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        {{ $albums->links() }}
    </div>
</div>
@endsection
