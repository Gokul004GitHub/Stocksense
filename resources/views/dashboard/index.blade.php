@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
  .stat-card { border-radius: 16px !important; transition: transform 0.2s, box-shadow 0.2s; }
  .stat-card:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(15,76,129,0.12) !important; }
  .stat-icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }
  .section-card { border-radius: 16px !important; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h1 class="h3 fw-bold mb-1" style="font-family:'Syne',sans-serif;">Dashboard</h1>
        <p class="text-muted mb-0 small">Welcome back! Here's your live inventory overview.</p>
    </div>
    <a href="{{ route('ai.assistant') }}" class="btn d-inline-flex align-items-center gap-2"
       style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:#fff;border-radius:12px;padding:10px 22px;font-weight:600;border:none;">
        <i class="bi bi-robot"></i>Ask Aria AI
    </a>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-500">Total Products</span>
                    <div class="stat-icon" style="background:#e8f0fe;">📦</div>
                </div>
                <h2 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">{{ number_format($stats['total_products']) }}</h2>
                <small class="text-muted">All active items</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small">In Stock</span>
                    <div class="stat-icon" style="background:#e6f9f2;">✅</div>
                </div>
                <h2 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;color:#00876a;">{{ number_format($stats['in_stock']) }}</h2>
                <small class="text-muted">Well stocked</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small">Low Stock</span>
                    <div class="stat-icon" style="background:#fff8e6;">⚠️</div>
                </div>
                <h2 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;color:#b45309;">{{ number_format($stats['low_stock']) }}</h2>
                <small class="text-muted">Needs reorder</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small">Out of Stock</span>
                    <div class="stat-icon" style="background:#fef2f2;">🚫</div>
                </div>
                <h2 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;color:#b91c1c;">{{ number_format($stats['out_of_stock']) }}</h2>
                <small class="text-muted">Urgent restock</small>
            </div>
        </div>
    </div>
</div>

@if ($stats['total_value'] > 0)
<div class="card border-0 shadow-sm mb-4 section-card" style="background:linear-gradient(135deg,#0a3660,#0f4c81);color:#fff;">
    <div class="card-body p-4 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div class="small mb-1" style="color:rgba(255,255,255,0.6);">Total Inventory Value</div>
            <div style="font-family:'Syne',sans-serif;font-size:32px;font-weight:800;">${{ number_format($stats['total_value'], 2) }}</div>
            <div class="small" style="color:rgba(255,255,255,0.5);">Based on sale price × stock quantity</div>
        </div>
        <a href="{{ route('products.index') }}" class="btn" style="background:rgba(255,255,255,0.12);color:#fff;border-radius:10px;border:1px solid rgba(255,255,255,0.2);">
            <i class="bi bi-box-seam me-1"></i> View All Products
        </a>
    </div>
</div>
@endif

<div class="row g-4">
    {{-- Low Stock Alerts --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm section-card h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">⚠️ Low Stock Alerts</h5>
                <small class="text-muted">Items needing reorder soon</small>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse ($lowStockProducts as $product)
                <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:44px;height:44px;background:linear-gradient(135deg,#e8f0fe,#c5d8ff);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
                        {{ $product->category->icon ?? '📦' }}
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-600 small text-truncate">{{ $product->name }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $product->sku }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <span class="badge" style="background:#fff8e6;color:#b45309;font-weight:600;">{{ $product->stock_quantity }} left</span>
                        <div style="font-size:10px;color:#999;margin-top:2px;">min: {{ $product->reorder_point }}</div>
                    </div>
                    <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-primary flex-shrink-0" style="border-radius:8px;font-size:12px;">View</a>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle fs-2 d-block mb-2" style="color:#00c896;"></i>
                    All products are well stocked!
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Products --}}
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm section-card h-100">
            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-0" style="font-family:'Syne',sans-serif;">🆕 Recent Products</h5>
                        <small class="text-muted">Latest additions</small>
                    </div>
                    <a href="{{ route('products.create') }}" class="btn btn-sm" style="background:#0f4c81;color:#fff;border-radius:8px;font-size:12px;border:none;">
                        <i class="bi bi-plus-lg me-1"></i>Add Product
                    </a>
                </div>
            </div>
            <div class="card-body px-4 pb-4">
                @forelse ($recentProducts as $product)
                <div class="d-flex align-items-center gap-3 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:44px;height:44px;background:linear-gradient(135deg,#e8f0fe,#c5d8ff);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
                        {{ $product->category->icon ?? '📦' }}
                    </div>
                    <div class="flex-grow-1 min-width-0">
                        <div class="fw-500 small text-truncate">{{ $product->name }}</div>
                        <div class="text-muted" style="font-size:11px;">{{ $product->category->name ?? '—' }}</div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="fw-700 small" style="color:#0f4c81;">${{ number_format($product->price, 2) }}</div>
                        @php
                            $badgeBg = match($product->stock_status) {
                                'In Stock'     => 'background:#e6f9f2;color:#00876a',
                                'Low Stock'    => 'background:#fff8e6;color:#b45309',
                                default        => 'background:#fef2f2;color:#b91c1c',
                            };
                        @endphp
                        <span class="badge" style="font-size:10px;{{ $badgeBg }};">
                            {{ $product->stock_status }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted">
                    <div style="font-size:32px;">📦</div>
                    No products yet. <a href="{{ route('products.create') }}">Add your first one!</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
