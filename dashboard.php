<?php

session_start();

include 'db.php';

$query = "SELECT * FROM jobs";

$result = mysqli_query($conn,$query);

?>

<h2>Welcome <?php echo $_SESSION['user']; ?></h2>

<a href="add_job.php">
Add Job
</a>

<a href="logout.php">
Logout
</a>

<table border="1">

<tr>
<th>Title</th>
<th>Company</th>
<th>Salary</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['company']; ?></td>

<td><?php echo $row['salary']; ?></td>

<td>

<a href="apply.php?id=<?php echo $row['id']; ?>">
Apply
</a>

</td>

</tr>

<?php } ?>

</table>