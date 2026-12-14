@extends('layouts.app')
@section('title', 'All Businesses')
@section('content')
    <div class="page-head">
        <div><div class="eyebrow">Workspace / Consolidated monitoring</div><h1>All businesses</h1><p class="muted">Compare performance and operations across your active businesses.</p></div>
        <a class="btn btn-light" href="{{ route('businesses') }}"><x-icon name="switch" /> Switch business</a>
    </div>
    <section class="panel data-panel" aria-labelledby="business-table-heading">
        <div class="data-toolbar"><div><h2 id="business-table-heading">Business performance</h2><span class="muted">All-time posted sales and approved expenses</span></div><span class="count-badge">{{ count($businesses) }} businesses</span></div>
        <div class="tablewrap">
            <table>
                <thead><tr><th scope="col">Business</th><th scope="col" class="numeric">Active employees</th><th scope="col" class="numeric">Total sales</th><th scope="col" class="numeric">Approved expenses</th><th scope="col" class="numeric">Supply items</th></tr></thead>
                <tbody>
                    @forelse($businesses as $row)
                        <tr><td><strong>{{ $row['business']->name }}</strong><div class="muted">{{ $row['business']->code }}</div></td><td class="numeric">{{ $row['employees'] }}</td><td class="numeric">₱{{ number_format($row['sales'], 2) }}</td><td class="numeric">₱{{ number_format($row['expenses'], 2) }}</td><td class="numeric">{{ $row['stock_items'] }}</td></tr>
                    @empty
                        <tr><td colspan="5"><div class="empty-state"><x-icon name="buildings" /><strong>No businesses to compare yet</strong><span>Add a business to start monitoring performance.</span><a class="btn btn-light" href="{{ route('businesses') }}">Manage businesses</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection