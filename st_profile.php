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
$pageTitle = "Student Profile";
include "php/headertop.php";
?>
<div class="profile" style="max-width:800px; margin:0 auto; padding:20px;">
	<p style="font-size:18px;text-align:center;background:#1abc9c;color:#fff;padding:10px;margin:0 0 20px 0;border-radius:5px;">Welcome : <?php $user->getusername($sid); ?> <i class="fa fa-check-circle" aria-hidden="true"></i></p>
	
	<table class="tab_one" style="width:100%; margin:0 auto; border-collapse:collapse;">
		<?php
			$getuser = $user->getuserbyid($sid);
			while($row = $getuser->fetch_assoc()){
		?>
			<tr>
				<td rowspan="10" style="width:200px; text-align:center; vertical-align:top; padding:20px;">
					<?php if(empty($row['img'])){?>
						<img src="img/default.png" style="height:150px; width:150px; border:1px #1ABC9C solid;border-radius:75px" alt="" />
					<?php }else{ ?>
						<img src="img/student/<?php echo $row['img']; ?>" style="height:150px; width:150px; border:1px #1ABC9C solid;border-radius:75px" alt="" />
					<?php }?>
					<?php if(isset($row['semester'])){ ?>
						<div style="margin-top:10px;">
							<span style="background:#1abc9c; color:#fff; padding:5px 10px; border-radius:20px; font-size:12px;">📌 <?php echo $row['semester']; ?> Semester</span>
						</div>
					<?php } ?>
				</td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Student ID:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['st_id']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Name:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['name']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>E-mail:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['email']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Birthday:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['bday']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Program:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['program']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Contact:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['contact']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Gender:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['gender']; ?></td>
			</tr>
			<tr>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><b>Address:</b></td>
				<td style="padding:10px; border-bottom:1px solid #ddd;"><?php echo $row['address']; ?></td>
			</tr>
			<?php if($row['st_id'] == $sid){ ?>
			<tr>
				<td style="padding:10px;"><b>Actions:</b></td>
				<td style="padding:10px;">
					<a href="st_update.php?id=<?php echo $row['st_id'];?>">
						<button style="background:#3498db; color:#fff; border:none; padding:8px 20px; border-radius:5px; cursor:pointer; margin-right:10px;">✏️ Edit Profile</button>
					</a>
					<a href="st_enroll_courses.php">
						<button style="background:#1abc9c; color:#fff; border:none; padding:8px 20px; border-radius:5px; cursor:pointer;">📚 Enroll Courses</button>
					</a>
				</td>
			</tr>
			<?php } ?>
		<?php } ?>
	</table>
</div>

<?php include "php/footerbottom.php"; ?>