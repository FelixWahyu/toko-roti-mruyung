@extends('layouts.superadmin-app')

@section('content')
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Dashboard</h1>
            <p class="text-xs text-gray-500 mt-0.5">Selamat datang kembali, {{ Auth::user()->name }}</p>
        </div>
        <div class="mt-2 md:mt-0 text-left md:text-right">
            <p class="text-xs font-medium text-gray-700">{{ $dateNow->format('D') }}, {{ $dateNow->format('d F Y') }}</p>
            <p class="text-xs text-gray-400">{{ $dateNow->format('H:i A') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-sm border border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Menu</h3>
                <p class="mt-1.5 text-2xl font-bold text-gray-900 tracking-tight">{{ $totalMenus }}</p>
            </div>
            <div class="bg-gray-100 p-2.5 rounded-sm text-gray-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-sm border border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Video</h3>
                <p class="mt-1.5 text-2xl font-bold text-gray-900 tracking-tight">{{ $totalVideo }}</p>
            </div>
            <div class="bg-gray-100 p-2.5 rounded-sm text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                    d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9A2.25 2.25 0 0 0 13.5 5.25h-9A2.25 2.25 0 0 0 2.25 7.5v9A2.25 2.25 0 0 0 4.5 18.75Z" />
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-sm border border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Pengguna</h3>
                <p class="mt-1.5 text-2xl font-bold text-gray-900 tracking-tight">{{ $totalUsers }}</p>
            </div>
            <div class="bg-gray-100 p-2.5 rounded-sm text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                    stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </div>
        </div>
        <div class="bg-white p-5 rounded-sm border border-gray-200 flex items-center justify-between">
            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total Produk</h3>
                <p class="mt-1.5 text-2xl font-bold text-gray-900 tracking-tight">{{ $totalProduct }}</p>
            </div>
            <div class="bg-gray-100 p-2.5 rounded-sm text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6">
  <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75-1.5.75a3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0L3 16.5m15-3.379a48.474 48.474 0 0 0-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 0 1 6 13.12M12.265 3.11a.375.375 0 1 1-.53 0L12 2.845l.265.265Zm-3 0a.375.375 0 1 1-.53 0L9 2.845l.265.265Zm6 0a.375.375 0 1 1-.53 0L15 2.845l.265.265Z" />
</svg>
            </div>
        </div>
    </div>

    <!-- <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mt-4">
        <div class="lg:col-span-2 bg-white p-5 rounded-sm border border-gray-200">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 pb-3 border-b border-gray-100">
                <h3 class="text-base font-bold text-gray-900 tracking-tight">{{ $chartTitle }}</h3>
                <div class="flex space-x-1 bg-gray-100 p-1 rounded-sm mt-2 sm:mt-0">
                    <a href="{{ route('admin.dashboard.index', ['filter' => 'daily']) }}"
                        class="px-2.5 py-1 text-xs font-semibold rounded-sm transition-colors {{ $filter == 'daily' ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Harian
                    </a>
                    <a href="{{ route('admin.dashboard.index', ['filter' => 'weekly']) }}"
                        class="px-2.5 py-1 text-xs font-semibold rounded-sm transition-colors {{ $filter == 'weekly' ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Mingguan
                    </a>
                    <a href="{{ route('admin.dashboard.index', ['filter' => 'monthly']) }}"
                        class="px-2.5 py-1 text-xs font-semibold rounded-sm transition-colors {{ $filter == 'monthly' ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Bulanan
                    </a>
                    <a href="{{ route('admin.dashboard.index', ['filter' => 'yearly']) }}"
                        class="px-2.5 py-1 text-xs font-semibold rounded-sm transition-colors {{ $filter == 'yearly' ? 'bg-gray-900 text-white' : 'text-gray-600 hover:text-gray-900' }}">
                        Tahunan
                    </a>
                </div>
            </div>
            <canvas id="salesChart" class="mt-2"></canvas>
        </div>
        <div class="bg-white p-5 rounded-sm border border-gray-200">
            @if (auth()->user()->role == 'owner')
                <h3 class="text-base font-bold text-gray-900 tracking-tight mb-4 pb-3 border-b border-gray-100">5 Produk Terlaris</h3>
                @if (!empty($topProductsLabels))
                    <canvas id="topProductsChart"></canvas>
                @else
                    <p class="text-xs text-center text-gray-500 py-8">Belum ada data penjualan yang cukup.</p>
                @endif
            @elseif(auth()->user()->role == 'admin')
                <h3 class="text-base font-bold text-gray-900 tracking-tight mb-4 pb-3 border-b border-gray-100">Aktivitas Terbaru</h3>
                <div class="space-y-3">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between p-2.5 bg-gray-50 rounded-sm border border-gray-100">
                            <div class="flex items-center space-x-3">
                                <div
                                    class="w-7 h-7 rounded-sm flex items-center justify-center text-xs font-bold
                            @if ($order->status == 'pending') bg-yellow-100 text-yellow-800 @endif
                            @if ($order->status == 'paid') bg-sky-100 text-sky-800 @endif
                            @if ($order->status == 'processing') bg-gray-200 text-gray-800 @endif
                            @if ($order->status == 'shipped') bg-purple-100 text-purple-800 @endif
                            @if ($order->status == 'completed') bg-emerald-100 text-emerald-800 @endif
                            @if ($order->status == 'cancelled') bg-red-100 text-red-800 @endif ">
                                    #
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-900">
                                        {{ $order->order_code }}
                                    </p>
                                    <p class="text-[11px] text-gray-500">
                                        {{ $order->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('admin.orders.show', $order) }}"
                                class="text-xs font-semibold text-gray-900 hover:underline px-2 py-1 bg-white border border-gray-200 rounded-sm">
                                Detail
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-center text-gray-500 py-8">Belum ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            @endif
        </div>
    </div> -->

    @if ($limitStok->isNotEmpty())
        <div class="mt-4 bg-white p-5 rounded-sm border border-gray-200">
            <div class="flex items-center space-x-2 mb-4 pb-3 border-b border-gray-100">
                <div class="bg-red-100 p-1.5 rounded-sm text-red-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 tracking-tight">Peringatan Stok Rendah</h3>
            </div>
            <div class="overflow-x-auto border border-gray-200 rounded-sm">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-700 uppercase">Gambar</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-700 uppercase">Produk</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-700 uppercase">Kategori</th>
                            <th class="px-4 py-2.5 text-left text-xs font-semibold text-gray-700 uppercase">Sisa Stok</th>
                            @if (auth()->user()->role == 'admin')
                                <th class="px-4 py-2.5 text-right text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($limitStok as $product)
                            <tr>
                                <td class="px-4 py-2.5">
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="h-10 w-10 object-cover rounded-sm border border-gray-200">
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap font-medium text-gray-900">{{ $product->name }}
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap text-gray-600">
                                    {{ $product->category->name }}
                                </td>
                                <td class="px-4 py-2.5 whitespace-nowrap font-bold text-red-600">
                                    {{ $product->stock }}</td>
                                @if (auth()->user()->role == 'admin')
                                    <td class="px-4 py-2.5 whitespace-nowrap text-right">
                                        <a href="{{ route('admin.products.edit', $product) }}"
                                            class="inline-flex items-center text-xs font-semibold bg-gray-900 px-3 py-1.5 text-white rounded-sm hover:bg-gray-800 transition">
                                            Update
                                        </a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [{
                        label: 'Pendapatan',
                        data: @json($chartData),
                        backgroundColor: 'rgba(17, 24, 39, 0.9)',
                        borderColor: 'rgba(17, 24, 39, 1)',
                        borderWidth: 1,
                        borderRadius: 2,
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            const topProductsCtx = document.getElementById('topProductsChart');
            if (topProductsCtx) {
                const topProductsChart = new Chart(topProductsCtx.getContext('2d'), {
                    type: 'pie',
                    data: {
                        labels: @json($topProductsLabels),
                        datasets: [{
                            label: 'Jumlah Terjual',
                            data: @json($topProductsData),
                            backgroundColor: [
                                'rgba(17, 24, 39, 0.9)',
                                'rgba(75, 85, 99, 0.8)',
                                'rgba(156, 163, 175, 0.8)',
                                'rgba(209, 213, 219, 0.8)',
                                'rgba(243, 244, 246, 0.8)'
                            ],
                            borderColor: [
                                'rgba(255, 255, 255, 1)'
                            ],
                            borderWidth: 2
                        }]
                    },
                    plugins: [ChartDataLabels],
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 12,
                                    boxWidth: 12,
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            title: {
                                display: false,
                            },
                            datalabels: {
                                formatter: (value, ctx) => {
                                    const dataPoints = ctx.chart.data.datasets[0].data;
                                    const total = dataPoints.reduce((acc, data) => acc + Number(data),
                                        0);
                                    if (total === 0) {
                                        return '0%';
                                    }
                                    const percentage = (value / total * 100);
                                    return percentage > 1 ? percentage.toFixed(1) + "%" : '';
                                },
                                color: '#fff',
                                font: {
                                    weight: 'bold',
                                    size: 13,
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
