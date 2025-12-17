<?php include("includes/header.php");?>

<?php





// Assuming the user ID is known, e.g., from session
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch refunds for this user
$stmt = $pdo->prepare("SELECT * FROM refunds WHERE user_id = :user_id ORDER BY id DESC");
$stmt->execute(['user_id' => $user_id]);
$refunds = $stmt->fetchAll(PDO::FETCH_ASSOC);


$statue = $pdo->prepare("SELECT statue FROM users WHERE id = :id");
$statue->execute(['id' => $user_id]);
$status = $statue->fetch(PDO::FETCH_ASSOC);
?>



  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <!-- User Status -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card sales-card">


                <div class="card-body">
                  <h5 class="card-title">Welcome <span>| <?php echo $_SESSION['username']; ?>!</span></h5>

                  <?php if ( $status && $status['statue']  === 'unverified'):?>
    

                  <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <a class="bi bi-bookmark-x-fill text-danger" href="users-profile.php?tab=profile-edit"></a>
                    </div>
                    <div class="ps-3">
                      <a href="users-profile.php?tab=profile-edit"><h7 class="badge bg-danger text-white">Unverified</h7></a>
       
                    </div>
                  </div>

                  <?php else: ?>
                          <div class="d-flex align-items-center">
                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-bookmark-check-fill text-success"></i>
                    </div>
                    <div class="ps-3">
                      <h7 class="badge bg-success text-white">Verified</h7>
       
                    </div>
                  </div>
                  <?php endif; ?>
                </div>

              </div>
            </div><!-- End user status Card -->

            <!-- file tax Card -->
            <div class="col-xxl-4 col-md-6">
              <div class="card info-card revenue-card">

                

                <div class="card-body">
                  <h5 class="card-title">File <span>| Tax</span></h5>
              
                      <div class="d-flex align-items-center">
                        <a href="filetax.php"><div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                          <i class="ri ri-file-edit-line"></i>
                        </div></a>
                        <div class="ps-3">
                          <a href="filetax.php"><h7 class="badge bg-success text-white">Start Tax Filing</h7></a>
                      </div>
                  
                  </div>
                </div>

              </div>
            </div><!-- End file tax Card -->

            <!-- refund status Card -->
            <div class="col-xxl-4 col-xl-12">

              <div class="card info-card customers-card">

                

                <div class="card-body">
                  <h5 class="card-title">Refund <span>| Status</span></h5>

                  <div class="d-flex align-items-center">
                    <a href="refund-status.php"><div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-info-circle-fill"></i>
                    </div></a>
                    <div class="ps-3">
                      <a href="refund-status.php"><h7 class="badge bg-warning text-white">View Refund Status</h7></a>
                      

                    </div>
                  </div>

                </div>
              </div>

            </div><!-- End refund status Card -->

          

            <!-- Status Stage -->
<div class="col-12">
  <div class="card recent-sales overflow-auto">

    <div class="filter">
      <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
      <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
        <li class="dropdown-header text-start"><h6>Filter</h6></li>
        <li><a class="dropdown-item" href="#">Today</a></li>
        <li><a class="dropdown-item" href="#">This Month</a></li>
        <li><a class="dropdown-item" href="#">This Year</a></li>
      </ul>
    </div>

    <div class="card-body">
      <h5 class="card-title">Status Stage <span>| Today</span></h5>

      <table class="table table-borderless datatable">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Customer</th>
            <th scope="col">Filing Status</th>
            <th scope="col">Refund</th>
            <th scope="col">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if($refunds): ?>
            <?php foreach($refunds as $refund): ?>
              <tr>
                <th scope="row"><a href="#">#<?= htmlspecialchars($refund['id']) ?></a></th>
                <td><?= htmlspecialchars($refund['full_name']) ?></td>
                <td><a href="#" class="text-primary"><?= htmlspecialchars($refund['filing_status']) ?></a></td>
                <td>$<?= number_format($refund['total_income'], 2) ?></td>
                <td>
                  <?php
                    $status = strtolower($refund['status']);
                    $badge = 'bg-secondary';
                    if($status == 'completed') $badge = 'bg-success';
                    elseif($status == 'pending') $badge = 'bg-warning';
                    elseif($status == 'rejected') $badge = 'bg-danger';
                    elseif($status == 'processing') $badge = 'bg-info';
                  ?>
                  <span class="badge <?= $badge ?>"><?= ucfirst($refund['status']) ?></span>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" class="text-center">No refunds found.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

    </div>

  </div>
</div>

            

          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">

          <!-- Recent Activity -->
          <div class="card">
            <div class="filter">
              <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
              <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                <li class="dropdown-header text-start">
                  <h6>Filter</h6>
                </li>

                <li><a class="dropdown-item" href="#">Today</a></li>
                <li><a class="dropdown-item" href="#">This Month</a></li>
                <li><a class="dropdown-item" href="#">This Year</a></li>
              </ul>
            </div>

            <div class="card-body">
              <h5 class="card-title">Recent Activity <span>| Today</span></h5>
                  <div class="activity">
                    <?php if (!empty($activities)): ?>
                      <?php foreach ($activities as $act): ?>
                        <div class="activity-item d-flex">
                          <div class="activite-label"><?= timeAgo($act['created_at']) ?></div>
                          <i class='bi bi-circle-fill activity-badge 
                            <?php 
                                $action = strtolower($act['old_status']);
                                if (strpos($action, 'completed') !== false) echo 'text-success';
                                elseif (strpos($action, 'rejected') !== false) echo 'text-danger';
                                elseif (strpos($action, 'pending') !== false) echo 'text-warning';
                                else echo 'text-info';
                            ?> align-self-start'></i>
                          <div class="activity-content">
                            <?= htmlspecialchars($act['new_status']) ?>
                          </div>
                        </div>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <p class="text-muted">No recent activity found.</p>
                    <?php endif; ?>
                  </div>



            </div>
          </div><!-- End Recent Activity -->

         

        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->

  <?php include("includes/footer.php");?>