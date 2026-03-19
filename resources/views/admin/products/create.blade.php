@extends('layouts.app')
@section('title', 'Add New Product')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Add New Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">

            {{-- Main Details --}}
            <div class="col-lg-8">
                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Product Information</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Product Name *</label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="e.g. Classic Blue Denim Jacket" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category *</label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">SKU Code *</label>
                            <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                                   value="{{ old('sku') }}" placeholder="e.g. CLO-001" required>
                            @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Brand</label>
                            <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" placeholder="e.g. Nike">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Short Description *</label>
                            <input type="text" name="short_description"
                                   class="form-control @error('short_description') is-invalid @enderror"
                                   value="{{ old('short_description') }}" placeholder="One-line summary" maxlength="300" required>
                            @error('short_description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Full Description *</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="5" placeholder="Detailed product description..." required>{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Pricing & Stock</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Regular Price (₦) *</label>
                            <input type="number" name="price" class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price') }}" placeholder="0.00" step="0.01" min="0" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Sale Price (₦) <small class="text-muted fw-normal">(optional)</small></label>
                            <input type="number" name="sale_price" class="form-control"
                                   value="{{ old('sale_price') }}" placeholder="Leave blank if no sale" step="0.01" min="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Stock Quantity *</label>
                            <input type="number" name="stock_quantity" class="form-control @error('stock_quantity') is-invalid @enderror"
                                   value="{{ old('stock_quantity', 0) }}" min="0" required>
                            @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Sizes & Colors</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Available Sizes</label>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(['XS','S','M','L','XL','XXL','38','39','40','41','42','43','44','45'] as $size)
                                <div>
                                    <input type="checkbox" class="btn-check" name="sizes[]"
                                           id="size_{{ $size }}" value="{{ $size }}"
                                           {{ in_array($size, old('sizes', [])) ? 'checked' : '' }}>
                                    <label class="btn btn-outline-secondary btn-sm" for="size_{{ $size }}">{{ $size }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Colors <small class="text-muted fw-normal">(one per line)</small></label>
                            <textarea name="colors_text" class="form-control" rows="4"
                                      placeholder="White&#10;Black&#10;Red&#10;Blue">{{ old('colors_text') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar --}}
            <div class="col-lg-4">
                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Publish Settings</h5>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                               {{ old('is_active', 1) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active (visible in store)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" name="is_featured" id="is_featured" value="1"
                               {{ old('is_featured') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">
                            <i class="bi bi-star text-warning me-1"></i>Featured on Homepage
                        </label>
                    </div>
                </div>

                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-3">Product Images</h5>
                    <div class="border rounded-3 p-4 text-center" style="border-style:dashed !important;">
                        <i class="bi bi-cloud-upload" style="font-size:2rem; color:var(--em-gold)"></i>
                        <p class="mt-2 mb-1 small fw-bold">Upload Product Photos</p>
                        <p class="text-muted small">JPG, PNG up to 2MB each</p>
                        <input type="file" name="images[]" class="form-control form-control-sm mt-2" multiple accept="image/*">
                    </div>
                    <small class="text-muted">First image will be the main photo</small>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-gold btn-lg">
                        <i class="bi bi-check-lg me-2"></i>Save Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection