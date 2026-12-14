@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">MONITORING</div>
            <h1>Businesses</h1>
            <p class="muted">Choose the business context for your operational screens.</p>
        </div>
        <button onclick="document.getElementById('business-modal').showModal()">+ Add business</button>
    </div>

    <dialog id="business-modal">
        <form method="post" action="{{ route('businesses.store') }}">
            @csrf
            <h2>Add business</h2>
            <p class="muted">Add a business to monitor its data separately.</p>
            <div class="gridform">
                <div><label>Business name</label><input name="name" placeholder="e.g. Main Cafe" required></div>
                <div><label>Business code</label><input name="code" placeholder="e.g. CAFE01" required></div>
            </div>
            <p class="modal-actions"><button type="button" class="btn-light" onclick="this.closest('dialog').close()">Cancel</button> <button>Add business</button></p>
        </form>
    </dialog>

    <div class="panel business-panel">
        <div class="panel-heading"><div><h2>Your businesses</h2><p class="muted">Select a business to open its dashboard and records.</p></div><span class="count-badge">{{ $businesses->count() }} active</span></div>
        <div class="business-grid">
            @forelse($businesses as $business)
                <form method="post" action="{{ route('business.switch') }}" class="business-card">
                    @csrf
                    <input type="hidden" name="business_id" value="{{ $business->id }}">
                    <button type="submit">
                        <span class="business-card-icon">▣</span>
                        <span class="business-card-copy"><strong>{{ $business->name }}</strong><small>{{ $business->code }}</small></span>
                        <span class="business-card-link">Open business <span aria-hidden="true">→</span></span>
                    </button>
                </form>
            @empty
                <div class="empty-state"><strong>No businesses available</strong><span>Add a business to begin.</span></div>
            @endforelse
        </div>
    </div>

    <style>
        .eyebrow { font-size:10px; letter-spacing:1.2px; font-weight:800; color:#7b899f; margin-bottom:5px; }
        .business-panel { padding:0; overflow:hidden; }.panel-heading { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:20px 22px; border-bottom:1px solid #e7ebf2; }.panel-heading h2 { margin:0 0 3px; }.panel-heading p { margin:0; }
        .count-badge { color:#356ff0; background:#edf3ff; border-radius:999px; padding:6px 10px; font-size:12px; font-weight:800; white-space:nowrap; }
        .business-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:14px; padding:20px 22px; }
        .business-card { min-width:0; }.business-card button { display:block; width:100%; min-height:148px; padding:20px; text-align:left; border-radius:12px; }.business-card button:hover { transform:translateY(-1px); box-shadow:0 8px 18px rgba(47,111,237,.2); }.business-card-icon { display:grid; place-items:center; width:34px; height:34px; border-radius:10px; background:#ffffff2a; margin-bottom:18px; font-size:16px; }.business-card-copy, .business-card-link { display:block; }.business-card-copy strong { display:block; font-size:16px; }.business-card-copy small { display:block; margin-top:5px; opacity:.78; font-size:11px; letter-spacing:.8px; }.business-card-link { margin-top:18px; font-size:12px; opacity:.9; }.business-card-link span { margin-left:4px; }
        .modal-actions { text-align:right; }.empty-state { grid-column:1/-1; padding:40px; text-align:center; color:#78869b; }.empty-state strong { display:block; color:#172033; margin-bottom:5px; }
        @media(max-width:560px) { .panel-heading { align-items:flex-start; flex-direction:column; }.business-grid { grid-template-columns:1fr; padding:14px; }.business-card button { min-height:132px; }.modal-actions { display:flex; gap:8px; flex-direction:column-reverse; }.modal-actions button { width:100%; } }
    </style>
@endsection
