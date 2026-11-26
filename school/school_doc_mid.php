<?php
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);
?>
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
    background: #1e4a1b;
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
    background: #1e4a1b;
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
<div class="left_sect"><img src="images/place.png" /><a href="./?pageid=sms_home">
<img src="images/buttonGoBack.png"  style="float:right; width:150px; height:60px;"/></a></div>
<div class="shell">

<div class="shell_main">
<div class="enquiry">
<center><h2 style="text-transform:uppercase; color:#006633; font-size:20px; margin-top:15px;">School Document Middle School</h2></center>
</div>
<div class="col_4">
<div class="form-style-2-heading">Provide your information</div>
<script type="text/javascript">
function confirmation() 
{ 
    if(!confirm("Do You Want To Delete This Record")) { 
        return false;
    }
    }
</script> 
<?php
if(!empty($_GET['did']))
{
$query=mysqli_query($con,"delete from school_document where id='".$_GET['did']."'");	
}

?>


<?php
ob_start(); // Prevents early output from breaking header redirect
if(isset($_POST['submit']))
{    
  
	
	 $tmp_name = $_FILES['e_f']['tmp_name'];
	 $file_name = $_FILES['e_f']['name'];
	 $ext = end(explode(".", $file_name));
	 $image_name = time().".".$ext;
	 $file_Uploade = move_uploaded_file($tmp_name,"document/".$image_name);

$sqlAdd = mysqli_query($con,"insert into school_document(doc_name,doc_type,class,session,doc,school)VALUES('".$_POST['doc_name']."','".$_POST['doc_type']."','".$_POST['class']."','".$_POST['session']."','$image_name','".$_POST['sch']."')");
   
  echo '<script>
         window.location.href = "https://smarterponline.com/shining/school/?pageid=school_doc&success_modal=1";
    </script>';
	
}
?>

<?php if (isset($_GET['success_modal']) && $_GET['success_modal'] == 1): ?>
  <script>
    window.onload = function () {
      swal({
        title: "Document Upload Successfully",
        text: "Thank you",
        icon: "success"
      }).then(() => {
        window.location.href = "https://smarterponline.com/shining/school/?pageid=school_doc"; // clean URL
      });
    };
  </script>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data">
		
<table border="0" style="margin:20px 0px 0px 20px">
           <tr>
		   <td>Document Name<span style="color:#FF0000">*</span></td>
		   <td><input type="text" name="doc_name" class="tb5" required></td>
		   </tr>
		
		   <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		   
		   <tr>
		   <td>Document Type</td>
		   <td><input type="text" name="doc_type" class="tb5"></td>
		   </tr>
		
		   <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		
		   <tr>
		   <td>Class</td>
		   <td><select name="class" class="select" style="width:220px;">
           <option value="">Select Class</option>
           <?php
           $res=mysqli_query($con,"select distinct(class) from cla where school='".$_SESSION["uid"]."'");
           while($rows=mysqli_fetch_array($res))
           {
           echo "<option>".$rows["class"]."</option>";
           }  
           ?>
           </select>
           </td> 
		   </tr>
		   <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		   
		   
		   <tr>
		   <td>Session</td>
		   <td>
		   <select name="session" class="select" style="width:220px;">
           <option value="">Select Session</option>
            <?php  for($i=2000;$i<=2026;$i++)
			  {  ?>
            <?php $j=$i; $j++;  $k=$i."-".$j; ?>
            <option value="<?php echo $k; ?>"><?php echo $k; ?></option>
            <?php } ?>
           </select>
           </td> 
		   </tr>
		   <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>  
		   
		  <tr>
		  <td>Upload Document<span style="color:#FF0000">*</span></td>
		  <td><input type="file" name="e_f"/></td>
		  </tr>
		
		  <tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		
		   <tr>
		   <td>School</td>
		   <td><select name="sch" class="select" style="width:220px;" required>
          
           <option value="Middle">Middle</option>
		  
           </select>
           </td> 
		   </tr>
		
		<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		<tr><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>
		
		 <tr>
		 <td> </td>
		 <td><input type="submit" name="submit" value="Submit" style="width:100px"></td>
	    </tr>
</table>		



</form>
<div class="form-style-2-heading"></div>
<div class="form-style-2-heading">Document Details Middle</div>

<table class="table table-bordered" id="sample_1" style="font-size:12px;width:1000px;">
              <thead style="background-color:#009933; color:#FFFFFF">
              <tr style="background-color:#009933;color:#FFFFFF">
                  <th>No.</th>
                  <th>Document Name</th>
				  <th>Document Type</th>
                  <th>Class</th>
                  <th>Session</th>
				  <th>School</th>
                  <th>File</th>
				  <th>Action</th>
              </tr>
			  
			  
              </thead>
			  
              <tbody>
			  <?php
	$sql=mysqli_query($con,"SELECT * FROM school_document where school='Middle'");
	$i=1;
	while($row=mysqli_fetch_array($sql))
	{
		?>
               <tr>
                  <td><?php echo $i;  ?></td>
                  <td><?php echo $row['doc_name'] ?></td>
				  <td><?php echo $row['doc_type'] ?></td>
                  <td><?php echo $row['class'] ?></td>
                  <td><?php echo $row['session'] ?></td>
				  <td><?php echo $row['school'] ?></td>
                  <td><a href="document/<?php echo $row['doc'] ?>" target="_blank">View file</a></td>
				  <td><a href="<?php echo $var."school_doc&did=".$row['id']; ?>" onClick="return confirmation();">Delete</a></td>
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

   <script src="js/jquery-1.8.3.min.js"></script>
   <script type="text/javascript" src="js/jquery.dataTables.js"></script>
   <script type="text/javascript" src="js/DT_bootstrap.js"></script>
   <script src="js/dynamic-table.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>