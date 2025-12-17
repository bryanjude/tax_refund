<?php
// tax_filing_status.php - Display user's tax filing information on dashboard
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
require_once 'includes/config.php';

$user_id = $_SESSION['user_id'];

try {
    // Get user's tax filings
    $sql = "SELECT tf.*, 
                   bi.bank_name, bi.account_type,
                   r.refund_amount, r.refund_status, r.request_date as refund_request_date
            FROM tax_filings tf
            LEFT JOIN bank_information bi ON tf.id = bi.filing_id
            LEFT JOIN refunds r ON tf.id = r.filing_id
            WHERE tf.user_id = :user_id
            ORDER BY tf.filing_date DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':user_id' => $user_id]);
    $filings = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
    $filings = [];
}
?>

<!-- Tax Filing Status Section for Dashboard -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tax Filing Status</h5>
                
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['success_message'];
                        unset($_SESSION['success_message']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php 
                        echo $_SESSION['error_message'];
                        unset($_SESSION['error_message']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($filings)): ?>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Filing Date</th>
                                    <th>Filing Status</th>
                                    <th>Total Income</th>
                                    <th>Estimated Tax</th>
                                    <th>Estimated Refund</th>
                                    <th>Status</th>
                                    <th>Refund Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filings as $filing): ?>
                                    <tr>
                                        <td><?php echo date('M j, Y', strtotime($filing['filing_date'])); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php 
                                                $status_labels = [
                                                    'single' => 'Single',
                                                    'married_joint' => 'Married Filing Jointly',
                                                    'married_separate' => 'Married Filing Separately',
                                                    'head_household' => 'Head of Household'
                                                ];
                                                echo $status_labels[$filing['filing_status']] ?? $filing['filing_status'];
                                                ?>
                                            </span>
                                        </td>
                                        <td>$<?php echo number_format($filing['total_income'], 2); ?></td>
                                        <td>$<?php echo number_format($filing['estimated_tax'], 2); ?></td>
                                        <td>
                                            <strong class="text-success">
                                                $<?php echo number_format($filing['estimated_refund'], 2); ?>
                                            </strong>
                                        </td>
                                        <td>
                                            <?php
                                            $status_colors = [
                                                'draft' => 'secondary',
                                                'submitted' => 'warning',
                                                'processing' => 'info',
                                                'approved' => 'success',
                                                'rejected' => 'danger'
                                            ];
                                            $color = $status_colors[$filing['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge bg-<?php echo $color; ?>">
                                                <?php echo ucfirst($filing['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($filing['refund_amount']): ?>
                                                <?php
                                                $refund_colors = [
                                                    'pending' => 'warning',
                                                    'approved' => 'info',
                                                    'processed' => 'primary',
                                                    'paid' => 'success',
                                                    'rejected' => 'danger'
                                                ];
                                                $refund_color = $refund_colors[$filing['refund_status']] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $refund_color; ?>">
                                                    <?php echo ucfirst($filing['refund_status']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted">No refund</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    onclick="showFilingDetails(<?php echo $filing['id']; ?>)">
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle me-1"></i>
                        You haven't submitted any tax filings yet. 
                        <a href="tax_filing.php" class="alert-link">Click here to file your taxes</a>.
                    </div>
                <?php endif; ?>
                
                <div class="mt-3">
                    <a href="tax_filing.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        New Tax Filing
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Filing Details -->
<div class="modal fade" id="filingDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tax Filing Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="filingDetailsBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function showFilingDetails(filingId) {
    // Show loading
    document.getElementById('filingDetailsBody').innerHTML = '<div class="text-center"><div class="spinner-border" role="status"></div></div>';
    
    // Show modal
    var modal = new bootstrap.Modal(document.getElementById('filingDetailsModal'));
    modal.show();
    
    // Fetch filing details
    fetch('get_filing_details.php?id=' + filingId)
        .then(response => response.text())
        .then(data => {
            document.getElementById('filingDetailsBody').innerHTML = data;
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('filingDetailsBody').innerHTML = '<div class="alert alert-danger">Error loading filing details.</div>';
        });
}
</script>