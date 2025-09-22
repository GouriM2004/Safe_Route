<?php
// Sample PHP dynamic values (replace with DB later)
$areaSafetyScore = 85;
$recentIncidents = 3;
$safeRoutes = 12;

$recentRoutes = [
  ["from" => "Home", "to" => "Office", "time" => "25 min", "distance" => "3.2 km", "when" => "2 hours ago", "score" => 92, "status" => "Very Safe"],
  ["from" => "Office", "to" => "Gym", "time" => "15 min", "distance" => "1.8 km", "when" => "Yesterday", "score" => 78, "status" => "Moderate"],
  ["from" => "Gym", "to" => "Restaurant", "time" => "12 min", "distance" => "1.1 km", "when" => "2 days ago", "score" => 85, "status" => "Very Safe"],
];

$safetyTrends = [
  ["area" => "Downtown Area", "status" => "Safe", "color" => "success"],
  ["area" => "Park District", "status" => "Moderate", "color" => "warning"],
  ["area" => "Industrial Zone", "status" => "High Risk", "color" => "danger"],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SafeRoute Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: #f4f6f9;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
      background: linear-gradient(135deg, #2563eb, #3b82f6);
    }
    .navbar-brand {
      font-weight: 700;
      color: #fff !important;
    }
    .card {
      border: none;
      border-radius: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 6px 12px rgba(0,0,0,0.06);
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    }
    .action-icon {
      font-size: 28px;
      color: #2563eb;
    }
    .status-badge {
      padding: 4px 10px;
      border-radius: 8px;
      font-size: 12px;
    }
    .section-title {
      font-weight: 600;
      color: #374151;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg px-4 py-3">
    <a class="navbar-brand" href="#"><i class="bi bi-shield-check me-2"></i>SafeRoute</a>
    <div class="ms-auto d-flex align-items-center">
      <i class="bi bi-bell text-white me-3 fs-5"></i>
      <img src="https://via.placeholder.com/40" class="rounded-circle border border-2 border-white" alt="profile">
    </div>
  </nav>

  <div class="container py-5">
    <!-- Top Action Cards -->
    <div class="row g-4 mb-4">
      <div class="col-md-3">
        <div class="card text-center p-4">
          <i class="bi bi-geo-alt-fill action-icon"></i>
          <h6 class="fw-bold mt-3">Start Navigation</h6>
          <p class="text-muted small">Find the safest route to your destination</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4">
          <i class="bi bi-share-fill action-icon"></i>
          <h6 class="fw-bold mt-3">Share Location</h6>
          <p class="text-muted small">Share live location with trusted contacts</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4">
          <i class="bi bi-people-fill action-icon"></i>
          <h6 class="fw-bold mt-3">Emergency Contacts</h6>
          <p class="text-muted small">Manage your emergency contacts</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card text-center p-4">
          <i class="bi bi-exclamation-triangle-fill text-warning action-icon"></i>
          <h6 class="fw-bold mt-3">Report Incident</h6>
          <p class="text-muted small">Report unsafe areas or incidents</p>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- Safety Overview + Trends -->
      <div class="col-lg-8">
        <div class="card p-4 mb-4">
          <h6 class="section-title">Your Safety Overview</h6>
          <div class="d-flex align-items-center justify-content-between mt-4">
            <div>
              <h1 class="text-primary fw-bold"><?= $areaSafetyScore ?>%</h1>
              <p class="text-muted small">Area Safety Score</p>
            </div>
            <div class="text-center">
              <h3 class="fw-bold"><?= $recentIncidents ?></h3>
              <p class="text-muted small">Recent Incidents</p>
            </div>
            <div class="text-center">
              <h3 class="fw-bold"><?= $safeRoutes ?></h3>
              <p class="text-muted small">Safe Routes Available</p>
            </div>
          </div>
        </div>

        <div class="card p-4">
          <h6 class="section-title">Safety Trends</h6>
          <ul class="list-group list-group-flush mt-3">
            <?php foreach($safetyTrends as $trend): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <span><i class="bi bi-graph-up-arrow me-2 text-<?= $trend['color'] ?>"></i><?= $trend['area'] ?></span>
                <span class="badge bg-<?= $trend['color'] ?>"><?= $trend['status'] ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Recent Routes -->
      <div class="col-lg-4">
        <div class="card p-4">
          <h6 class="section-title">Recent Routes</h6>
          <ul class="list-group list-group-flush mt-3">
            <?php foreach($recentRoutes as $route): ?>
              <li class="list-group-item">
                <div class="fw-bold"><?= $route['from'] ?> → <?= $route['to'] ?></div>
                <small class="text-muted"><?= $route['time'] ?> · <?= $route['distance'] ?> · <?= $route['when'] ?></small>
                <div class="mt-2 d-flex justify-content-between align-items-center">
                  <span class="text-muted"><i class="bi bi-shield-check text-primary me-1"></i><?= $route['score'] ?>%</span>
                  <span class="status-badge bg-<?php 
                    echo ($route['status'] == 'Very Safe') ? 'success' : (($route['status'] == 'Moderate') ? 'warning' : 'danger');
                  ?> text-white"><?= $route['status'] ?></span>
                </div>
              </li>
            <?php endforeach; ?>
          </ul>
          <button class="btn btn-outline-primary w-100 mt-3">View All Routes</button>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
