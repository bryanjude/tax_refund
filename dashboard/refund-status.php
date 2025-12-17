<?php include("includes/header.php");?>

     <?php


// Assuming the user ID is known, e.g., from session
$user_id = $_SESSION['user_id'] ?? 0;

// Fetch refunds for this user
$stmt = $pdo->prepare("SELECT * FROM refunds WHERE user_id = :user_id ORDER BY id DESC");
$stmt->execute(['user_id' => $user_id]);
$refunds = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<main id="main" class="main">

    <div class="pagetitle">
      <h1>Refund Status</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
          <li class="breadcrumb-item active">Refund Status</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">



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
        </div>
        </div>
    </section>

  </main>

<?php include("includes/footer.php");?>



