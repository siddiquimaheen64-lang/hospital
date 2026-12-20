<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Appointments</title>
<style>
body{font-family:Arial; background:#f0f8ff; text-align:center; padding:20px;}
input,select{padding:8px; margin:5px; width:220px;}
button{padding:10px 20px; background:#0077b6; color:white; border:none; border-radius:5px;}
table{margin:20px auto; background:white; border-collapse:collapse; width:85%;}
td,th{border:1px solid #ccc; padding:8px;}
</style>
</head>
<body>
<h1>Appointments</h1>
<a href="index.php">Back to Dashboard</a><br><br>
<form method="POST">
<input type="number" name="patient_id" placeholder="Patient ID e.g. 1" required><br>
<input type="number" name="doctor_id" placeholder="Doctor ID e.g. 2" required><br>
<input type="date" name="appointment_date" required><br>
<input type="time" name="appointment_time" required><br>
<select name="status"><option>Scheduled</option><option>Completed</option><option>Cancelled</option></select><br>
<button type="submit" name="add">Book Appointment</button>
</form>

<?php
if(isset($_POST['add'])){
$sql="INSERT INTO appointments (patient_id,doctor_id,appointment_date,appointment_time,status) VALUES ('$_POST[patient_id]','$_POST[doctor_id]','$_POST[appointment_date]','$_POST[appointment_time]','$_POST[status]')";
if($conn->query($sql)){ echo "<p style='color:green;'>Appointment Booked</p>"; }
else{ echo "<p style='color:red;'>Error: Check Patient ID and Doctor ID exist</p>"; }
}
$result=$conn->query("SELECT a.*, p.patient_name, d.doctor_name FROM appointments a LEFT JOIN patients p ON a.patient_id=p.patient_id LEFT JOIN doctors d ON a.doctor_id=d.doctor_id");
echo "<table><tr><th>ID</th><th>Patient</th><th>Doctor</th><th>Date</th><th>Time</th><th>Status</th></tr>";
while($row=$result->fetch_assoc()){
echo "<tr><td>".$row['appointment_id']."</td><td>".$row['patient_name']." (".$row['patient_id'].")</td><td>".$row['doctor_name']." (".$row['doctor_id'].")</td><td>".$row['appointment_date']."</td><td>".$row['appointment_time']."</td><td>".$row['status']."</td></tr>";
}
echo "</table>";
?>
</body>
</html>