<?php
header('Content-Type: application/json');
$conn = new mysqli("localhost","root","","deshskill");
if($conn->connect_error){ echo json_encode(['success'=>false,'msg'=>'DB error']); exit(); }

if($_SERVER["REQUEST_METHOD"]!="POST"){ echo json_encode(['success'=>false,'msg'=>'Invalid']); exit(); }

$job_id  = (int)($_POST['job_id'] ?? 0);
$name    = trim($_POST['applicant_name'] ?? '');
$email   = trim($_POST['email']          ?? '');
$phone   = trim($_POST['phone']          ?? '');
$village = trim($_POST['village']        ?? '');
$skill   = trim($_POST['skill']          ?? '');
$exp     = trim($_POST['experience']     ?? 'Fresher');
$message = trim($_POST['message']        ?? '');

if(!$job_id || !$name || !$email || !$phone){
    echo json_encode(['success'=>false,'msg'=>'Please fill all required fields.']); exit();
}

// Duplicate check
$dup = $conn->prepare("SELECT id FROM job_applications WHERE job_id=? AND email=?");
$dup->bind_param("is",$job_id,$email);
$dup->execute();
if($dup->get_result()->num_rows > 0){
    echo json_encode(['success'=>false,'msg'=>'You already applied for this job! | మీరు ఇప్పటికే దరఖాస్తు చేసారు!']); exit();
}

$ins = $conn->prepare("INSERT INTO job_applications (job_id,applicant_name,email,phone,village,skill,experience,message) VALUES (?,?,?,?,?,?,?,?)");
$ins->bind_param("isssssss",$job_id,$name,$email,$phone,$village,$skill,$exp,$message);

if($ins->execute()){
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'msg'=>'Something went wrong. Try again.']);
}