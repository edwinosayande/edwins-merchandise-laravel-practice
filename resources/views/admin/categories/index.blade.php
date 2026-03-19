
@extends('layouts.app')
@section('title', 'Manage Categories')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Manage Categories</h2>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="row g-4">
        {{-- Add Category Form --}}
        <div class="col-md-4">
            <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border); position:sticky; top:20px">
                <h5 class="mb-4">Add New Category</h5>
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">Category Name *</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g. Men's Clothing" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"
                                  placeholder="Brief category description">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label" for="is_active">Active (visible in store)</label>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">
                        <i class="bi bi-plus-lg me-2"></i>Add Category
                    </button>
                </form>
            </div>
        </div>

        {{-- Categories List --}}
        <div class="col-md-8">
            <div class="rounded-4 overflow-hidden" style="background:#fff; border:1px solid var(--em-border)">
                <table class="table table-hover mb-0">
                    <thead style="background:#f8f5ef">
                        <tr>
                            <th>Category</th>
                            <th class="text-center">Products</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td class="align-middle py-3">
                                <div class="fw-bold">{{ $category->name }}</div>
                                @if($category->description)
                                    <small class="text-muted">{{ Str::limit($category->description, 60) }}</small>
                                @endif
                                <div><small class="text-muted">Slug: {{ $category->slug }}</small></div>
                            </td>
                            <td class="align-middle text-center">
                                <span class="badge bg-light text-dark border">{{ $category->products_count }}</span>
                            </td>
                            <td class="align-middle text-center">
                                <span class="badge {{ $category->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $category->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="align-middle text-end">
                                {{-- Toggle active/inactive --}}
                                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $category->name }}">
                                    <input type="hidden" name="description" value="{{ $category->description }}">
                                    <input type="hidden" name="is_active" value="{{ $category->is_active ? 0 : 1 }}">
                                    <button type="submit"
                                            class="btn btn-sm {{ $category->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                            title="{{ $category->is_active ? 'Hide' : 'Show' }}">
                                        <i class="bi bi-{{ $category->is_active ? 'eye-slash' : 'eye' }}"></i>
                                    </button>
                                </form>

                                {{-- Delete only if no products --}}
                                @if($category->products_count === 0)
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger ms-1"
                                            onclick="return confirm('Delete category \'{{ $category->name }}\'?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection