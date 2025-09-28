<!-- Dashboard Content -->
<div class="container-fluid mt-4">

  <!-- Dashboard Header -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="bi bi-speedometer2 me-2"></i>Barangay Dashboard</h2>
  </div>

  <!-- First row: Summary Cards -->
  <div class="row g-4">
    <!-- Residents Card -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-primary"><i class="bi bi-people-fill me-2"></i>Residents</h5>
          <p class="card-text fs-5 mb-3">Total Registered: <strong>1,245</strong></p>
          <a href="#" class="btn btn-sm btn-outline-primary w-100">Manage Residents</a>
        </div>
      </div>
    </div>

    <!-- Documents Card -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-success"><i class="bi bi-file-earmark-text-fill me-2"></i>Documents</h5>
          <p class="card-text fs-5 mb-3">Processed This Month: <strong>312</strong></p>
          <a href="#" class="btn btn-sm btn-outline-success w-100">View Documents</a>
        </div>
      </div>
    </div>

    <!-- Reports Card -->
    <div class="col-md-4">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-warning"><i class="bi bi-bar-chart-line-fill me-2"></i>Reports</h5>
          <p class="card-text fs-5 mb-3">Generated Reports: <strong>54</strong></p>
          <a href="#" class="btn btn-sm btn-outline-warning w-100">View Reports</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Second row: Quick Actions & Notifications -->
  <div class="row g-4 mt-1">
    <!-- Quick Print -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-info"><i class="bi bi-printer-fill me-2"></i>Quick Print</h5>
          <p class="text-muted">Generate Barangay documents instantly.</p>
          <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-primary btn-sm flex-fill">Brgy Clearance</button>
            <button class="btn btn-outline-secondary btn-sm flex-fill">Indigency</button>
            <button class="btn btn-outline-success btn-sm flex-fill">Business Clearance</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Notifications -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-danger"><i class="bi bi-bell-fill me-2"></i>Notifications</h5>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">📌 New resident registered today</li>
            <li class="list-group-item">📑 5 documents pending approval</li>
            <li class="list-group-item">✅ System backup completed</li>
          </ul>
        </div>
      </div>
    </div>
  </div>

  <!-- Third row: Bar Chart -->
  <div class="row g-4 mt-1">
    <div class="col-md-12">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-primary"><i class="bi bi-graph-up-arrow me-2"></i>Monthly Document Statistics</h5>
          <canvas id="documentsChart" height="100"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Fourth row: Pie & Line Charts -->
  <div class="row g-4 mt-1">
    <!-- Pie Chart -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-success"><i class="bi bi-pie-chart-fill me-2"></i>Document Type Distribution</h5>
          <canvas id="documentTypeChart" height="200"></canvas>
        </div>
      </div>
    </div>

    <!-- Line Chart -->
    <div class="col-md-6">
      <div class="card shadow-sm border-0 bg-light h-100">
        <div class="card-body">
          <h5 class="card-title text-info"><i class="bi bi-graph-up me-2"></i>Resident Growth</h5>
          <canvas id="residentGrowthChart" height="200"></canvas>
        </div>
      </div>
    </div>
  </div>

</div>


<!-- Chart.js Script -->
<script>
  const ctx = document.getElementById('documentsChart').getContext('2d');
  const documentsChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
      datasets: [{
        label: 'Documents Processed',
        data: [123, 156, 178, 200, 189, 234, 220, 198, 312], // Sample data
        backgroundColor: 'rgba(54, 162, 235, 0.6)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1,
        borderRadius: 5
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: function(context) {
              return ` ${context.parsed.y} documents`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'Number of Documents'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Month'
          }
        }
      }
    }
  });


    // Pie Chart: Document Type Distribution
  const documentTypeCtx = document.getElementById('documentTypeChart').getContext('2d');
  const documentTypeChart = new Chart(documentTypeCtx, {
    type: 'pie',
    data: {
      labels: ['Brgy Clearance', 'Indigency', 'Business Clearance'],
      datasets: [{
        data: [120, 90, 102], // Sample data
        backgroundColor: [
          'rgba(13, 110, 253, 0.7)',
          'rgba(108, 117, 125, 0.7)',
          'rgba(25, 135, 84, 0.7)'
        ],
        borderColor: [
          'rgba(13, 110, 253, 1)',
          'rgba(108, 117, 125, 1)',
          'rgba(25, 135, 84, 1)'
        ],
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      animation: {
        duration: 1000,
        easing: 'easeOutQuart'
      },
      plugins: {
        legend: {
          labels: {
            font: {
              size: 14,
              weight: '500'
            }
          }
        },
        tooltip: {
          backgroundColor: '#f8f9fa',
          titleColor: '#000',
          bodyColor: '#000',
          borderColor: '#ccc',
          borderWidth: 1
        }
      }
    }
  });

  // Line Chart: Resident Growth
  const residentGrowthCtx = document.getElementById('residentGrowthChart').getContext('2d');
  const residentGrowthChart = new Chart(residentGrowthCtx, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep'],
      datasets: [{
        label: 'Residents Registered',
        data: [80, 95, 105, 130, 150, 170, 190, 210, 250], // Sample growth
        fill: true,
        backgroundColor: 'rgba(0, 123, 255, 0.2)',
        borderColor: 'rgba(0, 123, 255, 1)',
        tension: 0.3,
        pointRadius: 4,
        pointBackgroundColor: 'rgba(0, 123, 255, 1)'
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true },
        tooltip: {
          callbacks: {
            label: function(context) {
              return ` ${context.parsed.y} residents`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          title: {
            display: true,
            text: 'New Residents'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Month'
          }
        }
      }
    }
  });
</script>