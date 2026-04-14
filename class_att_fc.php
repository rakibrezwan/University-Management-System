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
$pageTitle = "Take Attendance";
include "php/headertop.php";
?>
<div class="all_student fix">
	<h3 style="text-align:center;color:#fff;margin:0;padding:5px;background:#1abc9c">Take Attendance</h3>
	<div class="fix" style="background:#ddd;padding:20px;">
		<span style="float:left;">
	<a style="color:#fff;" href="att_view_fc.php"> 
		<button style="background:#58A85D;border:none;color:#fff;padding:10px;">View Attendance</button>
	</a>
	<a style="color:#fff; margin-left:10px;" href="fct_add_marks.php"> 
		<button style="background:#e67e22;border:none;color:#fff;padding:10px;">📝 Add Marks</button>
	</a>
	<a style="color:#fff; margin-left:10px;" href="fct_view_marks.php"> 
		<button style="background:#3498db;border:none;color:#fff;padding:10px;">👁️ View Marks</button>
	</a>
</span>
		<span style="float:right;">
			Welcome: <strong><?php echo $funame; ?></strong>
		</span>
	</div>
	
	<?php
	if(isset($_REQUEST['res'])){
		echo "<h3 style='color:green;margin:0;padding:0;text-align:center'>Data deleted successfully !</h3>";
	}
	
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$cur_date = $_POST['attndate'];
		$course_id = $_POST['course_id'];
		$atten = $_POST['attn'];
		$res = $user->insertattn_with_course($cur_date, $atten, $course_id);
		if($res){
			echo "<h3 style='color:green;margin:0;padding:0;text-align:center'>Attendance data successfully inserted for $cur_date!</h3>";
		}else{
			echo "<p style='color:red;text-align:center'>Failed! Either attendance already taken for this date & course, or no students selected.</p>";
		}
	}
	
	// Get selected course from URL
	$selected_course = isset($_GET['course']) ? $_GET['course'] : (isset($_POST['course_id']) ? $_POST['course_id'] : '');
	?>
	
	<form action="" method="post">
		<p style="text-align:center;color:#34495e;">
			<mark>Select Course & Semester: 
				<select name="course_id" id="course_select" required style="padding:5px;margin:0 10px;width:300px;">
					<option value="">-- Select Course --</option>
					<?php
					$courses = $user->get_faculty_courses($fid);
					if($courses && $courses->num_rows > 0){
						while($course = $courses->fetch_assoc()){
							$selected = ($selected_course == $course['id']) ? 'selected' : '';
							echo "<option value='".$course['id']."' $selected>".$course['course_name']." (".$course['course_code'].") - Semester: ".$course['semester']."</option>";
						}
					} else {
						echo "<option value='' disabled>No courses assigned. Contact Admin.</option>";
					}
					?>
				</select>
			</mark>
		</p>
		
		<p style="text-align:center;color:#34495e;">
			<mark>Select date: <input type="date" name="attndate" required/></mark>
		</p>
		
		<div id="student_table">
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
				
				if($selected_course != ''){
					$alluser = $user->get_students_by_course($selected_course);
				} else {
					$alluser = null;
				}
				
				if($alluser && $alluser->num_rows > 0){
					while($rows = $alluser->fetch_assoc()){
						$i++;
				?>
					<tr>
						<td><?php echo $i;?></td>
						<td><?php echo $rows['name'];?></td>
						<td><?php echo $rows['st_id'];?></td>
						<td>
							<label style="color:red;font-size:16px;margin-right:15px;">
								<input type="radio" name="attn[<?php echo $rows['st_id'];?>]" value="absent" checked/> Absent
							</label>
							<label style="color:green;font-size:16px;">
								<input type="radio" name="attn[<?php echo $rows['st_id'];?>]" value="present" /> Present
							</label>
						</td>
					</tr>
				<?php 
					}
				} else {
					if($selected_course != ''){
						echo "<tr><td colspan='4' style='text-align:center;color:red;'>No students enrolled in this course. Please enroll students first.</td></tr>";
					} else {
						echo "<tr><td colspan='4' style='text-align:center;color:orange;'>Please select a course to take attendance.</td></tr>";
					}
				}
				?>
				</tbody>
			</table>
			<?php if($selected_course != '' && $alluser && $alluser->num_rows > 0){ ?>
			<br>
			<center>
				<input style="background:#58A85D;border:none;color:#fff;padding:10px 100px;font-size:16px;cursor:pointer;" type="submit" name="submit" value="Submit Attendance" />
			</center>
			<?php } ?>
		</div>
	</form>
</div>

<script>
	document.getElementById('course_select').addEventListener('change', function() {
		var course_id = this.value;
		if(course_id) {
			window.location.href = 'class_att_fc.php?course=' + course_id;
		} else {
			window.location.href = 'class_att_fc.php';
		}
	});
</script>

<?php include "php/footerbottom.php";?>
<?php ob_end_flush(); ?>