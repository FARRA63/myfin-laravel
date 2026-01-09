@extends('layouts.app')

@section('content')

{{-- ALERT NOTIFIKASI --}}
{{-- Digunakan untuk menampilkan pesan sukses / info / error dari controller --}}
<div class="alert alert-{{ $alertType }} shadow-sm">
    {{ $alertMessage }}
</div>

<!-- ================= INFO BOX & FILTER ================= -->
<div class="row mb-4">
    <div class="row g-4 mb-4">

    {{-- FORM FILTER BULAN & TAHUN --}}
    {{-- Method GET supaya parameter tampil di URL dan bisa dipakai ulang (PDF, reload, dll) --}}
    <form method="GET" class="row g-2 mb-4">

        {{-- FILTER BULAN --}}
        <div class="col-md-3">
            <select name="month" class="form-control">
                {{-- Loop 1–12 untuk bulan --}}
                @for ($m = 1; $m <= 12; $m++)
                    <option 
                        value="{{ $m }}" 
                        {{ $month == $m ? 'selected' : '' }}
                    >
                        {{-- Konversi angka bulan jadi nama bulan --}}
                        {{ date('F', mktime(0,0,0,$m,1)) }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- FILTER TAHUN --}}
        <div class="col-md-3">
            <select name="year" class="form-control">
                {{-- Loop dari tahun sekarang sampai 5 tahun ke belakang --}}
                @for ($y = now()->year; $y >= now()->year - 5; $y--)
                    <option 
                        value="{{ $y }}" 
                        {{ $year == $y ? 'selected' : '' }}
                    >
                        {{ $y }}
                    </option>
                @endfor
            </select>
        </div>

        {{-- TOMBOL FILTER --}}
        <div class="col-md-2">
            <button class="btn btn-primary w-100">
                Filter
            </button>
        </div>

        {{-- DOWNLOAD PDF --}}
        {{-- request()->query() agar filter bulan & tahun ikut ke PDF --}}
        <div class="col-md-2">
            <a 
                href="{{ route('report.pdf', request()->query()) }}"
                class="btn btn-danger"
            >
                Download PDF
            </a>
        </div>
    </form>

    <!-- ================= TOTAL INCOME ================= -->
    {{-- Menampilkan total pemasukan bulan terpilih --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Income</h6>

                {{-- class counter + data-target dipakai untuk animasi angka --}}
                <h3 
                    class="fw-bold text-primary counter"
                    data-target="{{ $incomeThisMonth }}"
                >
                    0
                </h3>
            </div>
        </div>
    </div>

    <!-- ================= TOTAL EXPENSE ================= -->
    {{-- Menampilkan total pengeluaran bulan terpilih --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Total Expense</h6>
                <h3 
                    class="fw-bold text-danger counter"
                    data-target="{{ $expenseThisMonth }}"
                >
                    0
                </h3>
            </div>
        </div>
    </div>

    <!-- ================= BALANCE ================= -->
    {{-- Balance = Income - Expense --}}
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Balance</h6>
                <h3 
                    class="fw-bold text-success counter"
                    data-target="{{ $balance }}"
                >
                    0
                </h3>
            </div>
        </div>
    </div>
</div>

<!-- ================= CHART INCOME VS EXPENSE ================= -->
<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="mb-3">Income vs Expense</h6>
        {{-- Canvas tempat Chart.js dirender --}}
        <canvas id="financeChart" height="100"></canvas>
    </div>
</div>

<!-- ================= CHART EXPENSE BY CATEGORY ================= -->
<div class="card mt-4">
    <div class="card-body">
        <h6 class="mb-3">Expense by Category</h6>
        <canvas id="expenseCategoryChart" height="220"></canvas>
    </div>
</div>

{{-- Menampilkan kategori pengeluaran terbesar --}}
<div class="alert alert-info mt-3">
    📌 Pengeluaran terbesar bulan ini ada di kategori 
    <strong>{{ $topCategory }}</strong> 
    sebesar 
    <strong>Rp {{ number_format($topAmount) }}</strong>.
</div>

<!-- ================= LOAD CHART.JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- ================= BAR CHART INCOME VS EXPENSE ================= -->
<script>
    // Ambil element canvas
    const ctx = document.getElementById('financeChart');

    // Inisialisasi chart
    new Chart(ctx, {
        type: 'bar', // tipe chart batang
        data: {
            labels: ['Income', 'Expense'],
            datasets: [{
                data: [
                    {{ $incomeThisMonth }},
                    {{ $expenseThisMonth }}
                ],
                backgroundColor: [
                    'rgba(13, 110, 253, 0.7)', // biru = income
                    'rgba(220, 53, 69, 0.7)'  // merah = expense
                ],
                borderRadius: 10
            }]
        },
        options: {
            animation: {
                duration: 1200,
                easing: 'easeOutQuart'
            },
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

<!-- ================= ANIMASI ANGKA COUNTER ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Ambil semua elemen dengan class counter
    const counters = document.querySelectorAll('.counter');

    counters.forEach(counter => {

        // Ambil target angka dari data-target
        const target = +counter.dataset.target;
        const speed = 200; // kecepatan animasi

        let count = 0;

        // Fungsi animasi naik angka
        const updateCount = () => {
            const increment = target / speed;

            if (count < target) {
                count += increment;
                counter.innerText = Math.ceil(count).toLocaleString();
                requestAnimationFrame(updateCount);
            } else {
                counter.innerText = target.toLocaleString();
            }
        };

        updateCount();
    });

});
</script>

<!-- ================= HORIZONTAL BAR CHART PER KATEGORI ================= -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    new Chart(
        document.getElementById('expenseCategoryChart'),
        {
            type: 'bar',
            data: {
                // Label kategori dari controller
                labels: @json($expenseByCategory->keys()),
                datasets: [{
                    // Total expense tiap kategori
                    data: @json($expenseByCategory->values()),
                    backgroundColor: '#ef4444',
                    borderRadius: 8
                }]
            },
            options: {
                indexAxis: 'y', // horizontal bar
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: { beginAtZero: true }
                }
            }
        }
    );

});
</script>

@endsection
