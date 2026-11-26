<html>
<head>
<script language="javascript">
function download_report()
{
window.location='report.xls';
}
</script>
<script type="text/javascript">
		function popitup(url) 
		{
		 newwindow=window.open(url,'name','height=635,width=723');
	     if (window.focus) {newwindow.focus()}
	     return false;
       }
       
      
     
</script>
</head>
<body alink="#00FF66" link="#00CC00">
 
              
			  <?php
			
			  
              if(!empty($_GET['did']))
              {
              $d=date("Y-m-d");
              $query=mysqli_query($con,"update student set status='2',tcdate='$d' where student_id='".$_GET['did']."' and student_session='".$_SESSION['session']."'");	 
              }
			  ?>
			  
			  <?php
              if(!empty($_GET['tid']))
              {
              $d=date("Y-m-d");
              $query=mysqli_query($con,"update student set status='1',tcdate='$d' where student_id='".$_GET['tid']."' and student_session='".$_SESSION['session']."'");	 
              }
			  ?>
			  
              <?php
              $search = null;
              $num = 0;
              $selected_classes = [];
              $selected_classs = [];
              $selected_exam = trim((string)($_POST['exam'] ?? ''));

              $maxid=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."'and status='0'");
                $maxrow=mysqli_fetch_array($maxid);
  
  
         $maxidh=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."' and status='0' and school_type='Higher'");
$maxrowh=mysqli_fetch_array($maxidh);

$maxidm=mysqli_query($con,"select count(student_id) from student where student_school='".$_SESSION["uid"]."' and student_session='".$_SESSION['session']."' and status='0' and school_type='Middle'");
$maxrowm=mysqli_fetch_array($maxidm);



              if(isset($_POST['search1']))
			  {
					  
			  $search=mysqli_query($con,"select * from student where student_scholar='".mysqli_real_escape_string($con, (string)($_POST['scholarno1'] ?? ''))."' and student_school='".$_SESSION['uid']."' and status='0' order by student_name Asc");
				 
			  $num=$search ? mysqli_num_rows($search) : 0;
			  }
			  ?>
              <?php
			  if(isset($_POST['search2']))
			  {
			  $search=mysqli_query($con,"select * from student where student_id='".mysqli_real_escape_string($con, (string)($_POST['studentid'] ?? ''))."' and student_school='".$_SESSION['uid']."' order by student_name Asc");
		      $num=$search ? mysqli_num_rows($search) : 0;	   
			  }
			 
			  if(isset($_POST['search3']))
			  {
			  $search=mysqli_query($con,"select * from student where student_name Like '".mysqli_real_escape_string($con, (string)($_POST['studentname'] ?? ''))."%' and student_session='".$_SESSION['session']."' and status='0' order by student_name Asc");
		      $num=$search ? mysqli_num_rows($search) : 0;	   
			  }
			  
			  
			  if(isset($_POST['search33']))
			  {
			  $search=mysqli_query($con,"select * from student where student_session='".mysqli_real_escape_string($con, (string)($_POST['ses'] ?? ''))."' and school_type='Higher' and status='0' order by student_class,student_name Asc");
		      $num=$search ? mysqli_num_rows($search) : 0;	   
			  }
			  
			  
			 
			  if(isset($_POST['search4']))
			  {
			      if (!empty($_POST['classes']) && is_array($_POST['classes'])) {
			          foreach ($_POST['classes'] as $cItem) {
			              $cTrim = trim((string)$cItem);
			              if ($cTrim !== '' && $cTrim !== '-1') {
			                  $selected_classes[] = $cTrim;
			              }
			          }
			      } elseif (!empty($_POST['class']) && $_POST['class'] !== '-1') {
			          $selected_classes[] = trim((string)$_POST['class']);
			      }

			      if (!empty($selected_classes)) {
			          $escaped_classes = array_map(function($c) use ($con) {
			              return "'" . mysqli_real_escape_string($con, $c) . "'";
			          }, $selected_classes);
			          $inClause = implode(',', $escaped_classes);
			          $sectionPost = (string)($_POST['section'] ?? 'Select Section');

			          if ($sectionPost === "Select Section" || $sectionPost === '') {
			              $search = mysqli_query($con, "select * from student where student_class IN ($inClause) and student_session='".$_SESSION['session']."' and status='0' order by student_class Asc, student_name Asc");
			          } else {
			              $secEsc = mysqli_real_escape_string($con, $sectionPost);
			              $search = mysqli_query($con, "select * from student where student_class IN ($inClause) and student_section='$secEsc' and student_session='".$_SESSION['session']."' and status='0' order by student_class Asc, student_name Asc");
			          }
			          $num = $search ? mysqli_num_rows($search) : 0;
			      }
			  }
			  
			  
			 if(isset($_POST['search5']))
			  {
			      if (!empty($_POST['classs_multi']) && is_array($_POST['classs_multi'])) {
			          foreach ($_POST['classs_multi'] as $cItem) {
			              $cTrim = trim((string)$cItem);
			              if ($cTrim !== '' && $cTrim !== '-1') {
			                  $selected_classs[] = $cTrim;
			              }
			          }
			      } elseif (!empty($_POST['classs']) && $_POST['classs'] !== '-1') {
			          $selected_classs[] = trim((string)$_POST['classs']);
			      }

			      if (!empty($selected_classs)) {
			          $escaped_classs = array_map(function($c) use ($con) {
			              return "'" . mysqli_real_escape_string($con, $c) . "'";
			          }, $selected_classs);
			          $inClause5 = implode(',', $escaped_classs);
			          $sectionPost = (string)($_POST['section'] ?? 'Select Section');

			          if ($sectionPost === "Select Section" || $sectionPost === '') {
			              $search = mysqli_query($con, "select * from student where class IN ($inClause5) and student_session='".$_SESSION['session']."' and status='0' and school_type='Higher' order by student_class Asc, student_name Asc");
			          } else {
			              $secEsc = mysqli_real_escape_string($con, $sectionPost);
			              $search = mysqli_query($con, "select * from student where class IN ($inClause5) and student_section='$secEsc' and student_session='".$_SESSION['session']."' and status='0' and school_type='Higher' order by student_class Asc, student_name Asc");
			          }
			          $num = $search ? mysqli_num_rows($search) : 0;
			      }
			  }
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
:-ms-input-placeholder 
{
  color:    #000;
}


    .form-style-2-heading{
    font-weight: bold;
    font-style: italic;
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
#div1{ display:none;}
#div2{ display:none;}
</style>
<div class="full_div">
        <br clear="all" />
        <div class="left_sect"><img src="images/Student Detail/home.png" /><a href="./?pageid=student_home">
        <img src="images/buttonGoBack.png"  style="float:right; width:150px; height:60px;"/></a></div>
        <div class="shell">

        <div class="shell_main">
        <div class="enquiry">
        <img src="images/enquiry.png"  style=" float:left; width:60px; height:40px;"/>
        <h2 style="float:left; margin-left:10px; text-transform:uppercase; color:#006633; font-size:20px; margin-top:15px;">Student ID Card Details</h2>
        </div>
        <div class="col_4">
         <div style="font-size:20px; color:#990000; margin:40px 0px 0px 20px; border:#FF0000 0px solid	">
		 Total Student:<?php echo $maxrow['count(student_id)']; ?>, | Higher Student: <?php echo $maxrowh['count(student_id)']; ?> , | Middle Student: <?php echo $maxrowm['count(student_id)']; ?>
		 
		 
		 </div>
							
		
				    
	    <form method="post" name="myForm" action="#" enctype="multipart/form-data"  onsubmit="return(validate());">
        <br><br>
        <div class="box-head" style="width:1127px">
	    <a style=" border-radius:5px; padding:5 5 5 5 ;color:#FFFFFF;font-size:16px" href="<?php echo $var."pro_detail"."&&divid=4"; ?>">Search Student By Class/Section</a>
		&nbsp;||&nbsp;
		<a style=" border-radius:5px; padding:5 5 5 5 ;color:#FFFFFF;font-size:16px" href="<?php echo $var."pro_detail"."&&divid=5"; ?>">Search Student By Class</a>
		&nbsp;||&nbsp;
		<a style=" border-radius:5px; padding:5 5 5 5 ;color:#FFFFFF;font-size:16px" href="<?php echo $var."pro_detail"."&&divid=2"; ?>">Search Student By Name</a>
		&nbsp;||&nbsp;
		<a style=" border-radius:5px; padding:5 5 5 5 ;color:#FFFFFF;font-size:16px" href="<?php echo $var."pro_detail"."&&divid=6"; ?>">Search By Session</a>
		</div>				
     
	  <?php
		//student by scholar Id
	    if((!empty($_GET['divid'])) && ($_GET['divid']==2))
		{
	    ?>
        <div style="border: solid #000 0px; width:500; margin-left:30px; border-radius:5px; margin-top:7px;">
        <table style="margin:30px 0px 0px 0px; font-size:14px; width:390px">
         <tr>
         <td>Student Name<span class="textfieldRequiredMsg"></span></td>
        
          <td><input type="text" name="studentname"></td>
			
           <td><input type="submit" name="search3" value="Submit" style="width:80px"></td>   
		  </tr>
        </table>
		
		
		<br>
        </div>
       <?php
		 }
		?>
	 
	 
	 
	  
	  <?php
		//student by scholar Id
	    if((!empty($_GET['divid'])) && ($_GET['divid']==6))
		{
	    ?>
        <div style="border: solid #000 0px; width:500; margin-left:30px; border-radius:5px; margin-top:7px;">
        <table style="margin:30px 0px 0px 0px; font-size:14px; width:390px">
         <tr>
         <td>Session Wise<span class="textfieldRequiredMsg"></span></td>
        
          <td><input type="text" name="ses" value="<?php echo $_SESSION['session'];?>"></td>
			
           <td><input type="submit" name="search33" value="Submit" style="width:80px"></td>   
		  </tr>
        </table>
		
		
		<br>
        </div>
       <?php
		 }
		?>
	 
	 
	 
         <?php
		 //student by Class/Section (Multiple Class Select)
	     if((!empty($_GET['divid'])) && ($_GET['divid']==4))
		 {
	     ?>
         <div style="border: solid #000 0px; width:750px; margin-left:30px; border-radius:5px; margin-top:7px;">
         <table style="margin:20px 0px 0px 40px; font-size:14px; width:680px">
         <tr>
         <td style="vertical-align:top; padding-top:8px; width:70px;">Class(es)<span class="textfieldRequiredMsg"></span></td>
         <?php
         $class=mysqli_query($con,"select distinct(class) from class where school='".$_SESSION['uid']."' order by class Asc");
		 ?>
         <td style="vertical-align:top;">
             <div style="width:210px; max-height:130px; overflow-y:auto; border:solid 3px #c9c9c9; padding:6px; background:#fff; border-radius:4px;">
                 <label style="display:block; font-weight:bold; border-bottom:1px solid #ddd; padding-bottom:4px; margin-bottom:4px; cursor:pointer;">
                     <input type="checkbox" id="selectAllClasses4" onclick="toggleMultiClassCheckboxes('classes[]', this.checked)"> Select All
                 </label>
                 <?php
                 while($rclass=mysqli_fetch_array($class))
                 {
                     $cVal = $rclass['class'];
                     $isChk = in_array($cVal, $selected_classes, true) ? 'checked' : '';
                 ?>
                 <label style="display:block; margin:2px 0; cursor:pointer; font-size:13px;">
                     <input type="checkbox" name="classes[]" value="<?php echo htmlspecialchars($cVal); ?>" <?php echo $isChk; ?> />
                     <?php echo htmlspecialchars($cVal); ?>
                 </label>
                 <?php
                 }
                 ?>
             </div>
         </td>
		 <td style="vertical-align:top; padding-left:15px;">
	<?php
	 $exam="";
	$res_exam=mysqli_query($con,"select * from examination where school='".$_SESSION["uid"]."' and examination_session='".$_SESSION['session']."'")or die(mysqli_error());
	
	  ?>
    <select name="exam" id="exam"  style="width:200px;" class="select">
   <!-- <option>Select Exam</option>-->
    <?php
     while($row_exam=mysqli_fetch_array($res_exam))
	{
	    $exSel = ($selected_exam === $row_exam['examination_name']) ? 'selected' : '';
	?>	
	<option value="<?php echo htmlspecialchars($row_exam['examination_name']); ?>" <?php echo $exSel; ?>><?php echo htmlspecialchars($row_exam["examination_name"]); ?></option>
	<?php
    }
	?>
	
   </select>
		 </td>
		 <!-- <td><div id="txtHint1"></div></td>-->
         <td style="vertical-align:top; padding-left:10px;"><input type="submit" name="search4" value="Submit" style="width:80px"></td>   
		 </tr>
         </table>
		<br>
        </div>
        <?php
		 }
		 ?>
		 
		 <?php
		 //student by Class (Higher - Multiple Class Select)
	     if((!empty($_GET['divid'])) && ($_GET['divid']==5))
		 {
	     ?>
         <div style="border: solid #000 0px; width:750px; margin-left:30px; border-radius:5px; margin-top:7px;">
         <table style="margin:20px 0px 0px 40px; font-size:14px; width:680px">
         <tr>
         <td style="vertical-align:top; padding-top:8px; width:70px;">Class(es)<span class="textfieldRequiredMsg"></span></td>
         <?php
         $class=mysqli_query($con,"select distinct(class) from cla where school='".$_SESSION['uid']."' order by class Asc");
		 ?>
         <td style="vertical-align:top;">
             <div style="width:210px; max-height:130px; overflow-y:auto; border:solid 3px #c9c9c9; padding:6px; background:#fff; border-radius:4px;">
                 <label style="display:block; font-weight:bold; border-bottom:1px solid #ddd; padding-bottom:4px; margin-bottom:4px; cursor:pointer;">
                     <input type="checkbox" id="selectAllClasses5" onclick="toggleMultiClassCheckboxes('classs_multi[]', this.checked)"> Select All
                 </label>
                 <?php
                 while($rclass=mysqli_fetch_array($class))
                 {
                     $cVal = $rclass['class'];
                     $isChk = in_array($cVal, $selected_classs, true) ? 'checked' : '';
                 ?>
                 <label style="display:block; margin:2px 0; cursor:pointer; font-size:13px;">
                     <input type="checkbox" name="classs_multi[]" value="<?php echo htmlspecialchars($cVal); ?>" <?php echo $isChk; ?> />
                     <?php echo htmlspecialchars($cVal); ?>
                 </label>
                 <?php
                 }
                 ?>
             </div>
         </td>
		 
		 <td style="vertical-align:top; padding-left:15px;">
		<?php
	 $exam="";
	$res_exam=mysqli_query($con,"select * from examination where school='".$_SESSION["uid"]."' and examination_session='".$_SESSION['session']."'")or die(mysqli_error());
	
	  ?>
    <select name="exam" id="exam"  style="width:200px;" class="select">
   <!-- <option>Select Exam</option>-->
    <?php
     while($row_exam=mysqli_fetch_array($res_exam))
	{
	    $exSel = ($selected_exam === $row_exam['examination_name']) ? 'selected' : '';
	?>	
	<option value="<?php echo htmlspecialchars($row_exam['examination_name']); ?>" <?php echo $exSel; ?>><?php echo htmlspecialchars($row_exam["examination_name"]); ?></option>
	<?php
    }
	?>
	
   </select>
		 
		 </td>
		 
		 <!-- <td><div id="txtHint1"></div></td>-->
         <td style="vertical-align:top; padding-left:10px;"><input type="submit" name="search5" value="Submit" style="width:80px"></td>   
		 </tr>
         </table>
		<br>
        </div>
        <?php
		 }
		 ?>
		 
		 
		 
		 
	 <?php
	 if(!empty($selected_classes))
	 {
	     $clsQueryVal = urlencode(implode(',', $selected_classes));
	     $sesQueryVal = urlencode((string)($_SESSION['session'] ?? ''));
	     $examQueryVal = urlencode($selected_exam);
	 ?>	 
	 <a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('id_cards.php?student_class=<?php echo $clsQueryVal."&ses=".$sesQueryVal; ?>')"><input type="button" value="Print ID Card" style="width:125px; position:absolute"></a>
	
	 <a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('admitcard.php?student_class=<?php echo $clsQueryVal."&ses=".$sesQueryVal."&exam=".$examQueryVal; ?>')"><input type="button" value="Print Admit Card" style="width:150px; margin-left:350px; position:absolute"></a>

	 <a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('buscard.php?student_class=<?php echo $clsQueryVal."&ses=".$sesQueryVal; ?>')"><input type="button" value="Print Bus Cards" style="width:150px; margin-left:550px; position:absolute"></a>
	
	 <?php } ?>
	
	 <?php
	 if(!empty($selected_classs))
	 {
	     $clssQueryVal = urlencode(implode(',', $selected_classs));
	     $sesQueryVal = urlencode((string)($_SESSION['session'] ?? ''));
	     $examQueryVal = urlencode($selected_exam);
	 ?>	 
	 <a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('id_cards.php?class=<?php echo $clssQueryVal."&ses=".$sesQueryVal; ?>')"><input type="button" value="Print ID Cards" style="width:125px; position:absolute"></a>
	
	 <a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('admitcard.php?class=<?php echo $clssQueryVal."&ses=".$sesQueryVal."&exam=".$examQueryVal; ?>')"><input type="button" value="Print Admit Cards" style="width:150px; margin-left:350px; position:absolute"></a>
	
    <?php } ?>
	 
		<div class="table" style="border:#006633 30px solid; height:480px; width:1087px;overflow:scroll">
        <table width="100%" border="0" cellspacing="0" cellpadding="0">
	    <tr style="font-weight:bold">
	    <td><input type="checkbox" id="selectAll">All </td>
	     <td>Sr</td>
		<td>Sch. No</td>
	
        <td>Student Name</td>
		<td>Father</td>
		<td>Mother</td>
        <td>Class</td>
		<td>Address</td>
		<td>Contact No</td>
	
        <td>Action</td>
                </tr>
        <?php
        $i=1;
	    if($num>0)
		{
	    while($studrow=mysqli_fetch_array($search))
		{
	    ?>	
        <tr style="color:#335599">
        <td><input type="checkbox" name="ids[]" value="<?php echo $studrow['id']; ?>"></td>
        <td><?php echo $i; ?></td>
	    <td><?php echo $studrow['student_scholar'];?></td>
     
	    <td><?php echo ucwords((string)($studrow['student_name'] ?? ''));?></td>
	    <td><?php echo ucwords((string)($studrow['student_fname'] ?? ''));?></td>
	    <td><?php echo ucwords((string)($studrow['m_name'] ?? ''));?></td>
        <td><?php echo htmlspecialchars((string)($studrow['student_class'] ?? ''));?></td>
		<td><?php echo htmlspecialchars((string)($studrow['student_address'] ?? ''));?></td>
        <td><?php echo htmlspecialchars((string)($studrow['student_contactno'] ?? ''));?></td> 
	    
		
	    <td>
	<a href="javascript:void(0)" style="color:#FF0000" onClick="return popitup('printa.php?id=<?php echo (int)$studrow['id']."&exam=".urlencode($selected_exam); ?>')">
   Print
    </a>
		
	</td> 
        </tr>
    <?php
     $i++;
	 } ?>
	 
	 <tr><td colspan="10">  <input type="button" value="Print ID Cards " id="printcheckbox" style="width:125px;color:#FF0000;"></td> </tr>
    <?php	}
	else
	{
	?>
	<tr>
	   <td><span style="color:#CC0000">No Record</span></td>
	</tr>
	<?php
	}
	?>
</table>
<?php
if(isset($_POST['search4']))
{

?>

		<?php } ?>
 </div>
      
                 
        </form>					
        
     
			   
		</div>
<br clear="all" />
</div>
<br clear="all" />
</div>
</div>

<script>
     function toggleMultiClassCheckboxes(name, checked) {
        const cbs = document.querySelectorAll('input[name="' + name + '"]');
        cbs.forEach(cb => cb.checked = checked);
     }

     function validate() {
        const grp4 = document.querySelectorAll('input[name="classes[]"]');
        if (grp4.length > 0) {
            const any4 = Array.from(grp4).some(cb => cb.checked);
            if (!any4) {
                alert("Please select at least one Class");
                return false;
            }
            return true;
        }
        const grp5 = document.querySelectorAll('input[name="classs_multi[]"]');
        if (grp5.length > 0) {
            const any5 = Array.from(grp5).some(cb => cb.checked);
            if (!any5) {
                alert("Please select at least one Class");
                return false;
            }
            return true;
        }
        return true;
     }

     const selectAllEl = document.getElementById('selectAll');
     if (selectAllEl) {
         selectAllEl.addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('input[name="ids[]"]');
            checkboxes.forEach(cb => cb.checked = this.checked);
         });
     }
  
     const printCheckboxBtn = document.getElementById('printcheckbox');
     if (printCheckboxBtn) {
         printCheckboxBtn.addEventListener('click', function () {
              const checkboxes = document.querySelectorAll('input[name="ids[]"]:checked');
              if (checkboxes.length === 0) {
                alert('Please select at least one student.');
                return;
              }
            
              // Submit the form normally for ID Cards
              let ids = [];
              checkboxes.forEach(cb => ids.push(cb.value));
              const ses = '<?php echo urlencode((string)($_SESSION["session"] ?? "")); ?>';
            
              const url = `selected_id_cards.php?ses=${ses}&ids=${ids.join(",")}`;
              popitup(url);
         });
     }
</script>
	