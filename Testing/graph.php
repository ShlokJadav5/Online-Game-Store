<div class="chart-container">
        <canvas id="countryChart" width="10" height="10"></canvas>
    </div>

    <script>
        var ctx = document.getElementById('countryChart').getContext('2d');
        var countryChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($countries); ?>,
                datasets: [{
                    label: 'Number of Users',
                    data: <?php echo json_encode($counts); ?>,
                    backgroundColor: [
                        '#e74c3c', '#3498db', '#2ecc71', '#9b59b6', '#f1c40f',
                        '#34495e', '#e67e22', '#1abc9c', '#d35400', '#c0392b'
                    ],
                    borderColor: '#2c3e50',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>

.chart-container {
    width: 40%;
max-width: 250px;
}