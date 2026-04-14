<?php
session_start();
require "php/config.php";
require_once "php/functions.php";
$user = new login_registration_class();
$sid = $_SESSION['sid'];
$sname = $_SESSION['sname'];
if(!$user->getsession()){
	header('Location: st_login.php');
	exit();
}
if(isset($_REQUEST['vr'])){
	$stid = $_REQUEST['vr'];
	$name = $_REQUEST['vn'];
}
?>	
<?php 
$pageTitle = "Student Result";
include "php/headertop.php";
?>
<div class="all_student fix">
	<div>
		<p style="text-align:center;color:#fff;background:purple;margin:0;padding:8px;"><?php echo "Name: ".$name."<br>Student ID: " . $stid; ?></p>
	</div>
	
	<form action="" method="post" style="width:25%;margin:0 auto;padding-bottom:5px;">
		<select name="seme" required>
			<option value="">-- Select Semester --</option>
			<option value="1st">1st Semester</option>
			<option value="2nd">2nd Semester</option>
			<option value="3rd">3rd Semester</option>
			<option value="4th">4th Semester</option>
			<option value="5th">5th Semester</option>
			<option value="6th">6th Semester</option>
			<option value="7th">7th Semester</option>
			<option value="8th">8th Semester</option>
		</select>
		<input type="submit" value="View Result" style="background:#1abc9c;border:none;color:#fff;padding:5px 15px;cursor:pointer;" />
	</form>
	
	<div class="fix">
		<p style="float:left;margin:0 0 3px 0;width:100%;text-align:center;">
			<a href="view_single_cgpa.php?vr=<?php echo $stid; ?>&vn=<?php echo $name; ?>">
				<button class="editbtn">View CGPA & Complete Course</button>
			</a>
		</p>
	</div>
	
	<?php
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$semester = $_POST['seme'];
		
		$i = 0;
		$ch = 0;
		$gp = 0;
		
		// Get credit hour function
		function credit_hour($x){
			$credit_hours = array(
				"DBMS" => 3, "DBMS Lab" => 1, "Mathematics" => 4,
				"Programming" => 3, "Programming Lab" => 1, "English" => 4,
				"Physics" => 3, "Chemistry" => 3, "Psychology" => 3
			);
			return isset($credit_hours[$x]) ? $credit_hours[$x] : 3;
		}
		
		function grade_point($gd){
			if($gd < 60) return 0;
			elseif($gd >= 60 && $gd < 70) return 1;
			elseif($gd >= 70 && $gd < 80) return 2;
			elseif($gd >= 80 && $gd < 90) return 3;
			elseif($gd >= 90 && $gd <= 100) return 4;
		}
		
		// Get ONLY PUBLISHED results
		$get_result = $user->get_published_marks($stid, $semester);
		
		if($get_result){
	?>
			<p><?php echo "<p style='text-align:center;background:#ddd;color:#01C3AA;padding:5px;width:84%;margin:0 auto'>".$semester." Semester Result (Published)"?></p>
			<table class="tab_two" style="text-align:center;width:85%;margin:0 auto">
				<tr>
					<th>Subjects</th>
					<th>Marks</th>
					<th>Grade</th>
					<th>Credit hr.</th>
					<th>Status</th>
				</tr>
	<?php		
		while($rows = $get_result->fetch_assoc()){
			$i++;
			$ch = $ch + credit_hour($rows['sub']);
	?>
				<tr>
					<td><?php echo $rows['sub'];?></td>
					<td><?php echo $rows['marks'];?></td>
					<td><?php echo $user->get_grade($rows['marks']); ?></td>
					<td><?php echo credit_hour($rows['sub']); ?></td>
					<td>
					<?php
						$stat = $rows['marks'];
						if($stat < 60){
							echo "<span style='background:red;padding:3px 11px;color:#fff;'>Fail</span>";
						} elseif($stat >= 60 && $stat < 70){
							echo "<span style='background:orange;padding:3px 6px;color:#fff;'>Retake</span>";
						} else {
							echo "<span style='background:green;padding:3px 6px;color:#fff;'>Pass</span>";
						}
						
						$gp = $gp + (credit_hour($rows['sub']) * grade_point($rows['marks']));
					?>
					</td>
				</tr>
	<?php 
		}
	?>
				<tr>
					<td colspan="2">SGPA : </td>
					<td colspan="2">
					<?php
						$sg = ($ch > 0) ? $gp/$ch : 0;
						echo "<span style='color:green;padding:3px 6px;font-size:20px'>" . round($sg,2) . "</span>";
					?>
					</td>
					<td>
					<?php
						if($sg >= 3.5){
							echo "<span style='background:purple;padding:3px 6px;color:#fff;'>Excellent";
						} elseif($sg >= 3.0 && $sg < 3.5){
							echo "<span style='background:green;padding:3px 6px;color:#fff;'>Good";
						} elseif($sg >= 2.5 && $sg < 3.0){
							echo "<span style='background:gray;padding:3px 6px;color:#fff;'>Average";
						} else {
							echo "<span style='background:red;padding:3px 6px;color:#fff;'>Probation";
						}
					?>
					</td>
				</tr>
			</table>
	<?php 
		} else {
			echo "<p style='color:orange;text-align:center;padding:20px;'>📢 No published results found for $semester semester. Please check after admin publishes.</p>";
		}
	}
	?>
	
	<p style="float:right;text-align:left;margin:20px 0;width:58%">
		<a href="st_profile.php"><button class="editbtn">Back to profile</button></a>
	</p>
</div>
<?php include "php/footerbottom.php";?>
<?php ob_end_flush(); ?>