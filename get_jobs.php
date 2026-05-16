<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost","root","","deshskill");
if($conn->connect_error){ echo json_encode([]); exit(); }

$skill = $_GET['skill']    ?? '';
$type  = $_GET['type']     ?? '';
$loc   = $_GET['location'] ?? '';

$where  = "WHERE jp.is_active = 1";
$params = []; $types = "";

if($skill){ $where .= " AND jp.skill_required = ?"; $params[] = $skill; $types .= "s"; }
if($type) { $where .= " AND jp.job_type = ?";       $params[] = $type;  $types .= "s"; }
if($loc)  { $where .= " AND jp.location LIKE ?";    $params[] = "%$loc%"; $types .= "s"; }

$sql  = "SELECT jp.*, (SELECT COUNT(*) FROM job_applications ja WHERE ja.job_id=jp.id) as applied_count FROM job_posts jp $where ORDER BY jp.posted_at DESC";
$stmt = $conn->prepare($sql);
if($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
echo json_encode($stmt->get_result()->fetch_all(MYSQLI_ASSOC));