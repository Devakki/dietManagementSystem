<div>
    @php
        $patient = $getRecord();
        $weightHistory = $patient->meetings()
            ->whereNotNull('weight')
            ->orderBy('meeting_date', 'asc')
            ->get();
    @endphp

    @if($weightHistory->isEmpty())
        <div class="text-center py-8 text-gray-500">
            <p>No weight data available yet. Add visits with weight measurements to see progress.</p>
        </div>
    @else
        <div>
            <canvas id="weightProgressChart" style="max-height: 300px;"></canvas>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const ctx = document.getElementById('weightProgressChart');
                if (ctx) {
                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: @json($weightHistory->map(fn($m) => $m->meeting_date->format('M d, Y'))->toArray()),
                            datasets: [{
                                label: 'Weight (kg)',
                                data: @json($weightHistory->pluck('weight')->toArray()),
                                borderColor: 'rgb(75, 192, 192)',
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                tension: 0.4,
                                fill: true,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            scales: {
                                y: {
                                    beginAtZero: false,
                                    title: {
                                        display: true,
                                        text: 'Weight (kg)'
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: 'Visit Date'
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endif
</div>
