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
	if(isset($_REQUEST['dt'])){
		$date = $_REQUEST['dt'];
	}
?>	
<?php 
$pageTitle = "View Attendance - Admin";
include "php/headertop_admin.php";
?>
<div class="all_student fix">
		<h3 style="text-align:center;color:#fff;margin:0;padding:5px;background:#1abc9c">View Attendance</h3>
		
		<p style="text-align:center;color:#34495e;margin:0;padding-top:8px;color:red;font-size:22px;">
			<?php echo "Attendance of: ".$date;?>
		</p>
		
		<!-- REMOVED: The update form and update button - Admin can only VIEW -->
		
		<table class="tab_one" style="text-align:center;">
			<tr>
				<th style="text-align:center;">SL</th>
				<th style="text-align:center;">Name</th>
				<th style="text-align:center;">ID</th>
				<th style="text-align:center;">Attendance Status</th>
				
			</tr>
			<?php 
			$i=0;
				$std = $user->attn_all_student($date);
				if($std){
				while($rows = $std->fetch_assoc()){
				$i++;
				$status = ($rows['atten'] == 'present') ? '✅ Present' : '❌ Absent';
				$status_color = ($rows['atten'] == 'present') ? 'green' : 'red';
		?>
			<tr>
				<td><?php echo $i;?></td>
				<td><?php echo $rows['name'];?></td>
				<td><?php echo $rows['st_id'];?></td>
				<td style="color:<?php echo $status_color; ?>; font-weight:bold;"><?php echo $status; ?></td>
			</tr>
			<?php 
				} 
			} else {
				echo "<tr><td colspan='4' style='text-align:center;color:red;'>No attendance records found</td></tr>";
			}
			?>
			</table>
		
		<div style="margin-top:20px; text-align:center;">
			<a href="att_view.php">
				<button style="background:#3498db; border:none; color:#fff; padding:10px 30px; cursor:pointer; border-radius:5px;">← Back to Attendance List</button>
			</a>
		</div>

</div>
<?php include "php/footerbottom.php";?>
<?php ob_end_flush(); ?>