<?php
session_start();
if(!isset($_SESSION['username']) || $_SESSION['role'] != 'user') { header("Location: ../index.php"); exit; }
$conn = new mysqli('localhost', 'root', '', 'demand_system');
if ($conn->connect_error) die("Connection failed");
$username = $_SESSION['username'];
$stmt = $conn->prepare("SELECT d.* FROM demands d WHERE d.username = ? ORDER BY d.created_at DESC");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$total = $pending = $approved = $rejected = $completed = 0;
$rows = [];
while($r = $result->fetch_assoc()) {
    $rows[] = $r;
    $total++;
    if($r['status']=='pending') $pending++;
    if($r['status']=='approved') $approved++;
    if($r['status']=='rejected') $rejected++;
    if($r['status']=='ip_assigned') $completed++;
}
?><!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>My Demands</title>
<style>*{margin:0;padding:0;box-sizing:border-box}body{font-family:Arial,sans-serif;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);min-height:100vh;padding:20px}.container{max-width:1300px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.2)}.header{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff;padding:25px 30px;display:flex;justify-content:space-between;align-items:center}.header h1{font-size:24px}.btn{padding:10px 20px;border:none;border-radius:6px;text-decoration:none;font-weight:600;cursor:pointer;display:inline-block}.btn-logout{background:rgba(255,255,255,.2);color:#fff;border:1px solid rgba(255,255,255,.5);font-size:13px}.btn-primary{background:linear-gradient(135deg,#667eea,#764ba2);color:#fff}.content{padding:30px}.stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;margin:20px 0}.stat{background:#f8f9fa;padding:20px;border-radius:8px;text-align:center;border-left:4px solid #667eea}.stat-num{font-size:32px;font-weight:700;color:#667eea;margin-bottom:5px}.stat-label{font-size:13px;color:#666}table{width:100%;border-collapse:collapse;margin-top:20px}th{background:#f8f9fa;padding:12px;text-align:left;font-weight:600;font-size:13px;border-bottom:2px solid #dee2e6}td{padding:12px;border-bottom:1px solid #f0f0f0;font-size:13px}tr:hover{background:#f8f9fa}.badge{padding:4px 10px;border-radius:15px;font-size:11px;font-weight:700}.pending{background:#fff3cd;color:#856404}.approved{background:#d4edda;color:#155724}.rejected{background:#f8d7da;color:#721c24}.ip_assigned{background:#d1ecf1;color:#0c5460}.btn-view{background:#007bff;color:#fff;padding:5px 12px;border-radius:4px;text-decoration:none;font-size:12px}.top-bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px}</style>
</head><body>
<div class="container">
<div class="header">
<div><h1>📋 My Demands Dashboard</h1><p style="font-size:13px;opacity:.9">Manage your IT infrastructure requests</p></div>
<div style="text-align:right"><p style="font-size:13px;margin-bottom:8px">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username'])?></strong></p><a href="../logout.php" class="btn btn-logout">Logout</a></div>
</div>
<div class="content">
<div class="top-bar"><h2 style="color:#333;font-size:20px">All My Demands</h2><a href="new_demand.php" class="btn btn-primary">+ New Demand</a></div>
<div class="stats">
<div class="stat"><div class="stat-num"><?php echo $total?></div><div class="stat-label">Total</div></div>
<div class="stat"><div class="stat-num"><?php echo $pending?></div><div class="stat-label">Pending</div></div>
<div class="stat"><div class="stat-num"><?php echo $approved?></div><div class="stat-label">Approved</div></div>
<div class="stat"><div class="stat-num"><?php echo $completed?></div><div class="stat-label">Completed</div></div>
</div>
<?php if(count($rows)>0):?>
<div style="overflow-x:auto;border:1px solid #e9ecef;border-radius:8px">
<table><thead><tr><th>No</th><th>Serial No</th><th>Date</th><th>Group</th><th>Type</th><th>Description</th><th>Status</th><th>Action</th></tr></thead>
<tbody>
<?php $i=1;foreach($rows as $r):?>
<tr><td><?php echo $i++?></td><td><strong><?php echo htmlspecialchars($r['serial_no'])?></strong></td><td><?php echo date('d-M-Y',strtotime($r['created_at']))?></td><td><?php echo htmlspecialchars($r['group_name'])?></td><td><?php echo htmlspecialchars($r['demand_type'])?></td><td style="max-width:250px"><?php echo htmlspecialchars(substr($r['description'],0,50))?>...</td><td><span class="badge <?php echo $r['status']?>"><?php echo ucfirst(str_replace('_',' ',$r['status']))?></span></td><td><a href="view_demand.php?id=<?php echo $r['id']?>" class="btn-view">View</a></td></tr>
<?php endforeach?>
</tbody></table>
</div>
<?php else:?>
<div style="text-align:center;padding:60px;color:#999"><div style="font-size:64px;margin-bottom:15px">📋</div><h3>No demands yet</h3><p>Click the button above to submit your first demand</p><br><a href="new_demand.php" class="btn btn-primary">Create First Demand</a></div>
<?php endif?>
</div></div></body></html>