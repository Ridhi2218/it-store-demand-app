<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'user') {
    header("Location: ../index.php");
    exit();
}
require_once '../config.php';
$username = $_SESSION['username'];
$sql = "SELECT * FROM demands WHERE username = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body{font-family:Arial;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);padding:20px;margin:0}
.container{max-width:1200px;margin:0 auto;background:white;padding:30px;border-radius:10px}
h1{color:#667eea}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:10px;text-align:left;border-bottom:1px solid #ddd}
th{background:#f8f9fa}
.btn{background:#28a745;color:white;padding:10px 20px;text-decoration:none;border-radius:5px;display:inline-block;margin:10px 0}
.logout{background:#dc3545;float:right}
.status{padding:5px 10px;border-radius:20px;font-size:12px}
.pending{background:#fff3cd;color:#856404}
.approved{background:#d1ecf1;color:#0c5460}
.rejected{background:#f8d7da;color:#721c24}
.ip_assigned{background:#d4edda;color:#155724}
</style>
</head>
<body>
<div class="container">
<a href="../logout.php" class="btn logout">Logout</a>
<h1>User Dashboard</h1>
<p>Welcome, <?php echo htmlspecialchars($username); ?></p>
<a href="new_demand.php" class="btn">+ New Demand</a>
<table>
<tr>
<th>ID</th>
<th>Date</th>
<th>Group</th>
<th>Type</th>
<th>Status</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo date('d-M-Y', strtotime($row['created_at'])); ?></td>
<td><?php echo htmlspecialchars($row['group_name']); ?></td>
<td><?php echo htmlspecialchars($row['demand_type']); ?></td>
<td><span class="status <?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
<?php $conn->close(); ?>