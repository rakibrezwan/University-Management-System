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
?>	
<?php 
$pageTitle = "Course Enrollment";
include "php/headertop.php";
?>

<style>
    .deadline-passed { color: red; font-weight: bold; }
    .deadline-soon { color: orange; font-weight: bold; }
    .deadline-ok { color: green; }
</style>

<div class="all_student fix" style="padding:20px;">
	<h3 style="text-align:center;color:#fff;margin:0 0 20px 0;padding:10px;background:#1abc9c;border-radius:5px;">📚 Course Enrollment</h3>
	
	<div style="margin:15px 0;">
		<a href="st_profile.php" style="text-decoration:none;">
			<button style="background:#3498db;border:none;color:#fff;padding:8px 20px;cursor:pointer;border-radius:5px;">← Back to Profile</button>
		</a>
	</div>
	
	<?php
	// Get student current semester
	$student_info = $conn->query("SELECT semester FROM st_info WHERE st_id='$sid'")->fetch_assoc();
	$current_semester = $student_info['semester'] ? $student_info['semester'] : '1st';
	
	// Handle course enrollment
	if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll'])){
		$course_id = $_POST['course_id'];
		
		// Check if course semester matches student semester
		$course_check = $conn->query("SELECT semester FROM courses WHERE id='$course_id'")->fetch_assoc();
		
		if($course_check['semester'] != $current_semester){
			echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;text-align:center;'>⚠️ You can only enroll in courses for your current semester ($current_semester)!</p>";
		} else {
			// Check if already enrolled
			$check = $conn->query("SELECT * FROM enrollments WHERE st_id='$sid' AND course_id='$course_id'");
			if($check->num_rows == 0){
				$insert = $conn->query("INSERT INTO enrollments (st_id, course_id) VALUES ('$sid', '$course_id')");
				if($insert){
					echo "<p style='color:green;background:#d4edda;padding:10px;border-radius:5px;text-align:center;'>✓ Successfully enrolled in the course!</p>";
				} else {
					echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;text-align:center;'>✗ Enrollment failed!</p>";
				}
			} else {
				echo "<p style='color:orange;background:#fff3cd;padding:10px;border-radius:5px;text-align:center;'>⚠️ You are already enrolled in this course!</p>";
			}
		}
	}
	
	// Handle course drop with deadline check
	if(isset($_GET['drop'])){
		$course_id = $_GET['drop'];
		
		// Check if drop deadline has passed
		$course_info = $conn->query("SELECT course_name, drop_deadline FROM courses WHERE id='$course_id'")->fetch_assoc();
		$deadline = $course_info['drop_deadline'];
		$today = date('Y-m-d');
		
		if(empty($deadline)){
			echo "<p style='color:orange;background:#fff3cd;padding:10px;border-radius:5px;text-align:center;'>⚠️ No drop deadline set for this course. Please contact admin.</p>";
		} elseif($deadline < $today){
			echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;text-align:center;'>❌ Cannot drop! Drop deadline was on {$deadline}. You can no longer drop this course.</p>";
		} else {
			$delete = $conn->query("DELETE FROM enrollments WHERE st_id='$sid' AND course_id='$course_id'");
			if($delete){
				echo "<p style='color:green;background:#d4edda;padding:10px;border-radius:5px;text-align:center;'>✓ Course dropped successfully!</p>";
			} else {
				echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;text-align:center;'>✗ Failed to drop course!</p>";
			}
		}
	}
	?>
	
	<!-- Student Info Card -->
	<div style="background:#34495e;color:#fff;padding:15px;border-radius:8px;margin-bottom:20px;">
		<h3 style="margin:0;color:#1abc9c;">👨‍🎓 Student Information</h3>
		<p><strong>Name:</strong> <?php echo $sname; ?></p>
		<p><strong>Student ID:</strong> <?php echo $sid; ?></p>
		<p><strong>Current Semester:</strong> <span style="background:#1abc9c;padding:3px 10px;border-radius:20px;"><?php echo $current_semester; ?> Semester</span></p>
	</div>
	
	<!-- Available Courses for Current Semester ONLY -->
	<div style="background:#f8f9fa;padding:20px;border-radius:8px;margin-bottom:20px;">
		<h3 style="color:#2c3e50;border-bottom:2px solid #1abc9c;padding-bottom:10px;">📖 Available Courses for <strong style="color:#1abc9c;"><?php echo $current_semester; ?> Semester</strong></h3>
		
		<table class="tab_one" style="width:100%; text-align:center; background:white;">
			<thead>
				<tr style="background:#1abc9c;color:#fff;">
					<th>SL</th>
					<th>Course Code</th>
					<th>Course Name</th>
					<th>Semester</th>
					<th>Credit Hours</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				// Show ONLY courses for student's current semester
				$available_courses = $conn->query("
					SELECT c.* FROM courses c
					WHERE c.semester = '$current_semester'
					AND c.id NOT IN (
						SELECT course_id FROM enrollments WHERE st_id = '$sid'
					)
					ORDER BY c.course_code
				");
				
				if($available_courses && $available_courses->num_rows > 0){
					$i = 0;
					while($course = $available_courses->fetch_assoc()){
						$i++;
						echo "<tr>";
						echo "<td>{$i}</td>";
						echo "<td>{$course['course_code']}</td>";
						echo "<td style='text-align:left;'>{$course['course_name']}</td>";
						echo "<td><span style='background:#1abc9c;color:#fff;padding:2px 8px;border-radius:15px;font-size:12px;'>{$course['semester']}</span></td>";
						echo "<td>3</td>";
						echo "<td>
								<form method='post' style='margin:0;'>
									<input type='hidden' name='course_id' value='{$course['id']}'>
									<button type='submit' name='enroll' style='background:#27ae60;color:#fff;border:none;padding:5px 15px;border-radius:3px;cursor:pointer;'>➕ Enroll</button>
								</form>
							    </td>";
						echo "</tr>";
					}
				} else {
					echo "<tr><td colspan='6' style='text-align:center;color:green;'>✓ You are already enrolled in all available courses for {$current_semester} semester!</td></tr>";
				}
				?>
			</tbody>
		</table>
	</div>
	
	<!-- My Enrolled Courses with Deadline Info -->
	<div style="background:#f8f9fa;padding:20px;border-radius:8px;">
		<h3 style="color:#2c3e50;border-bottom:2px solid #e74c3c;padding-bottom:10px;">📋 My Enrolled Courses (<?php echo $current_semester; ?> Semester)</h3>
		
		<table class="tab_one" style="width:100%; text-align:center; background:white;">
			<thead>
				<tr style="background:#e74c3c;color:#fff;">
					<th>SL</th>
					<th>Course Code</th>
					<th>Course Name</th>
					<th>Semester</th>
					<th>Credit Hours</th>
					<th>Drop Deadline</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				// Show ONLY enrolled courses for student's current semester
				$enrolled_courses = $conn->query("
					SELECT c.*, e.id as enrollment_id FROM courses c
					INNER JOIN enrollments e ON c.id = e.course_id
					WHERE e.st_id = '$sid' AND c.semester = '$current_semester'
					ORDER BY c.course_code
				");
				
				$today = date('Y-m-d');
				
				if($enrolled_courses && $enrolled_courses->num_rows > 0){
					$i = 0;
					while($course = $enrolled_courses->fetch_assoc()){
						$i++;
						$deadline = $course['drop_deadline'];
						$can_drop = true;
						$deadline_text = '';
						$deadline_class = '';
						
						if(empty($deadline)){
							$deadline_text = 'Not set';
							$deadline_class = 'deadline-soon';
							$can_drop = false;
						} elseif($deadline < $today){
							$deadline_text = 'Passed on ' . $deadline;
							$deadline_class = 'deadline-passed';
							$can_drop = false;
						} else {
							$days_left = ceil((strtotime($deadline) - strtotime($today)) / (60 * 60 * 24));
							$deadline_text = $deadline . " ($days_left days left)";
							$deadline_class = 'deadline-ok';
							$can_drop = true;
						}
						echo "<tr>";
						echo "<td>{$i}</td>";
						echo "<td>{$course['course_code']}</td>";
						echo "<td style='text-align:left;'>{$course['course_name']}</td>";
						echo "<td><span style='background:#e74c3c;color:#fff;padding:2px 8px;border-radius:15px;font-size:12px;'>{$course['semester']}</span></td>";
						echo "<td>3</td>";
						echo "<td class='{$deadline_class}'>{$deadline_text}</td>";
						echo "<td>";
						if($can_drop){
							echo "<a href='?drop={$course['id']}' onclick='return confirm(\"Are you sure you want to drop this course?\\n\\nDrop Deadline: {$deadline}\")' style='background:#e74c3c;color:#fff;text-decoration:none;padding:5px 15px;border-radius:3px;'>❌ Drop</a>";
						} else {
							echo "<span style='background:#95a5a6;color:#fff;padding:5px 15px;border-radius:3px;'>🔒 Cannot Drop</span>";
						}
						echo "</td>";
						echo "</tr>";
					}
				} else {
					echo "<tr><td colspan='7' style='text-align:center;color:orange;'>⚠️ You haven't enrolled in any courses for {$current_semester} semester yet.</td></tr>";
				}
				?>
			</tbody>
		</table>
	</div>
	
	<!-- Instructions -->
	<div style="margin-top:20px;padding:15px;background:#e8f4fd;border-radius:8px;">
		<h4 style="margin:0 0 10px 0;color:#2c3e50;">📌 Instructions:</h4>
		<ul style="margin:0;padding-left:20px;">
			<li>You can only enroll in courses for your <strong><?php echo $current_semester; ?> Semester</strong></li>
			<li>Each course carries <strong>3 credit hours</strong></li>
			<li>You can drop a course <strong>BEFORE</strong> the drop deadline shown above</li>
			<li>After the deadline passes, you <strong>CANNOT</strong> drop the course</li>
			<li>Once enrolled, teachers can mark your attendance and add marks</li>
		</ul>
	</div>
</div>

<?php include "php/footerbottom.php"; ?>