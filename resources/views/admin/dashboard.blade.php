@extends('admin.app')


@section('content')
 
 

    <section class="content">
      <div class="row g-3">
        <div class="col-12 col-md-6 col-xl-4">
          <article class="stat-card">
            <div class="stat-main"><i class="bi bi-tag stat-icon"></i><div class="stat-info"><div class="stat-label">Sales</div><div class="stat-value">54</div><div class="stat-sub">this month</div></div></div>
            <div class="stat-bottom"><span><i class="bi bi-caret-up-fill trend"></i>340 %</span><svg class="sparkline" viewBox="0 0 135 36" aria-hidden="true"><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10 L134 36 L1 36Z" fill="#d9f7ef"/><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10" fill="none" stroke="#39c6a0" stroke-width="2"/></svg></div>
          </article>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
          <article class="stat-card">
            <div class="stat-main"><i class="bi bi-cash-coin stat-icon"></i><div class="stat-info"><div class="stat-label">Money</div><div class="stat-value">98</div><div class="stat-sub">this month</div></div></div>
            <div class="stat-bottom"><span><i class="bi bi-caret-up-fill trend"></i>90%</span><svg class="sparkline" viewBox="0 0 135 36"><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10 L134 36 L1 36Z" fill="#d9f7ef"/><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10" fill="none" stroke="#39c6a0" stroke-width="2"/></svg></div>
          </article>
        </div>
        <div class="col-12 col-md-6 col-xl-4">
          <article class="stat-card">
            <div class="stat-main"><i class="bi bi-hand-thumbs-up stat-icon"></i><div class="stat-info"><div class="stat-label">Clients</div><div class="stat-value">87</div><div class="stat-sub">this month</div></div></div>
            <div class="stat-bottom"><span><i class="bi bi-caret-up-fill trend"></i>280 %</span><svg class="sparkline" viewBox="0 0 135 36"><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10 L134 36 L1 36Z" fill="#d9f7ef"/><path d="M1 32 L12 17 L20 23 L31 11 L40 21 L51 19 L61 12 L72 20 L83 17 L94 22 L105 7 L116 13 L126 3 L134 10" fill="none" stroke="#39c6a0" stroke-width="2"/></svg></div>
          </article>
        </div>
      </div>
<div class="card shadow-sm my-4">
    <div class="card-body">
{{-- <h2>{{ $restaurant->name }}</h2> --}}
        <h5>My Subscription</h5>

        @if($subscription)
            <h4>{{ $subscription->plan->name }} Plan</h4>

            <p>
                Status:
                <span class="badge bg-success">
                    {{ ucfirst($subscription->status) }}
                </span>
            </p>

            <p>
                Expiry:
                {{ $subscription->ends_at?->format('d M Y') ?? 'Unlimited' }}
            </p>

            @if($subscription->ends_at)
                <p>
                    Days Remaining:
                    {{ max(0, now()->startOfDay()->diffInDays(
                        $subscription->ends_at->startOfDay(),
                        false
                    )) }}
                </p>
            @endif
        @else
            <p class="text-danger">No active subscription found.</p>
        @endif

    </div>
</div>
      <section class="table-card">
        <div class="table-head"><h2>Data Table</h2><button class="btn-add" data-bs-toggle="modal" data-bs-target="#recordModal" id="addBtn"><i class="bi bi-plus-lg me-1"></i>Add Data</button></div>
        <div class="table-responsive">
          <table class="table align-middle">
            <thead><tr><th>#</th><th>Name</th><th>Company</th><th>Sales</th><th>Date</th><th>Status</th><th class="text-center">Actions</th></tr></thead>
            <tbody id="recordsBody"></tbody>
          </table>
          <div class="empty d-none" id="emptyState">No records found. Try another search or add a new record.</div>
        </div>
        <div class="table-footer">
          <select class="page-size" id="pageSize" aria-label="Rows per page"><option>5</option><option selected>10</option><option>25</option><option>50</option></select>
          <nav aria-label="Table pagination"><ul class="pagination" id="pagination"></ul></nav>
        </div>
      </section>
    </section>
 
@endsection
