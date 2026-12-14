@extends('layouts.app')
@section('title', 'Business Overview')

@section('content')
    @php
        $hasChartData = max(array_merge($salesSeries, $expenseSeries)) > 0;
        $chartMax = max(4, ceil(max(array_merge($salesSeries, $expenseSeries)) / 4) * 4);
    @endphp
    <div class="dashboard-head">
        <div>
            <div class="eyebrow">Your business at a glance</div>
            <h1>Business overview</h1>
            <p class="muted">A clear view of sales, spending, and performance for your active business.</p>
        </div>
        <a class="btn" href="{{ route('sales') }}"><x-icon name="plus" /> Record a sale</a>
    </div>

    <div class="cards" aria-label="All-time business performance">
        <div class="card metric-card">
            <div class="metric-top"><span>Total sales</span><span class="metric-icon"><x-icon name="sales" /></span></div>
            <div class="metric">₱{{ number_format($sales, 2) }}</div>
            <div class="metric-meta"><span class="period-tag">All time</span><small>Posted sales only</small></div>
        </div>
        <div class="card metric-card">
            <div class="metric-top"><span>Approved expenses</span><span class="metric-icon orange"><x-icon name="receipt" /></span></div>
            <div class="metric">₱{{ number_format($expenses, 2) }}</div>
            <div class="metric-meta"><span class="period-tag">All time</span><small>Approved vouchers only</small></div>
        </div>
        <div class="card metric-card featured">
            <div class="metric-top"><span>Net result</span><span class="metric-icon"><x-icon name="wallet" /></span></div>
            <div class="metric {{ $profit < 0 ? 'negative' : '' }}">₱{{ number_format($profit, 2) }}</div>
            <div class="metric-meta"><span class="period-tag">All time</span><small>Sales less approved expenses</small></div>
        </div>
        <div class="card metric-card">
            <div class="metric-top"><span>Return on expenses</span><span class="metric-icon purple"><x-icon name="trend" /></span></div>
            <div class="metric {{ $roi !== null && $roi < 0 ? 'negative' : '' }}">{{ $roi === null ? 'N/A' : number_format($roi, 1).'%' }}</div>
            <div class="metric-meta"><span class="period-tag">All time</span><small>{{ $roi === null ? 'Needs approved expenses' : 'Net result ÷ expenses' }}</small></div>
        </div>
    </div>

    <div class="dashboard-columns">
        <div>
            <section class="panel chart-panel" aria-labelledby="performance-heading">
                <div class="panel-head">
                    <div><h2 id="performance-heading">Sales & expenses</h2><p class="muted">Daily performance · {{ now()->subDays(6)->format('M j') }} – {{ now()->format('M j, Y') }}</p></div>
                    <div class="legend-group"><span class="legend sales-key">Sales</span><span class="legend expense-key">Expenses</span></div>
                </div>
                @if($hasChartData)
                    <div class="chart">
                        <svg viewBox="0 0 760 295" role="img" aria-labelledby="chart-title chart-description">
                            <title id="chart-title">Sales and expenses over the last seven days</title>
                            <desc id="chart-description">Amounts in Philippine pesos. Blue bars show posted sales; amber bars show approved expenses. Exact daily amounts are available in the table below.</desc>
                            @for($tick = 0; $tick <= 4; $tick++)
                                @php
                                    $y = 235 - $tick * 50;
                                @endphp
                                <line x1="77" y1="{{ $y }}" x2="744" y2="{{ $y }}" stroke="#e9eef6" stroke-dasharray="{{ $tick === 0 ? '0' : '3 4' }}" />
                                <text x="67" y="{{ $y + 4 }}" text-anchor="end" font-size="10" fill="#7e8ca2">{{ number_format($chartMax * $tick / 4, 0) }}</text>
                            @endfor
                            @foreach($labels as $i => $label)
                                @php
                                    $x = 103 + $i * 93;
                                    $saleHeight = 200 * $salesSeries[$i] / $chartMax;
                                    $expenseHeight = 200 * $expenseSeries[$i] / $chartMax;
                                @endphp
                                <rect x="{{ $x }}" y="{{ 235 - $saleHeight }}" width="22" height="{{ $saleHeight }}" rx="4" fill="#3268e8"><title>{{ $label }} sales: ₱{{ number_format($salesSeries[$i], 2) }}</title></rect>
                                <rect x="{{ $x + 27 }}" y="{{ 235 - $expenseHeight }}" width="22" height="{{ $expenseHeight }}" rx="4" fill="#e3a269"><title>{{ $label }} expenses: ₱{{ number_format($expenseSeries[$i], 2) }}</title></rect>
                                <text x="{{ $x + 24 }}" y="260" text-anchor="middle" font-size="10" fill="#7e8ca2">{{ $label }}</text>
                            @endforeach
                            <text x="77" y="16" font-size="9" fill="#8794a8">AMOUNT (PHP)</text>
                        </svg>
                    </div>
                    <details class="chart-data">
                        <summary>View daily amounts</summary>
                        <div class="tablewrap"><table><caption class="sr-only">Daily sales and approved expenses in Philippine pesos</caption><thead><tr><th>Date</th><th class="numeric">Sales</th><th class="numeric">Expenses</th></tr></thead><tbody>@foreach($labels as $i => $label)<tr><th scope="row">{{ $label }}</th><td class="numeric">₱{{ number_format($salesSeries[$i], 2) }}</td><td class="numeric">₱{{ number_format($expenseSeries[$i], 2) }}</td></tr>@endforeach</tbody></table></div>
                    </details>
                @else
                    <div class="chart-empty">
                        <div class="chart-empty-icon"><x-icon name="sales" /></div>
                        <strong>Your next chapter starts here</strong>
                        <span>No sales or approved expenses in the last seven days. Record activity to see your daily performance.</span>
                        <a class="btn btn-light" href="{{ route('sales') }}"><x-icon name="plus" /> Record your first sale</a>
                    </div>
                @endif
                <p class="chart-note"><x-icon name="info" /><span>The chart covers the last seven days. Summary cards show all-time totals for the active business.</span></p>
            </section>
            <div class="dashboard-grid">
                <section class="panel">
                    <div class="guide-header"><x-icon name="trend" /><h2>Understand your numbers</h2></div>
                    <p class="guide-copy">Net result compares posted sales with approved expenses. A positive result means sales exceed recorded spending; it is not a reconciled cash balance.</p>
                    <p class="guide-copy">Return on expenses = net result ÷ approved expenses × 100. It appears once approved expenses are recorded.</p>
                </section>
                <section class="panel">
                    <div class="guide-header"><x-icon name="shield" /><h2>A good close starts with a check</h2></div>
                    <ul class="check-list">
                        <li><x-icon name="check" /> Review sales and supporting references.</li>
                        <li><x-icon name="check" /> Check expense vouchers before approval.</li>
                        <li><x-icon name="check" /> Reconcile cash and review team attendance.</li>
                    </ul>
                </section>
            </div>
        </div>
        <div class="dashboard-side">
            <section class="panel quick-actions">
                <h2>Keep things moving</h2>
                <div class="panel-kicker">Your everyday shortcuts</div>
                <a class="quick-link" href="{{ route('sales') }}"><x-icon name="sales" /><span><strong>Sales ledger</strong><small>Record and review sales</small></span><x-icon name="chevron" /></a>
                <a class="quick-link" href="{{ route('expenses') }}"><x-icon name="receipt" /><span><strong>Manage expenses</strong><small>Review vouchers and spending</small></span><x-icon name="chevron" /></a>
                <a class="quick-link" href="{{ route('attendance') }}"><x-icon name="calendar" /><span><strong>Team attendance</strong><small>Keep daily records up to date</small></span><x-icon name="chevron" /></a>
                <a class="quick-link" href="{{ route('inventory') }}"><x-icon name="box" /><span><strong>Supplies inventory</strong><small>Check quantities and movements</small></span><x-icon name="chevron" /></a>
            </section>
            <section class="panel context-card">
                <x-icon name="buildings" />
                <h2>See the bigger picture</h2>
                <p>Compare sales, expenses, and teams across all your active businesses in one place.</p>
                <a class="text-link" href="{{ route('dashboard.all-businesses') }}">View all businesses <x-icon name="arrow" /></a>
            </section>
        </div>
    </div>
@endsection
