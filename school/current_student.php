<script type="text/javascript">
function popitup(url) 
{
newwindow=window.open(url,'name','height=535,width=623');
if(window.focus) {newwindow.focus()}
return false;
}
</script>
<style>
.enquiry{ width:100%; height:45px;background-color:#FFFFFF; margin-top:10px; border:4px #006633 solid;}
.col_4{ width:100%; height:auto; margin-left:2px; background-color:#FFFFFF;float:left; margin-top:10px;-webkit-box-shadow: 0 0 10px rgba(0,0,0, .65);
-moz-box-shadow: 0 0 10px rgba(0,0,0, .65);
box-shadow: 0 0 10px rgba(0,0,0, .65);}
::-webkit-input-placeholder {
    color:    #000;
}
:-moz-placeholder {
    color:    #000;
}
::-moz-placeholder {
    color:    #000;
}
:-ms-input-placeholder {
    color:    #000;
}


.form-style-2-heading{
    font-weight: bold;
    font-style: normal;
    border-bottom: 2px solid #ddd;
    margin-bottom: 20px;
    font-size: 15px;
    padding:10px;
}

input[type="text"],input[type="email"],input[type="number"] {
    padding: 5px;
    border: solid 5px #c9c9c9;
    box-shadow: inset 0 0 0 1px #707070;
    transition: box-shadow 0.3s, border 0.3s;
    height: 20px;
}
.select {
    padding: 5px;
    border: solid 5px #c9c9c9;
    box-shadow: inset 0 0 0 1px #707070;
    transition: box-shadow 0.3s, border 0.3s;
    height: 40px;
}
.input-mini{
    padding: 5px;
    border: solid 5px #c9c9c9;
    box-shadow: inset 0 0 0 1px #707070;
    transition: box-shadow 0.3s, border 0.3s;
    height: 37px;
}
textarea{
    padding: 5px;
    border: solid 5px #c9c9c9;
    box-shadow: inset 0 0 0 1px #707070;
    transition: box-shadow 0.3s, border 0.3s;
    height: 40px;
}
input[type="text"]:focus,
input[type="text"].focus {
  border: solid 5px #339933;
  background-color:#eaeaea;
}
input[type="email"]:focus,
input[type="email"].focus {
  border: solid 5px #339933;
  background-color:#eaeaea;
}
textarea:focus{border: solid 5px #339933;background-color:#eaeaea;}
input[type=submit],
input[type=button]{
    border: none;
    background: #FF8500;
    color: #fff;
    box-shadow: 1px 1px 4px #DADADA;
    -moz-box-shadow: 1px 1px 4px #DADADA;
    -webkit-box-shadow: 1px 1px 4px #DADADA;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
	padding:10px;
	font-weight:bold;
	
	
}
input[type=submit]:hover,
input[type=button]:hover{
    background: #EA7B00;
    color: #fff;
}

.row-fluid .span6 {
    width: 48%;
	float:left;
   
    margin-top: 10px;
    margin-left: 5px;
}
.pagination {
margin-left:20px;
   
}
.pagination ul {
    display: inline-block;
    *display: inline;
    margin-bottom: 0;
    margin-left: 50px;
    -webkit-border-radius: 4px;
    -moz-border-radius: 4px;
    border-radius: 4px;
    *zoom: 1;
    -webkit-box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    -moz-box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    box-shadow: 0 1px 2px rgba(0,0,0,0.05);
}
.pagination ul > li {
    display: inline;
}
.pagination ul > li:first-child > a, .pagination ul > li:first-child > span {
    border-left-width: 1px;
    -webkit-border-bottom-left-radius: 4px;
    border-bottom-left-radius: 4px;
    -webkit-border-top-left-radius: 4px;
    border-top-left-radius: 4px;
    -moz-border-radius-bottomleft: 4px;
    -moz-border-radius-topleft: 4px;
}
.pagination ul > li > a, .pagination ul > li > span {
    float: left;
    padding: 4px 12px;
    line-height: 20px;
    text-decoration: none;
    background-color: #fff;
    border: 1px solid #ddd;
    border-left-width: 0;
}
.pagination ul > li > a:hover, .pagination ul > li > a:focus, .pagination ul > .active > a, .pagination ul > .active > span {
    background-color: #f5f5f5;
}
.pagination ul > .active > a, .pagination ul > .active > span {
    color: #999;
    cursor: default;
}
.table{ width:100%; margin-top:10px;}
.dataTables_filter{ margin-top:-18px; padding:10px;}
</style>

<div class="full_div">
<br clear="all" />
<div class="left_sect"><img src="images/Student Detail/home.png" /><a href="./?pageid=student_home">
<img src="images/buttonGoBack.png"  style="float:right; width:150px; height:60px;"/></a></div>
<div class="shell">

<div class="shell_main">
<div class="enquiry">
<img src="std.png"  style=" float:left; width:35px; height:40px; margin-left:5px; margin-top:2px;"/>
<h2 style="text-transform:uppercase; color:#006633; font-size:20px; margin-top:15px;">Students Details</h2>
<a href="<?php echo $var."current_studen" ?>" style="border-radius:5px; padding:5 5 5 5 ;color:#000;font-size:16px; float:right; margin-top:-15px; margin-right:10px; font-weight:bold;">All student list</a>
</div>
<script type="text/javascript">
function confirmation() 
{ 
    if(!confirm("Do You Want To Delete This Student")) { 
        return false;
    }
    }
</script> 
<?php
if(!empty($_GET['did']))
{
$query=mysqli_query($con,"delete from student where id='".$_GET['did']."' and student_school='".$_SESSION['uid']."' and student_session='".$_SESSION['session']."'");	 
$d=date("Y-m-d");
//$query=mysqli_query($con,"update student set status='2',tcdate='$d' where student_id='".$_GET['did']."' and  student_session='".$_SESSION['session']."'");	 
}
$maxid=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."' and status='0'");
$maxrow=mysqli_fetch_array($maxid);

$maxidh=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."' and status='0' and school_type='Higher'");
$maxrowh=mysqli_fetch_array($maxidh);

$maxidm=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."' and status='0' and school_type='Middle'");
$maxrowm=mysqli_fetch_array($maxidm);



?>
<div class="col_4">
<div class="form-style-2-heading">Total Student: <?php echo $maxrow['count(student_id)']; ?>, | Higher Student: <?php echo $maxrowh['count(student_id)']; ?> , | Middle Student: <?php echo $maxrowm['count(student_id)']; ?></div>
<table class="table table-bordered" id="sample_1" style="font-size:12px; ">
              <thead style="background-color:#009933; color:#FFFFFF">
              <tr style="background-color:#009933;color:#FFFFFF">
                  <th>No.</th>
				  <th>Scholar No.</th>
				  <th>Account No.</th>
                  <th>Name</th>
                  <th>Father</th>
				  <th>Class</th>
                  <th>Mobile</th>
				  <th>DOB</th>
				  <th>CASTE</th>
				  <th>Status</th>
                  <th>Action</th>
              </tr>
			  
			  
              </thead>
			  
              <tbody>
	<?php
    $sql=mysqli_query($con,"select * from student where student_school='".$_SESSION['uid']."' and  student_session='".$_SESSION['session']."' and school_type='Higher' order by student_name Asc");
	
	$i=1;
	while($row=mysqli_fetch_array( $sql))
	{
		?>
               <tr>
                  <td><?php echo $i;  ?></td>
                  <td><?php echo $row['student_scholar'] ?></td>
				  <td><?php echo $row['sedate'] ?></td>
                  <td><?php echo $row['student_name'] ?></td>
				  
                  <td class="center "><?php echo $row['student_fname'] ?></td>
                  <td><?php echo $row['student_class'] ?></td>
                  <td><?php echo $row['student_contactno'] ?></td>
                  <td><?php echo $row['student_dob'] ?></td>
				  <td><?php echo $row['caste'] ?></td>
				  <td>
				  <?php 
				  if($row['status']=='0')
				  {
				  ?>
				  <span style="color:#006600; font-weight:bold;">Active</span>
				  <?php
				  }
				  ?>
				  <?php 
				  if($row['status']=='1')
				  {
				  ?>
				  <span style="color:#330099; font-weight:bold;">TC</span>
				  <?php
				  }
				  ?>
				  <?php 
				  if($row['status']=='3')
				  {
				  ?>
				  <span style="color:#CC0000; font-weight:bold;">In-Active</span>
				  <?php
				  }
				  ?>
				  <?php 
				  if($row['status']=='2')
				  {
				  ?>
				  <span style="color:#993300; font-weight:bold;">Deleted</span>
				  <?php
				  }
				  ?>
				 
				  </td>
				  
				  
				  <td>
	<?php /*?><a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('https://smarterponline.com/gps/school/print_id.php?id=<?php echo $row['student_id']; ?>')">
	Print Id Card</a>||<?php */?>
				  <a href="<?php echo $var."edit_admission&upstudid=".$row['student_id']; ?>" target="_blank">View</a>||
				  <?php /*?><a href="<?php echo $var."admissionnn&upstudid=".$row['student_id']; ?>" target="_blank">View</a>||<?php */?>
				  <a href="<?php echo $var."current_student&did=".$row['id']; ?>" onClick="return confirmation();">Delete</a>
				  &nbsp;&nbsp;||&nbsp;&nbsp;
				  <a href="<?php echo $var."admini&upstudid=".$row['student_id']; ?>" target="_blank"><b>Inactive</b></a>
				  &nbsp;&nbsp;||&nbsp;&nbsp;
				  <a  href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('https://smarterponline.com/shining/school/admp.php?id=<?php echo $row['student_id']."&ses=".$_SESSION['session'] ;  ?>')"> PrintForm </a>	
				  </td>
              </tr>
              
            
    <?php
	 $i++;
	}
	?>
          </tbody>
          </table>
 
		  
</div>

<br clear="all" />
</div>
<br clear="all" />
</div>
</div>

   <script src="js1/jquery-1.8.3.min.js"></script>
   <script type="text/javascript" src="js1/jquery.dataTables.js"></script>
   <script type="text/javascript" src="js1/DT_bootstrap.js"></script>
   <script src="js1/dynamic-table.js"></script>
 <?php
include_once 'db.php';
if(isset($_POST['submit']))
{    
   
	
	 $tmp_name = $_FILES['e_f']['tmp_name'];
	 $file_name = $_FILES['e_f']['name'];
	 $ext = end(explode(".", $file_name));
	 $image_name = time().".".$ext;
	 $file_Uploade = move_uploaded_file($tmp_name,"uploads/".$image_name);

$sqlAdd = mysqli_query($con,"insert into resume(e_name,e_fh,mobile,dob,email,e_q,e_post,e_exp,e_sub,e_sale,e_esal,e_d,address,e_f) VALUES
('".$_POST['e_name']."','".$_POST['e_fh']."','".$_POST['mobile']."','".$_POST['dob']."','".$_POST['email']."','".$_POST['e_q']."','".$_POST['e_post']."','".$_POST['e_exp']."','".$_POST['e_sub']."','".$_POST['e_sale']."','".$_POST['e_esal']."','".$_POST['e_d']."','".$_POST['address']."','$image_name')");
   
 echo "Inserted sucessfully";  
}
?>