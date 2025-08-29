@extends('layout.main')

{{-- @section('header')
<div class="row mb-2">
    <div class="col-sm-6">
      <h1>Dashboard</h1>
    </div>
    <div class="col-sm-6">
      <ol class="breadcrumb float-sm-right">
        <li class="breadcrumb-item"><a href="#">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </div>
  </div>
@endsection --}}

@section('content')
              <div id="dashboard-page" class="page">
                <div class="page-header">
                    <h1 class="page-title">Dashboard</h1>
                </div>

                <div class="stats-grid">
                    <div class="card">
                        <div class="card-header">
                            <span class="card-title">Total Items</span>
                            
                            <svg class="icon text-blue" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                        </div>
                        <div class="card-value" id="total-items">{{ number_format($totalItems) }}</div>
                        <div class="card-description">Consist of {{number_format($totalMaterials)}} Materials and {{number_format($totalProducts)}} Products</div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <span class="card-title">Low Stock Alerts</span>
                            <svg class="icon text-red" viewBox="0 0 24 24">
                                <path d="M1 21h22L12 2 1 21zm12-3h-2v-2h2v2zm0-4h-2v-4h2v4z"/>
                            </svg>
                        </div>
                        <div class="card-value text-red" id="low-stock-count">{{ $lowStockCount }}</div>
                        <div class="card-description">Items need restocking</div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <span class="card-title">Transactions</span>
                            <svg class="icon text-green" viewBox="0 0 24 24">
                                <path d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z"/>
                            </svg>
                        </div>
                        <div class="card-value" id="total-transactions">{{$totaltransaction}}</div>
                        <div class="card-description">This month</div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <span class="card-title">Production Report</span>
                            <svg class="icon text-yellow" viewBox="0 0 24 24">
                                <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
                            </svg>
                        </div>
                        <div class="card-value" id="production-report">{{$recentproduction}}</div>
                        <div class="card-description">Production Occured in 7 Days</div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Low Stock Alerts</h3>
                        </div>
                        <div id="low-stock-alerts">
                            <!-- Low stock alerts will be populated here -->
                            @forelse ($lowStockItems as $item)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div class="font-medium">{{ $item->name }}</div>
                                        <div style="font-size: 0.75rem; color: #64748b;">SKU: {{ $item->sku }}</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div class="font-medium text-red">{{ $item->current }} left</div>
                                        <div style="font-size: 0.75rem; color: #64748b;">Min: {{ $item->minimal }}</div>
                                    </div>
                                </div>
                            @empty
                                <div style="font-size: 0.875rem; color: #64748b;">No low stock items</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Transactions</h3>
                        </div>
                        <div id="recent-transactions">
                            @forelse ($recentTransactions as $transaction)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid #e2e8f0;">
                                    <div>
                                        <div class="font-medium">{{ $transaction->partner->name }}</div>
                                        <div style="font-size: 0.75rem; color: #64748b;">{{ ucfirst($transaction->type) }} - {{ ucfirst($transaction->status) }}</div>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-size: 0.75rem; color: #64748b;">{{ $transaction->date }}</div>
                                    </div>
                                </div>
                            @empty
                                <div style="font-size: 0.875rem; color: #64748b;">No recent transactions</div>
                            @endforelse
                        </div>
                    </div>
                </div>
              </div>
@endsection