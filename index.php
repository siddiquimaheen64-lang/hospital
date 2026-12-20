<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Hospital Management System</title>
<style>
body{font-family:Arial; background:#f0f8ff; text-align:center; padding:30px;}
h1{color:#0077b6;}
.box{display:inline-block; background:white; padding:20px; margin:10px; border-radius:10px; width:180px; box-shadow:0 0 10px #ccc;}
a{text-decoration:none; color:#0077b6; font-weight:bold;}
</style>
</head>
<body>
<h1>🏥 Hospital Management System</h1>
<p>Welcome to Hospital Dashboard</p>

<div class="box"><a href="patients.php">👨‍👩‍👧 Patients</a></div>
<div class="box"><a href="doctors.php">👨‍⚕️ Doctors</a></div>
<div class="box"><a href="appointments.php">📅 Appointments</a></div>
<div class="box"><a href="departments.php">🏢 Departments</a></div>
<div class="box"><a href="medicines.php">💊 Medicines</a></div>
<div class="box"><a href="billing.php">🧾 Billing</a></div>

<p style="margin-top:20px; color:green;">Database Connected Successfully ✅</p>
</body>
</html>