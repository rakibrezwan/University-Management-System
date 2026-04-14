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
$pageTitle = "View Student Marks";
include "php/headertop.php";
?>

<div class="all_student fix" style="padding:20px;">
	<h3 style="text-align:center;color:#fff;margin:0 0 20px 0;padding:10px;background:#1abc9c;border-radius:5px;">📊 View Student Marks</h3>
	
	<div style="margin:15px 0;">
		<a href="class_att_fc.php" style="text-decoration:none;">
			<button style="background:#3498db;border:none;color:#fff;padding:8px 20px;cursor:pointer;border-radius:5px;">← Back to Dashboard</button>
		</a>
	</div>
	
	<?php
	$selected_course = isset($_GET['course_id']) ? $_GET['course_id'] : '';
	?>
	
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
				<input type="submit" value="View Marks" style="background:#1abc9c;border:none;color:#fff;padding:6px 15px;cursor:pointer;">
			</mark>
		</p>
	</form>
	
	<?php if($selected_course != ''){
		$course_info = $conn->query("SELECT course_name, course_code, semester FROM courses WHERE id='$selected_course'")->fetch_assoc();
	?>
	
		<h4 style="text-align:center;background:#34495e;color:#fff;padding:10px;border-radius:5px;">
			Marks for: <?php echo $course_info['course_name']; ?> (<?php echo $course_info['semester']; ?> Semester)
		</h4>
		
		<table class="tab_one" style="width:100%; text-align:center;">
			<thead>
				<tr style="background:#1abc9c;color:#fff;">
					<th>SL</th>
					<th>Student ID</th>
					<th>Student Name</th>
					<th>Subject (Course)</th>
					<th>Marks</th>
					<th>Grade</th>
					<th>Status</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				// Get students enrolled in this course
				$students = $user->get_students_by_course($selected_course);
				$i = 0;
				
				if($students && $students->num_rows > 0){
					while($student = $students->fetch_assoc()){
						// Get marks for THIS SPECIFIC COURSE only
						$marks_result = $conn->query("
							SELECT * FROM result 
							WHERE st_id = '{$student['st_id']}' 
							AND semester = '{$course_info['semester']}'
							AND sub = '{$course_info['course_name']}'
						");
						
						if($marks_result && $marks_result->num_rows > 0){
							while($marks = $marks_result->fetch_assoc()){
								$i++;
								$grade = $user->get_grade($marks['marks']);
								$status_badge = ($marks['status'] == 'published') ? '✅ Published' : '📝 Draft';
								$status_color = ($marks['status'] == 'published') ? 'green' : 'orange';
								?>
								<tr>
									<td><?php echo $i; ?></td>
									<td><?php echo $student['st_id']; ?></td>
									<td><?php echo $student['name']; ?></td>
									<td><?php echo $marks['sub']; ?></td>
									<td><?php echo $marks['marks']; ?></td>
									<td><?php echo $grade; ?></td>
									<td style="color:<?php echo $status_color; ?>;"><?php echo $status_badge; ?></td>
									<td>
										<a href="fct_edit_marks.php?st_id=<?php echo $student['st_id']; ?>&course_id=<?php echo $selected_course; ?>&subject=<?php echo urlencode($marks['sub']); ?>" style="background:#3498db;color:#fff;padding:5px 10px;text-decoration:none;border-radius:3px;">✏️ Edit</a>
									</td>
									</tr>
								<?php
							}
						} else {
							// Student has no marks for this course yet
							$i++;
							echo "<tr>";
							echo "<td>{$i}</td>";
							echo "<td>{$student['st_id']}</td>";
							echo "<td>{$student['name']}</td>";
							echo "<td>{$course_info['course_name']}</td>";
							echo "<td colspan='4' style='color:orange;'>No marks added yet</td>";
							echo "<td><a href='fct_add_marks.php?course_id={$selected_course}&student_id={$student['st_id']}' style='background:#27ae60;color:#fff;padding:5px 10px;text-decoration:none;border-radius:3px;'>➕ Add Marks</a></td>";
							echo "</tr>";
						}
					}
				} else {
					echo "<tr><td colspan='8' style='color:red;text-align:center'>No students enrolled in this course</td></tr>";
				}
				?>
			</tbody>
		</table>
	<?php } ?>
</div>

<?php include "php/footerbottom.php"; ?>