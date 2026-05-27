@extends('layouts.app')
@section('title', 'Categories')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <h1 class="h3 fw-bold mb-1" style="font-family:'Syne',sans-serif;">Categories</h1>
        <p class="text-muted mb-0 small">Organise your products into groups</p>
    </div>
</div>

<div class="row g-4">
    {{-- Add Category Form --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm" style="border-radius:16px;position:sticky;top:80px;">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">➕ New Category</h6>
                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf
                    @if ($errors->any())
                    <div class="alert alert-danger p-2 mb-3" style="border-radius:8px;font-size:13px;">
                        @foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach
                    </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label small text-muted" for="cat_name">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="cat_name" class="form-control"
                            value="{{ old('name') }}" placeholder="e.g. Stationery" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted" for="cat_icon">Icon (emoji)</label>
                        <input type="text" name="icon" id="cat_icon" class="form-control"
                            value="{{ old('icon', '📦') }}" placeholder="📦" maxlength="10">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted" for="cat_desc">Description</label>
                        <textarea name="description" id="cat_desc" class="form-control" rows="2"
                            placeholder="Optional...">{{ old('description') }}</textarea>
                    </div>
                    <button type="submit" class="btn w-100"
                            style="background:linear-gradient(135deg,#0f4c81,#1a6bb5);color:#fff;border-radius:10px;font-weight:600;border:none;">
                        Create Category
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Categories List --}}
    <div class="col-lg-8">
        <div class="row g-3">
            @forelse ($categories as $cat)
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100" style="border-radius:16px;transition:transform 0.2s,box-shadow 0.2s;"
                     onmouseenter="this.style.transform='translateY(-2px)';this.style.boxShadow='0 10px 28px rgba(15,76,129,0.11)'"
                     onmouseleave="this.style.transform='';this.style.boxShadow=''">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div style="width:52px;height:52px;background:linear-gradient(135deg,#e8f0fe,#c5d8ff);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0;">
                                {{ $cat->icon }}
                            </div>
                            <div class="min-width-0">
                                <h6 class="fw-bold mb-0 text-truncate">{{ $cat->name }}</h6>
                                <small class="text-muted">{{ $cat->products_count }} product{{ $cat->products_count !== 1 ? 's' : '' }}</small>
                            </div>
                        </div>
                        @if ($cat->description)
                            <p class="text-muted small mb-3" style="line-height:1.6;">{{ $cat->description }}</p>
                        @endif
                        <div class="d-flex gap-2">
                            <a href="{{ route('products.index', ['category' => $cat->id]) }}"
                               class="btn btn-sm flex-grow-1"
                               style="background:#f0f6ff;color:#0f4c81;border-radius:8px;font-weight:600;border:none;">
                                <i class="bi bi-box-seam me-1"></i>View Products
                            </a>
                            @if ($cat->products_count === 0)
                            <form method="POST" action="{{ route('categories.destroy', $cat) }}"
                                  onsubmit="return confirm('Delete category \'{{ addslashes($cat->name) }}\'?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm"
                                        style="background:#fef2f2;color:#b91c1c;border-radius:8px;border:none;"
                                        title="Delete empty category">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5 text-muted">
                <div style="font-size:48px;">🗂️</div>
                <p class="mt-3">No categories yet. Create one on the left!</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>.min-width-0 { min-width: 0; }</style>
@endpush
