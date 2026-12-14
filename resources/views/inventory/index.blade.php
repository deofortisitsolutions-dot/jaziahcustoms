@extends('layouts.app')

@section('content')
    <div class="page-head">
        <div>
            <div class="eyebrow">PEOPLE & STOCK / INVENTORY</div>
            <h1>Supplies Inventory</h1>
            <p class="muted">Monitor stock levels for the active business.</p>
        </div>
        <button onclick="document.getElementById('supply-modal').showModal()">+ Add supply</button>
    </div>

    <dialog id="supply-modal">
        <form method="post" action="{{ route('inventory.supplies.store') }}">
            @csrf
            <h2>Add supply</h2>
            <p class="muted">Create a supply item before recording stock movements.</p>
            <input type="hidden" name="reorder_level" value="0">

            <div class="gridform">
                <div>
                    <label>Supply name</label>
                    <input name="name" required>
                </div>
                <div>
                    <label>Category</label>
                    <select name="category" required>
                        <option value="">Select category</option>
                        <option>Office supplies</option>
                        <option>Cleaning supplies</option>
                        <option>Packaging</option>
                        <option>Food and beverage</option>
                        <option>Maintenance</option>
                        <option>Other</option>
                    </select>
                </div>
                <div>
                    <label>Unit</label>
                    <select name="unit" required>
                        <option>piece</option>
                        <option>box</option>
                        <option>pack</option>
                        <option>roll</option>
                        <option>bottle</option>
                        <option>kilogram</option>
                        <option>liter</option>
                    </select>
                </div>
                <div>
                    <label>Beginning quantity</label>
                    <input type="number" step=".001" min="0" name="beginning_quantity" value="0" required>
                </div>
                <div>
                    <label>Unit cost</label>
                    <input type="number" step=".01" min="0" name="unit_cost" required>
                </div>
            </div>

            <p style="text-align:right">
                <button type="button" class="btn-light" onclick="this.closest('dialog').close()">Cancel</button>
                <button>Add supply</button>
            </p>
        </form>
    </dialog>

    <div class="panel data-panel">
        <div class="data-toolbar">
            <div>
                <h2>Stock items</h2>
                <span class="muted">{{ $supplies->count() }} active items</span>
            </div>
            <input class="table-search" placeholder="Search supplies..." oninput="filterTable(this, 'supply-table')">
        </div>

        @if($supplies->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">▦</div>
                <strong>No supplies added yet</strong>
                <span>Add your first supply to begin tracking stock levels.</span>
                <button onclick="document.getElementById('supply-modal').showModal()">Add first supply</button>
            </div>
        @else
            <div class="tablewrap">
                <table id="supply-table">
                    <thead>
                        <tr>
                            <th>Supply</th>
                            <th>Category</th>
                            <th>Beginning</th>
                            <th>In</th>
                            <th>Out</th>
                            <th>End</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supplies as $s)
                            <tr>
                                <td><a href="{{ route('inventory.show', $s) }}"><strong>{{ $s->name }}</strong></a></td>
                                <td>{{ $s->category ?: '—' }}</td>
                                <td>{{ number_format($s->beginning_quantity, 3) }} {{ $s->unit }}</td>
                                <td>{{ number_format($s->totalIn(), 3) }} {{ $s->unit }}</td>
                                <td>{{ number_format($s->totalOut(), 3) }} {{ $s->unit }}</td>
                                <td><strong>{{ number_format($s->currentQuantity(), 3) }} {{ $s->unit }}</strong></td>
                                <td>{{ $s->isLowStock() ? 'LOW STOCK' : 'OK' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <style>
        .eyebrow { font-size: 10px; letter-spacing: 1.2px; font-weight: 800; color: #7b899f; margin-bottom: 5px; }
        .data-panel { padding: 0; overflow: hidden; }
        .data-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 18px 20px; border-bottom: 1px solid #e7ebf2; }
        .data-toolbar h2 { margin: 0 0 2px; }
        .data-toolbar .table-search { margin: 0; }
        .empty-state { display: flex; align-items: center; flex-direction: column; gap: 8px; padding: 48px 20px; color: #78869b; }
        .empty-state strong { color: #172033; font-size: 15px; }
        .empty-state span { font-size: 13px; text-align: center; }
        .empty-icon { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 13px; background: #edf3ff; color: #356ff0; font-size: 22px; font-weight: 800; }
        .empty-state button { margin-top: 8px; }
        @media (max-width: 650px) {
            .data-toolbar { align-items: stretch; flex-direction: column; }
            .data-toolbar .table-search { max-width: none; }
        }
    </style>

    <script>
        function filterTable(input, id) {
            const query = input.value.toLowerCase();
            document.querySelectorAll('#' + id + ' tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
            });
        }
    </script>
@endsection
