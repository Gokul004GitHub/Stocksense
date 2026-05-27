@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="mb-4">
    <a href="{{ route('products.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1">
        <i class="bi bi-arrow-left"></i> Back to Products
    </a>
</div>

<div class="row g-4">
    {{-- Main Info --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-start gap-4 mb-4 flex-wrap">
                    <div style="width:72px;height:72px;background:linear-gradient(135deg,#e8f0fe,#c5d8ff);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:36px;flex-shrink:0;">
                        {{ $product->category->icon ?? '📦' }}
                    </div>
                    <div class="flex-grow-1">
                        <h2 class="fw-bold mb-2" style="font-family:'Syne',sans-serif;">{{ $product->name }}</h2>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <code class="bg-light px-2 py-1 rounded small">{{ $product->sku }}</code>
                            <span class="text-muted small">{{ $product->category->name ?? '—' }}</span>
                            @php
                                $statusStyle = match($product->stock_status) {
                                    'In Stock'     => 'background:#e6f9f2;color:#00876a',
                                    'Low Stock'    => 'background:#fff8e6;color:#b45309',
                                    'Out of Stock' => 'background:#fef2f2;color:#b91c1c',
                                    default        => 'background:#f3f4f6;color:#374151',
                                };
                            @endphp
                            <span class="badge" style="{{ $statusStyle }};font-size:12px;font-weight:600;border-radius:20px;padding:5px 12px;">
                                {{ $product->stock_status }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('products.edit', $product) }}" class="btn flex-shrink-0"
                       style="background:#0f4c81;color:#fff;border-radius:10px;border:none;">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                </div>

                @if ($product->description)
                <p class="text-muted mb-4" style="line-height:1.7;">{{ $product->description }}</p>
                @endif

                <div class="row g-3">
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-3" style="background:#f0f6ff;">
                            <div class="text-muted small mb-1">Sale Price</div>
                            <div class="fw-bold" style="font-size:22px;color:#0f4c81;font-family:'Syne',sans-serif;">${{ number_format($product->price, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-3" style="background:#f0fdf4;">
                            <div class="text-muted small mb-1">Cost Price</div>
                            <div class="fw-bold" style="font-size:22px;color:#15803d;font-family:'Syne',sans-serif;">${{ number_format($product->cost_price, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-3" style="background:#fefce8;">
                            <div class="text-muted small mb-1">Margin</div>
                            <div class="fw-bold" style="font-size:22px;color:#a16207;font-family:'Syne',sans-serif;">{{ $product->profit_margin }}%</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="p-3 rounded-3" style="background:#fdf4ff;">
                            <div class="text-muted small mb-1">Total Sales</div>
                            <div class="fw-bold" style="font-size:22px;color:#7e22ce;font-family:'Syne',sans-serif;">{{ number_format($product->sales_count) }}</div>
                        </div>
                    </div>
                </div>

                @if ($product->barcode)
                <div class="mt-3">
                    <span class="text-muted small me-2">Barcode:</span>
                    <code class="bg-light px-2 py-1 rounded small">{{ $product->barcode }}</code>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Stock Panel --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-3" style="border-radius:16px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">📊 Stock Level</h6>
                <div class="text-center mb-3">
                    <div style="font-size:52px;font-weight:800;font-family:'Syne',sans-serif;color:#0f4c81;line-height:1;">
                        {{ number_format($product->stock_quantity) }}
                    </div>
                    <div class="text-muted small">units in stock</div>
                    <div class="text-muted" style="font-size:11px;">Reorder point: {{ $product->reorder_point }}</div>
                </div>
                @if ($product->stock_quantity > 0)
                @php
                    $maxS = max($product->stock_quantity, $product->reorder_point * 3, 1);
                    $pct  = min(100, round(($product->stock_quantity / $maxS) * 100));
                    $bc   = $product->stock_status === 'In Stock' ? '#00c896' : '#f59e0b';
                @endphp
                <div style="height:8px;background:#f0f0f0;border-radius:8px;overflow:hidden;margin-bottom:4px;">
                    <div style="height:100%;width:{{ $pct }}%;background:{{ $bc }};border-radius:8px;transition:width 0.6s;"></div>
                </div>
                <small class="text-muted" style="font-size:11px;">{{ $pct }}% of comfortable level</small>
                @else
                <div class="text-center text-danger small fw-600">⚠️ Out of stock — reorder needed!</div>
                @endif
            </div>
        </div>

        {{-- Restock Form --}}
        <div class="card border-0 shadow-sm" style="border-radius:16px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">🔄 Add Stock</h6>
                <form method="POST" action="{{ route('products.restock', $product) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted" for="restockQty">Quantity to Add</label>
                        <input type="number" name="quantity" id="restockQty" class="form-control"
                               min="1" placeholder="e.g. 50" required>
                    </div>
                    <button type="submit" class="btn w-100"
                            style="background:linear-gradient(135deg,#00c896,#00e6b0);color:#0a3660;font-weight:700;border-radius:10px;border:none;">
                        <i class="bi bi-plus-circle me-2"></i>Add to Inventory
                    </button>
                </form>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-sm flex-grow-1"
               style="background:#f0f6ff;color:#0f4c81;border-radius:10px;border:none;font-weight:600;">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <form method="POST" action="{{ route('products.destroy', $product) }}"
                  onsubmit="return confirm('Delete {{ addslashes($product->name) }}? This cannot be undone.')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm"
                        style="background:#fef2f2;color:#b91c1c;border-radius:10px;border:none;">
                    <i class="bi bi-trash"></i>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
