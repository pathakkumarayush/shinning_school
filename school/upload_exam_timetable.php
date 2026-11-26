<?php
require_once __DIR__ . '/includes/exam_upload_helper.php';

if (!isset($_SESSION['uid'])) {
    echo "<script>window.location='../index.php';</script>";
    exit;
}

$school = (string)$_SESSION['uid'];
$currentSession = (string)($_SESSION['session'] ?? '2026-2027');
$currentUser = (string)($_SESSION['userid'] ?? $school);

$error = '';
$msg = '';

try {
    exam_upload_ensure_tables($con);
} catch (Throwable $e) {
    $error = $e->getMessage();
}

// Soft Delete
if (empty($error) && !empty($_GET['did'])) {
    try {
        $did = intval($_GET['did']);
        exam_upload_soft_delete($con, 'exam_timetable_uploads', $did, $school, $currentUser);
        $msg = 'Exam timetable deleted successfully.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

// Load record for Edit
$editId = !empty($_GET['id']) ? intval($_GET['id']) : 0;
$editRow = null;
if (empty($error) && $editId > 0) {
    try {
        $stmt = mysqli_prepare($con, 'SELECT * FROM exam_timetable_uploads WHERE id = ? AND school = ? AND is_deleted = 0 LIMIT 1');
        if (!$stmt) {
            throw new RuntimeException('Failed to prepare edit lookup query.');
        }
        mysqli_stmt_bind_param($stmt, 'is', $editId, $school);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $editRow = mysqli_fetch_assoc($res) ?: null;
        mysqli_stmt_close($stmt);
        if (!$editRow) {
            $error = 'Requested exam timetable record was not found or has been deleted.';
            $editId = 0;
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $editId = 0;
    }
}

// Handle Add / Update
if (empty($error) && ($_SERVER['REQUEST_METHOD'] === 'POST') && (isset($_POST['add_timetable']) || isset($_POST['update_timetable']))) {
    $isUpdate = isset($_POST['update_timetable']);
    $recordId = $isUpdate ? intval($_POST['record_id'] ?? $editId) : 0;

    $title = trim((string)($_POST['title'] ?? ''));
    $shortDesc = trim((string)($_POST['short_desc'] ?? ''));

    $uploadedFile = null;
    try {
        if ($title === '') {
            throw new InvalidArgumentException('Timetable Title is required.');
        }
        if (strlen($title) > 255) {
            throw new InvalidArgumentException('Timetable Title cannot exceed 255 characters.');
        }
        if (strlen($shortDesc) > 1000) {
            throw new InvalidArgumentException('Short Description cannot exceed 1000 characters.');
        }

        // Duplicate active title check within school & session
        $dupStmt = mysqli_prepare(
            $con,
            'SELECT id FROM exam_timetable_uploads WHERE school = ? AND session = ? AND title = ? AND is_deleted = 0 AND id != ? LIMIT 1'
        );
        if (!$dupStmt) {
            throw new RuntimeException('Failed to prepare duplicate check.');
        }
        mysqli_stmt_bind_param($dupStmt, 'sssi', $school, $currentSession, $title, $recordId);
        mysqli_stmt_execute($dupStmt);
        $dupRes = mysqli_stmt_get_result($dupStmt);
        $dupExists = (mysqli_num_rows($dupRes) > 0);
        mysqli_stmt_close($dupStmt);

        if ($dupExists) {
            throw new InvalidArgumentException('An exam timetable with this Title already exists for the current session.');
        }

        $uploadedFile = exam_upload_validate_and_save('timetable_file', 'exam_timetables', 'timetable', !$isUpdate);

        mysqli_begin_transaction($con);

        if ($isUpdate) {
            if ($recordId <= 0 || !$editRow) {
                throw new InvalidArgumentException('Invalid record selected for update.');
            }
            $newPath = $uploadedFile ? $uploadedFile['file_path'] : $editRow['file_path'];
            $newOrig = $uploadedFile ? $uploadedFile['original_filename'] : $editRow['original_filename'];
            $newType = $uploadedFile ? $uploadedFile['file_type'] : $editRow['file_type'];
            $newSize = $uploadedFile ? $uploadedFile['file_size'] : (int)$editRow['file_size'];

            $stmt = mysqli_prepare(
                $con,
                'UPDATE exam_timetable_uploads SET title = ?, short_desc = ?, file_path = ?, original_filename = ?, file_type = ?, file_size = ? WHERE id = ? AND school = ? AND is_deleted = 0'
            );
            if (!$stmt) {
                throw new RuntimeException('Database prepare failed: ' . mysqli_error($con));
            }
            mysqli_stmt_bind_param($stmt, 'sssssiis', $title, $shortDesc, $newPath, $newOrig, $newType, $newSize, $recordId, $school);
            if (!mysqli_stmt_execute($stmt)) {
                $dbErr = mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
                throw new RuntimeException('Failed to update exam timetable: ' . $dbErr);
            }
            mysqli_stmt_close($stmt);
            mysqli_commit($con);

            if ($uploadedFile && !empty($editRow['file_path']) && $editRow['file_path'] !== $uploadedFile['file_path']) {
                exam_upload_delete_physical_file($editRow['file_path']);
            }

            $msg = 'Exam timetable updated successfully.';
            $editId = 0;
            $editRow = null;
        } else {
            $stmt = mysqli_prepare(
                $con,
                'INSERT INTO exam_timetable_uploads (title, short_desc, file_path, original_filename, file_type, file_size, session, school, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            if (!$stmt) {
                throw new RuntimeException('Database prepare failed: ' . mysqli_error($con));
            }
            mysqli_stmt_bind_param(
                $stmt,
                'sssssisss',
                $title,
                $shortDesc,
                $uploadedFile['file_path'],
                $uploadedFile['original_filename'],
                $uploadedFile['file_type'],
                $uploadedFile['file_size'],
                $currentSession,
                $school,
                $currentUser
            );
            if (!mysqli_stmt_execute($stmt)) {
                $dbErr = mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
                throw new RuntimeException('Failed to save exam timetable: ' . $dbErr);
            }
            mysqli_stmt_close($stmt);
            mysqli_commit($con);

            $msg = 'Exam timetable uploaded successfully.';
            $_POST = [];
        }
    } catch (Throwable $e) {
        @mysqli_rollback($con);
        if ($uploadedFile && !empty($uploadedFile['file_path'])) {
            exam_upload_delete_physical_file($uploadedFile['file_path']);
        }
        $error = $e->getMessage();
    }
}

// Fetch active timetables
$timetables = [];
$listStmt = mysqli_prepare($con, 'SELECT * FROM exam_timetable_uploads WHERE school = ? AND is_deleted = 0 ORDER BY id DESC');
if ($listStmt) {
    mysqli_stmt_bind_param($listStmt, 's', $school);
    mysqli_stmt_execute($listStmt);
    $listRes = mysqli_stmt_get_result($listStmt);
    while ($row = mysqli_fetch_assoc($listRes)) {
        $timetables[] = $row;
    }
    mysqli_stmt_close($listStmt);
}

$formTitle = $editRow['title'] ?? ($_POST['title'] ?? '');
$formShortDesc = $editRow['short_desc'] ?? ($_POST['short_desc'] ?? '');

exam_upload_render_legacy_styles();
?>

<script type="text/javascript">
function validateTimetableForm() {
    var form = document.uploadTimetableForm;
    if (!form.title.value.trim()) {
        alert("Please enter Title.");
        form.title.focus();
        return false;
    }
    <?php if (!$editRow): ?>
    if (!form.timetable_file.value) {
        alert("Please select an Exam Timetable file.");
        form.timetable_file.focus();
        return false;
    }
    <?php endif; ?>
    return true;
}

function confirmTimetableDelete() {
    return confirm("Do you want to delete this Exam Timetable?");
}
</script>

<div class="full_div">
<br clear="all" />
<div class="left_sect">
    <img src="images/Examination/exa.png" />
    <a href="./?pageid=exam_home"><img src="images/buttonGoBack.png" style="float:right; width:150px; height:60px;" /></a>
</div>
<div class="shell">
<div class="shell_main">
<div class="enquiry">
    <img src="images/exa.png" style="float:left; width:40px; margin-left:3px; margin-top:3px; height:40px;" />
    <h2 style="float:left; margin-left:10px; text-transform:uppercase; color:#006633; font-size:20px; margin-top:15px;">
        <a href="./?pageid=exam_home">Examination</a> &gt;&gt; Admin &gt;&gt; Upload Exam Timetable
    </h2>
</div>

<div class="col_4" style="margin-top:0px;">

<?php if (!empty($error)): ?>
    <div class="error" style="width:90%;"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (!empty($msg)): ?>
    <div class="success" style="width:90%;"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<form action="./?pageid=upload_exam_timetable<?php echo $editRow ? '&id=' . (int)$editRow['id'] : ''; ?>" method="post" name="uploadTimetableForm" enctype="multipart/form-data" onsubmit="return validateTimetableForm();">
    <?php if ($editRow): ?>
        <input type="hidden" name="record_id" value="<?php echo (int)$editRow['id']; ?>" />
    <?php endif; ?>
    <table cellspacing="10" style="font-size:14px; margin:10px;">
        <tr>
            <td>School :</td>
            <td><input type="text" value="<?php echo htmlspecialchars($school); ?>" readonly style="width:240px;" /></td>
        </tr>
        <tr>
            <td>Title :<label style="color:#FF0000">*</label></td>
            <td>
                <input type="text" name="title" value="<?php echo htmlspecialchars($formTitle); ?>" placeholder="Enter Exam Timetable Title" maxlength="255" style="width:320px;" required />
            </td>
        </tr>
        <tr>
            <td style="vertical-align:top; padding-top:8px;">Short Description :</td>
            <td>
                <textarea name="short_desc" rows="3" placeholder="Enter short description (optional)" maxlength="1000" style="width:320px;"><?php echo htmlspecialchars($formShortDesc); ?></textarea>
            </td>
        </tr>
        <tr>
            <td>File Upload :<?php if (!$editRow): ?><label style="color:#FF0000">*</label><?php endif; ?></td>
            <td>
                <input type="file" name="timetable_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" <?php echo $editRow ? '' : 'required'; ?> />
                <div style="font-size:11px; color:#555; margin-top:4px;">Allowed: PDF, DOC, DOCX, JPG, PNG (Max 10 MB)</div>
                <?php if ($editRow && !empty($editRow['file_path'])): ?>
                    <div style="margin-top:6px; font-size:12px;">
                        Current File:
                        <a href="<?php echo htmlspecialchars($editRow['file_path']); ?>" target="_blank" style="color:#006633; font-weight:bold;">
                            <?php echo htmlspecialchars($editRow['original_filename'] ?: basename($editRow['file_path'])); ?>
                        </a>
                        <span style="color:#666;">(Leave empty to keep current file)</span>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <?php if ($editRow): ?>
                    <input type="submit" name="update_timetable" value="Update Timetable" />
                    <a href="./?pageid=upload_exam_timetable" class="btn-legacy" style="background:#64748b; margin-left:8px;">Cancel</a>
                <?php else: ?>
                    <input type="submit" name="add_timetable" value="Upload Timetable" />
                <?php endif; ?>
            </td>
        </tr>
    </table>
</form>

<div class="box-head">
    <h2 class="left">Uploaded Exam Timetables</h2>
</div>

<div class="table" style="max-height:320px; overflow:auto;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <th bgcolor="#6699FF"><b style="color:#000">Sr.No</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Title</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Short Description</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Session</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">File</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Edit</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Delete</b></th>
        </tr>
        <?php if (empty($timetables)): ?>
            <tr>
                <td colspan="7" align="center" style="color:#666; padding:15px;">No exam timetables uploaded yet.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($timetables as $idx => $tt): ?>
                <tr>
                    <td align="center"><?php echo $idx + 1; ?></td>
                    <td><?php echo htmlspecialchars($tt['title']); ?></td>
                    <td><?php echo nl2br(htmlspecialchars($tt['short_desc'] ?? '')); ?></td>
                    <td align="center"><?php echo htmlspecialchars($tt['session']); ?></td>
                    <td align="center">
                        <a href="<?php echo htmlspecialchars($tt['file_path']); ?>" target="_blank" style="color:#006633; font-weight:bold;">
                            View File (<?php echo strtoupper(htmlspecialchars($tt['file_type'] ?: 'FILE')); ?>)
                        </a>
                    </td>
                    <td align="center">
                        <a href="./?pageid=upload_exam_timetable&id=<?php echo (int)$tt['id']; ?>" style="color:#0284c7; text-decoration:none; font-weight:bold;">Edit</a>
                    </td>
                    <td align="center">
                        <a href="./?pageid=upload_exam_timetable&did=<?php echo (int)$tt['id']; ?>" onclick="return confirmTimetableDelete();" style="color:#cc0000; text-decoration:none; font-weight:bold;">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

</div>
</div>
<br clear="all" />
</div>
<br clear="all" />
</div>
</div>
