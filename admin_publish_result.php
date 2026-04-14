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
    <title>Publish Results - Admin</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f2f5; }
        .container { max-width: 1200px; margin: auto; }
        .header { background: #1abc9c; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #34495e; color: white; }
        .publish-btn { background: #27ae60; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; display: inline-block; margin: 2px; }
        .draft-btn { background: #e67e22; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; display: inline-block; margin: 2px; }
        .back-btn { background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin-bottom: 20px; }
        .filter-select { padding: 8px; margin: 5px; border: 1px solid #ddd; border-radius: 4px; }
        .filter-btn { background: #1abc9c; color: white; border: none; padding: 8px 20px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>📊 Publish Student Results</h2>
        <p>Approve and publish results entered by teachers</p>
    </div>
    
    <a href="admin.php" class="back-btn">← Back to Dashboard</a>
    
    <?php
    // Get current filter from URL (preserve after actions)
    $current_filter = isset($_GET['semester']) ? $_GET['semester'] : '';
    
    // Publish a single result
    if(isset($_GET['publish'])){
        $result_id = $_GET['publish'];
        $conn->query("UPDATE result SET status = 'published' WHERE id = '$result_id'");
        echo "<p style='color:green;padding:10px;background:#d4edda;border-radius:5px;'>✓ Result published successfully!</p>";
    }
    
    // Publish all results for a student/semester
    if(isset($_GET['publish_all'])){
        $st_id = $_GET['st_id'];
        $semester = $_GET['semester'];
        $conn->query("UPDATE result SET status = 'published' WHERE st_id = '$st_id' AND semester = '$semester'");
        echo "<p style='color:green;padding:10px;background:#d4edda;border-radius:5px;'>✓ All results for student published!</p>";
    }
    
    // Unpublish (set back to draft)
    if(isset($_GET['unpublish'])){
        $result_id = $_GET['unpublish'];
        $conn->query("UPDATE result SET status = 'draft' WHERE id = '$result_id'");
        echo "<p style='color:orange;padding:10px;background:#fff3cd;border-radius:5px;'>⚠️ Result set back to draft!</p>";
    }
    
    // Publish all results for a specific semester
    if(isset($_GET['publish_semester'])){
        $semester = $_GET['publish_semester'];
        $conn->query("UPDATE result SET status = 'published' WHERE semester = '$semester'");
        $count = $conn->affected_rows;
        echo "<p style='color:green;padding:10px;background:#d4edda;border-radius:5px;'>✓ All $count results for $semester semester published!</p>";
    }
    ?>
    
    <!-- Filter by Semester (PRESERVES filter after actions) -->
    <div class="section">
        <h3>Filter by Semester</h3>
        <form method="get" style="display:flex; gap:10px; align-items:center;">
            <select name="semester" class="filter-select">
                <option value="">All Semesters</option>
                <option value="1st" <?php echo ($current_filter == '1st') ? 'selected' : ''; ?>>1st Semester</option>
                <option value="2nd" <?php echo ($current_filter == '2nd') ? 'selected' : ''; ?>>2nd Semester</option>
                <option value="3rd" <?php echo ($current_filter == '3rd') ? 'selected' : ''; ?>>3rd Semester</option>
                <option value="4th" <?php echo ($current_filter == '4th') ? 'selected' : ''; ?>>4th Semester</option>
                <option value="5th" <?php echo ($current_filter == '5th') ? 'selected' : ''; ?>>5th Semester</option>
                <option value="6th" <?php echo ($current_filter == '6th') ? 'selected' : ''; ?>>6th Semester</option>
                <option value="7th" <?php echo ($current_filter == '7th') ? 'selected' : ''; ?>>7th Semester</option>
                <option value="8th" <?php echo ($current_filter == '8th') ? 'selected' : ''; ?>>8th Semester</option>
            </select>
            <button type="submit" class="filter-btn">Filter</button>
        </form>
        
        <?php if($current_filter != ''){ ?>
            <div style="margin-top:10px;">
                <a href="?publish_semester=<?php echo $current_filter; ?>&semester=<?php echo $current_filter; ?>" class="publish-btn" style="display:inline-block; padding:8px 15px;" onclick='return confirm("Publish ALL results for <?php echo $current_filter; ?> semester?")'>📢 Publish All <?php echo $current_filter; ?> Semester Results</a>
            </div>
        <?php } ?>
    </div>
    
    <!-- Results List -->
    <div class="section">
        <h3>Results Awaiting Publishing / All Results</h3>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student ID</th>
                    <th>Student Name</th>
                    <th>Subject</th>
                    <th>Marks</th>
                    <th>Semester</th>
                    <th>Current Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $filter = isset($_GET['semester']) ? $_GET['semester'] : '';
                $sql = "SELECT r.*, s.name as student_name 
                        FROM result r
                        JOIN st_info s ON r.st_id = s.st_id
                        ORDER BY r.semester, r.st_id";
                if($filter){
                    $sql = "SELECT r.*, s.name as student_name 
                            FROM result r
                            JOIN st_info s ON r.st_id = s.st_id
                            WHERE r.semester = '$filter'
                            ORDER BY r.st_id";
                }
                $results = $conn->query($sql);
                if($results->num_rows > 0){
                    while($row = $results->fetch_assoc()){
                        $status = ($row['status'] == 'published') ? '✅ Published' : '📝 Draft';
                        $status_color = ($row['status'] == 'published') ? 'green' : 'orange';
                        echo "<tr>";
                        echo "<td>{$row['id']}</td>";
                        echo "<td>{$row['st_id']}</td>";
                        echo "<td>{$row['student_name']}</td>";
                        echo "<td>{$row['sub']}</td>";
                        echo "<td>{$row['marks']}</td>";
                        echo "<td>{$row['semester']}</td>";
                        echo "<td style='color:$status_color;'>$status</td>";
                        echo "<td>";
                        if($row['status'] != 'published'){
                            echo "<a href='?publish={$row['id']}&semester=" . urlencode($filter) . "' class='publish-btn' onclick='return confirm(\"Publish this result?\")'>📢 Publish</a>";
                        } else {
                            echo "<a href='?unpublish={$row['id']}&semester=" . urlencode($filter) . "' class='draft-btn' onclick='return confirm(\"Move to draft?\")'>📝 Move to Draft</a>";
                        }
                        echo "<a href='?publish_all=1&st_id={$row['st_id']}&semester={$row['semester']}&semester=" . urlencode($filter) . "' class='publish-btn' style='background:#9b59b6;' onclick='return confirm(\"Publish all results for this student?\")'>📢 Publish All</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='8' style='text-align:center;'>No results found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>