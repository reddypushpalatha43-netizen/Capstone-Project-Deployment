<?php

include 'db.php';

if(isset($_POST['add'])){

$title = $_POST['title'];

$company = $_POST['company'];

$salary = $_POST['salary'];

$description = $_POST['description'];

$query = "INSERT INTO jobs
(title,company,salary,description)

VALUES(
'$title',
'$company',
'$salary',
'$description'
)";

mysqli_query($conn,$query);

header("Location: dashboard.php");
}
?>

<form method="POST">

<input type="text"
name="title"
placeholder="Job Title">

<input type="text"
name="company"
placeholder="Company">

<input type="text"
name="salary"
placeholder="Salary">

<textarea name="description">
</textarea>

<button name="add">
Add Job
</button>

</form>