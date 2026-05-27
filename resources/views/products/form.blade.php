@extends('layouts.app')
@section('title', isset($product) ? 'Edit: '.$product->name : 'Add Product')

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back to Products
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="fw-bold mb-1" style="font-family:'Syne',sans-serif;">
                    {{ isset($product) ? '✏️ Edit Product' : '📦 Add New Product' }}
                </h2>
                <p class="text-muted mb-4">{{ isset($product) ? 'Update product details below.' : 'Fill in the details to add a new inventory item.' }}</p>

                <form method="POST" action="{{ isset($product) ? route('products.update', $product) : route('products.store') }}">
                    @csrf
                    @if (isset($product)) @method('PUT') @endif

                    @if ($errors->any())
                    <div class="alert alert-danger mb-4" style="border-radius:12px;">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-500" for="name">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $product->name ?? '') }}"
                                required placeholder="e.g. MacBook Pro M3">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-500" for="category_id">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">Select...</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}"
                                        {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->icon }} {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500" for="sku">SKU <span class="text-danger">*</span></label>
                            <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror"
                                value="{{ old('sku', $product->sku ?? '') }}"
                                required placeholder="e.g. APPLE-MBP-M3">
                            @error('sku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500" for="barcode">Barcode</label>
                            <input type="text" name="barcode" id="barcode" class="form-control @error('barcode') is-invalid @enderror"
                                value="{{ old('barcode', $product->barcode ?? '') }}"
                                placeholder="Optional">
                            @error('barcode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500" for="price">Sale Price ($) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" step="0.01" min="0"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', $product->price ?? '') }}"
                                required placeholder="0.00">
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500" for="cost_price">Cost Price ($)</label>
                            <input type="number" name="cost_price" id="cost_price" step="0.01" min="0"
                                class="form-control @error('cost_price') is-invalid @enderror"
                                value="{{ old('cost_price', $product->cost_price ?? '') }}"
                                placeholder="0.00">
                            @error('cost_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500" for="stock_quantity">Stock Quantity <span class="text-danger">*</span></label>
                            <input type="number" name="stock_quantity" id="stock_quantity" min="0"
                                class="form-control @error('stock_quantity') is-invalid @enderror"
                                value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}"
                                required>
                            @error('stock_quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-500" for="reorder_point">Reorder Point <span class="text-danger">*</span></label>
                            <input type="number" name="reorder_point" id="reorder_point" min="0"
                                class="form-control @error('reorder_point') is-invalid @enderror"
                                value="{{ old('reorder_point', $product->reorder_point ?? 10) }}"
                                required>
                            <div class="form-text">Alert when stock drops below this number</div>
                            @error('reorder_point')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-500" for="description">Description</label>
                            <textarea name="description" id="description" class="form-control" rows="3"
                                placeholder="Optional product description...">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-500" for="image_url">Image URL</label>
                            <input type="url" name="image_url" id="image_url"
                                class="form-control @error('image_url') is-invalid @enderror"
                                value="{{ old('image_url', $product->image_url ?? '') }}"
                                placeholder="https://...">
                            @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                                    {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                                <label class="form-check-label fw-500" for="isActive">Product is Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mt-4 flex-wrap">
                        <button type="submit" class="btn px-4"
                                style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:#fff;border-radius:12px;font-weight:600;border:none;padding:12px 28px;">
                            <i class="bi bi-check-lg me-2"></i>{{ isset($product) ? 'Save Changes' : 'Create Product' }}
                        </button>
                        <a href="{{ isset($product) ? route('products.show', $product) : route('products.index') }}"
                           class="btn btn-outline-secondary" style="border-radius:12px;padding:12px 20px;">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
