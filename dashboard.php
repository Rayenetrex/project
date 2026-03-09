<?php
session_start();
include("connection.php");

if(!isset($_SESSION['user'])){
header("Location: login.php");
}
?>

<link rel="stylesheet" href="style.css">

<div class="sidebar">

<h2>CarWashserviceManagement</h2>

<a href="dashboard.php">Dashboard</a>
<a href="car.php">Cars</a>
<a href="package.php">Packages</a>
<a href="service.php">Services</a>
<a href="payment.php">Payments</a>
<a href="report.php">Reports</a>
<a href="logout.php">Logout</a>

</div>

<div class="main">

<h1>Dashboard</h1>

<div class="card">

<h3>About CWSMS</h3>



</div>

<div class="card">

<h3>Recent System Activities</h3>

<table>

<tr>
<th>Activity</th>
<th>Date</th>
</tr>



</table>

</div>

</div>