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
$pageTitle = "Add Marks";
include "php/headertop.php";
?>

<div class="all_student fix">
	<h3 style="text-align:center;color:#fff;margin:0;padding:5px;background:#1abc9c">Add Student Marks</h3>
	
	<div style="margin:15px 0;">
		<a href="class_att_fc.php" style="text-decoration:none;">
			<button style="background:#3498db;border:none;color:#fff;padding:8px 20px;cursor:pointer;">← Back to Dashboard</button>
		</a>
	</div>
	
	<?php
	$selected_course = isset($_GET['course_id']) ? $_GET['course_id'] : (isset($_POST['course_id']) ? $_POST['course_id'] : '');
	$selected_semester = isset($_GET['semester']) ? $_GET['semester'] : (isset($_POST['semester']) ? $_POST['semester'] : '');
	
	if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_marks'])){
		$course_id = $_POST['course_id'];
		$semester = $_POST['semester'];
		
		$subjects = $_POST['subject'];
		$marks = $_POST['marks'];
		$statuses = $_POST['status'];
		$students = $_POST['students'];
		
		$success_count = 0;
		$fail_count = 0;
		
		foreach($students as $student_id){
			$subject = $subjects[$student_id];
			$mark = $marks[$student_id];
			$status = $statuses[$student_id];
			
			if(!empty($subject) && !empty($mark)){
				$res = $user->add_marks_with_status($student_id, $subject, $semester, $mark, $status);
				if($res){
					$success_count++;
				} else {
					$fail_count++;
				}
			}
		}
		
		if($success_count > 0){
			echo "<h3 style='color:green;text-align:center'>✓ $success_count marks added successfully!";
			if($fail_count > 0){
				echo " ($fail_count failed - may be duplicate)";
			}
			echo "</h3>";
		} else {
			echo "<p style='color:red;text-align:center'>✗ Failed to add marks. Please check your input.</p>";
		}
	}
	?>
	
	<!-- Step 1: Select Course -->
	<form method="get" action="" style="margin-bottom:20px;">
		<p style="text-align:center;">
			<mark>Select Course: 
				<select name="course_id" required style="padding:5px;margin:0 10px;width:300px;">
					<option value="">-- Select Course --</option>
					<?php
					$courses = $user->get_faculty_courses($fid);
					if($courses && $courses->num_rows > 0){
						while($course = $courses->fetch_assoc()){
							$selected = ($selected_course == $course['id']) ? 'selected' : '';
							echo "<option value='".$course['id']."' $selected>".$course['course_name']." (".$course['course_code'].") - Semester: ".$course['semester']."</option>";
						}
					}
					?>
				</select>
				<input type="submit" value="Select Course" style="background:#1abc9c;border:none;color:#fff;padding:6px 15px;cursor:pointer;">
			</mark>
		</p>
	</form>
	
	<?php if($selected_course != ''){ 
		$course_info = $conn->query("SELECT course_name, course_code, semester FROM courses WHERE id='$selected_course'")->fetch_assoc();
		$selected_semester = $course_info['semester'];
	?>
	
	<!-- Step 2: Select Student and Add Marks -->
	<form method="post" action="">
		<input type="hidden" name="course_id" value="<?php echo $selected_course; ?>">
		<input type="hidden" name="semester" value="<?php echo $selected_semester; ?>">
		
		<table class="tab_one" style="width:100%; text-align:center;">
			<thead>
				<tr style="background:#34495e;color:#fff;">
					<th>Select</th>
					<th>Student ID</th>
					<th>Student Name</th>
					<th>Subject</th>
					<th>Marks (0-100)</th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<?php
				$students = $user->get_students_by_course($selected_course);
				if($students && $students->num_rows > 0){
					while($student = $students->fetch_assoc()){
				?>
						<tr>
							<td><input type="checkbox" name="students[]" value="<?php echo $student['st_id']; ?>"></td>
							<td><?php echo $student['st_id']; ?></td>
							<td><?php echo $student['name']; ?></td>
							<td>
								<input type="text" name="subject[<?php echo $student['st_id']; ?>]" value="<?php echo $course_info['course_name']; ?>" readonly style="width:150px; background:#f0f0f0;">
							</td>
							<td>
								<input type="number" name="marks[<?php echo $student['st_id']; ?>]" min="0" max="100" placeholder="Marks" required style="width:80px;">
								</td>
							<td>
								<select name="status[<?php echo $student['st_id']; ?>]">
									<option value="draft">📝 Draft (Not Published)</option>
									<option value="published">✅ Published</option>
								</select>
								</td>
							</tr>
				<?php
					}
				} else {
					echo "<tr><td colspan='6' style='color:red;text-align:center'>No students enrolled in this course</td></tr>";
				}
				?>
			</tbody>
		</table>
		
		<?php if($students && $students->num_rows > 0){ ?>
		<br>
		<center>
			<input type="submit" name="submit_marks" value="Submit Marks" style="background:#58A85D;border:none;color:#fff;padding:10px 50px;font-size:16px;cursor:pointer;">
		</center>
		<?php } ?>
	</form>
	
	<?php } ?>
</div>

<?php include "php/footerbottom.php"; ?>