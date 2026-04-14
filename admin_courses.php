<?php
session_start();
require "php/config.php";
require_once "php/functions.php";
$user = new login_registration_class();
if(!$user->get_admin_session()){
    header('Location: index.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Management - Admin</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f2f5; }
        .container { max-width: 1400px; margin: auto; }
        .header { background: #1abc9c; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h2 { margin: 0; }
        .back-btn { background: #3498db; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; }
        .back-btn:hover { background: #2980b9; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h3 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #1abc9c; padding-bottom: 10px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #34495e; color: white; }
        input, select, button { padding: 8px 12px; margin: 5px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #1abc9c; color: white; border: none; cursor: pointer; }
        button:hover { background: #16a085; }
        .success { color: green; padding: 10px; background: #d4edda; border-radius: 4px; margin-bottom: 15px; }
        .error { color: red; padding: 10px; background: #f8d7da; border-radius: 4px; margin-bottom: 15px; }
        .semester-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; }
        .semester-card { background: #f8f9fa; padding: 10px; border-radius: 5px; }
        .badge { background: #1abc9c; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .admin-nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
        .nav-btn { background: #34495e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .nav-btn:hover { background: #2c3e50; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📚 Course Management System</h2>
        <a href="admin.php" class="back-btn">← Back to Dashboard</a>
    </div>
    
    <div class="admin-nav">
        <a href="admin.php" class="nav-btn">🏠 Dashboard</a>
        <a href="admin_all_student.php" class="nav-btn">👨‍🎓 Students</a>
        <a href="admin_all_faculty.php" class="nav-btn">👨‍🏫 Faculty</a>
        <a href="admin_courses.php" class="nav-btn" style="background:#1abc9c;">📚 Courses</a>
    </div>
    
    <?php
    // Add Course
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_course'])){
        $code = $_POST['course_code'];
        $name = $_POST['course_name'];
        $faculty_id = $_POST['faculty_id'];
        $semester = $_POST['semester'];
        $year = $_POST['year'];
        
        $sql = "INSERT INTO courses (course_code, course_name, faculty_id, semester, year) 
                VALUES ('$code', '$name', '$faculty_id', '$semester', '$year')";
        if($conn->query($sql)){
            echo "<div class='success'>✓ Course added successfully!</div>";
        } else {
            echo "<div class='error'>✗ Error: " . $conn->error . "</div>";
        }
    }
    
    // Delete Course
    if(isset($_GET['delete_course'])){
        $id = $_GET['delete_course'];
        $conn->query("DELETE FROM enrollments WHERE course_id = $id");
        $conn->query("DELETE FROM courses WHERE id = $id");
        echo "<div class='success'>✓ Course deleted!</div>";
    }
    
    // Enroll Student
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['enroll_student'])){
        $st_id = $_POST['st_id'];
        $course_id = $_POST['course_id'];
        
        $student_info = $conn->query("SELECT semester FROM st_info WHERE st_id='$st_id'")->fetch_assoc();
        $course_info = $conn->query("SELECT semester FROM courses WHERE id='$course_id'")->fetch_assoc();
        
        if($student_info['semester'] != $course_info['semester']){
            echo "<div class='error'>✗ Error: Student is in {$student_info['semester']} semester but course is for {$course_info['semester']} semester!</div>";
        } else {
            $check = $conn->query("SELECT * FROM enrollments WHERE st_id='$st_id' AND course_id='$course_id'");
            if($check->num_rows == 0){
                $conn->query("INSERT INTO enrollments (st_id, course_id) VALUES ('$st_id', '$course_id')");
                echo "<div class='success'>✓ Student enrolled successfully!</div>";
            } else {
                echo "<div class='error'>✗ Student already enrolled!</div>";
            }
        }
    }
    
    // Remove Enrollment
    if(isset($_GET['remove'])){
        $st_id = $_GET['st_id'];
        $course_id = $_GET['course_id'];
        $conn->query("DELETE FROM enrollments WHERE st_id='$st_id' AND course_id='$course_id'");
        echo "<div class='success'>✓ Enrollment removed!</div>";
    }
    
    // Update Student Semester
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_semester'])){
        $st_id = $_POST['st_id'];
        $new_semester = $_POST['new_semester'];
        
        $conn->query("ALTER TABLE st_info ADD COLUMN IF NOT EXISTS semester VARCHAR(20) DEFAULT '1st'");
        $update = $conn->query("UPDATE st_info SET semester = '$new_semester' WHERE st_id = '$st_id'");
        
        if($update){
            echo "<div class='success'>✓ Student semester updated to $new_semester!</div>";
        } else {
            echo "<div class='error'>✗ Update failed!</div>";
        }
    }
    ?>
    
    <!-- Update Student Semester -->
    <div class="section">
        <h3>📅 Update Student Semester</h3>
        <form method="post" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <select name="st_id" required style="flex:2; padding: 10px;">
                <option value="">Select Student</option>
                <?php
                $conn->query("ALTER TABLE st_info ADD COLUMN IF NOT EXISTS semester VARCHAR(20) DEFAULT '1st'");
                $students = $conn->query("SELECT st_id, name, semester FROM st_info ORDER BY semester, name");
                while($s = $students->fetch_assoc()){
                    $current_sem = $s['semester'] ? $s['semester'] : 'Not Set';
                    echo "<option value='".$s['st_id']."'>".$s['name']." (".$s['st_id'].") - Current: $current_sem</option>";
                }
                ?>
            </select>
            <select name="new_semester" required style="padding: 10px;">
                <option value="">Select Semester</option>
                <option value="1st">1st Semester</option><option value="2nd">2nd Semester</option>
                <option value="3rd">3rd Semester</option><option value="4th">4th Semester</option>
                <option value="5th">5th Semester</option><option value="6th">6th Semester</option>
                <option value="7th">7th Semester</option><option value="8th">8th Semester</option>
            </select>
            <button type="submit" name="update_semester">Update Semester</button>
        </form>
    </div>
    
    <!-- Add Course -->
    <div class="section">
        <h3>➕ Add New Course</h3>
        <form method="post" style="display: flex; gap: 10px; flex-wrap: wrap;">
            <input type="text" name="course_code" placeholder="Course Code" required style="flex:1; padding: 10px;">
            <input type="text" name="course_name" placeholder="Course Name" required style="flex:2; padding: 10px;">
            <select name="faculty_id" required style="padding: 10px;">
                <option value="">Select Faculty</option>
                <?php
                $faculties = $conn->query("SELECT id, name FROM faculty");
                while($f = $faculties->fetch_assoc()){
                    echo "<option value='".$f['id']."'>".$f['name']."</option>";
                }
                ?>
            </select>
            <select name="semester" required style="padding: 10px;">
                <option value="">Semester</option>
                <option value="1st">1st</option><option value="2nd">2nd</option>
                <option value="3rd">3rd</option><option value="4th">4th</option>
                <option value="5th">5th</option><option value="6th">6th</option>
                <option value="7th">7th</option><option value="8th">8th</option>
            </select>
            <input type="text" name="year" placeholder="Year" required style="width:80px; padding: 10px;">
            <button type="submit" name="add_course">Add Course</button>
        </form>
    </div>
    
    <!-- Enroll Student -->
    <div class="section">
        <h3>👨‍🎓 Enroll Student to Course</h3>
        <form method="post" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <select name="st_id" required style="flex:2; padding: 10px;">
                <option value="">Select Student</option>
                <?php
                $students = $conn->query("SELECT st_id, name, semester FROM st_info ORDER BY semester, name");
                while($s = $students->fetch_assoc()){
                    echo "<option value='".$s['st_id']."'>".$s['name']." (".$s['st_id'].") - Semester: ".($s['semester']?:"Not Set")."</option>";
                }
                ?>
            </select>
            <select name="course_id" required style="flex:2; padding: 10px;">
                <option value="">Select Course</option>
                <?php
                $courses = $conn->query("SELECT * FROM courses ORDER BY semester, course_name");
                while($c = $courses->fetch_assoc()){
                    echo "<option value='".$c['id']."'>[".$c['semester']."] ".$c['course_name']." (".$c['course_code'].")</option>";
                }
                ?>
            </select>
            <button type="submit" name="enroll_student">Enroll Student</button>
        </form>
    </div>
    
    <!-- All Courses by Semester -->
    <div class="section">
        <h3>📖 All 8 Semesters - Courses</h3>
        <div class="semester-grid">
            <?php
            $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
            foreach($semesters as $sem){
                $courses = $conn->query("
                    SELECT c.*, f.name as faculty_name,
                    (SELECT COUNT(*) FROM enrollments WHERE course_id = c.id) as student_count
                    FROM courses c
                    LEFT JOIN faculty f ON c.faculty_id = f.id
                    WHERE c.semester = '$sem'
                ");
                ?>
                <div class="semester-card">
                    <h4><?php echo $sem; ?> Semester <span class="badge"><?php echo $courses->num_rows; ?> Courses</span></h4>
                    <?php if($courses->num_rows > 0){ ?>
                        <table style="font-size:12px;">
                            <?php while($c = $courses->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo $c['course_code']; ?></td>
                                    <td><?php echo substr($c['course_name'],0,25); ?></td>
                                    <td><?php echo $c['student_count']; ?> students</small></td>
                                    <td><a href="?delete_course=<?php echo $c['id']; ?>" onclick="return confirm('Delete?')" style="color:red;">❌</a></td>
                                </tr>
                            <?php } ?>
                        </table>
                    <?php } else { ?>
                        <p style="color:gray;">No courses added yet</p>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>
    </div>
    
    <!-- Current Enrollments -->
    <div class="section">
        <h3>📋 Current Enrollments</h3>
        <table>
            <tr>
                <th>Semester</th><th>Student</th><th>Student Sem</th><th>Course</th><th>Course Sem</th><th>Status</th><th>Action</th>
            </tr>
            <?php
            $enrollments = $conn->query("
                SELECT e.st_id, e.course_id, s.name as student_name, s.semester as student_semester,
                       c.course_name, c.course_code, c.semester as course_semester
                FROM enrollments e
                JOIN st_info s ON e.st_id = s.st_id
                JOIN courses c ON e.course_id = c.id
                ORDER BY c.semester, s.name
            ");
            while($e = $enrollments->fetch_assoc()){
                $status = ($e['student_semester'] == $e['course_semester']) ? "✅ Match" : "❌ Mismatch";
                $status_color = ($e['student_semester'] == $e['course_semester']) ? "green" : "red";
                echo "<tr>";
                echo "<td><strong>{$e['course_semester']}</strong></td>";
                echo "<td>{$e['student_name']}<br><small>({$e['st_id']})</small></td>";
                echo "<td>{$e['student_semester']}</td>";
                echo "<td>{$e['course_name']}<br><small>({$e['course_code']})</small></td>";
                echo "<td>{$e['course_semester']}</td>";
                echo "<td style='color:$status_color'>$status</td>";
                echo "<td><a href='?remove=1&st_id={$e['st_id']}&course_id={$e['course_id']}' onclick='return confirm(\"Remove?\")' style='color:red;'>Remove</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>
</body>
</html>