<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head><title>Patients</title>
<style>
body{font-family:Arial; background:#f0f8ff; text-align:center; padding:20px;}
input,select{padding:8px; margin:5px; width:220px;}
button{padding:10px 20px; background:#0077b6; color:white; border:none; border-radius:5px;}
table{margin:20px auto; background:white; border-collapse:collapse; width:80%;}
td,th{border:1px solid #ccc; padding:8px;}
</style>
</head>
<body>
<h1>Patients</h1>
<a href="index.php">Back to Dashboard</a><br><br>
<form method="POST">
<input type="text" name="patient_name" placeholder="Patient Name" required><br>
<input type="number" name="age" placeholder="Age" required><br>
<select name="gender"><option>Male</option><option>Female</option></select><br>
<input type="text" name="phone" placeholder="Phone" required><br>
<input type="text" name="address" placeholder="Address"><br>
<button type="submit" name="add">Add Patient</button>
</form>

<?php
if(isset($_POST['add'])){
$sql="INSERT INTO patients (patient_name,age,gender,phone,address) VALUES ('$_POST[patient_name]','$_POST[age]','$_POST[gender]','$_POST[phone]','$_POST[address]')";
$conn->query($sql);
echo "<p style='color:green;'>Patient Added</p>";
}
$result=$conn->query("SELECT * FROM patients");
echo "<table><tr><th>ID</th><th>Name</th><th>Age</th><th>Gender</th><th>Phone</th><th>Address</th></tr>";
while($row=$result->fetch_assoc()){
echo "<tr><td>".$row['patient_id']."</td><td>".$row['patient_name']."</td><td>".$row['age']."</td><td>".$row['gender']."</td><td>".$row['phone']."</td><td>".$row['address']."</td></tr>";
}
echo "</table>";
?>
</body>
</html>