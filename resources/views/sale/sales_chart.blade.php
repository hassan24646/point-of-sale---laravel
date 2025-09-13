@extends('layout.app')

@section('content')
<div class="container py-4">

    <h1 class="text-center mb-5">Sales Chart</h1>

    <div class="mb-4 text-center">
        <label for="chartType" class="form-label">Select Chart Type:</label>
        <select id="chartType" class="form-select w-25 mx-auto" onchange="updateChart()">
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly">Monthly</option>
        </select>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Daily Sales</h5>
        
                    <ul id="daily-sales" class="list-unstyled small" style="max-height: 200px; overflow-y: hidden;"></ul>
                    
                    <button id="toggle-sales" class="btn btn-sm btn-link p-0">See More</button>
        
                    <p class="fw-bold mt-2">Total: <span id="daily-total">0</span></p>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function() {
                var expanded = false;
        
                $('#toggle-sales').on('click', function() {
                    if (!expanded) {
                        $('#daily-sales').css('max-height', 'none');
                        $(this).text('See Less');
                    } else {
                        $('#daily-sales').css('max-height', '100px');
                        $(this).text('See More');
                    }
                    expanded = !expanded;
                });
            });
        </script>
        

        <!-- Weekly Sales -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Weekly Sales</h5>
                    <ul id="weekly-sales" class="list-unstyled small"></ul>
                    <p class="fw-bold">Total: <span id="weekly-total">0</span></p>
                </div>
            </div>
        </div>

        <!-- Monthly Sales -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Monthly Sales</h5>
                    <ul id="monthly-sales" class="list-unstyled small"></ul>
                    <p class="fw-bold">Total: <span id="monthly-total">0</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Area -->
    <div class="mt-5">
        <h3 id="chartTitle" class="text-center mb-4">Monthly Sales Chart</h3>
        <canvas id="salesChart" height="100"></canvas>
    </div>

</div>

<!-- Load libraries -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


 <script>
    let salesData = {};
    let salesChart;

    const days = ['Sat', 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri'];
    const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

    document.addEventListener('DOMContentLoaded', function () {
        loadSalesData();
    });

    function loadSalesData() {
        axios.get('{{ route('sales.data') }}')
            .then(res => {
                salesData = res.data;
                updateSalesLists();
                updateChart();
            })
            .catch(err => console.error(err));
    }

    function updateSalesLists() {
        setList('daily', salesData.daily.sales);
        setList('weekly', salesData.weekly.sales);
        setList('monthly', salesData.monthly.sales);

        document.getElementById('daily-total').innerText = formatNumber(salesData.daily.grand_total);
        document.getElementById('weekly-total').innerText = formatNumber(salesData.weekly.grand_total);
        document.getElementById('monthly-total').innerText = formatNumber(salesData.monthly.grand_total);
    }

    function setList(type, sales) {
        const list = sales.map(sale => `<li>${formatDate(sale.date)} - ${formatNumber(sale.total)}</li>`).join('');
        document.getElementById(`${type}-sales`).innerHTML = list;
    }

    function updateChart() {
        const type = document.getElementById('chartType').value;
        let labels = [], data = [];

         if (type === 'daily') {
             labels = salesData.daily.sales.map(s => formatDate(s.date));
             data = salesData.daily.sales.map(s => parseFloat(s.total));
            document.getElementById('chartTitle').innerText = 'Daily Sales Chart';
        }

        
        else if (type === 'weekly') {
            labels = days;
            data = Array(7).fill(0);
            salesData.weekly.sales.forEach(sale => {
                const dayIndex = new Date(sale.date).getDay();
                data[dayIndex] += parseFloat(sale.total);
            });
            document.getElementById('chartTitle').innerText = 'Weekly Sales Chart';
        }
        else {
            labels = months;
            data = Array(12).fill(0);
            salesData.monthly.sales.forEach(sale => {
                const monthIndex = new Date(sale.date).getMonth();
                data[monthIndex] += parseFloat(sale.total);
            });
            document.getElementById('chartTitle').innerText = 'Monthly Sales Chart';
        }

        if (salesChart) salesChart.destroy();

        salesChart = new Chart(document.getElementById('salesChart'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: type.charAt(0).toUpperCase() + type.slice(1) + ' Sales',
                    data: data,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)'
                }]
            },
            options: {
                scales: { y: { beginAtZero: true } },
                responsive: true
            }
        });
    }

    function formatDate(date) {
        return new Date(date).toLocaleDateString();
    }

    function formatNumber(num) {
        return parseFloat(num).toFixed(2);
    }
</script>

@endsection
