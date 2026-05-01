<?php
// ============================================
// IT ADMIN DASHBOARD - MySQLi + PHP 5.4 Compatible
// ============================================
require_once '../config.php';

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'it') {
    header("Location: ../index.php");
    exit();
}

$message = '';

// ── Handle IP assignment submission ──────────────────────────────────────────
if (isset($_POST['assign_ip']) && isset($_POST['demand_id'])) {
    $demand_id   = (int)$_POST['demand_id'];
    $ip_address  = isset($_POST['ip_address']) ? trim($_POST['ip_address'])  : '';
    $allowatch   = isset($_POST['allowatch'])   ? trim($_POST['allowatch'])   : 'no';
    $dprot_no    = isset($_POST['dprot_no'])    ? trim($_POST['dprot_no'])    : '';
    $remarks     = isset($_POST['remarks'])     ? trim($_POST['remarks'])     : '';
    $assigned_by = $_SESSION['username'];

    if (!empty($ip_address)) {
        // Update demand status
        $us = $conn->prepare("UPDATE demands SET status = 'ip_assigned' WHERE id = ?");
        if ($us) {
            $us->bind_param("i", $demand_id);
            $us->execute();
            $us->close();
        }

        // Insert assignment record
        $as = $conn->prepare(
            "INSERT INTO it_assignments (demand_id, ip_address, allowatch, dprot_no, remarks, assigned_by)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if ($as) {
            $as->bind_param("isssss", $demand_id, $ip_address, $allowatch, $dprot_no, $remarks, $assigned_by);
            $as->execute();
            $as->close();
        }

        $message = "IP address assigned successfully!";
    } else {
        $message = "Please enter an IP address.";
    }
}

// ── Fetch approved demands waiting for IP assignment ──────────────────────────
$approved_sql    = "SELECT d.*, DATE_FORMAT(d.created_at, '%d-%b-%Y %H:%i') AS formatted_date
                    FROM demands d
                    WHERE d.status = 'approved'
                    ORDER BY d.created_at ASC";
$approved_result = $conn->query($approved_sql);

// ── Fetch completed IP assignments ────────────────────────────────────────────
$assigned_sql    = "SELECT d.*, i.ip_address, i.allowatch, i.dprot_no, i.assigned_at,
                        DATE_FORMAT(d.created_at,  '%d-%b-%Y %H:%i') AS formatted_date,
                        DATE_FORMAT(i.assigned_at, '%d-%b-%Y %H:%i') AS assignment_date
                    FROM demands d
                    INNER JOIN it_assignments i ON d.id = i.demand_id
                    WHERE d.status = 'ip_assigned'
                    ORDER BY i.assigned_at DESC";
$assigned_result = $conn->query($assigned_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IT Admin Dashboard - CFEES Demand System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }

        .header { background: white; padding: 20px 30px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .header h1 { color: #667eea; font-size: 28px; }
        .subtitle { color: #666; font-size: 16px; margin-top: 5px; }

        .logout-btn { background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; font-size: 14px; }
        .logout-btn:hover { background: #c82333; }

        .section { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .section h2 { color: #333; font-size: 22px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #667eea; }

        .alert { padding: 15px; margin-bottom: 20px; border-radius: 5px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border-color: #f5c6cb; }

        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px; text-align: left; font-size: 14px; color: #666; border-bottom: 2px solid #dee2e6; }
        td { padding: 12px; border-bottom: 1px solid #dee2e6; font-size: 14px; vertical-align: middle; }

        .assign-btn { background: #28a745; color: white; padding: 6px 14px; border: none; border-radius: 4px; cursor: pointer; font-size: 12px; }
        .assign-btn:hover { background: #218838; }

        .no-data { text-align: center; padding: 40px; color: #999; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); overflow-y: auto; }
        .modal-content { background: white; margin: 5% auto; padding: 30px; border-radius: 10px; max-width: 600px; }
        .modal-content h3 { color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; color: #555; font-size: 14px; font-weight: 600; }
        .form-group input,
        .form-group select,
        .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; font-family: inherit; }
        .form-group input[readonly] { background: #f8f9fa; color: #666; }
        .modal-buttons { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .submit-btn { background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .submit-btn:hover { background: #218838; }
        .cancel-btn { background: #6c757d; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 14px; }
        .cancel-btn:hover { background: #5a6268; }
    </style>
</head>
<body>
<div class="container">

    <!-- Header -->
    <div class="header">
        <div>
            <h1>IT Admin Dashboard</h1>
            <div class="subtitle">IP Address Assignment &amp; Management</div>
        </div>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <?php if ($message): ?>
    <div class="alert <?php echo (strpos($message, 'successfully') !== false) ? '' : 'alert-error'; ?>">
        <?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <!-- ── Open Forms: Approved, waiting for IP ── -->
    <div class="section">
        <h2>Open Forms - Waiting for IP Assignment</h2>
        <?php if ($approved_result && $approved_result->num_rows > 0): ?>
        <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>User</th>
                    <th>Group</th>
                    <th>Designation</th>
                    <th>Serial No</th>
                    <th>Demand Type</th>
                    <th>Approved Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sno = 1;
                while ($row = $approved_result->fetch_assoc()):
                    $safe_user   = htmlspecialchars(addslashes($row['username']),    ENT_QUOTES, 'UTF-8');
                    $safe_group  = htmlspecialchars(addslashes($row['group_name']),  ENT_QUOTES, 'UTF-8');
                    $safe_dtype  = htmlspecialchars(addslashes($row['demand_type']), ENT_QUOTES, 'UTF-8');
                ?>
                <tr>
                    <td><?php echo $sno++; ?></td>
                    <td><?php echo htmlspecialchars($row['username'],    ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['group_name'],  ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['designation'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['serial_no'],   ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['demand_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['formatted_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <button class="assign-btn"
                            onclick="openAssignForm(
                                <?php echo (int)$row['id']; ?>,
                                '<?php echo $safe_user; ?>',
                                '<?php echo $safe_group; ?>',
                                '<?php echo $safe_dtype; ?>'
                            )">
                            Assign IP
                        </button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php else: ?>
        <div class="no-data">No approved demands waiting for IP assignment.</div>
        <?php endif; ?>
    </div>

    <!-- ── Completed Assignments ── -->
    <div class="section">
        <h2>Completed IP Assignments</h2>
        <?php if ($assigned_result && $assigned_result->num_rows > 0): ?>
        <div style="overflow-x:auto">
        <table>
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>User</th>
                    <th>Group</th>
                    <th>Demand Type</th>
                    <th>IP Address</th>
                    <th>Allow Watch</th>
                    <th>DPROT No</th>
                    <th>Assignment Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sno = 1;
                while ($row = $assigned_result->fetch_assoc()):
                ?>
                <tr>
                    <td><?php echo $sno++; ?></td>
                    <td><?php echo htmlspecialchars($row['username'],    ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['group_name'],  ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['demand_type'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><strong><?php echo htmlspecialchars($row['ip_address'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                    <td><?php echo ucfirst(htmlspecialchars($row['allowatch'],  ENT_QUOTES, 'UTF-8')); ?></td>
                    <td><?php echo htmlspecialchars($row['dprot_no'],    ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($row['assignment_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        </div>
        <?php else: ?>
        <div class="no-data">No IP assignments completed yet.</div>
        <?php endif; ?>
    </div>

</div><!-- /.container -->

<!-- IP Assignment Modal -->
<div id="assignModal" class="modal">
    <div class="modal-content">
        <h3>Assign IP Address</h3>
        <form method="POST" action="">
            <input type="hidden" name="demand_id" id="modal_demand_id">

            <div class="form-group">
                <label>User</label>
                <input type="text" id="modal_user" readonly>
            </div>
            <div class="form-group">
                <label>Group</label>
                <input type="text" id="modal_group" readonly>
            </div>
            <div class="form-group">
                <label>Demand Type</label>
                <input type="text" id="modal_dtype" readonly>
            </div>

            <div class="form-group">
                <label>IP Address <span style="color:#dc3545">*</span></label>
                <input type="text" name="ip_address" placeholder="e.g. 192.168.1.100" required>
            </div>
            <div class="form-group">
                <label>Allow Watch <span style="color:#dc3545">*</span></label>
                <select name="allowatch" required>
                    <option value="">-- Select --</option>
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="form-group">
                <label>DPROT Number</label>
                <input type="text" name="dprot_no" placeholder="Enter DPROT number">
            </div>
            <div class="form-group">
                <label>Remarks</label>
                <textarea name="remarks" rows="3" placeholder="Enter any additional remarks"></textarea>
            </div>

            <div class="modal-buttons">
                <button type="button" class="cancel-btn" onclick="closeAssignModal()">Cancel</button>
                <button type="submit" name="assign_ip" value="1" class="submit-btn">Assign IP</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openAssignForm(id, user, group, demandType) {
        document.getElementById('modal_demand_id').value = id;
        document.getElementById('modal_user').value      = user;
        document.getElementById('modal_group').value     = group;
        document.getElementById('modal_dtype').value     = demandType;
        document.getElementById('assignModal').style.display = 'block';
    }
    function closeAssignModal() {
        document.getElementById('assignModal').style.display = 'none';
    }
    window.onclick = function(e) {
        var m = document.getElementById('assignModal');
        if (e.target == m) { m.style.display = 'none'; }
    };
</script>
</body>
</html>