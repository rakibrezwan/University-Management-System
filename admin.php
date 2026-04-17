<?php
session_start();
require "php/config.php";
require_once "php/functions.php";
$user = new login_registration_class();
$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
if(!$user->get_admin_session()){
	header('Location: index.php');
	exit();
}
?>	
<?php 
$pageTitle = "Admin Dashboard";
include "php/headertop_admin.php";
?>
<div class="admin_dashboard fix">
	<h3 style="text-align:center;color:#fff;margin:0;padding:5px;background:#1abc9c">Admin Dashboard</h3>
	
	<div style="display:flex; flex-wrap:wrap; gap:20px; padding:20px; justify-content:center;">
		
		<!-- Student Management Card -->
		<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
			<h3 style="color:#2c3e50;">👨‍🎓 Students</h3>
			<p>Manage all students</p>
			<a href="admin_all_student.php" style="background:#3498db; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">View All</a>
			<!--<a href="admin_search_student.php" style="background:#2ecc71; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Add New</a>-->
		</div>
		
		<!-- Faculty Management Card -->
		<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
			<h3 style="color:#2c3e50;">👨‍🏫 Faculty</h3>
			<p>Manage all faculty</p>
			<a href="admin_all_faculty.php" style="background:#3498db; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">View All</a>
			<!--<a href="fct_reg.php" style="background:#2ecc71; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Add New</a> -->
		</div>
		
		<!-- Course Management Card (NEW) -->
		<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
			<h3 style="color:#2c3e50;">📚 Courses</h3>
			<p>Manage courses & enrollment</p>
			<a href="admin_courses.php" style="background:#1abc9c; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Manage Courses</a>
		</div>
		<!-- Result Management Card -->
<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
	<h3 style="color:#2c3e50;">📊 Results</h3>
	<p>Publish student results</p>
	<a href="admin_publish_result.php" style="background:#9b59b6; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Publish Results</a>
	<!-- <a href="admin_view_results.php" style="background:#3498db; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">View All</a> -->
</div>
		<!-- Attendance Management Card -->
		<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
			<h3 style="color:#2c3e50;">📋 Attendance</h3>
			<p>Manage attendance</p>
			<a href="att_view.php" style="background:#e67e22; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">View Attendance</a>
		</div>
		<!-- Course Deadlines Card -->
<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
	<h3 style="color:#2c3e50;">⏰ Deadlines</h3>
	<p>Set course drop deadlines</p>
	<a href="admin_course_deadlines.php" style="background:#f39c12; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Manage Deadlines</a>
</div>
		<!-- Logout Card -->
		<div style="background:#f8f9fa; border-radius:10px; padding:20px; width:250px; text-align:center; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
			<h3 style="color:#2c3e50;">🚪 Logout</h3>
			<p>Exit admin panel</p>
			<a href="admin_logout.php" style="background:#e74c3c; color:white; padding:8px 15px; text-decoration:none; border-radius:5px; display:inline-block; margin:5px;">Logout</a>
		</div>
		
	</div>
</div>

<?php include "php/footerbottom.php";?>
<?php ob_end_flush(); ?>