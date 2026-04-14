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
    <title>Course Deadlines - Admin</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f2f5; }
        .container { max-width: 1400px; margin: auto; }
        .header { background: #1abc9c; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #34495e; color: white; }
        .btn { background: #1abc9c; color: white; padding: 8px 15px; border: none; border-radius: 3px; cursor: pointer; }
        .btn-warning { background: #f39c12; }
        .btn-danger { background: #e74c3c; }
        .deadline-passed { color: red; font-weight: bold; }
        .deadline-soon { color: orange; font-weight: bold; }
        .deadline-ok { color: green; }
        .back-btn { background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .semester-box { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px; border-left: 4px solid #1abc9c; }
        .semester-title { font-size: 18px; font-weight: bold; margin-bottom: 10px; color: #2c3e50; }
        .date-input { padding: 8px; margin: 5px; border: 1px solid #ddd; border-radius: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📅 Course Drop Deadlines Management</h2>
        <p>Set deadlines for students to drop courses - Students cannot drop after deadline</p>
    </div>
    
    <a href="admin.php" class="back-btn">← Back to Dashboard</a>
    
    <?php
    // Update individual course deadline
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_deadline'])){
        $course_id = $_POST['course_id'];
        $deadline = $_POST['deadline'];
        
        if(empty($deadline)){
            $conn->query("UPDATE courses SET drop_deadline = NULL WHERE id = '$course_id'");
            echo "<p style='color:orange;background:#fff3cd;padding:10px;border-radius:5px;'>⚠️ Deadline removed for course!</p>";
        } else {
            $update = $conn->query("UPDATE courses SET drop_deadline = '$deadline' WHERE id = '$course_id'");
            if($update){
                echo "<p style='color:green;background:#d4edda;padding:10px;border-radius:5px;'>✓ Deadline updated successfully!</p>";
            } else {
                echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;'>✗ Update failed!</p>";
            }
        }
    }
    
    // BULK UPDATE: Set deadline for ALL courses in a semester
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['bulk_update_semester'])){
        $semester = $_POST['semester'];
        $deadline = $_POST['bulk_deadline'];
        $action = $_POST['bulk_action'];
        
        if($action == 'set' && !empty($deadline)){
            $update = $conn->query("UPDATE courses SET drop_deadline = '$deadline' WHERE semester = '$semester'");
            if($update){
                $count = $conn->affected_rows;
                echo "<p style='color:green;background:#d4edda;padding:10px;border-radius:5px;'>✓ Set deadline to {$deadline} for all {$count} courses in {$semester} semester!</p>";
            } else {
                echo "<p style='color:red;background:#f8d7da;padding:10px;border-radius:5px;'>✗ Update failed!</p>";
            }
        } elseif($action == 'remove'){
            $update = $conn->query("UPDATE courses SET drop_deadline = NULL WHERE semester = '$semester'");
            if($update){
                $count = $conn->affected_rows;
                echo "<p style='color:orange;background:#fff3cd;padding:10px;border-radius:5px;'>⚠️ Removed deadlines for all {$count} courses in {$semester} semester!</p>";
            }
        }
    }
    
    // Remove deadline for a single course
    if(isset($_GET['remove_deadline'])){
        $course_id = $_GET['remove_deadline'];
        $conn->query("UPDATE courses SET drop_deadline = NULL WHERE id = '$course_id'");
        echo "<p style='color:orange;background:#fff3cd;padding:10px;border-radius:5px;'>⚠️ Deadline removed for this course!</p>";
    }
    ?>
    
    <!-- ========== BULK UPDATE BY SEMESTER (NEW) ========== -->
    <div class="section">
        <h3>📅 Bulk Update - Set Deadline for ALL Courses in a Semester</h3>
        <p style="color:#666; margin-bottom:15px;">Select a semester and pick a date to set the same drop deadline for every course in that semester.</p>
        
        <?php
        $semesters = ['1st', '2nd', '3rd', '4th', '5th', '6th', '7th', '8th'];
        foreach($semesters as $sem){
            // Get current deadline for this semester (first course's deadline as reference)
            $sem_deadline = $conn->query("SELECT drop_deadline FROM courses WHERE semester = '$sem' AND drop_deadline IS NOT NULL LIMIT 1")->fetch_assoc();
            $current_deadline = $sem_deadline ? $sem_deadline['drop_deadline'] : '';
            $course_count = $conn->query("SELECT COUNT(*) as count FROM courses WHERE semester = '$sem'")->fetch_assoc();
            ?>
            <div class="semester-box">
                <div class="semester-title">📌 <?php echo $sem; ?> Semester (<?php echo $course_count['count']; ?> courses)</div>
                <form method="post" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                    <input type="hidden" name="semester" value="<?php echo $sem; ?>">
                    <input type="date" name="bulk_deadline" value="<?php echo $current_deadline; ?>" class="date-input" style="padding: 8px;">
                    <button type="submit" name="bulk_update_semester" value="1" onclick="this.form.bulk_action.value='set'" style="background:#27ae60; color:#fff; border:none; padding:8px 20px; border-radius:4px; cursor:pointer;">✅ Set Deadline for All <?php echo $sem; ?> Semester Courses</button>
                    <button type="submit" name="bulk_update_semester" value="1" onclick="this.form.bulk_action.value='remove'; return confirm('Remove deadlines for all <?php echo $sem; ?> semester courses?')" style="background:#e74c3c; color:#fff; border:none; padding:8px 20px; border-radius:4px; cursor:pointer;">🗑 Remove All Deadlines</button>
                    <input type="hidden" name="bulk_action" value="set">
                </form>
                <?php if($current_deadline){ ?>
                    <p style="margin-top:8px; font-size:12px; color:#666;">Current deadline: <strong><?php echo $current_deadline; ?></strong></p>
                <?php } ?>
            </div>
            <?php
        }
        ?>
    </div>
    
    <!-- ========== INDIVIDUAL COURSE DEADLINES ========== -->
    <div class="section">
        <h3>📚 Individual Course Deadlines (Fine-tune per course)</h3>
        <p style="color:#666; margin-bottom:15px;">Set different deadlines for specific courses if needed.</p>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Course Code</th>
                    <th>Course Name</th>
                    <th>Semester</th>
                    <th>Drop Deadline</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $courses = $conn->query("SELECT * FROM courses ORDER BY semester, course_code");
                $today = date('Y-m-d');
                
                while($course = $courses->fetch_assoc()){
                    $deadline = $course['drop_deadline'];
                    $status = '';
                    $status_class = '';
                    
                    if(empty($deadline)){
                        $status = '⚠️ No deadline set';
                        $status_class = 'deadline-soon';
                    } elseif($deadline < $today){
                        $status = '❌ Deadline Passed';
                        $status_class = 'deadline-passed';
                    } elseif($deadline == $today){
                        $status = '⚠️ Last Day Today!';
                        $status_class = 'deadline-soon';
                    } else {
                        $days_left = ceil((strtotime($deadline) - strtotime($today)) / (60 * 60 * 24));
                        $status = "✅ $days_left days left";
                        $status_class = 'deadline-ok';
                    }
                    ?>
                    <form method="post">
                        <input type="hidden" name="course_id" value="<?php echo $course['id']; ?>">
                        <tr>
                            <td><?php echo $course['id']; ?></td>
                            <td><?php echo $course['course_code']; ?></td>
                            <td><?php echo $course['course_name']; ?></td>
                            <td><?php echo $course['semester']; ?></td>
                            <td>
                                <input type="date" name="deadline" value="<?php echo $deadline; ?>" class="date-input">
                            </td>
                            <td class="<?php echo $status_class; ?>"><?php echo $status; ?></td>
                            <td>
                                <button type="submit" name="update_deadline" class="btn">💾 Save</button>
                                <a href="?remove_deadline=<?php echo $course['id']; ?>" onclick="return confirm('Remove deadline for this course?')" style="background:#e74c3c;color:#fff;padding:5px 10px;text-decoration:none;border-radius:3px;display:inline-block;">🗑 Remove</a>
                            </td>
                        </tr>
                    </form>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <!-- Instructions -->
    <div class="section">
        <h3>📌 Instructions:</h3>
        <ul>
            <li><strong>Bulk Update (Recommended):</strong> Select a semester, pick a date, and click "Set Deadline" - ALL courses in that semester get the same deadline</li>
            <li><strong>Individual Update:</strong> Set different deadlines for specific courses if needed</li>
            <li><strong>Remove Deadline:</strong> Click "Remove" to delete the deadline for a course (students can then drop anytime)</li>
            <li>Students can only drop courses <strong>BEFORE</strong> the deadline date</li>
            <li>After deadline passes, the "Drop" button is disabled for students</li>
        </ul>
    </div>
</div>
</body>
</html>