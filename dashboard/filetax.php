<?php include("includes/header.php");

$statue = $pdo->prepare("SELECT statue FROM users WHERE id = :id");
$statue->execute(['id' => $user_id]);
$status = $statue->fetch(PDO::FETCH_ASSOC);

?>



<main id="main" class="main">

<!-- Skip Links for Accessibility -->
<div class="skip-links">

</div>

<div class="pagetitle" id="main-content">
  <h1>Tax Filing</h1>
  <nav id="navigation">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
      <li class="breadcrumb-item active">Tax Filing</li>
    </ol>
  </nav>
</div><!-- End Page Title -->


<!-- unverified Card -->
<?php if ( $status && $status['statue']  === 'unverified'):?>

   <div class="col-xxl-4 col-xl-12">

              <div class="card info-card customers-card">

                

                <div class="card-body">
                  <h5 class="card-title">Account Status | <span class="badge bg-danger text-white">Unverified</span></h5>

                  <div class="d-flex align-items-center">
                    <a href="users-profile.php?tab=profile-edit"><div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                      <i class="bi bi-info-circle-fill"></i>
                    </div></a>
                    <div class="ps-3">
                      <a href="users-profile.php?tab=profile-edit"><h7 class="badge bg-warning text-white">Verify Now</h7></a>
                      

                    </div>
                  </div>

                </div>
              </div>

            </div><!-- End unverified Card -->

            <?php else: ?>
<section class="section">
  <div class="row">
    <div class="col-lg-12 justify-content-center py-4">

      <div class="card">
        <div class="card-body">
          
          <!-- Progress Bar -->
          <div class="progress-container mb-4">
            <div class="text-center mb-3">
              <strong>Stage <span id="currentStage">1</span> of <span id="totalStages">6</span></strong>
            </div>
            <div class="progress" style="height: 25px;">
              <div class="progress-bar progress-bar-striped progress-bar-animated" 
                   role="progressbar" 
                   style="width: 16.67%;" 
                   id="progressBar"
                   aria-valuenow="16.67"
                   aria-valuemin="0"
                   aria-valuemax="100">
                <span id="progressText">16.67%</span>
              </div>
            </div>
          </div>

          <!-- Rate Limit Warning -->
          <div id="rateLimitWarning" class="alert alert-warning" style="display: none;">
            <i class="bi bi-exclamation-triangle"></i> You can only submit 3 forms per hour. Please wait before submitting again.
          </div>

          <!-- General Form Elements -->
          <form id="taxFilingForm" >
            
            <!-- Stage 1: General Filing Form -->
            <div class="form-stage active" id="stage1">
              <h5 class="card-title">General Filing Form</h5>
              
              <div class="row mb-3">
                <label for="fullName" class="col-sm-2 col-form-label">
                  Full Name <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="fullName" name="fullName" 
                         placeholder="Input your FullName" 
                         value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>"
                         aria-describedby="fullNameHelp"
                         required>
                  <div class="form-text" id="fullNameHelp">
                    <i class="bi bi-info-circle tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Enter your full legal name as it appears on your Social Security card"></i>
                    Enter your full legal name as it appears on your Social Security card
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="email" class="col-sm-2 col-form-label">
                  Email <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                  <input type="email" class="form-control" id="email" name="email" 
                         placeholder="Input Valid Email" 
                         value="<?php echo isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : ''; ?>"
                         aria-describedby="emailHelp"
                         required>
                  <div class="form-text" id="emailHelp">
                    <i class="bi bi-info-circle tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="We'll use this email to send you tax filing updates and confirmations"></i>
                    We'll use this email to send you tax filing updates and confirmations
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="ssn" class="col-sm-2 col-form-label">
                  Social Security Number(SSN) or Tax ID <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                  <input type="password" class="form-control" id="ssn" name="ssn_tax" 
                         placeholder="Input SSN or Tax ID"
                         aria-describedby="ssnHelp"
                         required>
                  <div class="form-text" id="ssnHelp">
                    <i class="bi bi-shield-lock tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Your SSN is encrypted and securely stored. Format: XXX-XX-XXXX"></i>
                    Your SSN is encrypted and securely stored. Format: XXX-XX-XXXX
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="phone" class="col-sm-2 col-form-label">Phone Number</label>
                <div class="col-sm-10">
                  <input type="tel" class="form-control" id="phone" name="phone" 
                         placeholder="Input Phone Number"
                         aria-describedby="phoneHelp">
                  <div class="form-text" id="phoneHelp">
                    <i class="bi bi-telephone tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Optional: We may contact you if we need clarification on your filing"></i>
                    Optional: We may contact you if we need clarification on your filing
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="dob" class="col-sm-2 col-form-label">Date Of Birth</label>
                <div class="col-sm-10">
                  <input type="date" class="form-control" id="dob" name="dob"
                         aria-describedby="dobHelp">
                  <div class="form-text" id="dobHelp">
                    <i class="bi bi-calendar tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Required for identity verification and age-related tax benefits"></i>
                    Required for identity verification and age-related tax benefits
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="status" class="col-sm-2 col-form-label">
                  Filing Status <span class="text-danger">*</span>
                </label>
                <div class="col-sm-10">
                  <select class="form-select" id="status" name="status" 
                          aria-label="Filing Status"
                          aria-describedby="statusHelp"
                          required>
                    <option selected value="">Choose...</option>
                    <option value="single">Single</option>
                    <option value="married_joint">Married Filing Jointly</option>
                    <option value="married_separate">Married Filing Separately</option>
                    <option value="head_household">Head of Household</option>
                  </select>
                  <div class="form-text" id="statusHelp">
                    <i class="bi bi-people tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Your filing status affects your tax rates and standard deduction amount"></i>
                    Your filing status affects your tax rates and standard deduction amount
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <label for="address" class="col-sm-2 col-form-label">Address (street, city, state, ZIP)</label>
                <div class="col-sm-10">
                  <textarea class="form-control" id="address" name="address" 
                            style="height: 100px" 
                            placeholder="Enter your full address"
                            aria-describedby="addressHelp"></textarea>
                  <div class="form-text" id="addressHelp">
                    <i class="bi bi-house tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Enter your current mailing address for tax correspondence"></i>
                    Enter your current mailing address for tax correspondence
                  </div>
                </div>
              </div>
            </div>

            <!-- Stage 2: Income Details -->
            <div class="form-stage" id="stage2" style="display: none;">
              <h5 class="card-title">Income Details</h5>

              <div class="row mb-3">
                <label for="w2Income" class="col-sm-2 col-form-label">W-2 Income (Employment) - total wages/salaries</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="w2Income" name="w2Income" 
                           placeholder="Input W-2 Income" step="0.01"
                           aria-describedby="w2IncomeHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="w2IncomeHelp">
                    <i class="bi bi-file-earmark-text tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Total wages from all W-2 forms. Check Box 1 on your W-2 forms"></i>
                    Total wages from all W-2 forms. Check Box 1 on your W-2 forms
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="income1099" class="col-sm-2 col-form-label">1099 Income (Freelance or Self-employed)</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="income1099" name="income_1099" 
                           placeholder="Input 1099 Income" step="0.01"
                           aria-describedby="income1099Help">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="income1099Help">
                    <i class="bi bi-briefcase tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Income from freelance work, contracting, or self-employment. Check all 1099-NEC forms"></i>
                    Income from freelance work, contracting, or self-employment. Check all 1099-NEC forms
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="interestIncome" class="col-sm-2 col-form-label">Interest Income (e.g., from savings)</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="interestIncome" name="interestIncome" 
                           placeholder="Input Investment Income" step="0.01"
                           aria-describedby="interestIncomeHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="interestIncomeHelp">
                    <i class="bi bi-bank tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Interest earned from savings accounts, CDs, bonds. Check 1099-INT forms"></i>
                    Interest earned from savings accounts, CDs, bonds. Check 1099-INT forms
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="dividendIncome" class="col-sm-2 col-form-label">Dividend Income (Optional)</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="dividendIncome" name="dividendIncome" 
                           placeholder="Input Dividend Income" step="0.01"
                           aria-describedby="dividendIncomeHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="dividendIncomeHelp">
                    <i class="bi bi-graph-up tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Dividends from stocks, mutual funds, or other investments. Check 1099-DIV forms"></i>
                    Dividends from stocks, mutual funds, or other investments. Check 1099-DIV forms
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="rentalIncome" class="col-sm-2 col-form-label">Rental Income (Optional)</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="rentalIncome" name="rentalIncome" 
                           placeholder="Input Rental Income" step="0.01"
                           aria-describedby="rentalIncomeHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="rentalIncomeHelp">
                    <i class="bi bi-house-door tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Income from rental properties after expenses. Net rental income only"></i>
                    Income from rental properties after expenses. Net rental income only
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="unemploymentComp" class="col-sm-2 col-form-label">Unemployment Compensation</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="unemploymentComp" name="unemployment_compensation" 
                           placeholder="Input Compensation" step="0.01"
                           aria-describedby="unemploymentCompHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="unemploymentCompHelp">
                    <i class="bi bi-currency-dollar tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Unemployment benefits received during the year. Check 1099-G forms"></i>
                    Unemployment benefits received during the year. Check 1099-G forms
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="otherIncome" class="col-sm-2 col-form-label">Other Income (e.g., gambling winnings, tips)</label>
                <div class="col-sm-10">
                  <div class="input-group mb-3">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="otherIncome" name="otherIncome" 
                           placeholder="Input Other Income" step="0.01"
                           aria-describedby="otherIncomeHelp">
                    <span class="input-group-text">.00</span>
                  </div>
                  <div class="form-text" id="otherIncomeHelp">
                    <i class="bi bi-plus-circle tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Any other taxable income: gambling winnings, prizes, tips, side income"></i>
                    Any other taxable income: gambling winnings, prizes, tips, side income
                  </div>
                </div>
              </div>
            </div>

            <!-- Stage 3: Choose Deduction Type -->
            <div class="form-stage" id="stage3" style="display: none;">
              <h5 class="card-title">Choose Deduction Type</h5>

              <fieldset class="row mb-3">
                <legend class="col-form-label col-sm-2 pt-0">Deduction Type</legend>
                <div class="col-sm-10">
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="deduction_type" id="gridRadios1" value="standard" checked>
                    <label class="form-check-label" for="gridRadios1">
                      Standard Deduction
                    </label>
                    <div class="form-text">
                      <i class="bi bi-calculator tooltip-icon" data-bs-toggle="tooltip" 
                         data-bs-placement="top" 
                         title="Fixed deduction amount based on filing status. Easier option for most taxpayers"></i>
                      Fixed deduction amount based on filing status. Easier option for most taxpayers
                    </div>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="deduction_type" id="gridRadios2" value="itemized">
                    <label class="form-check-label" for="gridRadios2">
                      Itemized Deduction
                    </label>
                    <div class="form-text">
                      <i class="bi bi-list-check tooltip-icon" data-bs-toggle="tooltip" 
                         data-bs-placement="top" 
                         title="List specific deductible expenses. Choose if your itemized deductions exceed standard deduction"></i>
                      List specific deductible expenses. Choose if your itemized deductions exceed standard deduction
                    </div>
                  </div>
                </div>
              </fieldset>

              <!-- Itemized Deduction Details (shown when itemized is selected) -->
              <div id="itemizedDetails" style="display: none;">
                <div class="row mb-3">
                  <label for="mortgageInterest" class="col-sm-2 col-form-label">Mortgage Interest</label>
                  <div class="col-sm-10">
                    <div class="input-group mb-3">
                      <span class="input-group-text">$</span>
                      <input type="number" class="form-control" id="mortgageInterest" name="mortgageInterest" 
                             placeholder="Input Mortgage Interest" step="0.01"
                             aria-describedby="mortgageInterestHelp">
                      <span class="input-group-text">.00</span>
                    </div>
                    <div class="form-text" id="mortgageInterestHelp">
                      <i class="bi bi-house tooltip-icon" data-bs-toggle="tooltip" 
                         data-bs-placement="top" 
                         title="Interest paid on mortgage for primary residence. Check 1098 form"></i>
                      Interest paid on mortgage for primary residence. Check 1098 form
                    </div>
                  </div>
                </div>
                
                <div class="row mb-3">
                  <label for="charitableDonations" class="col-sm-2 col-form-label">Charitable Donations</label>
                  <div class="col-sm-10">
                    <div class="input-group mb-3">
                      <span class="input-group-text">$</span>
                      <input type="number" class="form-control" id="charitableDonations" name="charitableDonations" 
                             placeholder="Input Charitable Donations" step="0.01"
                             aria-describedby="charitableDonationsHelp">
                      <span class="input-group-text">.00</span>
                    </div>
                    <div class="form-text" id="charitableDonationsHelp">
                      <i class="bi bi-heart tooltip-icon" data-bs-toggle="tooltip" 
                         data-bs-placement="top" 
                         title="Donations to qualified charitable organizations. Keep receipts for verification"></i>
                      Donations to qualified charitable organizations. Keep receipts for verification
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Stage 4: Tax Credits Details -->
            <div class="form-stage" id="stage4" style="display: none;">
              <h5 class="card-title">Tax Credits Details</h5>

              <div class="row mb-3">
                <label for="childTaxCredit" class="col-sm-2 col-form-label">Child Tax Credit (Number of children Under 17)</label>
                <div class="col-sm-10">
                  <input type="number" class="form-control" id="childTaxCredit" name="child_tax_credit" 
                         placeholder="Input Number of Children"
                         aria-describedby="childTaxCreditHelp">
                  <div class="form-text" id="childTaxCreditHelp">
                    <i class="bi bi-person-hearts tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Children must be under 17 at end of tax year and qualify as dependents"></i>
                    Children must be under 17 at end of tax year and qualify as dependents
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="childEducationCredit" class="col-sm-2 col-form-label">Child Education Credit</label>
                <div class="col-sm-10">
                  <select class="form-select" id="childEducationCredit" name="childEducationCredit" 
                          aria-label="Education Credit"
                          aria-describedby="childEducationCreditHelp">
                    <option selected value="">Choose...</option>
                    <option value="none">None</option>
                    <option value="american_opportunity">American Opportunity Credit</option>
                    <option value="lifetime_learning">Lifetime Learning Credit</option>
                  </select>
                  <div class="form-text" id="childEducationCreditHelp">
                    <i class="bi bi-mortarboard tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Credits for qualified education expenses. American Opportunity for first 4 years, Lifetime Learning for any year"></i>
                    Credits for qualified education expenses. American Opportunity for first 4 years, Lifetime Learning for any year
                  </div>
                </div>
              </div>
              
              <div class="row mb-3">
                <legend class="col-form-label col-sm-2 pt-0"></legend>
                <div class="col-sm-10">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="earnedIncomeCredit" name="earnedIncomeCredit" value="1">
                    <label class="form-check-label" for="earnedIncomeCredit">
                      Earned Income Credit (EIC)
                    </label>
                    <div class="form-text">
                      <i class="bi bi-cash-coin tooltip-icon" data-bs-toggle="tooltip" 
                         data-bs-placement="top" 
                         title="Credit for low to moderate income workers. System will calculate if you qualify"></i>
                      Credit for low to moderate income workers. System will calculate if you qualify
                    </div>
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="saversCredit" class="col-sm-2 col-form-label">Saver's Credit (If Retirement Contributions Made)</label>
                <div class="col-sm-10">
                  <input type="number" class="form-control" id="saversCredit" name="saversCredit" 
                         placeholder="Input Retirement Contribution Amount"
                         aria-describedby="saversCreditHelp">
                  <div class="form-text" id="saversCreditHelp">
                    <i class="bi bi-piggy-bank tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Contributions to IRA, 401(k), or similar retirement accounts. Income limits apply"></i>
                    Contributions to IRA, 401(k), or similar retirement accounts. Income limits apply
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="energyCredit" class="col-sm-2 col-form-label">Energy Efficient Home credit(Optional)</label>
                <div class="col-sm-10">
                  <input type="number" class="form-control" id="energyCredit" name="energyCredit" 
                         placeholder="Input Energy Efficient Home Credits"
                         aria-describedby="energyCreditHelp">
                  <div class="form-text" id="energyCreditHelp">
                    <i class="bi bi-lightning-charge tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Credits for solar panels, energy-efficient windows, insulation, etc. Keep all receipts"></i>
                    Credits for solar panels, energy-efficient windows, insulation, etc. Keep all receipts
                  </div>
                </div>
              </div>
            </div>

            <!-- Stage 5: Bank Information -->
            <div class="form-stage" id="stage5" style="display: none;">
              <h5 class="card-title">Bank Information (For Refund Deposits)</h5>

              <div class="row mb-3">
                <label for="bankName" class="col-sm-2 col-form-label">Bank Name</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="bankName" name="bank_name" 
                         placeholder="Enter Your Bank Name"
                         aria-describedby="bankNameHelp">
                  <div class="form-text" id="bankNameHelp">
                    <i class="bi bi-building tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Name of your bank or financial institution for direct deposit"></i>
                    Name of your bank or financial institution for direct deposit
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="routingNumber" class="col-sm-2 col-form-label">Routing number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="routingNumber" name="routing_number" 
                         placeholder="Enter Your Routing Number"
                         aria-describedby="routingNumberHelp">
                  <div class="form-text" id="routingNumberHelp">
                    <i class="bi bi-bank tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="9-digit number found at bottom left of your checks or bank statements"></i>
                    9-digit number found at bottom left of your checks or bank statements
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="accountNumber" class="col-sm-2 col-form-label">Account Number</label>
                <div class="col-sm-10">
                  <input type="text" class="form-control" id="accountNumber" name="account_number" 
                         placeholder="Enter Your Account Number"
                         aria-describedby="accountNumberHelp">
                  <div class="form-text" id="accountNumberHelp">
                    <i class="bi bi-credit-card tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Your bank account number. Usually 10-12 digits, found on checks or statements"></i>
                    Your bank account number. Usually 10-12 digits, found on checks or statements
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <label for="accountType" class="col-sm-2 col-form-label">Type (Check/Savings)</label>
                <div class="col-sm-10">
                  <select class="form-select" id="accountType" name="account_type" 
                          aria-label="Account Type"
                          aria-describedby="accountTypeHelp">
                    <option selected value="">Choose...</option>
                    <option value="checking">Checking</option>
                    <option value="savings">Savings</option>
                  </select>
                  <div class="form-text" id="accountTypeHelp">
                    <i class="bi bi-wallet2 tooltip-icon" data-bs-toggle="tooltip" 
                       data-bs-placement="top" 
                       title="Select the type of account where you want your refund deposited"></i>
                    Select the type of account where you want your refund deposited
                  </div>
                </div>
              </div>

              <div class="row mb-3">
                <legend class="col-form-label col-sm-2 pt-0"></legend>
                <div class="col-sm-10">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="certification" name="certification" value="1" required>
                    <label class="form-check-label" for="certification">
                      I certify that the information provided is accurate to the best of my Knowledge. <span class="text-danger">*</span>
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <!-- Stage 6: Review & Submit -->
            <div class="form-stage" id="stage6" style="display: none;">
              <h5 class="card-title">Review & Submit</h5>
              <div id="reviewSummary" class="mb-4">
                <!-- Summary will be populated by JavaScript -->
              </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="row mb-3" style="border-top: 1px solid #dee2e6; padding-top: 20px; margin-top: 30px;">
              <div class="col-sm-2">
                <button type="button" class="btn btn-secondary" id="backButton" style="display: none;">
                  ← Back
                </button>
              </div>
              <div class="col-sm-10 text-end">
                <button type="button" class="btn btn-primary" id="nextButton">
                  Next →
                </button>
                <button type="submit" class="btn btn-success" id="submitButton" style="display: none;">
                  Submit Form
                </button>
              </div>
            </div>

          </form><!-- End General Form Elements -->

        </div>
      </div>

    </div>
  </div>
</section>

<?php endif; ?>

</main>

<!-- Multi-Stage Form JavaScript -->
<script>
// Enhanced MultiStageForm with inline error handling + localStorage auto-save
class MultiStageForm {
    constructor() {
        this.currentStage = 1;
        this.totalStages = 6;
        this.formData = {};
        this.isSubmitting = false;

        this.init();
    }

    init() {
        this.bindEvents();
        this.updateProgress();
        this.setupDeductionTypeToggle();
        this.loadStageData(); // preload saved data if available
        this.showLoadingSpinner = this.showLoadingSpinner.bind(this);
        this.hideLoadingSpinner = this.hideLoadingSpinner.bind(this);
    }

    bindEvents() {
        document.getElementById('nextButton').addEventListener('click', () => this.nextStage());
        document.getElementById('backButton').addEventListener('click', () => this.prevStage());
        document.getElementById('taxFilingForm').addEventListener('submit', (e) => this.submitForm(e));

        // Auto-save form data on input change
        document.getElementById('taxFilingForm').addEventListener('input', () => this.saveCurrentStageData());
        document.getElementById('taxFilingForm').addEventListener('change', () => this.saveCurrentStageData());
    }

    setupDeductionTypeToggle() {
        const standardRadio = document.getElementById('gridRadios1');
        const itemizedRadio = document.getElementById('gridRadios2');
        const itemizedDetails = document.getElementById('itemizedDetails');

        if (standardRadio && itemizedRadio && itemizedDetails) {
            standardRadio.addEventListener('change', function() {
                if (this.checked) {
                    itemizedDetails.style.display = 'none';
                }
            });

            itemizedRadio.addEventListener('change', function() {
                if (this.checked) {
                    itemizedDetails.style.display = 'block';
                }
            });
        }
    }

    showLoadingSpinner() {
        const submitButton = document.getElementById('submitButton');
        if (submitButton) {
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Submitting...';
            submitButton.disabled = true;
        }
    }

    hideLoadingSpinner() {
        const submitButton = document.getElementById('submitButton');
        if (submitButton) {
            submitButton.innerHTML = 'Submit Form';
            submitButton.disabled = false;
        }
    }

    showAlert(message, type = 'danger') {
        const existingAlerts = document.querySelectorAll('.alert');
        existingAlerts.forEach(alert => alert.remove());

        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.setAttribute("aria-live", "polite");
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        const form = document.getElementById('taxFilingForm');
        form.insertBefore(alertDiv, form.firstChild);

        if (type === 'success') {
            setTimeout(() => {
                alertDiv.remove();
            }, 5000);
        }

        alertDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    validateEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    clearFieldErrors(stageElement) {
        const inputs = stageElement.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.classList.remove('is-invalid');
            const feedback = input.nextElementSibling;
            if (feedback && feedback.classList.contains('invalid-feedback')) {
                feedback.remove();
            }
        });
    }

    showFieldError(input, message) {
        input.classList.add('is-invalid');
        if (!input.nextElementSibling || !input.nextElementSibling.classList.contains('invalid-feedback')) {
            const div = document.createElement('div');
            div.className = 'invalid-feedback';
            div.textContent = message;
            input.insertAdjacentElement('afterend', div);
        }
    }

    validateCurrentStage() {
        let isValid = true;
        let errorMessages = [];

        const currentStageElement = document.getElementById(`stage${this.currentStage}`);
        if (!currentStageElement) return true;

        this.clearFieldErrors(currentStageElement);

        if (this.currentStage === 1) {
            const fullName = document.getElementById('fullName');
            const email = document.getElementById('email');
            const ssn = document.getElementById('ssn');
            const status = document.getElementById('status');

            if (!fullName.value.trim()) {
                this.showFieldError(fullName, 'Full name is required');
                errorMessages.push('Full name is required');
                isValid = false;
            }

            if (!email.value.trim() || !this.validateEmail(email.value.trim())) {
                this.showFieldError(email, 'Valid email is required');
                errorMessages.push('Valid email is required');
                isValid = false;
            }

            if (!ssn.value.trim()) {
                this.showFieldError(ssn, 'SSN or Tax ID is required');
                errorMessages.push('SSN or Tax ID is required');
                isValid = false;
            }

            if (!status.value) {
                this.showFieldError(status, 'Filing status is required');
                errorMessages.push('Filing status is required');
                isValid = false;
            }
        }

        if (this.currentStage === 5) {
            const certification = document.getElementById('certification');
            if (!certification || !certification.checked) {
                this.showFieldError(certification, 'You must certify before proceeding');
                errorMessages.push('Please certify that the information provided is accurate.');
                isValid = false;
            }
        }

        if (!isValid) {
            this.showAlert(errorMessages.join('<br>'), 'warning');
        }

        return isValid;
    }

    saveCurrentStageData() {
        const currentStageElement = document.getElementById(`stage${this.currentStage}`);
        if (!currentStageElement) return;

        const inputs = currentStageElement.querySelectorAll('input, select, textarea');

        inputs.forEach(input => {
            if (input.type === 'checkbox') {
                this.formData[input.name] = input.checked;
            } else if (input.type === 'radio') {
                if (input.checked) {
                    this.formData[input.name] = input.value;
                }
            } else {
                this.formData[input.name] = input.value;
            }
        });

        localStorage.setItem('taxFormData', JSON.stringify(this.formData));
    }

    loadStageData() {
        const saved = localStorage.getItem('taxFormData');
        if (saved) {
            this.formData = JSON.parse(saved);
        }

        const currentStageElement = document.getElementById(`stage${this.currentStage}`);
        if (!currentStageElement) return;

        const inputs = currentStageElement.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            if (this.formData[input.name] !== undefined) {
                if (input.type === 'checkbox') {
                    input.checked = this.formData[input.name];
                } else if (input.type === 'radio') {
                    input.checked = input.value === this.formData[input.name];
                } else {
                    input.value = this.formData[input.name];
                }
            }
        });
    }

    nextStage() {
        if (this.validateCurrentStage()) {
            this.saveCurrentStageData();

            if (this.currentStage < this.totalStages) {
                this.hideStage(this.currentStage);
                this.currentStage++;
                this.showStage(this.currentStage);
                this.updateProgress();
                this.loadStageData();

                if (this.currentStage === this.totalStages) {
                    this.generateSummary();
                }

                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    }

    prevStage() {
        this.saveCurrentStageData();

        if (this.currentStage > 1) {
            this.hideStage(this.currentStage);
            this.currentStage--;
            this.showStage(this.currentStage);
            this.updateProgress();
            this.loadStageData();

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    showStage(stageNumber) {
        const stage = document.getElementById(`stage${stageNumber}`);
        if (stage) {
            stage.style.display = 'block';
        }
    }

    hideStage(stageNumber) {
        const stage = document.getElementById(`stage${stageNumber}`);
        if (stage) {
            stage.style.display = 'none';
        }
    }

    updateProgress() {
        const percentage = (this.currentStage / this.totalStages) * 100;
        const progressBar = document.getElementById('progressBar');
        const progressText = document.getElementById('progressText');
        const currentStageSpan = document.getElementById('currentStage');

        if (progressBar) {
            progressBar.style.width = percentage + '%';
            progressBar.setAttribute('aria-valuenow', Math.round(percentage));
        }
        if (progressText) progressText.textContent = Math.round(percentage) + '%';
        if (currentStageSpan) currentStageSpan.textContent = this.currentStage;

        const backButton = document.getElementById('backButton');
        const nextButton = document.getElementById('nextButton');
        const submitButton = document.getElementById('submitButton');

        if (backButton) {
            backButton.style.display = this.currentStage === 1 ? 'none' : 'inline-block';
        }

        if (nextButton && submitButton) {
            if (this.currentStage === this.totalStages) {
                nextButton.style.display = 'none';
                submitButton.style.display = 'inline-block';
            } else {
                nextButton.style.display = 'inline-block';
                submitButton.style.display = 'none';
            }
        }
    }

    generateSummary() {
    const summaryContainer = document.getElementById('reviewSummary');
    if (!summaryContainer) return;

    let summaryHTML = '';

    const safeNumber = (val) => isNaN(Number(val)) ? 0 : Number(val);

    // Personal Information
    summaryHTML += `
        <div class="card mb-3">
            <div class="card-header"><strong>Personal Information</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6"><strong>Full Name:</strong> ${this.formData.fullName || 'Not provided'}</div>
                    <div class="col-sm-6"><strong>Email:</strong> ${this.formData.email || 'Not provided'}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6"><strong>Phone:</strong> ${this.formData.phone || 'Not provided'}</div>
                    <div class="col-sm-6"><strong>Status:</strong> ${this.formData.status || 'Not provided'}</div>
                </div>
                <div class="row">
                    <div class="col-sm-12"><strong>Address:</strong> ${this.formData.address || 'Not provided'}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6"><strong>Date of Birth:</strong> ${this.formData.dob || 'Not provided'}</div>
                    <div class="col-sm-6"><strong>Deduction Type:</strong> ${this.formData.deduction_type || 'Not provided'}</div>
                </div>
            </div>
        </div>
    `;

    // Income Summary
    const totalIncome = safeNumber(this.formData.w2Income) +
                        safeNumber(this.formData.income1099) +
                        safeNumber(this.formData.interestIncome) +
                        safeNumber(this.formData.dividendIncome) +
                        safeNumber(this.formData.rentalIncome) +
                        safeNumber(this.formData.unemploymentComp) +
                        safeNumber(this.formData.otherIncome);

    summaryHTML += `
        <div class="card mb-3">
            <div class="card-header"><strong>Income Summary</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">W-2 Income: $${safeNumber(this.formData.w2Income).toFixed(2)}</div>
                    <div class="col-sm-6">1099 Income: $${safeNumber(this.formData.income1099).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Interest Income: $${safeNumber(this.formData.interestIncome).toFixed(2)}</div>
                    <div class="col-sm-6">Dividend Income: $${safeNumber(this.formData.dividendIncome).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Rental Income: $${safeNumber(this.formData.rentalIncome).toFixed(2)}</div>
                    <div class="col-sm-6">Unemployment Compensation: $${safeNumber(this.formData.unemploymentComp).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Other Income: $${safeNumber(this.formData.otherIncome).toFixed(2)}</div>
                    <div class="col-sm-6"><strong>Total Income: $${totalIncome.toFixed(2)}</strong></div>
                </div>
            </div>
        </div>
    `;

    // Credits & Deductions
    summaryHTML += `
        <div class="card mb-3">
            <div class="card-header"><strong>Credits & Deductions</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">Mortgage Interest: $${safeNumber(this.formData.mortgageInterest).toFixed(2)}</div>
                    <div class="col-sm-6">Charitable Donations: $${safeNumber(this.formData.charitableDonations).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Child Tax Credit: $${safeNumber(this.formData.childTaxCredit).toFixed(2)}</div>
                    <div class="col-sm-6">Child Education Credit: $${safeNumber(this.formData.childEducationCredit).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Earned Income Credit: $${safeNumber(this.formData.earnedIncomeCredit).toFixed(2)}</div>
                    <div class="col-sm-6">Savers Credit: $${safeNumber(this.formData.saversCredit).toFixed(2)}</div>
                </div>
                <div class="row">
                    <div class="col-sm-6">Energy Credit: $${safeNumber(this.formData.energyCredit).toFixed(2)}</div>
                </div>
            </div>
        </div>
    `;

    // Bank Information
    summaryHTML += `
        <div class="card mb-3">
            <div class="card-header"><strong>Bank Information</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4">Bank Name: ${this.formData.bank_name || 'Not provided'}</div>
                    <div class="col-sm-4">Routing Number: ${this.formData.routing_number || 'Not provided'}</div>
                    <div class="col-sm-4">Account Number: ${this.formData.account_number || 'Not provided'}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-6">Account Type: ${this.formData.account_type || 'Not provided'}</div>
                    <div class="col-sm-6">Certified: ${this.formData.certification ? 'Yes' : 'No'}</div>
                </div>
            </div>
        </div>
    `;

    summaryContainer.innerHTML = summaryHTML;
}


    submitForm(e) {
        e.preventDefault();

        if (this.isSubmitting) {
            return false;
        }

        if (this.currentStage !== this.totalStages) {
            this.showAlert('Please complete all stages before submitting.', 'warning');
            return false;
        }

        this.isSubmitting = true;
        this.saveCurrentStageData();
        this.showLoadingSpinner();

        const formData = new FormData();

        Object.keys(this.formData).forEach(key => {
            if (this.formData[key] !== null && this.formData[key] !== undefined) {
                formData.append(key, this.formData[key]);
            }
        });

        fetch('process_tax_filing.php', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error('Non-JSON response received:', text);
                    throw new Error('Server returned invalid response. Please check your connection and try again.');
                });
            }

            return response.json();
        })
        .then(data => {
            this.hideLoadingSpinner();
            this.isSubmitting = false;

            if (data.success) {
                this.showAlert('Tax filing submitted successfully! Redirecting...', 'success');
                localStorage.removeItem('taxFormData');
                setTimeout(() => {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    } else {
                        window.location.reload();
                    }
                }, 2000);
            } else {
                this.showAlert('Error: ' + (data.message || 'Unknown error occurred'), 'danger');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.hideLoadingSpinner();
            this.isSubmitting = false;

            let errorMessage = 'An error occurred while submitting the form.';

            if (error.message.includes('Failed to fetch')) {
                errorMessage = 'Network error. Please check your internet connection and try again.';
            } else if (error.message) {
                errorMessage = error.message;
            }

            this.showAlert(errorMessage + ' Please try again.', 'danger');
        });

        return false;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    console.log('Initializing MultiStageForm...');
    try {
        new MultiStageForm();
    } catch (error) {
        console.error('Error initializing form:', error);
    }
});
</script>


<?php include("includes/footer.php");?>