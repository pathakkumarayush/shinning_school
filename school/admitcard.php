<?php
session_start();
require_once("../db.php"); 
?>
<style>
.tab tr{ line-height:25px;}
</style>    
<?php
$reqStudentClass = (string)($_GET['student_class'] ?? '');
$i = 0;
if($reqStudentClass=='VI A')
{
$i=6001;
}
if($reqStudentClass=='VI B')
{
$i=6030;
}
if($reqStudentClass=='VII A')
{
$i=7001;
}
if($reqStudentClass=='VII B')
{
$i=7045;
}
if($reqStudentClass=='VIII A')
{
$i=8001;
}
if($reqStudentClass=='VIII B')
{
$i=8028;
}
if($reqStudentClass=='VIII C')
{
$i=8054;
}
if($reqStudentClass=='IX A')
{
$i=9001;
}
if($reqStudentClass=='IX B')
{
$i=9038;
}
if($reqStudentClass=='IX C')
{
$i=9068;
}
if($reqStudentClass=='X A')
{
$i=10001;
}
if($reqStudentClass=='X B')
{
$i=10057;
}
if($reqStudentClass=='X C')
{
$i=10104;
}
if($reqStudentClass=='XI Com.')
{
$i=11001;
}
if($reqStudentClass=='XI Maths')
{
$i=11067;
}
if($reqStudentClass=='XI Bio')
{
$i=11105;
}
if($reqStudentClass=='XI Math Bio')
{
$i=11138;
}

if($reqStudentClass=='XII Com.')
{
$i=12001;
}
if($reqStudentClass=='XII Math')
{
$i=12055;
}
if($reqStudentClass=='XII Bio')
{
$i=12079;
}
if($reqStudentClass=='XII Math Bio')
{
$i=12138;
}
?>

<?php
$search = null;
$sesEsc = mysqli_real_escape_string($con, (string)($_GET['ses'] ?? ($_SESSION['session'] ?? '')));
if(isset($_GET['student_class']) && trim((string)$_GET['student_class']) !== '')
{
$rawClasses = array_filter(array_map('trim', explode(',', (string)$_GET['student_class'])));
$escaped = array_map(function($c) use ($con) { return "'" . mysqli_real_escape_string($con, $c) . "'"; }, $rawClasses);
if (!empty($escaped)) {
    $inList = implode(',', $escaped);
    $search=mysqli_query($con,"select * from student where student_class IN ($inList) and student_session='$sesEsc' and status='0' order by student_class Asc, student_name Asc");
}
}
if(isset($_GET['class']) && trim((string)$_GET['class']) !== '')
{
$rawClasses = array_filter(array_map('trim', explode(',', (string)$_GET['class'])));
$escaped = array_map(function($c) use ($con) { return "'" . mysqli_real_escape_string($con, $c) . "'"; }, $rawClasses);
if (!empty($escaped)) {
    $inList = implode(',', $escaped);
    $search=mysqli_query($con,"select * from student where class IN ($inList) and student_session='$sesEsc' and status='0' and school_type='Higher' order by student_class,student_name Asc");
}
}
?>	 

	  <?php
	  if ($search) {
	  while($rowstud=mysqli_fetch_array($search))
	  {
	   
	    $sid = $rowstud['student_id'];
	    $rno=mysqli_query($con,"select * from roll_no where sid='$sid' and ses='$sesEsc'");
		$rowno=mysqli_fetch_array($rno);
	  ?>	
      <div style="width:95%; height:300px; float:left; margin-top:30px; margin-left:10px; border:1px #000 solid; border-radius:10px;">
	  <div style="width:100%; height:90px; border-bottom:2px #000 solid;">
      <center><span style="font-size:32px;"><u>Shining Public Higher Secondary School, Raisen</u> </span></center>
	  <center><span style="font-size:22px;"><?php echo htmlspecialchars((string)($_GET['exam'] ?? '')); ?> <?php echo htmlspecialchars((string)($_GET['ses'] ?? '')); ?></span></center>
	  <center><span style="font-size:22px;">Admit Card</span></center>
	  </div>
	 
	 
	  <div style="width:100%; height:120px; margin-top:3px;">
	  <table border="0" cellpadding="0" cellspacing="0" style="width:100%; font-size:18px; font-weight:bold; margin-left:8px;" class="tab"> 
	  <tr><td style="width:80px;">Name </td><td>: <?php echo $rowstud["student_name"]; ?></td><td style="width:70px;">Roll No</td><td>: <?php echo htmlspecialchars((string)($rowno['rno'] ?? ''));?></td></tr>
	  <tr><td>Father </td><td colspan="3">: Mr. <?php echo $rowstud["student_fname"]; ?></td></tr>
	  <tr><td>Class/Sec. </td><td colspan="3">: <?php echo $rowstud["student_class"]; ?></td></tr>
	
	
	  </table>
	  </div>
	  <br />
	  <div style="width:100%;height:34px;">
	   <span style="float:left;font-size:16px; font-weight:bold; margin-left:10px;">Class Teacher</span>
	   
	   <span style="float:right;font-size:16px; margin-right:20px;font-weight:bold;">
	   <img src="ps.png" style="position:absolute; width:100px; height:45px; margin-top:-41px; margin-left:65px;" />
	   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Principal<br />Shining Public Hr. Sec. School<br />&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Raisen</span>
	   
	  </div>
	  <br clear="all" />
	  </div>
      <?php
      $i++;
	  }
	  }
      ?>
     
	 
	 
	