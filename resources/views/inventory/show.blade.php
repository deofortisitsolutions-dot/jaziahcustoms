@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">PEOPLE & STOCK / INVENTORY</div>
            <h1>{{ $supply->name }}</h1>
            <p class="muted">Review stock activity and record inventory movements.</p>
        </div>
        <a class="btn-light" href="{{ route('inventory') }}">← Back to inventory</a>
    </div>

    <div class="stock-summary">
        <div class="summary-card"><span>Beginning</span><strong>{{ number_format($supply->beginning_quantity, 3) }} {{ $supply->unit }}</strong></div>
        <div class="summary-card positive"><span>In</span><strong>{{ number_format($supply->totalIn(), 3) }} {{ $supply->unit }}</strong></div>
        <div class="summary-card negative"><span>Out</span><strong>{{ number_format($supply->totalOut(), 3) }} {{ $supply->unit }}</strong></div>
        <div class="summary-card current"><span>End</span><strong>{{ number_format($supply->currentQuantity(), 3) }} {{ $supply->unit }}</strong></div>
    </div>

    @if($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="panel movement-panel">
        <div class="section-heading"><div><h2>Record movement</h2><p class="muted">Add stock received or stock released for this supply.</p></div></div>
        <form class="movement-form" method="post" action="{{ route('inventory.movements.store', $supply) }}">
            @csrf
            <div><label for="movement-type">Movement type</label><select id="movement-type" name="type" required><option value="stock_in">Stock in</option><option value="stock_out">Stock out</option><option value="adjustment_in">Adjustment in</option><option value="adjustment_out">Adjustment out</option></select></div>
            <div><label for="movement-quantity">Quantity</label><input id="movement-quantity" type="number" step="0.001" min="0.001" name="quantity" required></div>
            <div><label for="movement-reference">Reference <span>(optional)</span></label><input id="movement-reference" name="reference" placeholder="e.g. Invoice or receipt no."></div>
            <div class="wide-field"><label for="movement-notes">Notes <span>(optional)</span></label><textarea id="movement-notes" name="notes" rows="3" placeholder="Add a short note about this movement"></textarea></div>
            <div class="form-actions"><button type="submit">Record movement</button></div>
        </form>
    </div>

    <div class="panel data-panel">
        <div class="data-toolbar"><div><h2>Movement history</h2><span class="muted">{{ $movements->total() }} recorded movements</span></div></div>
        @if($movements->isEmpty())
            <div class="empty-state"><div class="empty-icon">↕</div><strong>No movements recorded yet</strong><span>Record the first stock movement above.</span></div>
        @else
            <div class="tablewrap"><table><thead><tr><th>Date</th><th>Type</th><th>Quantity</th><th>Reference</th><th>Notes</th></tr></thead><tbody>
                @foreach($movements as $m)
                    <tr><td>{{ $m->created_at->format('M d, Y · h:i A') }}</td><td><span class="movement-badge {{ str_contains($m->type, 'out') ? 'out' : 'in' }}">{{ str_replace('_', ' ', $m->type) }}</span></td><td>{{ number_format($m->quantity, 3) }} {{ $supply->unit }}</td><td>{{ $m->reference ?: '—' }}</td><td>{{ $m->notes ?: '—' }}</td></tr>
                @endforeach
            </tbody></table></div>
            <div class="pagination-wrap">{{ $movements->links() }}</div>
        @endif
    </div>

    <style>
        .eyebrow { font-size: 10px; letter-spacing: 1.2px; font-weight: 800; color: #7b899f; margin-bottom: 5px; }
        .stock-summary { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
        .summary-card { background: #fff; border: 1px solid #e1e7f0; border-radius: 14px; padding: 18px 20px; box-shadow: 0 7px 20px rgba(18, 35, 65, .04); }
        .summary-card span { display: block; color: #77869d; font-size: 12px; font-weight: 700; margin-bottom: 7px; }
        .summary-card strong { color: #172033; font-size: 20px; }
        .summary-card.positive strong { color: #138a62; }.summary-card.negative strong { color: #c45b5b; }
        .summary-card.current { border-color: #cbdcff; background: #f5f8ff; }.summary-card.current strong { color: #356ff0; }
        .movement-panel, .data-panel { padding: 0; overflow: hidden; margin-bottom: 18px; }
        .section-heading, .data-toolbar { padding: 20px 22px; border-bottom: 1px solid #e7ebf2; }.section-heading h2, .data-toolbar h2 { margin: 0 0 3px; }.section-heading p { margin: 0; }
        .movement-form { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; padding: 22px; }
        .movement-form label { display: block; color: #53637b; font-size: 12px; font-weight: 700; margin-bottom: 7px; }.movement-form label span { color: #9aa6b7; font-weight: 500; }
        .movement-form input, .movement-form select, .movement-form textarea { width: 100%; box-sizing: border-box; }.wide-field, .form-actions { grid-column: 1 / -1; }.form-actions { text-align: right; }
        .alert-error { background: #fff1f1; border: 1px solid #f0c8c8; color: #a33d3d; border-radius: 10px; padding: 12px 15px; margin-bottom: 18px; }
        .data-toolbar { display: flex; justify-content: space-between; align-items: center; }.empty-state { display: flex; flex-direction: column; align-items: center; gap: 8px; padding: 48px 20px; color: #78869b; }.empty-state strong { color: #172033; font-size: 15px; }
        .empty-icon { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 13px; background: #edf3ff; color: #356ff0; font-size: 22px; font-weight: 800; }.movement-badge { display: inline-flex; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 800; text-transform: capitalize; }.movement-badge.in { background: #e9f8f1; color: #138a62; }.movement-badge.out { background: #fff0f0; color: #c45b5b; }
        .pagination-wrap { padding: 16px 22px; border-top: 1px solid #e7ebf2; }
        @media (max-width: 800px) { .stock-summary { grid-template-columns: repeat(2, minmax(0, 1fr)); }.movement-form { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .stock-summary, .movement-form { grid-template-columns: 1fr; }.wide-field, .form-actions { grid-column: auto; }.form-actions { text-align: left; } }
    </style>
@endsection
