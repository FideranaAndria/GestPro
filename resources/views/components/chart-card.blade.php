<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">{{ $title }}</h6>
        @if(isset($filter) && $filter)
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-primary chart-period-btn active" data-period="week">Semaine</button>
            <button type="button" class="btn btn-outline-primary chart-period-btn" data-period="month">Mois</button>
        </div>
        @endif
    </div>
    <div class="card-body">
        <div class="chart-container">
            <canvas id="{{ $chartId }}" height="{{ $height ?? '200' }}"></canvas>
        </div>
    </div>
</div>