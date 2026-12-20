<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Doctors</title>
<style>
body{font-family:Arial; background:#f0f8ff; text-align:center; padding:20px;}
input{padding:8px; margin:5px; width:220px;}
button{padding:10px 20px; background:#0077b6; color:white; border:none; border-radius:5px;}
table{margin:20px auto; background:white; border-collapse:collapse; width:85%;}
td,th{border:1px solid #ccc; padding:8px;}
</style>
</head>
<body>
<h1>Doctors</h1>
<a href="index.php">Back to Dashboard</a><br><br>
<form method="POST">
<input type="text" name="doctor_name" placeholder="Doctor Name" required><br>
<input type="text" name="specialization" placeholder="Specialization e.g. Cardiologist" required><br>
<input type="text" name="phone" placeholder="Phone" required><br>
<input type="text" name="email" placeholder="Email"><br>
<input type="number" name="department_id" placeholder="Department ID e.g. 1"><br>
<button type="submit" name="add">Add Doctor</button>
</form>

<?php
if(isset($_POST['add'])){
$dept = $_POST['department_id'] == '' ? "NULL" : "'$_POST[department_id]'";
$sql="INSERT INTO doctors (doctor_name,specialization,phone,email,department_id) VALUES ('$_POST[doctor_name]','$_POST[specialization]','$_POST[phone]','$_POST[email]',$dept)";
$conn->query($sql);
echo "<p style='color:green;'>Doctor Added</p>";
}
$result=$conn->query("SELECT * FROM doctors");
echo "<table><tr><th>ID</th><th>Name</th><th>Specialization</th><th>Phone</th><th>Email</th><th>Dept ID</th></tr>";
while($row=$result->fetch_assoc()){
echo "<tr><td>".$row['doctor_id']."</td><td>".$row['doctor_name']."</td><td>".$row['specialization']."</td><td>".$row['phone']."</td><td>".$row['email']."</td><td>".$row['department_id']."</td></tr>";
}
echo "</table>";
?>
</body>
</html>