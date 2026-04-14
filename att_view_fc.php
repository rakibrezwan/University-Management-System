<?php
session_start();
require "php/config.php";
require_once "php/functions.php";
$user = new login_registration_class();
$fid = $_SESSION['f_id'];
$funame = $_SESSION['f_uname'];
$fname = $_SESSION['f_name'];
if(!$user->get_faculty_session()){
	header('Location: facultylogin.php');
	exit();
}
?>	
<?php 
$pageTitle = "View Attendance";
include "php/headertop.php";
?>
<div class="all_student fix">
	<h3 style="text-align:center;color:#fff;margin:0;padding:5px;background:#1abc9c">View Attendance Details</h3>
	
	<?php
	// Handle attendance update
	if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_attn'])){
		$date = $_POST['attn_date'];
		$course_id = $_POST['course_id'];
		$atten = $_POST['attn'];
		$res = $user->update_attn_with_course($date, $atten, $course_id);
		if($res){
			echo "<h3 style='color:green;margin:0;padding:0;text-align:center'>Attendance updated successfully!</h3>";
		}else{
			echo "<p style='color:red;text-align:center'>Failed to update attendance</p>";
		}
	}
	
	// Get selected course and date
	$selected_course = isset($_GET['course']) ? $_GET['course'] : (isset($_POST['course_id']) ? $_POST['course_id'] : '');
	$selected_date = isset($_GET['date']) ? $_GET['date'] : (isset($_POST['attn_date']) ? $_POST['attn_date'] : '');
	?>
	
	<form action="" method="get" style="margin-bottom:20px;">
		<p style="text-align:center;color:#34495e;">
			<mark>Select Course: 
				<select name="course" id="course_select" required style="padding:5px;margin:0 10px;">
					<option value="">-- Select Course --</option>
					<?php
					$courses = $user->get_faculty_courses($fid);
					if($courses && $courses->num_rows > 0){
						while($course = $courses->fetch_assoc()){
							$selected = ($selected_course == $course['id']) ? 'selected' : '';
							echo "<option value='".$course['id']."' $selected>".$course['course_name']." (".$course['course_code'].") - Semester: ".$course['semester']."</option>";
						}
					} else {
						echo "<option value='' disabled>No courses assigned</option>";
					}
					?>
				</select>
			</mark>
		</p>
		
		<p style="text-align:center;color:#34495e;">
			<mark>Select Date: 
				<select name="date" required style="padding:5px;margin:0 10px;">
					<option value="">-- Select Date --</option>
					<?php
					if($selected_course != ''){
						$dates = $user->get_attn_dates_by_course($selected_course);
						if($dates && $dates->num_rows > 0){
							while($date = $dates->fetch_assoc()){
								$selected_date_attr = ($selected_date == $date['at_date']) ? 'selected' : '';
								echo "<option value='".$date['at_date']."' $selected_date_attr>".$date['at_date']."</option>";
							}
						} else {
							echo "<option value='' disabled>No attendance records found</option>";
						}
					} else {
						echo "<option value='' disabled>Select a course first</option>";
					}
					?>
				</select>
			</mark>
		</p>
	</form>
	
	<?php
	if($selected_course != '' && $selected_date != ''){
		$attendance_data = $user->get_attendance_by_course_date($selected_course, $selected_date);
	?>
		<form action="" method="post">
			<input type="hidden" name="course_id" value="<?php echo $selected_course; ?>">
			<input type="hidden" name="attn_date" value="<?php echo $selected_date; ?>">
			
			<h4 style="text-align:center;">Attendance of: <?php echo $selected_date; ?></h4>
			
			<table class="tab_one" style="text-align:center;width:100%;">
				<thead>
					<tr style="background:#1abc9c;color:#fff;">
						<th style="text-align:center;">SL</th>
						<th style="text-align:center;">Name</th>
						<th style="text-align:center;">ID</th>
						<th style="text-align:center;">Attendance</th>
					</tr>
				</thead>
				<tbody>
				<?php 
				$i = 0;
				if($attendance_data && $attendance_data->num_rows > 0){
					while($row = $attendance_data->fetch_assoc()){
						$i++;
						$is_present = ($row['atten'] == 'present') ? 'checked' : '';
						$is_absent = ($row['atten'] == 'absent') ? 'checked' : '';
				?>
						<tr>
							<td><?php echo $i; ?></td>
							<td><?php echo $row['name']; ?></td>
							<td><?php echo $row['st_id']; ?></td>
							<td>
								<label style="color:red;font-size:16px;margin-right:15px;">
									<input type="radio" name="attn[<?php echo $row['st_id'];?>]" value="absent" <?php echo $is_absent; ?>/> Absent
								</label>
								<label style="color:green;font-size:16px;">
									<input type="radio" name="attn[<?php echo $row['st_id'];?>]" value="present" <?php echo $is_present; ?>/> Present
								</label>
							</td>
						</tr>
				<?php 
					}
				} else {
					echo "<tr><td colspan='4' style='text-align:center;color:red;'>No attendance records found for this course and date</td></tr>";
				}
				?>
				</tbody>
			</table>
			
			<?php if($attendance_data && $attendance_data->num_rows > 0){ ?>
				<br>
				<center>
					<input style="background:#58A85D;border:none;color:#fff;padding:10px 100px;font-size:16px;cursor:pointer;" type="submit" name="update_attn" value="Update Attendance" />
				</center>
			<?php } ?>
		</form>
	<?php } else { ?>
		<p style="text-align:center;color:orange;padding:20px;">Please select a course and date to view attendance</p>
	<?php } ?>
</div>

<script>
	document.getElementById('course_select').addEventListener('change', function() {
		var course_id = this.value;
		if(course_id) {
			window.location.href = 'att_view_fc.php?course=' + course_id;
		}
	});
	
	// Auto-submit when date changes
	var dateSelect = document.querySelector('select[name="date"]');
	if(dateSelect){
		dateSelect.addEventListener('change', function() {
			var course_id = document.getElementById('course_select').value;
			var date = this.value;
			if(course_id && date) {
				window.location.href = 'att_view_fc.php?course=' + course_id + '&date=' + date;
			}
		});
	}
</script>

<?php include "php/footerbottom.php";?>
<?php ob_end_flush(); ?>