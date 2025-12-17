<?php 
if (!isset($_GET['id'])) {
    header('Location: tax_filing.php');
    exit;
}
include("includes/header.php");
?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1>Tax Filing Successful</h1>
    </div>
    
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                        <h3 class="text-success mt-3">Tax Filing Submitted Successfully!</h3>
                        <p>Your refund ID is: <strong><?php echo htmlspecialchars($_GET['id']); ?></strong></p>
                        <p>You will receive an email confirmation shortly.</p>
                        <a href="index.php" class="btn btn-primary">Return to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include("includes/footer.php"); ?>
