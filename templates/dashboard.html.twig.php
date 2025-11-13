<?php
$title = 'EcoShare — Dashboard';
ob_start(); ?>
<div class="layout">
  <?php include __DIR__.'/sidebar.php'; ?>
  <section class="main">
    <div class="container">
      <!-- KPI Cards Row -->
      <div class="kpi-row">
        <div class="kpi-card">
          <div class="kpi-content">
            <div class="kpi-icon purple-bg">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
              </svg>
            </div>
            <div class="kpi-info">
              <div class="kpi-value">2559+</div>
              <div class="kpi-label">Événements créés</div>
            </div>
          </div>
          <div class="kpi-progress">
            <div class="circular-progress purple" data-percent="82">
              <span>82%</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-content">
            <div class="kpi-icon green-bg">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
            </div>
            <div class="kpi-info">
              <div class="kpi-value">217+</div>
              <div class="kpi-label">Membres actifs</div>
            </div>
          </div>
          <div class="kpi-progress">
            <div class="circular-progress green" data-percent="37">
              <span>37%</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-content">
            <div class="kpi-icon orange-bg">
              <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
            <div class="kpi-info">
              <div class="kpi-value">72+</div>
              <div class="kpi-label">En attente</div>
            </div>
          </div>
          <div class="kpi-progress">
            <div class="circular-progress orange" data-percent="22">
              <span>22%</span>
            </div>
          </div>
        </div>

        <div class="kpi-card overall-status">
          <div class="kpi-content">
            <div class="status-legend">
              <div class="legend-item">
                <span class="legend-dot blue"></span>
                <span>Événements</span>
              </div>
              <div class="legend-item">
                <span class="legend-dot orange"></span>
                <span>En attente</span>
              </div>
              <div class="legend-item">
                <span class="legend-dot green"></span>
                <span>Membres actifs</span>
              </div>
            </div>
          </div>
          <div class="kpi-progress">
            <div class="circular-progress purple large" data-percent="89">
              <span>89%</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Gradient Cards Row -->
      <div class="gradient-cards-row">
        <div class="gradient-card blue-gradient">
          <div class="gradient-content">
            <div class="gradient-value">1650</div>
            <div class="gradient-label">Total Distance</div>
          </div>
          <div class="gradient-chart">
            <svg viewBox="0 0 200 40" class="wave-chart">
              <path d="M0,20 Q50,10 100,20 T200,20" stroke="rgba(255,255,255,0.3)" fill="none" stroke-width="2"/>
            </svg>
          </div>
        </div>
        <div class="gradient-card purple-gradient">
          <div class="gradient-content">
            <div class="gradient-value">1239</div>
            <div class="gradient-label">Total Distance</div>
          </div>
          <div class="gradient-chart">
            <svg viewBox="0 0 200 40" class="wave-chart">
              <path d="M0,20 Q50,10 100,20 T200,20" stroke="rgba(255,255,255,0.3)" fill="none" stroke-width="2"/>
            </svg>
          </div>
        </div>
        <div class="gradient-card red-gradient">
          <div class="gradient-content">
            <div class="gradient-value">850</div>
            <div class="gradient-label">Total Distance</div>
          </div>
          <div class="gradient-chart">
            <svg viewBox="0 0 200 40" class="wave-chart">
              <path d="M0,20 Q50,10 100,20 T200,20" stroke="rgba(255,255,255,0.3)" fill="none" stroke-width="2"/>
            </svg>
          </div>
        </div>
        <div class="gradient-card orange-gradient">
          <div class="gradient-content">
            <div class="gradient-value">1129</div>
            <div class="gradient-label">Total Distance</div>
          </div>
          <div class="gradient-chart">
            <svg viewBox="0 0 200 40" class="wave-chart">
              <path d="M0,20 Q50,10 100,20 T200,20" stroke="rgba(255,255,255,0.3)" fill="none" stroke-width="2"/>
            </svg>
          </div>
        </div>
      </div>

      <!-- Job Details and Donut Chart Row -->
      <div class="grid-2">
        <div class="card">
          <h3>Détails des événements</h3>
          <table class="data-table">
            <thead>
              <tr>
                <th>Série</th>
                <th>Point</th>
                <th>%</th>
                <th>%</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <span class="table-dot blue"></span>
                  Série-1
                </td>
                <td>21</td>
                <td>1.21%</td>
                <td>6.22%</td>
              </tr>
              <tr>
                <td>
                  <span class="table-dot orange"></span>
                  Série-2
                </td>
                <td>34</td>
                <td>2.34%</td>
                <td>5.71%</td>
              </tr>
              <tr>
                <td>
                  <span class="table-dot blue"></span>
                  Série-3
                </td>
                <td>45</td>
                <td>1.47%</td>
                <td>4.35%</td>
              </tr>
              <tr>
                <td>
                  <span class="table-dot purple"></span>
                  Série-4
                </td>
                <td>66</td>
                <td>2.17%</td>
                <td>7.11%</td>
              </tr>
              <tr>
                <td>
                  <span class="table-dot purple"></span>
                  Série-5
                </td>
                <td>72</td>
                <td>3.66%</td>
                <td>4.25%</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="card">
          <div class="donut-chart-container">
            <div class="donut-chart">
              <svg viewBox="0 0 200 200" class="donut-svg">
                <circle cx="100" cy="100" r="80" fill="none" stroke="#e5e7eb" stroke-width="20"/>
                <circle cx="100" cy="100" r="80" fill="none" stroke="#3b82f6" stroke-width="20" 
                  stroke-dasharray="125.6 377" stroke-dashoffset="0" transform="rotate(-90 100 100)"/>
                <circle cx="100" cy="100" r="80" fill="none" stroke="#f97316" stroke-width="20" 
                  stroke-dasharray="125.6 377" stroke-dashoffset="-125.6" transform="rotate(-90 100 100)"/>
                <circle cx="100" cy="100" r="80" fill="none" stroke="#10b981" stroke-width="20" 
                  stroke-dasharray="125.6 377" stroke-dashoffset="-251.2" transform="rotate(-90 100 100)"/>
                <circle cx="100" cy="100" r="80" fill="none" stroke="#8b5cf6" stroke-width="20" 
                  stroke-dasharray="125.6 377" stroke-dashoffset="-376.8" transform="rotate(-90 100 100)"/>
              </svg>
              <div class="donut-center">
                <div class="donut-value">5100</div>
                <div class="donut-change">+198%</div>
              </div>
            </div>
            <div class="donut-label">
              <span class="donut-label-dot blue"></span>
              <span>+57%</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistic Graphs Row -->
      <div class="grid-2">
        <div class="card">
          <div class="graph-header">
            <h3>Graphique statistique</h3>
            <div class="graph-tabs">
              <button class="tab active">Toutes les stats</button>
              <button class="tab">Tous les graphiques</button>
            </div>
          </div>
          <div class="bar-chart-container">
            <div class="bar-chart">
              <div class="bar purple" style="height: 60%;"></div>
              <div class="bar pink" style="height: 80%;"></div>
              <div class="bar purple" style="height: 45%;"></div>
              <div class="bar pink" style="height: 90%;"></div>
              <div class="bar purple" style="height: 70%;"></div>
              <div class="bar pink" style="height: 55%;"></div>
              <div class="bar purple" style="height: 85%;"></div>
              <div class="bar pink" style="height: 65%;"></div>
              <div class="bar purple" style="height: 75%;"></div>
              <div class="bar pink" style="height: 50%;"></div>
            </div>
            <div class="bar-labels">
              <span>01</span>
              <span>02</span>
              <span>03</span>
              <span>04</span>
              <span>05</span>
              <span>06</span>
              <span>07</span>
              <span>08</span>
              <span>09</span>
              <span>10</span>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="graph-header">
            <h3>Graphique statistique</h3>
            <div class="graph-tabs">
              <button class="tab active">Toutes les stats</button>
              <button class="tab">Tous les graphiques</button>
            </div>
          </div>
          <div class="timeline-chart">
            <div class="timeline-line"></div>
            <div class="timeline-points">
              <div class="timeline-point">
                <div class="point-circle purple"></div>
                <div class="point-content">
                  <div class="point-year">2016</div>
                  <div class="point-text">Lorem ipsum</div>
                </div>
              </div>
              <div class="timeline-point">
                <div class="point-circle purple"></div>
                <div class="point-content">
                  <div class="point-year">2017</div>
                  <div class="point-text">Lorem ipsum</div>
                </div>
              </div>
              <div class="timeline-point">
                <div class="point-circle purple"></div>
                <div class="point-content">
                  <div class="point-year">2018</div>
                  <div class="point-text">Lorem ipsum</div>
                </div>
              </div>
              <div class="timeline-point">
                <div class="point-circle purple"></div>
                <div class="point-content">
                  <div class="point-year">2019</div>
                  <div class="point-text">Lorem ipsum</div>
                </div>
              </div>
              <div class="timeline-point">
                <div class="point-circle purple"></div>
                <div class="point-content">
                  <div class="point-year">2020</div>
                  <div class="point-text">Lorem ipsum</div>
                </div>
              </div>
            </div>
            <div class="timeline-labels">
              <span>01</span>
              <span>02</span>
              <span>03</span>
              <span>04</span>
              <span>05</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<?php $content = ob_get_clean(); 
include __DIR__.'/base.html.twig.php';
?>
