{{-- FILE LOCATION: resources/views/admin/products/edit.blade.php --}}

@extends('layouts.app')
@section('title', 'Edit: ' . $product->name)

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2>Edit Product</h2>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Products
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-4">

            {{-- ── LEFT: Main Details ────────────────────────────────── --}}
            <div class="col-lg-8">

                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Product Information</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Product Name *</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $product->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Category *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Brand</label>
                            <input type="text" name="brand" class="form-control"
                                   value="{{ old('brand', $product->brand) }}" placeholder="e.g. Nike">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">Stock Qty *</label>
                            <input type="number" name="stock_quantity" class="form-control"
                                   value="{{ old('stock_quantity', $product->stock_quantity) }}" min="0" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Short Description *</label>
                            <input type="text" name="short_description" class="form-control"
                                   value="{{ old('short_description', $product->short_description) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Full Description *</label>
                            <textarea name="description" class="form-control" rows="5" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Pricing</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Regular Price (₦) *</label>
                            <input type="number" name="price" class="form-control"
                                   value="{{ old('price', $product->price) }}" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sale Price (₦)
                                <small class="text-muted fw-normal">(optional)</small>
                            </label>
                            <input type="number" name="sale_price" class="form-control"
                                   value="{{ old('sale_price', $product->sale_price) }}"
                                   step="0.01" min="0" placeholder="Leave blank if no sale">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── RIGHT: Settings + Images ──────────────────────────── --}}
            <div class="col-lg-4">

                {{-- Publish Settings --}}
                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-4">Settings</h5>
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" class="form-check-input" name="is_active" id="is_active" value="1"
                               {{ $product->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Active (visible in store)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" name="is_featured" id="is_featured" value="1"
                               {{ $product->is_featured ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">
                            <i class="bi bi-star text-warning me-1"></i>Featured on Homepage
                        </label>
                    </div>
                </div>

                {{-- IMAGE SECTION — always visible regardless of existing images --}}
                <div class="p-4 rounded-4 mb-4" style="background:#fff; border:1px solid var(--em-border)">
                    <h5 class="mb-3">Product Images</h5>

                    {{-- Show existing images if product already has them --}}
                    @if($product->images && is_array($product->images) && count($product->images) > 0)
                        <div class="mb-3">
                            <p class="small text-muted mb-2">Current Images:</p>
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                @foreach($product->images as $img)
                                <img src="{{ asset('storage/' . $img) }}"
                                     style="width:75px; height:75px; object-fit:cover; border-radius:8px; border:1px solid var(--em-border);">
                                @endforeach
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                Uploading new images will replace these.
                            </small>
                        </div>
                        <hr>
                    @endif

                    {{-- Upload box --}}
                    <p class="form-label fw-bold mb-2">
                        {{ ($product->images && is_array($product->images) && count($product->images) > 0)
                            ? 'Upload New Images'
                            : 'Upload Product Images' }}
                    </p>

                    {{-- Clickable dashed area --}}
                    <div class="rounded-3 p-4 text-center mb-2"
                         style="border:2px dashed #c9a84c; cursor:pointer; background:#faf8f3;"
                         onclick="document.getElementById('imageUpload').click()">
                        <i class="bi bi-cloud-arrow-up" style="font-size:2.5rem; color:var(--em-gold)"></i>
                        <p class="mb-1 mt-2 small fw-bold">Click here to select images</p>
                        <p class="text-muted small mb-0">JPG or PNG • Max 2MB each</p>
                    </div>

                    {{-- Actual file input --}}
                    <input type="file"
                           name="images[]"
                           id="imageUpload"
                           class="form-control form-control-sm mt-2"
                           multiple
                           accept="image/jpeg,image/png,image/jpg"
                           onchange="previewImages(event)">

                    {{-- Live preview of selected images --}}
                    <div id="imagePreview" class="d-flex flex-wrap gap-2 mt-3"></div>

                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-lightbulb me-1 text-warning"></i>
                        The first image selected will be the main product photo.
                    </small>
                </div>

                {{-- Buttons --}}
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-gold btn-lg">
                        <i class="bi bi-check-lg me-2"></i>Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
    /**
     * Shows a live preview of images you selected before saving.
     * So you can confirm you picked the right photos.
     */
    function previewImages(event) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';

        const files = event.target.files;
        if (files.length === 0) return;

        const label = document.createElement('p');
        label.className = 'text-muted small w-100 mb-1';
        label.textContent = files.length + ' image(s) selected — preview:';
        preview.appendChild(label);

        Array.from(files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const wrapper = document.createElement('div');
                wrapper.style.position = 'relative';
                wrapper.style.display  = 'inline-block';

                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width:75px; height:75px; object-fit:cover; border-radius:8px; border:2px solid #c9a84c;';

                // Badge on first image showing it's the main photo
                if (index === 0) {
                    const badge = document.createElement('span');
                    badge.textContent = 'Main';
                    badge.style.cssText = 'position:absolute; bottom:0; left:0; right:0; background:rgba(201,168,76,0.9); color:white; font-size:10px; text-align:center; border-radius:0 0 6px 6px; padding:1px 0;';
                    wrapper.appendChild(badge);
                }

                wrapper.appendChild(img);
                preview.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    }
</script>

@endsection