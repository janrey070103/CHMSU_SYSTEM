<x-app-layout>
    <x-slot name="header">
        System Reports
    </x-slot>

    <!-- Header Actions -->
    <div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-end gap-4">
        <div>
            <h1 class="text-3xl font-black text-gray-800 tracking-tight">System Reports & Analytics
            </h1>
            <p class="text-sm text-gray-500 mt-1 font-medium">Overview of operational metrics and
                performance.</p>
        </div>
        <form action="{{ route('reports.index') }}" method="GET"
            class="flex items-center gap-2 bg-white p-2 rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 transition-colors">
            <div>
                <label class="sr-only">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                    class="text-sm border-gray-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-600 shadow-sm font-medium transition-colors">
            </div>
            <span class="text-gray-400 font-bold text-sm">to</span>
            <div>
                <label class="sr-only">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                    class="text-sm border-gray-200 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-gray-600 shadow-sm font-medium transition-colors">
            </div>
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition-colors flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                    </path>
                </svg>
                Filter
            </button>
        </form>
    </div>

    <div class="space-y-6">
        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Requests -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 transition-colors flex items-start justify-between">
                <div>
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                        Total Requests</h3>
                    <div class="text-3xl font-black text-blue-700">{{ $totalRequests }}</div>
                </div>
                <div class="p-3 bg-blue-50 rounded-lg text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Closed Requests -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 transition-colors flex items-start justify-between">
                <div>
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                        Closed Requests</h3>
                    <div class="text-3xl font-black text-green-600">{{ $completedRequests }}</div>
                </div>
                <div class="p-3 bg-green-50 rounded-lg text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
            </div>

            <!-- Total Tasks -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 transition-colors flex items-start justify-between">
                <div>
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                        Total Tasks</h3>
                    <div class="text-3xl font-black text-purple-700">{{ $totalTasks }}</div>
                </div>
                <div class="p-3 bg-purple-50 rounded-lg text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4">
                        </path>
                    </svg>
                </div>
            </div>

            <!-- Completed Tasks -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] p-6 border border-gray-100 transition-colors flex items-start justify-between">
                <div>
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                        Completed Tasks</h3>
                    <div class="text-3xl font-black text-teal-600">{{ $completedTasks }}</div>
                </div>
                <div class="p-3 bg-teal-50 rounded-lg text-teal-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Charts Row 1 -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Request Trends Line Chart -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 p-6 lg:col-span-2 transition-colors">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Request Volume Trend</h3>
                @if(count($trendCounts) > 0)
                    <div id="trendChart" class="w-full h-[300px]"></div>
                @else
                    <div class="h-[300px] flex items-center justify-center text-gray-400 text-sm font-bold">
                        No data for
                        selected period</div>
                @endif
            </div>

            <!-- Category Breakdown Doughnut -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 p-6 transition-colors">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Requests by Category</h3>
                @if(count($categoryCounts) > 0)
                    <div id="categoryChart" class="w-full h-[300px] flex items-center justify-center"></div>
                @else
                    <div class="h-[300px] flex items-center justify-center text-gray-400 text-sm font-bold">
                        No data for
                        selected period</div>
                @endif
            </div>
        </div>

        <!-- Charts Row 2 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Staff Workload Bar Chart -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 p-6 relative transition-colors">
                <h3 class="text-sm font-bold text-gray-800 mb-4">Staff Task Workload</h3>
                @if(count($staffNames) > 0)
                    <div id="staffChart" class="w-full h-[300px]"></div>
                @else
                    <div class="h-[300px] flex items-center justify-center text-gray-400 text-sm font-bold">
                        No data for
                        selected period</div>
                @endif
            </div>

            <!-- Requests by Unit Table -->
            <div
                class="bg-white rounded-xl shadow-[0_2px_10px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden flex flex-col h-[396px] transition-colors">
                <div class="px-6 py-4 border-b border-gray-100 bg-white transition-colors">
                    <h3 class="text-sm font-bold text-gray-800">Requests per Unit</h3>
                </div>
                <div class="divide-y divide-gray-50 flex-1 overflow-y-auto">
                    @forelse($requestsByUnit as $stat)
                        <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50/50 transition-colors">
                            <span
                                class="text-sm font-semibold text-gray-700">{{ $stat->unit->name ?? 'Unknown Unit' }}</span>
                            <span
                                class="bg-blue-50 text-blue-700 text-xs font-black px-2.5 py-1 rounded-md shadow-sm border border-blue-100">
                                {{ $stat->count }}
                            </span>
                        </div>
                    @empty
                        <div class="p-8 flex flex-col items-center justify-center text-center h-full">
                            <svg class="w-10 h-10 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4">
                                </path>
                            </svg>
                            <span class="text-sm font-medium text-gray-500">No data available for
                                selected period.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- ApexCharts CDN and Initialization -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const isDark = false;
            const gridBorderColor = '#f1f5f9';
            const chartTheme = 'light';

            @if(count($trendCounts) > 0)
                // Trend Chart
                var trendCounts = @json($trendCounts);
                var completedTasksCounts = @json($completedTasksCounts);

                var maxCount = Math.max(...trendCounts, ...completedTasksCounts);
                var optimalTicks = maxCount < 5 ? (maxCount === 0 ? 1 : maxCount) : 5;

                var trendOptions = {
                    series: [{
                        name: 'New Requests',
                        data: trendCounts
                    }, {
                        name: 'Completed Tasks',
                        data: completedTasksCounts
                    }],
                    chart: {
                        type: 'area',
                        height: 300,
                        toolbar: { show: false },
                        fontFamily: 'inherit',
                        parentHeightOffset: 0,
                        background: 'transparent'
                    },
                    theme: {
                        mode: chartTheme
                    },
                    colors: ['#3B82F6', '#10B981'],
                    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05, stops: [0, 90, 100] } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    tooltip: { enabled: true, theme: chartTheme, shared: true, intersect: false },
                    xaxis: {
                        categories: @json($trendDates),
                        axisBorder: { show: false },
                        axisTicks: { show: false },
                        tickAmount: Math.min(10, trendCounts.length),
                        labels: { style: { colors: '#94a3b8', fontSize: '11px', fontWeight: 500 } }
                    },
                    yaxis: {
                        min: 0,
                        tickAmount: optimalTicks,
                        labels: {
                            formatter: function (val) { return Math.floor(val); },
                            style: { colors: '#94a3b8', fontSize: '11px', fontWeight: 500 }
                        }
                    },
                    grid: {
                        borderColor: gridBorderColor,
                        strokeDashArray: 4,
                        padding: { top: 0, right: 0, bottom: 0, left: 10 }
                    }
                };
                new ApexCharts(document.querySelector("#trendChart"), trendOptions).render();
            @endif

                @if(count($categoryCounts) > 0)
                    // Category Chart
                    var catOptions = {
                        series: @json($categoryCounts),
                        chart: { type: 'donut', height: 320, fontFamily: 'inherit', background: 'transparent' },
                        theme: { mode: chartTheme },
                        labels: @json($categoryNames),
                        colors: ['#3B82F6', '#10B981', '#8B5CF6', '#F59E0B', '#EF4444', '#6B7280'],
                        plotOptions: { donut: { size: '70%', labels: { show: true, total: { showAlways: true, show: true } } } },
                        dataLabels: { enabled: false },
                        legend: { position: 'bottom' },
                        stroke: { width: 1, colors: ['#fff'] },
                        tooltip: {
                            enabled: true, theme: chartTheme,
                            y: { formatter: function (val) { return val + " requests" } }
                        }
                    };
                    new ApexCharts(document.querySelector("#categoryChart"), catOptions).render();
                @endif

                @if(count($staffNames) > 0)
                    // Staff Chart
                    var staffOptions = {
                        series: [{
                            name: 'Completed Tasks',
                            data: @json($staffCompleted)
                        }, {
                            name: 'Open Tasks',
                            data: @json($staffOpen)
                        }],
                        chart: { type: 'bar', height: 300, stacked: true, toolbar: { show: false }, fontFamily: 'inherit', background: 'transparent' },
                        theme: { mode: chartTheme },
                        colors: ['#10B981', '#CBD5E1'],
                        plotOptions: { bar: { horizontal: true, borderRadius: 3 } },
                        dataLabels: { enabled: true, formatter: function (val) { return val > 0 ? val : ""; } },
                        tooltip: { enabled: true, theme: chartTheme },
                        xaxis: { categories: @json($staffNames) },
                        legend: { position: 'top', horizontalAlign: 'right' },
                        grid: { borderColor: gridBorderColor, strokeDashArray: 4 }
                    };
                    new ApexCharts(document.querySelector("#staffChart"), staffOptions).render();
                @endif
        });
    </script>
</x-app-layout>