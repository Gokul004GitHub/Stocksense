@extends('layouts.app')
@section('title', 'Products')

@push('styles')
<style>
  .product-card {
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: default;
  }
  .product-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 32px rgba(15,76,129,0.13) !important;
  }
  .stock-bar-track { height: 5px; background: #eef2f7; border-radius: 5px; overflow: hidden; }
  .stock-bar-fill  { height: 100%; border-radius: 5px; transition: width 0.6s ease; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h1 class="h3 fw-800 mb-1" style="font-family:'Syne',sans-serif;">Products</h1>
        <p class="text-muted mb-0 small">{{ number_format($products->total()) }} items in inventory</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn d-inline-flex align-items-center gap-2"
       style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:#fff;border-radius:12px;padding:10px 22px;font-weight:600;border:none;box-shadow:0 4px 14px rgba(15,76,129,0.25);">
        <i class="bi bi-plus-lg"></i>Add Product
    </a>
</div>

{{-- Filters --}}
<div class="card border-0 mb-4" style="border-radius:16px;">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('products.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0" style="border-radius:10px 0 0 10px;border:1.5px solid #e2e8f0;border-right:none;">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-start-0"
                           placeholder="Search name, SKU, barcode…"
                           value="{{ request('q') }}"
                           style="border-radius:0 10px 10px 0;border-left:none;">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->icon }} {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="in_stock"     {{ request('status') === 'in_stock'     ? 'selected' : '' }}>✅ In Stock</option>
                    <option value="low_stock"    {{ request('status') === 'low_stock'    ? 'selected' : '' }}>⚠️ Low Stock</option>
                    <option value="out_of_stock" {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>🚫 Out of Stock</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1" style="border-radius:10px;background:#0f4c81;border:none;">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if (request()->hasAny(['q','category','status']))
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" style="border-radius:10px;" title="Clear filters">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Products Grid --}}
<div class="row g-3">
    @forelse ($products as $product)
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 product-card h-100">
            <div class="card-body p-4">

                {{-- Header row --}}
                <div class="d-flex align-items-start gap-3 mb-3">
                    <div style="width:52px;height:52px;background:linear-gradient(135deg,#e8f0fe,#c5d8ff);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0;">
                        {{ $product->category->icon ?? '📦' }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <h6 class="fw-700 mb-1 text-truncate" title="{{ $product->name }}">{{ $product->name }}</h6>
                        <small class="text-muted font-monospace" style="font-size:11px;">{{ $product->sku }}</small>
                    </div>
                    @php
                        $statusStyle = match($product->stock_status) {
                            'In Stock'     => 'background:#e6f9f2;color:#00876a',
                            'Low Stock'    => 'background:#fff8e6;color:#b45309',
                            'Out of Stock' => 'background:#fef2f2;color:#b91c1c',
                            default        => 'background:#f3f4f6;color:#374151',
                        };
                    @endphp
                    <span class="badge flex-shrink-0" style="{{ $statusStyle }};font-size:11px;font-weight:600;border-radius:20px;padding:4px 11px;">
                        {{ $product->stock_status }}
                    </span>
                </div>

                {{-- Price & stock row --}}
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="fw-700" style="font-size:20px;color:#0f4c81;font-family:'Syne',sans-serif;">${{ number_format($product->price, 2) }}</div>
                        <small class="text-muted">{{ $product->category->name ?? '—' }}</small>
                    </div>
                    <div class="text-end">
                        <div class="fw-700" style="font-size:18px;">{{ number_format($product->stock_quantity) }}</div>
                        <small class="text-muted">units</small>
                    </div>
                </div>

                {{-- Stock progress bar --}}
                @if ($product->stock_quantity > 0)
                @php
                    $maxStock = max($product->stock_quantity, $product->reorder_point * 3, 1);
                    $pct      = min(100, round(($product->stock_quantity / $maxStock) * 100));
                    $barColor = match($product->stock_status) {
                        'In Stock'  => '#00c896',
                        'Low Stock' => '#f59e0b',
                        default     => '#ef4444',
                    };
                @endphp
                <div class="mb-3">
                    <div class="stock-bar-track">
                        <div class="stock-bar-fill" style="width:{{ $pct }}%;background:{{ $barColor }};"></div>
                    </div>
                    <small class="text-muted" style="font-size:10px;">Reorder point: {{ $product->reorder_point }} units</small>
                </div>
                @endif

                {{-- Actions --}}
                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm flex-grow-1" style="background:#f0f6ff;color:#0f4c81;border-radius:10px;font-weight:600;border:none;">
                        <i class="bi bi-eye me-1"></i>View
                    </a>
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm" style="background:#f8f9fa;color:#4a6380;border-radius:10px;border:none;padding:6px 12px;" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST" action="{{ route('products.destroy', $product) }}"
                          onsubmit="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background:#fef2f2;color:#b91c1c;border-radius:10px;border:none;padding:6px 12px;" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <div style="font-size:52px;margin-bottom:14px;">📭</div>
            <h5 class="fw-700">No products found</h5>
            <p class="text-muted">Try adjusting your filters or <a href="{{ route('products.create') }}">add a new product</a>.</p>
        </div>
    </div>
    @endforelse
</div>

{{-- Pagination --}}
@if ($products->hasPages())
<div class="pagination-wrap">
    <div class="pagination-info">
        Showing <strong>{{ $products->firstItem() }}</strong>–<strong>{{ $products->lastItem() }}</strong>
        of <strong>{{ number_format($products->total()) }}</strong> products
    </div>
    <div>
        {{ $products->links() }}
    </div>
</div>
@endif
@endsection
