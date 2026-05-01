<?php
require_once 'includes/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$demand_id = intval($_GET['id']);

// Get demand details
$sql = "SELECT d.*, a.approved_by, a.action_time, i.ip_address, i.allowatch, i.remarks, i.dprot_no, i.assigned_by, i.assigned_at
        FROM demands d
        LEFT JOIN approvals a ON d.id = a.demand_id
        LEFT JOIN it_assignments i ON d.id = i.demand_id
        WHERE d.id = $demand_id";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die('Demand not found');
}

$demand = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Form - Demand #<?php echo $demand_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
            body {
                margin: 0;
                padding: 20px;
            }
        }
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            border: 2px solid #000;
            padding: 30px;
        }
        .header-title {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .field-row {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }
        .field-label {
            font-weight: bold;
            width: 200px;
        }
        .field-value {
            flex: 1;
            border-bottom: 1px dotted #000;
        }
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        .signature-box {
            text-align: center;
            width: 200px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 60px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="no-print text-center mb-3">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer"></i> Print This Form
        </button>
        <button onclick="window.close()" class="btn btn-secondary">Close</button>
    </div>

    <div class="form-container">
        <!-- Header -->
        <div class="header-title">
            <h2>DEMAND REQUISITION FORM</h2>
            <p class="mb-0">IT Department</p>
        </div>

        <!-- Form Number and Date -->
        <div class="field-row">
            <div class="field-label">Demand No:</div>
            <div class="field-value"><?php echo $demand_id; ?></div>
            <div class="field-label ms-3">Date:</div>
            <div class="field-value"><?php echo date('d-M-Y', strtotime($demand['created_at'])); ?></div>
        </div>

        <!-- User Information -->
        <h5 class="mt-4 mb-3" style="border-bottom: 2px solid #000;">User Information</h5>
        
        <div class="field-row">
            <div class="field-label">Username:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['username']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Group:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['group_name']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Designation:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['designation']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Serial No:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['serial_no']); ?></div>
        </div>

        <!-- Demand Information -->
        <h5 class="mt-4 mb-3" style="border-bottom: 2px solid #000;">Demand Details</h5>
        
        <div class="field-row">
            <div class="field-label">Demand Type:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['demand_type']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Description:</div>
            <div class="field-value"><?php echo nl2br(htmlspecialchars($demand['description'])); ?></div>
        </div>

        <!-- Approval Information -->
        <?php if ($demand['approved_by']): ?>
        <h5 class="mt-4 mb-3" style="border-bottom: 2px solid #000;">Approval Details</h5>
        
        <div class="field-row">
            <div class="field-label">Status:</div>
            <div class="field-value"><strong><?php echo strtoupper($demand['status']); ?></strong></div>
        </div>

        <div class="field-row">
            <div class="field-label">Approved By (ADIGH):</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['approved_by']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Approval Date:</div>
            <div class="field-value"><?php echo $demand['action_time'] ? date('d-M-Y H:i', strtotime($demand['action_time'])) : ''; ?></div>
        </div>
        <?php endif; ?>

        <!-- IT Assignment -->
        <?php if ($demand['ip_address']): ?>
        <h5 class="mt-4 mb-3" style="border-bottom: 2px solid #000;">IT Assignment Details</h5>
        
        <div class="field-row">
            <div class="field-label">IP Address:</div>
            <div class="field-value"><strong style="font-size: 1.2em;"><?php echo htmlspecialchars($demand['ip_address']); ?></strong></div>
        </div>

        <div class="field-row">
            <div class="field-label">Allow Atch:</div>
            <div class="field-value"><?php echo strtoupper($demand['allowatch']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">DPROT No:</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['dprot_no']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Remarks:</div>
            <div class="field-value"><?php echo nl2br(htmlspecialchars($demand['remarks'])); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Assigned By (IT Admin):</div>
            <div class="field-value"><?php echo htmlspecialchars($demand['assigned_by']); ?></div>
        </div>

        <div class="field-row">
            <div class="field-label">Assignment Date:</div>
            <div class="field-value"><?php echo $demand['assigned_at'] ? date('d-M-Y H:i', strtotime($demand['assigned_at'])) : ''; ?></div>
        </div>
        <?php endif; ?>

        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">
                    User Signature
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    ADIGH Signature
                </div>
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    IT Admin Signature
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-5" style="font-size: 0.9em; color: #666;">
            <p>This is a computer-generated document. Generated on: <?php echo date('d-M-Y H:i:s'); ?></p>
        </div>
    </div>

    <script>
        // Auto-print on load (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
