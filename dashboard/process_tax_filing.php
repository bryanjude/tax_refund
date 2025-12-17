<?php
session_start();
header('Content-Type: application/json');

// Database connection
$host = "localhost";
$dbname = "tax_refund";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database connection failed."]);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit;
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "User not logged in."]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Collect POST data safely
$formData = [
    'full_name' => $_POST['fullName'] ?? '',
    'email' => $_POST['email'] ?? '',
    'ssn_tax' => $_POST['ssn_tax'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'date_of_birth' => $_POST['dob'] ?? null,
    'filing_status' => $_POST['status'] ?? '',
    'address' => $_POST['address'] ?? '',
    'w2_income' => $_POST['w2Income'] ?? 0,
    'income_1099' => $_POST['income_1099'] ?? 0,
    'interest_income' => $_POST['interestIncome'] ?? 0,
    'dividend_income' => $_POST['dividendIncome'] ?? 0,
    'rental_income' => $_POST['rentalIncome'] ?? 0,
    'unemployment_compensation' => $_POST['unemployment_compensation'] ?? 0,
    'other_income' => $_POST['otherIncome'] ?? 0,
    'deduction_type' => $_POST['deduction_type'] ?? '',
    'mortgage_interest' => $_POST['mortgageInterest'] ?? 0,
    'charitable_donations' => $_POST['charitableDonations'] ?? 0,
    'child_tax_credit' => $_POST['child_tax_credit'] ?? 0,
    'child_education_credit' => $_POST['childEducationCredit'] ?? 0,
    'earned_income_credit' => $_POST['earnedIncomeCredit'] ?? 0,
    'savers_credit' => $_POST['saversCredit'] ?? 0,
    'energy_credit' => $_POST['energyCredit'] ?? 0,
    'bank_name' => $_POST['bank_name'] ?? '',
    'routing_number' => $_POST['routing_number'] ?? '',
    'account_number' => $_POST['account_number'] ?? '',
    'account_type' => $_POST['account_type'] ?? '',
    'certification' => isset($_POST['certification']) ? 1 : 0,
    'total_income' => $_POST['total_income'] ?? 0,
    'user_id' => $user_id,
    'year' => $_POST['year'] ?? date('Y'),
    'status' => 'Pending'
];

try {
    $stmt = $pdo->prepare("
        INSERT INTO refunds (
            user_id, full_name, email, ssn_tax, phone, date_of_birth, filing_status, address,
            w2_income, income_1099, interest_income, dividend_income, rental_income,
            unemployment_compensation, other_income, deduction_type, mortgage_interest,
            charitable_donations, child_tax_credit, child_education_credit, earned_income_credit,
            savers_credit, energy_credit, bank_name, routing_number, account_number,
            account_type, certification, total_income, year, status, created_at, updated_at
        ) VALUES (
            :user_id, :full_name, :email, :ssn_tax, :phone, :date_of_birth, :filing_status, :address,
            :w2_income, :income_1099, :interest_income, :dividend_income, :rental_income,
            :unemployment_compensation, :other_income, :deduction_type, :mortgage_interest,
            :charitable_donations, :child_tax_credit, :child_education_credit, :earned_income_credit,
            :savers_credit, :energy_credit, :bank_name, :routing_number, :account_number,
            :account_type, :certification, :total_income, :year, :status, NOW(), NOW()
        )
    ");

    $stmt->execute($formData);
    $lastId = $pdo->lastInsertId();

    echo json_encode([
        "success" => true,
        "message" => "Tax filing submitted successfully.",
        "redirect" => "success.php?id=$lastId"
    ]);
    exit;

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "message" => "Server error: " . $e->getMessage()
    ]);
    exit;
}
