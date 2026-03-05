<?php
require_once 'backend/config.php';

// Initialize variables for pre-fill
$full_name = $email = $phone = $address = '';
$plate_number = $brand = $model = $odometer = $chassis_number = '';
$is_logged_in = isset($_SESSION['user_id']) && $_SESSION['role'] === 'customer';

if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];

    $user_query = mysqli_query($conn, "
        SELECT u.full_name, u.email, u.phone, c.address, c.customer_id
        FROM users u
        JOIN customers c ON u.user_id = c.user_id
        WHERE u.user_id = $user_id
    ");
    $user_data = mysqli_fetch_assoc($user_query);
    
    if ($user_data) {
        $full_name = $user_data['full_name'];
        $email = $user_data['email'];
        $phone = $user_data['phone'];
        $address = $user_data['address'];
        $customer_id = $user_data['customer_id'];

        $vehicle_query = mysqli_query($conn, "
            SELECT plate_number, brand, model, odometer, chassis_number
            FROM vehicles
            WHERE customer_id = $customer_id
            ORDER BY vehicle_id DESC LIMIT 1
        ");
        $vehicle_data = mysqli_fetch_assoc($vehicle_query);
        if ($vehicle_data) {
            $plate_number = $vehicle_data['plate_number'];
            $brand = $vehicle_data['brand'];
            $model = $vehicle_data['model'];
            $odometer = $vehicle_data['odometer'];
            $chassis_number = $vehicle_data['chassis_number'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Service - PhilStar Autoworks</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
    <style>
        /* ----- BASE STYLES with updated color palette ----- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #faf0dc;
            min-height: 100vh;
        }

        .inquiry-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #faf0dc 0%, #acbfe6 100%);
            padding: 20px;
        }

        .inquiry-box {
            background: white;
            border-radius: 24px;
            box-shadow: 0 15px 30px rgba(24, 41, 120, 0.15);
            max-width: 800px;
            margin: 0 auto;
            overflow: hidden;
            border: 1px solid #6688cc;
        }

        /* ----- HEADER ----- */
        .inquiry-header {
            background: linear-gradient(135deg, #182978 0%, #6688cc 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .inquiry-header h1 {
            font-size: 28px;
            margin: 0 0 10px;
            font-weight: 600;
        }

        .inquiry-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 16px;
        }

        /* ----- CUSTOMER LINKS ----- */
        .customer-links {
            background: #f8f9fa;
            padding: 15px 30px;
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            border-bottom: 1px solid #acbfe6;
            flex-wrap: wrap;
        }

        .customer-links a {
            color: #6688cc;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }

        .customer-links a:hover {
            color: #182978;
        }

        /* ----- PROGRESS STEPS ----- */
        .progress-steps {
            display: flex;
            padding: 20px 30px;
            background: #f8f9fa;
            border-bottom: 1px solid #acbfe6;
            flex-wrap: wrap;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 10px;
            position: relative;
            min-width: 120px;
        }

        .step-number {
            width: 30px;
            height: 30px;
            background: #acbfe6;
            color: #182978;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .step.active .step-number {
            background: #182978;
            color: white;
        }

        .step.completed .step-number {
            background: #6688cc;
            color: white;
        }

        .step-label {
            font-size: 14px;
            color: #666;
            font-weight: 500;
        }

        .step.active .step-label {
            color: #182978;
        }

        .step::after {
            content: '';
            position: absolute;
            top: 25px;
            left: 50%;
            width: 100%;
            height: 2px;
            background: #acbfe6;
            z-index: 1;
        }

        .step:last-child::after {
            display: none;
        }

        .step.completed::after {
            background: #6688cc;
        }

        /* ----- FORM BODY ----- */
        .inquiry-body {
            padding: 30px;
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .form-section {
            margin-bottom: 30px;
        }

        .form-section h3 {
            font-size: 18px;
            color: #182978;
            margin: 0 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #6688cc;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section h3 i {
            color: #6688cc;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #182978;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        /* ----- CUSTOM DROPDOWN STYLES (updated) ----- */
        .custom-dropdown {
            position: relative;
            width: 100%;
        }

        .dropdown-selected {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #acbfe6;
            border-radius: 12px;
            background-color: white;
            font-size: 16px;
            text-align: left;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .dropdown-selected:focus {
            outline: none;
            border-color: #182978;
            box-shadow: 0 0 0 3px rgba(24, 41, 120, 0.1);
        }

        .dropdown-selected.error {
            border-color: #e74c3c;
        }

        .dropdown-selected .arrow {
            transition: transform 0.3s;
            color: #6688cc;
        }

        .dropdown-selected.open .arrow {
            transform: rotate(180deg);
        }

        .dropdown-options {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            width: 100%;
            max-height: 250px;
            overflow-y: auto;
            background: white;
            border: 1px solid #acbfe6;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(24, 41, 120, 0.1);
            z-index: 1000;
            display: none;
        }

        .dropdown-options.show {
            display: block;
        }

        .dropdown-option {
            padding: 10px 15px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .dropdown-option:hover {
            background: #acbfe6;
        }

        .dropdown-option.selected {
            background: #182978;
            color: white;
        }

        /* ----- INPUTS ----- */
        input.form-control, textarea.form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #acbfe6;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
        }

        input.form-control:focus, textarea.form-control:focus {
            outline: none;
            border-color: #182978;
            box-shadow: 0 0 0 3px rgba(24, 41, 120, 0.1);
        }

        input.form-control.error {
            border-color: #e74c3c;
        }

        .error-message {
            color: #e74c3c;
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #acbfe6;
            flex-wrap: wrap;
            gap: 15px;
        }

        /* ----- BUTTONS (updated) ----- */
        .btn-prev, .btn-next, .btn-submit {
            padding: 12px 30px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .btn-prev {
            background: #f8f9fa;
            color: #666;
            border: 1px solid #acbfe6;
        }

        .btn-prev:hover {
            background: #e9ecef;
        }

        .btn-next {
            background: #6688cc;
            color: white;
            box-shadow: 0 8px 16px rgba(102, 136, 204, 0.3);
        }

        .btn-next:hover {
            background: #182978;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(24, 41, 120, 0.3);
        }

        .btn-submit {
            background: #2ecc71;
            color: white;
            box-shadow: 0 8px 16px rgba(46, 204, 113, 0.3);
        }

        .btn-submit:hover {
            background: #27ae60;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(39, 174, 96, 0.3);
        }

        /* ----- SUMMARY BOX (review step) ----- */
        .summary-box {
            background: #faf0dc;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #acbfe6;
        }

        .summary-box h4 {
            color: #182978;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #acbfe6;
            flex-wrap: wrap;
            gap: 5px;
        }

        .summary-item:last-child {
            border-bottom: none;
        }

        .summary-label {
            font-weight: 500;
            color: #6688cc;
        }

        .summary-value {
            font-weight: 600;
            color: #182978;
            word-break: break-word;
        }

        .form-hint {
            font-size: 14px;
            color: #6688cc;
            margin-top: 5px;
        }

        .form-hint i {
            color: #182978;
        }

        /* ----- MODAL STYLES (updated) ----- */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(24, 41, 120, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(24, 41, 120, 0.3);
            animation: modalSlideIn 0.3s ease;
            border: 2px solid #6688cc;
        }

        .modal-content.large {
            max-width: 600px;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #acbfe6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #182978;
            color: white;
        }

        .modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-header .success-icon {
            color: #2ecc71;
            font-size: 24px;
        }

        .modal-header .error-icon {
            color: #e74c3c;
            font-size: 24px;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            color: white;
            cursor: pointer;
            opacity: 0.8;
        }

        .modal-close:hover {
            opacity: 1;
        }

        .modal-body {
            padding: 20px;
            overflow-y: auto;
            max-height: 60vh;
            line-height: 1.6;
            word-break: break-word;
            color: #182978;
        }

        .modal-footer {
            padding: 15px 20px;
            border-top: 1px solid #acbfe6;
            text-align: right;
        }

        .btn-modal {
            padding: 10px 20px;
            background: #6688cc;
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-modal:hover {
            background: #182978;
        }

        .btn-modal.secondary {
            background: #95a5a6;
        }

        .btn-modal.secondary:hover {
            background: #7f8c8d;
        }

        /* ----- RESPONSIVE ----- */
        @media (max-width: 600px) {
            .inquiry-header h1 {
                font-size: 24px;
            }
            .inquiry-header p {
                font-size: 14px;
            }
            .progress-steps {
                padding: 15px;
            }
            .step {
                min-width: 80px;
            }
            .step-number {
                width: 25px;
                height: 25px;
                font-size: 12px;
            }
            .step-label {
                font-size: 11px;
            }
            .inquiry-body {
                padding: 20px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .btn-prev, .btn-next, .btn-submit {
                width: 100%;
                justify-content: center;
            }
            .summary-item {
                flex-direction: column;
                align-items: flex-start;
            }
            .customer-links {
                justify-content: center;
            }
            .modal-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .modal-footer {
                text-align: center;
            }
            .btn-modal {
                width: 100%;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="inquiry-container">
        <div class="inquiry-box">
            <!-- HEADER -->
            <div class="inquiry-header">
                <h1>Service Inquiry Form</h1>
                <p>Fill out the form below to request service for your vehicle</p>
            </div>
            
            <!-- CUSTOMER HISTORY ACCESS -->
            <div class="customer-links">
                <?php if ($is_logged_in): ?>
                    <a href="customer_dashboard.php"><i class="fas fa-history"></i> View My Service History</a>
                <?php else: ?>
                    <a href="login.php"><i class="fas fa-sign-in-alt"></i> Already have an account? Login</a>
                <?php endif; ?>
            </div>
            
            <!-- PROGRESS STEPS -->
            <div class="progress-steps">
                <div class="step active" data-step="1">
                    <div class="step-number">1</div>
                    <div class="step-label">Contact & Vehicle</div>
                </div>
                <div class="step" data-step="2">
                    <div class="step-number">2</div>
                    <div class="step-label">Service Details</div>
                </div>
                <div class="step" data-step="3">
                    <div class="step-number">3</div>
                    <div class="step-label">Review & Submit</div>
                </div>
            </div>
            
            <!-- BODY -->
            <div class="inquiry-body">
                <!-- STEP 1: CONTACT & VEHICLE DETAILS -->
                <form id="step1Form" class="form-step active" data-step="1">
                    <!-- CONTACT SECTION -->
                    <div class="form-section">
                        <h3><i class="fas fa-user"></i> Contact Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name <span class="required">*</span></label>
                                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Juan Dela Cruz" value="<?= htmlspecialchars($full_name) ?>" required>
                                <div class="error-message" id="full_name-error"></div>
                            </div>
                            <div class="form-group">
                                <label>Email Address <span class="required">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="juan@example.com" value="<?= htmlspecialchars($email) ?>" required>
                                <div class="error-message" id="email-error"></div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone Number <span class="required">*</span></label>
                                <input type="tel" id="phone" name="phone" class="form-control" placeholder="0917 123 4567" value="<?= htmlspecialchars($phone) ?>" required>
                                <div class="error-message" id="phone-error"></div>
                            </div>
                            <div class="form-group">
                                <label>Plate Number <span class="required">*</span></label>
                                <input type="text" id="plate_number" name="plate_number" class="form-control" placeholder="ABC 123" value="<?= htmlspecialchars($plate_number) ?>" required>
                                <div class="error-message" id="plate_number-error"></div>
                            </div>
                        </div>
                        <div class="form-group full-width">
                            <label>Complete Address <span class="required">*</span></label>
                            <textarea id="address" name="address" class="form-control" rows="2" placeholder="House/Unit No., Street, Barangay, City, Province" required><?= htmlspecialchars($address) ?></textarea>
                            <div class="error-message" id="address-error"></div>
                        </div>
                    </div>

                    <!-- VEHICLE SECTION with CUSTOM DROPDOWN for brand -->
                    <div class="form-section">
                        <h3><i class="fas fa-car"></i> Vehicle Information</h3>
                        
                        <!-- Custom dropdown for brand -->
                        <div class="form-group">
                            <label>Select Your Vehicle Brand <span class="required">*</span></label>
                            <div class="custom-dropdown" id="brand-dropdown">
                                <div class="dropdown-selected" tabindex="0" role="button" aria-haspopup="listbox">
                                    <span class="selected-text">-- Choose a brand --</span>
                                    <i class="fas fa-chevron-down arrow"></i>
                                </div>
                                <div class="dropdown-options" role="listbox">
                                    <div class="dropdown-option" data-value="">-- Choose a brand --</div>
                                    <div class="dropdown-option" data-value="GM">General Motors</div>
                                    <div class="dropdown-option" data-value="Chevrolet">Chevrolet</div>
                                    <div class="dropdown-option" data-value="Cadillac">Cadillac</div>
                                    <div class="dropdown-option" data-value="GMC">GMC</div>
                                    <div class="dropdown-option" data-value="Hummer">Hummer</div>
                                    <div class="dropdown-option" data-value="Other">Other</div>
                                </div>
                            </div>
                            <!-- Hidden input to store actual value for form submission -->
                            <input type="hidden" id="brand" name="brand" value="<?= htmlspecialchars($brand) ?>">
                            <div class="error-message" id="brand-error"></div>
                        </div>

                        <div class="form-group" id="model-group" style="<?= ($brand && $brand != 'Other') ? 'display:block;' : 'display:none;' ?>">
                            <label>Vehicle Model <span class="required">*</span></label>
                            <input type="text" id="model" name="model" class="form-control" placeholder="e.g., Malibu, Silverado include year model" value="<?= htmlspecialchars($model) ?>">
                            <div class="error-message" id="model-error"></div>
                        </div>

                        <div id="other-group" style="<?= ($brand == 'Other') ? 'display:block;' : 'display:none;' ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Specify Brand <span class="required">*</span></label>
                                    <input type="text" id="custom_brand" name="custom_brand" class="form-control" placeholder="e.g., Toyota, Honda" value="<?= htmlspecialchars(in_array($brand, ['GM','Chevrolet','Cadillac','GMC','Hummer']) ? '' : $brand) ?>">
                                    <div class="error-message" id="custom_brand-error"></div>
                                </div>
                                <div class="form-group">
                                    <label>Model <span class="required">*</span></label>
                                    <input type="text" id="custom_model" name="custom_model" class="form-control" placeholder="e.g., Civic, Fortuner" value="<?= htmlspecialchars($model) ?>">
                                    <div class="error-message" id="custom_model-error"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Odometer Reading (km) <span class="required">*</span></label>
                                <input type="number" id="odometer" name="odometer" class="form-control" placeholder="50000" min="0" step="1" value="<?= htmlspecialchars($odometer) ?>" required>
                                <div class="error-message" id="odometer-error"></div>
                            </div>
                            <div class="form-group">
                                <label>Chassis Number<span class="required">*</span></label>
                                <input type="text" id="chassis_number" name="chassis_number" class="form-control" placeholder="Full Chassis Number" value="<?= htmlspecialchars($chassis_number) ?>" required>
                                <div class="error-message" id="chassis_number-error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <div><a href="index.php" class="btn-prev"><i class="fas fa-home"></i> Back to Home</a></div>
                        <button type="button" class="btn-next" onclick="nextStep(1)">Next Step <i class="fas fa-arrow-right"></i></button>
                    </div>
                </form>
                
                <!-- STEP 2: SERVICE DETAILS with CUSTOM DROPDOWN for time -->
                <form id="step2Form" class="form-step" data-step="2">
                    <div class="form-section">
                        <h3><i class="fas fa-tools"></i> Service Requirements</h3>
                        <div class="form-group full-width">
                            <label>Describe Your Concerns <span class="required">*</span></label>
                            <textarea id="concerns" name="concerns" class="form-control" placeholder="Please describe the issues with your vehicle, any symptoms you've noticed, and what you'd like us to check..." required></textarea>
                            <div class="error-message" id="concerns-error"></div>
                            <div class="form-hint"><i class="fas fa-lightbulb"></i> Be as detailed as possible to help us prepare for your service</div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Preferred Service Date <span class="required">*</span></label>
                                <input type="date" id="preferred_date" name="preferred_date" class="form-control" required>
                                <div class="error-message" id="preferred_date-error"></div>
                            </div>
                            <div class="form-group">
                                <label>Preferred Time Slot</label>
                                <!-- Custom dropdown for time -->
                                <div class="custom-dropdown" id="time-dropdown">
                                    <div class="dropdown-selected" tabindex="0" role="button" aria-haspopup="listbox">
                                        <span class="selected-text">Select Time</span>
                                        <i class="fas fa-chevron-down arrow"></i>
                                    </div>
                                    <div class="dropdown-options" role="listbox">
                                        <div class="dropdown-option" data-value="">Select Time</div>
                                        <div class="dropdown-option" data-value="08:00">8:00 AM</div>
                                        <div class="dropdown-option" data-value="09:00">9:00 AM</div>
                                        <div class="dropdown-option" data-value="10:00">10:00 AM</div>
                                        <div class="dropdown-option" data-value="11:00">11:00 AM</div>
                                        <div class="dropdown-option" data-value="13:00">1:00 PM</div>
                                        <div class="dropdown-option" data-value="14:00">2:00 PM</div>
                                        <div class="dropdown-option" data-value="15:00">3:00 PM</div>
                                        <div class="dropdown-option" data-value="16:00">4:00 PM</div>
                                    </div>
                                </div>
                                <!-- Hidden input to store actual value (24h format) -->
                                <input type="hidden" id="preferred_time" name="preferred_time" value="">
                                <div class="error-message" id="preferred_time-error"></div>
                            </div>
                        </div>
                        
                         <div class="form-group full-width">
                            <label>Additional Notes (Optional)</label>
                            <textarea id="additional_notes" name="additional_notes" class="form-control" placeholder="Any special requests, previous service history, or other information..."></textarea>
                        </div> 
                    </div>
                    
                    <div class="form-footer">
                        <button type="button" class="btn-prev" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Previous</button>
                        <button type="button" class="btn-next" onclick="nextStep(2)">Review & Submit <i class="fas fa-check-circle"></i></button>
                    </div>
                </form>
                
                <!-- STEP 3: REVIEW & SUBMIT -->
                <form id="step3Form" class="form-step" data-step="3">
                    <div class="form-section">
                        <h3><i class="fas fa-clipboard-check"></i> Review Your Information</h3>
                        
                        <div class="summary-box">
                            <h4>Contact Information</h4>
                            <div class="summary-item"><span class="summary-label">Full Name:</span> <span class="summary-value" id="review-name"></span></div>
                            <div class="summary-item"><span class="summary-label">Email:</span> <span class="summary-value" id="review-email"></span></div>
                            <div class="summary-item"><span class="summary-label">Phone:</span> <span class="summary-value" id="review-phone"></span></div>
                            <div class="summary-item"><span class="summary-label">Address:</span> <span class="summary-value" id="review-address"></span></div>
                        </div>
                        
                        <div class="summary-box">
                            <h4>Vehicle Details</h4>
                            <div class="summary-item"><span class="summary-label">Plate Number:</span> <span class="summary-value" id="review-plate"></span></div>
                            <div class="summary-item"><span class="summary-label">Vehicle Brand:</span> <span class="summary-value" id="review-brand"></span></div>
                            <div class="summary-item"><span class="summary-label">Vehicle Model:</span> <span class="summary-value" id="review-model"></span></div>
                            <div class="summary-item"><span class="summary-label">Odometer:</span> <span class="summary-value" id="review-odometer"></span></div>
                            <div class="summary-item"><span class="summary-label">Chassis Number:</span> <span class="summary-value" id="review-chassis"></span></div>
                        </div>
                        
                        <div class="summary-box">
                            <h4>Service Details</h4>
                            <div class="summary-item"><span class="summary-label">Concerns:</span> <span class="summary-value" id="review-concerns"></span></div>
                            <div class="summary-item"><span class="summary-label">Preferred Date:</span> <span class="summary-value" id="review-date"></span></div>
                            <div class="summary-item"><span class="summary-label">Preferred Time:</span> <span class="summary-value" id="review-time"></span></div>
                        </div>
                        
                        <div class="form-group full-width">
                            <div class="form-check">
                                <input type="checkbox" id="terms" name="terms" class="form-check-input" required>
                                <label for="terms" class="form-check-label">I confirm that all informations provided are accurate and I agree to the <a href="#" onclick="showTermsModal(); return false;">Terms of Services</a></label>
                                <div class="error-message" id="terms-error"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-footer">
                        <button type="button" class="btn-prev" onclick="prevStep(3)"><i class="fas fa-arrow-left"></i> Edit Information</button>
                        <button type="button" class="btn-submit" onclick="submitInquiry()"><i class="fas fa-paper-plane"></i> Submit Inquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- TERMS MODAL -->
    <div class="modal" id="termsModal">
        <div class="modal-content large">
            <div class="modal-header">
                <h3><i class="fas fa-file-contract"></i> Terms of Service</h3>
                <!-- <button class="modal-close" onclick="closeModal('termsModal')">&times;</button> -->
            </div>
            <div class="modal-body">
                <p><strong>1. Service Inquiry</strong><br>By submitting this form, you agree to provide accurate information about your vehicle and service needs.</p>
                <p><strong>2. Appointment Confirmation</strong><br>Submitting this form does not guarantee an appointment. Our team will contact you to confirm availability and schedule.</p>
                <p><strong>3. Pricing</strong><br>All service quotes are estimates. Final pricing may vary based on actual service requirements.</p>
                <p><strong>4. Payment</strong><br>Payment is due upon completion of service. We accept cash, GCash, bank transfer, and credit cards.</p>
                <p><strong>5. Warranty</strong><br>We provide a 90-day warranty on parts and labor for most services.</p>
                <p><strong>6. Cancellation</strong><br>Please notify us at least 24 hours in advance if you need to cancel or reschedule.</p>
                <p><strong>7. Vehicle Safety</strong><br>While we take utmost care, we are not responsible for items left in the vehicle.</p>
                <p>For questions, contact us at 0919-458-3828. </p>
            </div>
            <div class="modal-footer">
                <button class="btn-modal" onclick="closeModal('termsModal')">Close</button>
            </div>
        </div>
    </div>

    <!-- RESULT MODAL with OK button only -->
    <div class="modal" id="resultModal">
        <div class="modal-content small">
            <div class="modal-header">
                <h3 id="resultTitle"><i class="fas fa-check-circle success-icon" id="resultIcon"></i> <span id="resultTitleText">Success</span></h3>
                <!-- No close button -->
            </div>
            <div class="modal-body" id="resultMessage"></div>
            <div class="modal-footer">
                <button class="btn-modal" id="resultOkBtn">OK</button>
            </div>
        </div>
    </div>

    <script>
    // ----- CUSTOM DROPDOWN INITIALIZATION (reusable) -----
    function initCustomDropdown(containerId, hiddenInputId) {
        const dropdown = document.getElementById(containerId);
        if (!dropdown) return;
        const selectedDiv = dropdown.querySelector('.dropdown-selected');
        const optionsDiv = dropdown.querySelector('.dropdown-options');
        const hiddenInput = document.getElementById(hiddenInputId);
        const selectedText = dropdown.querySelector('.selected-text');

        // Pre-select based on hidden input value (if any)
        const initialValue = hiddenInput.value;
        const options = optionsDiv.querySelectorAll('.dropdown-option');
        options.forEach(opt => {
            if (opt.dataset.value === initialValue) {
                opt.classList.add('selected');
                selectedText.textContent = opt.textContent;
            }
        });

        // Toggle dropdown
        selectedDiv.addEventListener('click', function(e) {
            e.stopPropagation();
            const isOpen = optionsDiv.classList.contains('show');
            closeAllDropdowns(); // close any other open dropdowns
            if (!isOpen) {
                optionsDiv.classList.add('show');
                selectedDiv.classList.add('open');
            } else {
                optionsDiv.classList.remove('show');
                selectedDiv.classList.remove('open');
            }
        });

        // Option click
        options.forEach(opt => {
            opt.addEventListener('click', function(e) {
                e.stopPropagation();
                const value = this.dataset.value;
                const text = this.textContent;

                // Update hidden input
                hiddenInput.value = value;
                selectedText.textContent = text;

                // Update selected class
                options.forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');

                // Close dropdown
                optionsDiv.classList.remove('show');
                selectedDiv.classList.remove('open');

                // Trigger change event for validation and toggling
                const event = new Event('change', { bubbles: true });
                hiddenInput.dispatchEvent(event);
            });
        });

        // Close when clicking outside
        document.addEventListener('click', function(e) {
            if (!dropdown.contains(e.target)) {
                optionsDiv.classList.remove('show');
                selectedDiv.classList.remove('open');
            }
        });

        // Keyboard accessibility
        selectedDiv.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                this.click();
            }
        });
    }

    function closeAllDropdowns() {
        document.querySelectorAll('.dropdown-options').forEach(d => d.classList.remove('show'));
        document.querySelectorAll('.dropdown-selected').forEach(s => s.classList.remove('open'));
    }

    // ----- BRAND TOGGLE -----
    function toggleBrandFields(brandValue) {
        const modelGroup = document.getElementById('model-group');
        const otherGroup = document.getElementById('other-group');
        const modelInput = document.getElementById('model');
        const customBrand = document.getElementById('custom_brand');
        const customModel = document.getElementById('custom_model');

        if (brandValue === 'Other') {
            modelGroup.style.display = 'none';
            otherGroup.style.display = 'block';
            modelInput.required = false;
            customBrand.required = true;
            customModel.required = true;
            clearError('model');
        } else if (brandValue) {
            modelGroup.style.display = 'block';
            otherGroup.style.display = 'none';
            modelInput.required = true;
            customBrand.required = false;
            customModel.required = false;
            clearError('custom_brand');
            clearError('custom_model');
        } else {
            modelGroup.style.display = 'none';
            otherGroup.style.display = 'none';
            modelInput.required = false;
            customBrand.required = false;
            customModel.required = false;
        }
    }

    // ----- HELPER: Clear error for a field -----
    function clearError(fieldId) {
        const field = document.getElementById(fieldId);
        const errorDiv = document.getElementById(fieldId + '-error');
        if (field) field.classList.remove('error');
        if (errorDiv) {
            errorDiv.style.display = 'none';
            errorDiv.textContent = '';
        }
        // Also clear error class on custom dropdown if it's brand or time
        if (fieldId === 'brand') {
            const brandSelected = document.querySelector('#brand-dropdown .dropdown-selected');
            if (brandSelected) brandSelected.classList.remove('error');
        }
        if (fieldId === 'preferred_time') {
            const timeSelected = document.querySelector('#time-dropdown .dropdown-selected');
            if (timeSelected) timeSelected.classList.remove('error');
        }
    }

    // ----- ATTACH REAL‑TIME VALIDATION -----
    function attachRealTimeValidation() {
        const step1Fields = ['full_name', 'email', 'phone', 'address', 'plate_number', 'brand', 'model', 'custom_brand', 'custom_model', 'odometer', 'chassis_number'];
        step1Fields.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', function() { clearError(id); });
            el.addEventListener('change', function() { clearError(id); });
        });

        const step2Fields = ['concerns', 'preferred_date', 'preferred_time'];
        step2Fields.forEach(id => {
            const el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('input', function() { clearError(id); });
            el.addEventListener('change', function() { clearError(id); });
        });

        const terms = document.getElementById('terms');
        if (terms) {
            terms.addEventListener('change', function() { clearError('terms'); });
        }
    }

    // ----- DOCUMENT READY -----
    document.addEventListener('DOMContentLoaded', function() {
        // Set default date
        const today = new Date().toISOString().split('T')[0];
        const dateField = document.getElementById('preferred_date');
        if (dateField) {
            dateField.min = today;
            const tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            dateField.value = tomorrow.toISOString().split('T')[0];
        }

        // Initialize custom dropdowns
        initCustomDropdown('brand-dropdown', 'brand');
        initCustomDropdown('time-dropdown', 'preferred_time');

        // Attach validation listeners
        attachRealTimeValidation();

        // Listen for changes on hidden brand input to toggle fields
        document.getElementById('brand').addEventListener('change', function(e) {
            toggleBrandFields(this.value);
        });

        // Initial brand toggle based on pre-filled brand
        const hiddenBrand = document.getElementById('brand').value;
        toggleBrandFields(hiddenBrand);

        // If there's a pre-filled brand, ensure the dropdown shows it
        if (hiddenBrand) {
            const brandOptions = document.querySelectorAll('#brand-dropdown .dropdown-option');
            brandOptions.forEach(opt => {
                if (opt.dataset.value === hiddenBrand) {
                    opt.classList.add('selected');
                    document.querySelector('#brand-dropdown .selected-text').textContent = opt.textContent;
                }
            });
        }

        // --- Permanent OK button handler for result modal ---
        const okBtn = document.getElementById('resultOkBtn');
        const resultModal = document.getElementById('resultModal');
        okBtn.addEventListener('click', function() {
            const isSuccess = resultModal.classList.contains('modal-success');
            closeModal('resultModal');
            if (isSuccess) {
                window.location.href = 'customer_dashboard.php';
            }
        });
    });

    // ----- NAVIGATION -----
    function nextStep(currentStep) {
        if (!validateStep(currentStep)) return;
        updateProgressSteps(currentStep + 1);
        document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('active');
        document.querySelector(`.form-step[data-step="${currentStep + 1}"]`).classList.add('active');
        if (currentStep === 2) updateReview();
        window.scrollTo(0, 0);
    }

    function prevStep(currentStep) {
        updateProgressSteps(currentStep - 1);
        document.querySelector(`.form-step[data-step="${currentStep}"]`).classList.remove('active');
        document.querySelector(`.form-step[data-step="${currentStep - 1}"]`).classList.add('active');
        window.scrollTo(0, 0);
    }

    function updateProgressSteps(step) {
        document.querySelectorAll('.step').forEach((el, idx) => {
            el.classList.remove('active', 'completed');
            if (idx + 1 < step) el.classList.add('completed');
            else if (idx + 1 === step) el.classList.add('active');
        });
    }

    // ----- VALIDATION -----
    function validateStep(step) {
        let isValid = true;
        document.querySelectorAll('.error-message').forEach(el => {
            el.style.display = 'none';
            el.textContent = '';
        });
        document.querySelectorAll('.form-control.error, .dropdown-selected.error').forEach(el => el.classList.remove('error'));

        if (step === 1) {
            ['full_name', 'email', 'phone', 'address', 'plate_number', 'odometer', 'chassis_number'].forEach(id => {
                const el = document.getElementById(id);
                if (!el.value.trim()) { showError(id, 'This field is required'); isValid = false; }
            });
            
            const email = document.getElementById('email').value.trim();
            if (email && !/^\S+@\S+\.\S+$/.test(email)) {
                showError('email', 'Please enter a valid email address');
                isValid = false;
            }
            
            const phone = document.getElementById('phone').value.trim();
            if (phone && !/^[0-9+\-\s()]{10,20}$/.test(phone)) {
                showError('phone', 'Please enter a valid phone number');
                isValid = false;
            }

            const brand = document.getElementById('brand').value;
            if (!brand) {
                showError('brand', 'Please select a brand');
                isValid = false;
            } else if (brand === 'Other') {
                if (!document.getElementById('custom_brand').value.trim()) {
                    showError('custom_brand', 'Please specify the brand');
                    isValid = false;
                }
                if (!document.getElementById('custom_model').value.trim()) {
                    showError('custom_model', 'Please enter the model');
                    isValid = false;
                }
            } else {
                if (!document.getElementById('model').value.trim()) {
                    showError('model', 'Please enter the model');
                    isValid = false;
                }
            }
            
            const odo = document.getElementById('odometer').value;
            if (odo && (odo < 0 || odo > 1000000)) { 
                showError('odometer', 'Enter a valid odometer (0-1,000,000 km)'); 
                isValid = false; 
            }
        }

        if (step === 2) {
            const concerns = document.getElementById('concerns').value.trim();
            const date = document.getElementById('preferred_date').value;
            if (!concerns) { showError('concerns', 'Please describe your concerns'); isValid = false; }
            if (!date) { showError('preferred_date', 'Please select a preferred date'); isValid = false; }
            if (date) {
                const selected = new Date(date);
                const today = new Date(); today.setHours(0, 0, 0, 0);
                if (selected < today) { showError('preferred_date', 'Date cannot be in the past'); isValid = false; }
            }
            // Time is optional, no validation needed
        }
        return isValid;
    }

    function showError(field, msg) {
        const err = document.getElementById(field + '-error');
        const inp = document.getElementById(field);
        if (err) { err.textContent = msg; err.style.display = 'block'; }
        if (inp) inp.classList.add('error');
        // For custom dropdowns, mark the selected div as error
        if (field === 'brand') {
            const brandSelected = document.querySelector('#brand-dropdown .dropdown-selected');
            if (brandSelected) brandSelected.classList.add('error');
        }
        if (field === 'preferred_time') {
            const timeSelected = document.querySelector('#time-dropdown .dropdown-selected');
            if (timeSelected) timeSelected.classList.add('error');
        }
    }

    // ----- REVIEW -----
    function updateReview() {
        document.getElementById('review-name').textContent = document.getElementById('full_name').value;
        document.getElementById('review-email').textContent = document.getElementById('email').value;
        document.getElementById('review-phone').textContent = document.getElementById('phone').value;
        document.getElementById('review-address').textContent = document.getElementById('address').value;
        document.getElementById('review-plate').textContent = document.getElementById('plate_number').value;
        
        const brand = document.getElementById('brand').value;
        if (brand === 'Other') {
            document.getElementById('review-brand').textContent = document.getElementById('custom_brand').value;
            document.getElementById('review-model').textContent = document.getElementById('custom_model').value;
        } else {
            // Get display text from dropdown
            const brandSelectedText = document.querySelector('#brand-dropdown .selected-text').textContent;
            document.getElementById('review-brand').textContent = brandSelectedText === '-- Choose a brand --' ? '' : brandSelectedText;
            document.getElementById('review-model').textContent = document.getElementById('model').value;
        }
        
        document.getElementById('review-odometer').textContent = document.getElementById('odometer').value + ' km';
        document.getElementById('review-chassis').textContent = document.getElementById('chassis_number').value;
        document.getElementById('review-concerns').textContent = document.getElementById('concerns').value;
        const date = document.getElementById('preferred_date').value;
        document.getElementById('review-date').textContent = date ? new Date(date).toLocaleDateString('en-PH', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) : '';
        
        // Get time display from dropdown
        const timeSelectedText = document.querySelector('#time-dropdown .selected-text').textContent;
        document.getElementById('review-time').textContent = timeSelectedText === 'Select Time' ? 'Any available time' : timeSelectedText;
    }

    // ----- MODAL FUNCTIONS -----
    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('active');
    }

    function showTermsModal() {
        document.getElementById('termsModal').classList.add('active');
    }

    // Result modal – uses a class to indicate success
    function showResultModal(title, message, isSuccess = true) {
        const modal = document.getElementById('resultModal');
        const icon = document.getElementById('resultIcon');
        const titleSpan = document.getElementById('resultTitleText');
        const messageDiv = document.getElementById('resultMessage');
        
        if (isSuccess) {
            icon.className = 'fas fa-check-circle success-icon';
            modal.classList.add('modal-success');
        } else {
            icon.className = 'fas fa-exclamation-circle error-icon';
            modal.classList.remove('modal-success');
        }
        titleSpan.innerText = title;
        messageDiv.innerHTML = message;
        
        modal.classList.add('active');
    }

    // ----- SUBMIT -----
    function submitInquiry() {
        if (!document.getElementById('terms').checked) {
            showError('terms', 'You must accept the terms and conditions');
            return;
        }

        const brand = document.getElementById('brand').value;
        let finalBrand, finalModel;
        if (brand === 'Other') {
            finalBrand = document.getElementById('custom_brand').value;
            finalModel = document.getElementById('custom_model').value;
        } else {
            finalBrand = brand;
            finalModel = document.getElementById('model').value;
        }

        const formData = {
            full_name: document.getElementById('full_name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            plate_number: document.getElementById('plate_number').value,
            brand: finalBrand,
            model: finalModel,
            odometer: document.getElementById('odometer').value,
            chassis_number: document.getElementById('chassis_number').value,
            concerns: document.getElementById('concerns').value,
            preferred_date: document.getElementById('preferred_date').value,
            preferred_time: document.getElementById('preferred_time').value,
            additional_notes: document.getElementById('additional_notes').value
        };

        const btn = document.querySelector('.btn-submit');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        btn.disabled = true;

        fetch('backend/save_inquiry.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(formData)
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Success modal – OK button will redirect (handled by permanent listener)
                showResultModal('Success', data.message, true);
            } else {
                // Error modal – OK button just closes
                showResultModal('Error', data.message, false);
            }
        })
        .catch(err => {
            showResultModal('Error', 'Server error. Please try again.', false);
        })
        .finally(() => {
            btn.innerHTML = '<i class="fas fa-paper-plane"></i> Submit Inquiry';
            btn.disabled = false;
        });
    }

    function resetForm() {
        document.getElementById('step1Form').reset();
        document.getElementById('brand').value = '';
        document.querySelector('#brand-dropdown .selected-text').textContent = '-- Choose a brand --';
        document.querySelectorAll('#brand-dropdown .dropdown-option').forEach(o => o.classList.remove('selected'));
        
        document.getElementById('preferred_time').value = '';
        document.querySelector('#time-dropdown .selected-text').textContent = 'Select Time';
        document.querySelectorAll('#time-dropdown .dropdown-option').forEach(o => o.classList.remove('selected'));
        
        document.getElementById('model-group').style.display = 'none';
        document.getElementById('other-group').style.display = 'none';
        updateProgressSteps(1);
        document.querySelectorAll('.form-step').forEach(s => s.classList.remove('active'));
        document.querySelector('.form-step[data-step="1"]').classList.add('active');
        window.scrollTo(0, 0);
    }

    // Close modals when clicking outside – but not for resultModal
    window.onclick = function(event) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            // Ignore resultModal – it can only be closed by OK button
            if (modal.id === 'resultModal') return;
            if (event.target === modal) {
                modal.classList.remove('active');
            }
        });
    };
    </script>
</body>
</html>