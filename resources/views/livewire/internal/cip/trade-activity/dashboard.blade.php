<div>
    @section('title')
        Trade Programme Activities
    @endsection

    <style>
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
        .table-warning-header th {
            background-color: var(--bs-warning-bg-subtle);
            color: var(--bs-emphasis-color);
            border-bottom: 2px solid var(--bs-warning);
        }
    </style>

    <div class="container-fluid py-3">
        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4" style="padding-top: env(safe-area-inset-top, 0px);">
            <div class="card-body py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div>
                    <h1 class="h4 fw-bold mb-1">TRADE Programme Activities</h1>
                    <p class="text-body-secondary small mb-0">
                        Overview of activities across all districts &mdash;
                        <span class="fw-semibold text-body-emphasis">{{ $financialYear }}</span>
                    </p>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="financialYearSelect" class="text-body-secondary small text-nowrap mb-0">
                        Financial Year:
                    </label>
                    <select id="financialYearSelect"
                        wire:model.live="financialYear"
                        class="form-select form-select-sm fw-semibold border-warning focus-ring focus-ring-warning"
                        style="min-width: 130px;">
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- KPI Summary Row -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 border-start border-4 border-warning shadow-sm">
                    <div class="card-body">
                        <div class="text-body-secondary small fw-medium text-uppercase">Participants</div>
                        <div class="fs-1 fw-bold tabular-nums my-1 text-warning-emphasis">
                            {{ number_format($kpis['participants']) }}
                        </div>
                        <div class="text-body-secondary small">across all activities</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-body-secondary small fw-medium text-uppercase">Women</div>
                        <div class="fs-1 fw-bold tabular-nums my-1">{{ $kpis['women_pct'] }}%</div>
                        <div class="text-body-secondary small">{{ number_format($kpis['women']) }} women</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-body-secondary small fw-medium text-uppercase">Youth</div>
                        <div class="fs-1 fw-bold tabular-nums my-1">{{ number_format($kpis['youth']) }}</div>
                        <div class="text-body-secondary small">counted within totals</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-body-secondary small fw-medium text-uppercase">Persons with disabilities</div>
                        <div class="fs-1 fw-bold tabular-nums my-1">{{ number_format($kpis['pwd']) }}</div>
                        <div class="text-body-secondary small">counted within totals</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 ApexCharts Row -->
        <div class="row g-3 mb-4" wire:ignore>
            <!-- Chart 1: Participants by Activity -->
            <div class="col-12 col-lg-6 col-xxl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h3 class="h6 fw-semibold mb-0">Participants by Activity</h3>
                        <small class="text-body-secondary">Total reach per activity</small>
                    </div>
                    <div class="card-body pt-2">
                        <div id="chart-activities" style="min-height: 260px;"></div>
                    </div>
                </div>
            </div>

            <!-- Chart 2: Gender Breakdown -->
            <div class="col-12 col-lg-6 col-xxl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h3 class="h6 fw-semibold mb-0">Gender Distribution</h3>
                        <small class="text-body-secondary">Male vs. Female share</small>
                    </div>
                    <div class="card-body pt-2">
                        <div id="chart-gender" style="min-height: 260px;"></div>
                    </div>
                </div>
            </div>

            <!-- Chart 3: Reach by EPA -->
            <div class="col-12 col-lg-6 col-xxl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h3 class="h6 fw-semibold mb-0">Participants by EPA</h3>
                        <small class="text-body-secondary">Across Dedza &amp; Mchinji</small>
                    </div>
                    <div class="card-body pt-2">
                        <div id="chart-epa" style="min-height: 260px;"></div>
                    </div>
                </div>
            </div>

            <!-- Chart 4: Youth & Disability Inclusion -->
            <div class="col-12 col-lg-6 col-xxl-3">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pt-3 pb-0">
                        <h3 class="h6 fw-semibold mb-0">Inclusion Metrics</h3>
                        <small class="text-body-secondary">Youth &amp; PWDs per activity</small>
                    </div>
                    <div class="card-body pt-2">
                        <div id="chart-inclusion" style="min-height: 260px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Header -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h2 class="h5 fw-bold mb-0">Activities Breakdown</h2>

        </div>

        <!-- Stacked Activity Cards Container -->
        <div class="row g-4" wire:loading.class="opacity-50">
            @forelse($activities as $activity)
                <div class="col-12 col-xxl-12">
                    <div class="card border-0 shadow-sm">
                        <!-- Activity Card Header -->
                        <div class="card-header bg-white py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                        Activity {{ $loop->iteration }}
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">{{ $activity['title'] }}</h3>
                                </div>
                                <div class="text-body-secondary small">{{ $activity['subtitle'] }}</div>
                            </div>
                            <span class="badge bg-warning text-dark fs-6 px-3 py-2 rounded-pill tabular-nums">
                                {{ number_format($activity['total']) }} <span class="fw-normal small">participants</span>
                            </span>
                        </div>

                        <!-- Activity Card Table -->
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0 tabular-nums">
                                <thead class="table-warning-header">
                                    <tr>
                                        <th class="ps-4">District</th>
                                        <th>EPA</th>
                                        <th class="text-center">Sections</th>
                                        <th>Name of Group</th>
                                        <th class="text-end">Male</th>
                                        <th class="text-end">Female</th>
                                        <th class="text-end">Youth</th>
                                        <th class="text-end">Disability</th>
                                        <th class="text-end pe-4">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activity['districts'] as $districtName => $rows)
                                        @foreach($rows as $index => $row)
                                            <tr>
                                                @if($index === 0)
                                                    <td rowspan="{{ count($rows) }}" class="ps-4 fw-medium bg-body-tertiary">
                                                        {{ $districtName }}
                                                    </td>
                                                @endif
                                                <td class="fw-medium">{{ $row['epa'] }}</td>
                                                <td class="text-center">{{ $row['sections'] }}</td>
                                                <td>{{ $row['group'] }}</td>
                                                <td class="text-end">{{ $row['male'] }}</td>
                                                <td class="text-end">{{ $row['female'] }}</td>
                                                <td class="text-end">{{ $row['youth'] }}</td>
                                                <td class="text-end">{{ $row['disability'] }}</td>
                                                <td class="text-end fw-bold pe-4">{{ $row['total'] }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm text-center py-5">
                        <div class="text-body-secondary">No activities recorded for {{ $financialYear }}.</div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    @script
    <script>
        let charts = {};

        const renderCharts = (payload) => {
            Object.values(charts).forEach(chart => chart && chart.destroy());

            // 1. Participants by Activity (Horizontal Bar)
            charts.activities = new ApexCharts(document.querySelector('#chart-activities'), {
                chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'inherit' },
                series: [{ name: 'Participants', data: payload.activityTotals }],
                xaxis: { categories: payload.activityShortLabels },
                plotOptions: { bar: { horizontal: true, borderRadius: 4, barHeight: '55%' } },
                colors: ['#ffc107'],
                dataLabels: { enabled: true, style: { colors: ['#212529'] } },
                grid: { borderColor: '#f1f3f5' }
            });

            // 2. Gender Breakdown (Donut)
            charts.gender = new ApexCharts(document.querySelector('#chart-gender'), {
                chart: { type: 'donut', height: 260, fontFamily: 'inherit' },
                series: [payload.femaleTotal, payload.maleTotal],
                labels: ['Female', 'Male'],
                colors: ['#ffc107', '#495057'],
                legend: { position: 'bottom' },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '68%',
                            labels: {
                                show: true,
                                total: { show: true, label: 'Total', color: '#6c757d' }
                            }
                        }
                    }
                }
            });

            // 3. Participants by EPA (Column Bar)
            charts.epa = new ApexCharts(document.querySelector('#chart-epa'), {
                chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'inherit' },
                series: [{ name: 'Participants', data: payload.epaTotals }],
                xaxis: { categories: payload.epaLabels },
                plotOptions: { bar: { borderRadius: 4, columnWidth: '50%', distributed: true } },
                colors: ['#ffc107', '#ffca2c', '#e0a800', '#6c757d'],
                legend: { show: false },
                dataLabels: { enabled: true, style: { colors: ['#212529'] } },
                grid: { borderColor: '#f1f3f5' }
            });

            // 4. Youth & Disability Inclusion (Grouped Bar)
            charts.inclusion = new ApexCharts(document.querySelector('#chart-inclusion'), {
                chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'inherit' },
                series: [
                    { name: 'Youth', data: payload.activityYouth },
                    { name: 'Disability', data: payload.activityPwd }
                ],
                xaxis: { categories: payload.activityShortLabels },
                plotOptions: { bar: { borderRadius: 3, columnWidth: '60%' } },
                colors: ['#ffc107', '#212529'],
                legend: { position: 'bottom' },
                dataLabels: { enabled: false },
                grid: { borderColor: '#f1f3f5' }
            });

            Object.values(charts).forEach(chart => chart.render());
        };

        renderCharts(@json($chartData));

        $wire.on('charts-updated', ({ chartData }) => {
            renderCharts(chartData);
        });
    </script>
    @endscript
</div>
