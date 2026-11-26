<?php
//ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL)
?>
<!DOCTYPE html> 
<html> 
<head> 
	<!-- Script to print the content of a div -->
	<script> 
		function printDiv() { 
			var divContents = document.getElementById("GFG").innerHTML; 
			var a = window.open('', '', 'height=500, width=500'); 
			a.document.write('<html>'); 
			
			a.document.write(divContents); 
			a.document.write('</body></html>'); 
			a.document.close(); 
			a.print(); 
		} 
	</script> 
</head> 
<body> 
<script type="text/javascript">
  function download_report()
  {
    window.location='exam-report.xls';
    }
		function popitup(url) 
		{
		 newwindow=window.open(url,'name','height=535,width=623');
	     if (window.focus) {newwindow.focus()}
	     return false;
       }
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="jquery.table2excel.js"></script>
 <script src="jquery.printThis.js"></script>
 <script type="text/javascript">
            $(document).ready(function(e) {
               $('button#print_btn').on('click', function(e)  {
                    $('#div_to_print').printThis({title: ''});
               }); 
               //download Excel (supports single and multi-class tables)
               $(document).on('click', '.excel-export-btn, #excel', function(){
                var tblSelector = $(this).data('table') || '#tbl_exm';
                var clsName = $(this).data('cls') || $("#cls").val() || 'Class';
                var file_name = clsName + '__' + $("#exm").val() + '__' + $("#ses").val();
                  $(tblSelector).table2excel({
                    /*exclude: ".noExl",*/
                    name: "Worksheet Name",
                    filename: "Exam-Marks("+file_name+")", //do not include extension
                    fileext: ".xls", // file extension
                  });
                });
               //download Excel
            });
        </script>

<script type="text/javascript">
    function popitup(url) 
    {
     newwindow=window.open(url,'name','height=635,width=723');
       if (window.focus) {newwindow.focus()}
       return false;
       }
</script>
<style>
.inp{ width:60px;}
#div_to_print{ font-size:24px;}
td{ height:40px;}
.po{ width:50px !important;}
</style>
   
  <?php
  $selectedClassIds = [];
  if (isset($_REQUEST['txtclass'])) {
      if (is_array($_REQUEST['txtclass'])) {
          foreach ($_REQUEST['txtclass'] as $cid) {
              $cidInt = intval($cid);
              if ($cidInt > 0) {
                  $selectedClassIds[] = $cidInt;
              }
          }
      } else {
          $cidInt = intval($_REQUEST['txtclass']);
          if ($cidInt > 0) {
              $selectedClassIds[] = $cidInt;
          }
      }
  }
  $selectedClassIds = array_values(array_unique($selectedClassIds));

  $reqExam = trim((string)($_POST['exam'] ?? ($_REQUEST['exam'] ?? '')));
  $reqSession = trim((string)($_REQUEST['session'] ?? ($_SESSION['session'] ?? '')));
  $activeSession = (string)($_SESSION['session'] ?? $reqSession);
  $formValidationError = '';

  if (isset($_POST['submit'])) {
      if ($reqExam === '' || $reqExam === 'Select Exam') {
          $formValidationError = 'Please select an Exam.';
      } elseif (empty($selectedClassIds)) {
          $formValidationError = 'Please select at least one Class.';
      }
  }
  ?>

<div id="divDetail" style="position:absolute; border:1px solid silver; background:#003162; width:95%; padding:5px; display:none; color:#F8F9F3;" onClick="display('divDetail','none');"> 
</div>
<?php
if(!empty($selectedClassIds) && empty($formValidationError)){
    $_SESSION["session1"] = $reqSession;
    $classLabels = [];
    $resolvedClasses = [];
    foreach ($selectedClassIds as $cidVal) {
        $stmtCls = mysqli_prepare($con, "SELECT class_id, class, class_section FROM class WHERE class_id = ? AND school = ? LIMIT 1");
        if ($stmtCls) {
            mysqli_stmt_bind_param($stmtCls, "is", $cidVal, $_SESSION['uid']);
            mysqli_stmt_execute($stmtCls);
            $resCls = mysqli_stmt_get_result($stmtCls);
            if ($rowCls = mysqli_fetch_assoc($resCls)) {
                $resolvedClasses[] = $rowCls;
                $classLabels[] = trim(($rowCls['class'] ?? '') . ($rowCls['class_section'] ?? ''));
            }
            mysqli_stmt_close($stmtCls);
        }
    }
    $headerClassDisplay = !empty($classLabels) ? implode(', ', $classLabels) : 'N/A';
?>
	<img src="images/Examination/exa.png"  style="float:left; width:400px; height:70px; margin-top:100px;"/>
	<div style=" margin-top:170px;width:98.5%;background-color:#FFFFFF; margin-left:10px;box-shadow: 0 0 10px rgba(0,0,0, .65); padding-bottom:20px;">
	 <div style="background-color:#006633; width:100%; line-height:50px; height:50px; margin-top:10px;">
	 <img src="images/exa.png"  style=" float:left; width:40px; margin-left:3px; margin-top:3px; height:40px;"/>
	 <h1 style="margin-left:50px; margin-top:10px; position:absolute;">Show Student Results</h1></div>
	 <a href="./?pageid=sendmsgn" style="color:#FFFFFF;float:right; background-color: #990000; padding:6px; width:100px; font-size:18px; text-align:center; text-decoration:none;">Go-Back</a>
	
	<div id="GFG"> 
	<div style="width:100%;">
	
	<div id="printablediv" style="width:auto;">
	<br />
	<center><h2>Shining Public Hr. Sec. School Raisen (M.P.)</h2></center>
	<center><h2>Class(es):&nbsp; <?php echo htmlspecialchars($headerClassDisplay); ?></h2></center>
	<center><h2 style="margin-top:5px;">Exam:&nbsp; <?php echo htmlspecialchars($reqExam); ?>
	<input type="hidden" id="exm" value="<?php echo htmlspecialchars($reqExam); ?>">&nbsp;&nbsp;Session:&nbsp; <?php echo htmlspecialchars($reqSession); ?></h2>
	<input type="hidden" id="ses" value="<?php echo htmlspecialchars($reqSession); ?>"></center>
	<br />

<?php if (empty($resolvedClasses)): ?>
    <div style="padding:20px; color:#cc0000; font-weight:bold; text-align:center;">No matching classes found for this school.</div>
<?php endif; ?>

<?php
foreach ($resolvedClasses as $clsIndex => $rowclass):
    $clsName = (string)($rowclass['class'] ?? '');
    $clsSec = (string)($rowclass['class_section'] ?? '');
    $examClassKey = $clsName . $clsSec;
    $tblId = ($clsIndex === 0) ? 'tbl_exm' : ('tbl_exm_' . $clsIndex);

    $examEsc = mysqli_real_escape_string($con, $reqExam);
    $sesEsc = mysqli_real_escape_string($con, $activeSession);
    $examClassEsc = mysqli_real_escape_string($con, $examClassKey);
    $clsNameEsc = mysqli_real_escape_string($con, $clsName);
    $clsSecEsc = mysqli_real_escape_string($con, $clsSec);
?>
<div style="margin:15px 10px 30px 10px; border:1px solid #cbd5e1; padding:10px; border-radius:4px;">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px; flex-wrap:wrap; gap:10px;">
        <h3 style="margin:0; color:#006633; font-size:18px;">Class: <?php echo htmlspecialchars($examClassKey); ?></h3>
        <div>
            <a href="javascript:void(0)" style="color:#FF0000;" onClick="return popitup('mrk.php?ses=<?php echo urlencode($reqSession)."&ex=".urlencode($reqExam)."&class=".urlencode($clsName); ?>')">
                <input type="button" value="Print Result (<?php echo htmlspecialchars($examClassKey); ?>)" style="margin-right:8px;" />
            </a>
            <button type="button" class="excel-export-btn" data-table="#<?php echo $tblId; ?>" data-cls="<?php echo htmlspecialchars($examClassKey); ?>" style="font-size:14px; padding:8px 12px; cursor:pointer;">Download Result Excel</button>
        </div>
    </div>

<form method="post" action="" name="myform_<?php echo $clsIndex; ?>">
<table border="1" id="<?php echo $tblId; ?>" style="font-size:14px; width:100%;" cellpadding="0" cellspacing="0">
<tr><th style="width:35px;">No.</th> <th>Roll No</th><th style="width:170px;">Name</th>
    <?php
$cnt = -1;
$p = [];
$tot = [];
$ts = 0.0;

$rest = mysqli_query($con, "select subject,marks from exam where class='$examClassEsc' and examination='$examEsc' and session='$sesEsc'");
if ($rest) {
    while ($row = mysqli_fetch_array($rest)) {
        $cnt++;
        $subLabel = (string)($row['subject'] ?? '');
        $subMarks = (float)($row['marks'] ?? 0);
        echo "<th class='po' style='width:50px;'>" . htmlspecialchars($subLabel) . "<br>[<font color='red'>" . htmlspecialchars((string)($row['marks'] ?? '0')) . "]</th>";
        $p[] = $subLabel;
        $tot[] = $row['marks'];
        $ts += $subMarks;
    }
}

$restt = mysqli_query($con, "select marks from exam where subject='Drawing' and class='$examClassEsc' and examination='$examEsc' and session='$sesEsc'");
$rowt = $restt ? mysqli_fetch_array($restt) : null;
$tsex = isset($rowt['marks']) ? (float)$rowt['marks'] : 0.0;

$resgk = mysqli_query($con, "select marks from exam where subject='G.K.' and class='$examClassEsc' and examination='$examEsc' and session='$sesEsc'");
$rowgk = $resgk ? mysqli_fetch_array($resgk) : null;
$tsgk = isset($rowgk['marks']) ? (float)$rowgk['marks'] : 0.0;

$tk = $ts - $tsex - $tsgk;
if ($tk < 0) {
    $tk = 0.0;
}
?>
<input type="hidden" name="subject" value="<?php echo htmlspecialchars(implode(',', $p)); ?>">
<th style="width:200px;">Total<br />[<span style="color:#FF0000;"><?php echo $tk; ?></span>]</th><th style="width:150px;">Per.%</th><th>Division</th> <th style="width:150px;">Remarks</th></tr>
<?php
$iii = 0;

$res1 = mysqli_query($con, "select student_id,student_name,rno,uid,student_class,student_contactno from student where student_class='$clsNameEsc' and student_section='$clsSecEsc' and student_session='$sesEsc' and status='0' order by student_name Asc");

if ($res1 && mysqli_num_rows($res1) > 0) {
    while ($row1 = mysqli_fetch_array($res1)) {
        $iii++;
        $std_name = (string)($row1["student_name"] ?? '');
        $sid = (string)($row1['student_id'] ?? '');
        $sidEsc = mysqli_real_escape_string($con, $sid);
        $rno = mysqli_query($con, "select rno from roll_no where sid='$sidEsc' and ses='$sesEsc' limit 1");
        $rowno = $rno ? mysqli_fetch_array($rno) : null;
        $r_no = $rowno['rno'] ?? ($row1['rno'] ?? '');
        $std_id = (string)($row1["uid"] ?? '');
        $stdIdEsc = mysqli_real_escape_string($con, $std_id);

        $_SESSION['rclass'] = $row1["student_class"] ?? '';
        $_SESSION['rexam'] = $reqExam;
        $mob = (string)($row1["student_contactno"] ?? '');

        echo "<tr>";
        echo "<td align='center'>" . $iii . "</td>";
        echo "<td class='nm' align='center'>" . htmlspecialchars((string)$r_no) . "</td>";
        echo "<td>" . htmlspecialchars($std_name) . "</td>";

        $row_marks = null;
        for ($i = 0; $i <= $cnt; $i++) {
            $res_marks = mysqli_query($con, "select obtainmarks,total,totalmarks,obtainper,status from marks where student='$stdIdEsc' and exam='$examEsc' and ses='$sesEsc' and subject_suffix=" . intval($i) . " limit 1");
            $row_marks = $res_marks ? mysqli_fetch_array($res_marks) : null;
            $obtVal = (string)($row_marks['obtainmarks'] ?? '');
            echo "<td>";
            echo "<input size='15' maxlength='4' class='inp' type='text' id='txt_" . htmlspecialchars($std_id) . "_" . $i . "' onkeypress='return onlyNumbers();' name='txt_" . htmlspecialchars($std_id) . "_" . $i . "' value='" . htmlspecialchars($obtVal) . "' /></td>";
        }

        if ($row_marks === null) {
            $fallbackMarks = mysqli_query($con, "select total,obtainper from marks where student='$stdIdEsc' and exam='$examEsc' and ses='$sesEsc' limit 1");
            $row_marks = $fallbackMarks ? mysqli_fetch_array($fallbackMarks) : null;
        }

        $gk_marks = mysqli_query($con, "select obtainmarks from marks where student='$stdIdEsc' and exam='$examEsc' and ses='$sesEsc' and subject='G.K.' limit 1");
        $row_gk = $gk_marks ? mysqli_fetch_array($gk_marks) : null;
        $gk = isset($row_gk['obtainmarks']) ? (float)$row_gk['obtainmarks'] : 0.0;

        $rawTotal = isset($row_marks['total']) ? (float)$row_marks['total'] : 0.0;
        $tmk = $rawTotal - $gk;
        ?>
        <td align="center"><?php echo $tmk; ?></td>
        <td align="center">
        <?php
        $pr = substr((string)($row_marks['obtainper'] ?? '0'), 0, 4);
        $getdetail23 = mysqli_query($con, "select status from marks where student='$stdIdEsc' and ses='$sesEsc' and exam='$examEsc' and status='fail' limit 1");
        $rowfeedetail13 = $getdetail23 ? mysqli_fetch_array($getdetail23) : null;
        $rst3 = $rowfeedetail13['status'] ?? '';

        if ($rst3 === 'fail') {
            $pp = '-';
        } else {
            $pp = ($tk > 0 || $rawTotal > 0) ? $pr : '-';
        }
        echo htmlspecialchars((string)$pp);
        ?>
        </td>
        <td>&nbsp;&nbsp;
        <?php
        $p_pct = ($tk > 0) ? ($tmk * 100 / $tk) : 0.0;
        $per = (float)substr((string)$p_pct, 0, 4);

        $getdetail2 = mysqli_query($con, "select status from marks where student='$stdIdEsc' and ses='$sesEsc' and exam='$examEsc' and status='fail' limit 1");
        $rowfeedetail1 = $getdetail2 ? mysqli_fetch_array($getdetail2) : null;
        $rst = $rowfeedetail1['status'] ?? '';

        $asn = '-';
        if ($rst === 'fail') {
            $asn = 'fail';
        } elseif ($tk > 0) {
            if ($per > 59) {
                $asn = 'I';
            } elseif ($per > 44 && $per < 60) {
                $asn = 'II';
            } elseif ($per > 32 && $per < 45) {
                $asn = 'III';
            } else {
                $asn = 'Fail';
            }
        }
        echo htmlspecialchars($asn);
        ?>
        </td>
        <td align="center"></td>
        </tr>
        <?php
    }
} else {
    $colspan = 7 + max(0, $cnt + 1);
    echo "<tr><td colspan='{$colspan}' align='center' style='color:#cc0000; padding:10px;'>No active students found for this class.</td></tr>";
}
?>

</table>
<br>
<br><br><br><br>
<div style="float:left;font-size:18px;">
<span style="margin-left:20px;">Teacher Sign</span>
</div>

<div style="float:left;font-size:18px; margin-left:320px;">
<span style="margin-left:20px;">Exam  Incharge</span><br><br>
</div>

<div style="float:right;font-size:18px;">
<span style="margin-right:20px;">Principal Sign</span>
</div>
<br clear="all"><br clear="all">
</form>
</div>
<?php endforeach; ?>
</div>
</div>
</div>

</div>
<br /></br>
<?php
}
else
{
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
<div class="left_sect"><img src="images/Examination/exa.png" /><a href="./?pageid=exam_home">
<img src="images/buttonGoBack.png"  style="float:right; width:150px; height:60px;"/></a></div>
<div class="shell">
<div class="shell_main">
<div class="enquiry">
<img src="images/exa.png"  style=" float:left; width:40px; margin-left:3px; margin-top:3px; height:40px;"/>
<h2 style="float:left; margin-left:10px; text-transform:uppercase; color:#006633; font-size:20px; margin-top:15px;">
<a href="./?pageid=exam_home">Examination</a> >>View Results</a> </h2>
</div>
<div class="col_4" style="margin-top:0px; min-height:335px;" >	
<?php if (!empty($formValidationError)): ?>
    <div class="error" style="width:320px; margin-left:250px;"><?php echo htmlspecialchars($formValidationError); ?></div>
<?php endif; ?>
    <form action="" method="post" name="searchResultForm" onsubmit="return validateSendmsgnForm();">
	<div  style="border:#FF0000 0px solid; margin-top:30px; width:450px; margin-left:220px">
    <table style="font-size:14px; ">
    
     <tr><th>Session:</th><td>
	 <input type="text" name="session" id="session" value="<?php echo htmlspecialchars((string)($_SESSION['session'] ?? ''));?>" />
</td></tr>

      


      <tr><th>Exam:</th><td>
      <?php
	  	$exam="";
	$res_exam=mysqli_query($con,"select * from examination where school='".$_SESSION["uid"]."' and examination_session='".$_SESSION['session']."'")or die(mysqli_error());
	
	  ?>
      <select name="exam" id="exam"  style="width:220px;" class="select" required>
    <option value="">Select Exam</option>
    <?php
while($row_exam=mysqli_fetch_array($res_exam))
	{
	?>	
		<option value="<?php echo htmlspecialchars($row_exam['examination_name']); ?>" <?php echo ($reqExam === $row_exam['examination_name']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($row_exam["examination_name"]); ?></option>
	<?php
    }
	?>
	
   </select>
   
</td></tr>

<tr><th>Terms:</th><td>
    <?php
	 $exam="";
	$res_exam_term=mysqli_query($con,"select * from examinationa where school='".$_SESSION["uid"]."' and examination_session='".$_SESSION['session']."'")or die(mysqli_error());
	
	  ?>
    <select name="term" id="term"  style="width:220px;" class="select">
    <?php
     while($row_exam_term=mysqli_fetch_array($res_exam_term))
	{
	?>	
	<option value="<?php echo htmlspecialchars($row_exam_term['examination_name']); ?>"><?php echo htmlspecialchars($row_exam_term["examination_name"]); ?></option>
	<?php
    }
	?>
	
   </select>
   
</td></tr>


    <tr><th style="vertical-align:top; padding-top:8px;">Class(es):</th><td>
    <div style="width:210px; max-height:150px; overflow-y:auto; border:solid 3px #c9c9c9; padding:6px; background:#fff; border-radius:4px;">
        <label style="display:block; font-weight:bold; border-bottom:1px solid #ddd; padding-bottom:4px; margin-bottom:4px; cursor:pointer;">
            <input type="checkbox" id="selectAllExamClasses" onclick="toggleSendmsgnClasses(this.checked)" /> Select All
        </label>
	<?php
	$res=mysqli_query($con,"select * from class where school='".mysqli_real_escape_string($con, (string)($_SESSION['uid'] ?? ''))."' order by class asc");
	while($rows=mysqli_fetch_array($res))
	{
	    $cid = (int)$rows["class_id"];
	    $cDisp = trim((string)($rows["class"] ?? '') . (string)($rows["class_section"] ?? ''));
	    $isChecked = in_array($cid, $selectedClassIds, true) ? 'checked' : '';
	 ?>
		<label style="display:block; margin:2px 0; cursor:pointer; font-size:13px;">
			<input type="checkbox" name="txtclass[]" value="<?php echo $cid; ?>" <?php echo $isChecked; ?> />
			<?php echo htmlspecialchars($cDisp); ?>
		</label>
	<?php
	}
	?>
    </div>
    </td></tr>
    <tr>
   <td>&nbsp;</td>
   <td>&nbsp;</td>
</tr>

    <tr><td></td><td><input type="submit" name="submit" value="Search" style="width:150px" /></td></tr>
    </table>
	</div>
    </form>

<script type="text/javascript">
function toggleSendmsgnClasses(checked) {
    var cbs = document.querySelectorAll('input[name="txtclass[]"]');
    cbs.forEach(function(cb) { cb.checked = checked; });
}
function validateSendmsgnForm() {
    var ex = document.getElementById('exam');
    if (!ex || !ex.value) {
        alert('Please select an Exam.');
        return false;
    }
    var cbs = document.querySelectorAll('input[name="txtclass[]"]:checked');
    if (cbs.length === 0) {
        alert('Please select at least one Class.');
        return false;
    }
    return true;
}
</script>
	
	</div>
</div>
<br clear="all" />
</div>
<br clear="all" />
</div>
</div>
<?php } ?>
</body> 

</html>		