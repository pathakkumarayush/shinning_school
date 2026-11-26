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
        exam_upload_soft_delete($con, 'exam_uploaded_papers', $did, $school, $currentUser);
        $msg = 'Question paper deleted successfully.';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

// Load record for Edit
$editId = !empty($_GET['id']) ? intval($_GET['id']) : 0;
$editRow = null;
if (empty($error) && $editId > 0) {
    try {
        $stmt = mysqli_prepare($con, 'SELECT * FROM exam_uploaded_papers WHERE id = ? AND school = ? AND is_deleted = 0 LIMIT 1');
        if (!$stmt) {
            throw new RuntimeException('Failed to prepare edit lookup query.');
        }
        mysqli_stmt_bind_param($stmt, 'is', $editId, $school);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $editRow = mysqli_fetch_assoc($res) ?: null;
        mysqli_stmt_close($stmt);
        if (!$editRow) {
            $error = 'Requested question paper record was not found or has been deleted.';
            $editId = 0;
        }
    } catch (Throwable $e) {
        $error = $e->getMessage();
        $editId = 0;
    }
}

// Handle Add / Update
if (empty($error) && ($_SERVER['REQUEST_METHOD'] === 'POST') && (isset($_POST['add_paper']) || isset($_POST['update_paper']))) {
    $isUpdate = isset($_POST['update_paper']);
    $recordId = $isUpdate ? intval($_POST['record_id'] ?? $editId) : 0;

    $term = trim((string)($_POST['term'] ?? ''));
    $className = trim((string)($_POST['class_name'] ?? ''));
    $sessionVal = trim((string)($_POST['session'] ?? ''));
    $title = trim((string)($_POST['title'] ?? ''));

    $uploadedFile = null;
    try {
        if ($term === '') {
            throw new InvalidArgumentException('Please select a Term.');
        }
        if ($className === '') {
            throw new InvalidArgumentException('Please select a Class.');
        }
        if ($sessionVal === '') {
            throw new InvalidArgumentException('Please select a Session.');
        }
        if ($title === '') {
            throw new InvalidArgumentException('Paper Title is required.');
        }
        if (strlen($title) > 255) {
            throw new InvalidArgumentException('Paper Title cannot exceed 255 characters.');
        }

        // Duplicate check (active records)
        $dupStmt = mysqli_prepare(
            $con,
            'SELECT id FROM exam_uploaded_papers WHERE school = ? AND term = ? AND class_name = ? AND session = ? AND title = ? AND is_deleted = 0 AND id != ? LIMIT 1'
        );
        if (!$dupStmt) {
            throw new RuntimeException('Failed to prepare duplicate check.');
        }
        mysqli_stmt_bind_param($dupStmt, 'sssssi', $school, $term, $className, $sessionVal, $title, $recordId);
        mysqli_stmt_execute($dupStmt);
        $dupRes = mysqli_stmt_get_result($dupStmt);
        $dupExists = (mysqli_num_rows($dupRes) > 0);
        mysqli_stmt_close($dupStmt);

        if ($dupExists) {
            throw new InvalidArgumentException('A question paper with the same Term, Class, Session, and Title already exists.');
        }

        $uploadedFile = exam_upload_validate_and_save('paper_file', 'question_papers', 'qpaper', !$isUpdate);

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
                'UPDATE exam_uploaded_papers SET term = ?, class_name = ?, session = ?, title = ?, file_path = ?, original_filename = ?, file_type = ?, file_size = ? WHERE id = ? AND school = ? AND is_deleted = 0'
            );
            if (!$stmt) {
                throw new RuntimeException('Database prepare failed: ' . mysqli_error($con));
            }
            mysqli_stmt_bind_param($stmt, 'sssssssiis', $term, $className, $sessionVal, $title, $newPath, $newOrig, $newType, $newSize, $recordId, $school);
            if (!mysqli_stmt_execute($stmt)) {
                $dbErr = mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
                throw new RuntimeException('Failed to update question paper: ' . $dbErr);
            }
            mysqli_stmt_close($stmt);
            mysqli_commit($con);

            if ($uploadedFile && !empty($editRow['file_path']) && $editRow['file_path'] !== $uploadedFile['file_path']) {
                exam_upload_delete_physical_file($editRow['file_path']);
            }

            $msg = 'Question paper updated successfully.';
            $editId = 0;
            $editRow = null;
        } else {
            $stmt = mysqli_prepare(
                $con,
                'INSERT INTO exam_uploaded_papers (term, class_name, session, title, file_path, original_filename, file_type, file_size, school, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            if (!$stmt) {
                throw new RuntimeException('Database prepare failed: ' . mysqli_error($con));
            }
            mysqli_stmt_bind_param(
                $stmt,
                'sssssssiss',
                $term,
                $className,
                $sessionVal,
                $title,
                $uploadedFile['file_path'],
                $uploadedFile['original_filename'],
                $uploadedFile['file_type'],
                $uploadedFile['file_size'],
                $school,
                $currentUser
            );
            if (!mysqli_stmt_execute($stmt)) {
                $dbErr = mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
                throw new RuntimeException('Failed to save question paper: ' . $dbErr);
            }
            mysqli_stmt_close($stmt);
            mysqli_commit($con);

            $msg = 'Question paper uploaded successfully.';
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

// Fetch Terms from examinationa
$termsList = [];
$termStmt = mysqli_prepare($con, 'SELECT DISTINCT examination_name FROM examinationa WHERE school = ? AND examination_session = ? ORDER BY examination_id ASC');
if ($termStmt) {
    mysqli_stmt_bind_param($termStmt, 'ss', $school, $currentSession);
    mysqli_stmt_execute($termStmt);
    $termRes = mysqli_stmt_get_result($termStmt);
    while ($tr = mysqli_fetch_assoc($termRes)) {
        if (!empty($tr['examination_name'])) {
            $termsList[] = $tr['examination_name'];
        }
    }
    mysqli_stmt_close($termStmt);
}
if (empty($termsList)) {
    $termFallback = mysqli_prepare($con, 'SELECT DISTINCT examination_name FROM examinationa WHERE school = ? ORDER BY examination_name ASC');
    if ($termFallback) {
        mysqli_stmt_bind_param($termFallback, 's', $school);
        mysqli_stmt_execute($termFallback);
        $tfRes = mysqli_stmt_get_result($termFallback);
        while ($tr = mysqli_fetch_assoc($tfRes)) {
            if (!empty($tr['examination_name'])) {
                $termsList[] = $tr['examination_name'];
            }
        }
        mysqli_stmt_close($termFallback);
    }
}

// Fetch Classes
$classList = [];
$clsStmt = mysqli_prepare($con, 'SELECT DISTINCT class FROM class WHERE school = ? ORDER BY class ASC');
if ($clsStmt) {
    mysqli_stmt_bind_param($clsStmt, 's', $school);
    mysqli_stmt_execute($clsStmt);
    $clsRes = mysqli_stmt_get_result($clsStmt);
    while ($cr = mysqli_fetch_assoc($clsRes)) {
        if (!empty($cr['class'])) {
            $classList[] = $cr['class'];
        }
    }
    mysqli_stmt_close($clsStmt);
}

// Fetch Session options
$sessionOptions = [];
for ($y = 2020; $y <= 2030; $y++) {
    $sessionOptions[] = $y . '-' . ($y + 1);
}
if (!in_array($currentSession, $sessionOptions, true)) {
    $sessionOptions[] = $currentSession;
}

// Fetch uploaded papers (non-deleted)
$papers = [];
$listStmt = mysqli_prepare($con, 'SELECT * FROM exam_uploaded_papers WHERE school = ? AND is_deleted = 0 ORDER BY id DESC');
if ($listStmt) {
    mysqli_stmt_bind_param($listStmt, 's', $school);
    mysqli_stmt_execute($listStmt);
    $listRes = mysqli_stmt_get_result($listStmt);
    while ($row = mysqli_fetch_assoc($listRes)) {
        $papers[] = $row;
    }
    mysqli_stmt_close($listStmt);
}

$formTerm = $editRow['term'] ?? ($_POST['term'] ?? '');
$formClass = $editRow['class_name'] ?? ($_POST['class_name'] ?? '');
$formSession = $editRow['session'] ?? ($_POST['session'] ?? $currentSession);
$formTitle = $editRow['title'] ?? ($_POST['title'] ?? '');

exam_upload_render_legacy_styles();
?>

<script type="text/javascript">
function validateUploadPaperForm() {
    var form = document.uploadPaperForm;
    if (!form.term.value) {
        alert("Please select Term.");
        form.term.focus();
        return false;
    }
    if (!form.class_name.value) {
        alert("Please select Class.");
        form.class_name.focus();
        return false;
    }
    if (!form.session.value) {
        alert("Please select Session.");
        form.session.focus();
        return false;
    }
    if (!form.title.value.trim()) {
        alert("Please enter Paper Title.");
        form.title.focus();
        return false;
    }
    <?php if (!$editRow): ?>
    if (!form.paper_file.value) {
        alert("Please select a Question Paper file.");
        form.paper_file.focus();
        return false;
    }
    <?php endif; ?>
    return true;
}

function confirmPaperDelete() {
    return confirm("Do you want to delete this Question Paper?");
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
        <a href="./?pageid=exam_home">Examination</a> &gt;&gt; Admin &gt;&gt; Upload Paper
    </h2>
</div>

<div class="col_4" style="margin-top:0px;">

<?php if (!empty($error)): ?>
    <div class="error" style="width:90%;"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<?php if (!empty($msg)): ?>
    <div class="success" style="width:90%;"><?php echo htmlspecialchars($msg); ?></div>
<?php endif; ?>

<form action="./?pageid=upload_paper<?php echo $editRow ? '&id=' . (int)$editRow['id'] : ''; ?>" method="post" name="uploadPaperForm" enctype="multipart/form-data" onsubmit="return validateUploadPaperForm();">
    <?php if ($editRow): ?>
        <input type="hidden" name="record_id" value="<?php echo (int)$editRow['id']; ?>" />
    <?php endif; ?>
    <table cellspacing="10" style="font-size:14px; margin:10px;">
        <tr>
            <td>School :</td>
            <td><input type="text" value="<?php echo htmlspecialchars($school); ?>" readonly style="width:240px;" /></td>
        </tr>
        <tr>
            <td>Term :<label style="color:#FF0000">*</label></td>
            <td>
                <select name="term" class="select" style="width:255px;" required>
                    <option value="">Select Term</option>
                    <?php foreach ($termsList as $tName): ?>
                        <option value="<?php echo htmlspecialchars($tName); ?>" <?php echo ($formTerm === $tName) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($tName); ?>
                        </option>
                    <?php endforeach; ?>
                    <?php if ($formTerm !== '' && !in_array($formTerm, $termsList, true)): ?>
                        <option value="<?php echo htmlspecialchars($formTerm); ?>" selected><?php echo htmlspecialchars($formTerm); ?></option>
                    <?php endif; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Class :<label style="color:#FF0000">*</label></td>
            <td>
                <select name="class_name" class="select" style="width:255px;" required>
                    <option value="">Select Class</option>
                    <?php foreach ($classList as $cName): ?>
                        <option value="<?php echo htmlspecialchars($cName); ?>" <?php echo ($formClass === $cName) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cName); ?>
                        </option>
                    <?php endforeach; ?>
                    <?php if ($formClass !== '' && !in_array($formClass, $classList, true)): ?>
                        <option value="<?php echo htmlspecialchars($formClass); ?>" selected><?php echo htmlspecialchars($formClass); ?></option>
                    <?php endif; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Session :<label style="color:#FF0000">*</label></td>
            <td>
                <select name="session" class="select" style="width:255px;" required>
                    <option value="">Select Session</option>
                    <?php foreach ($sessionOptions as $sesOpt): ?>
                        <option value="<?php echo htmlspecialchars($sesOpt); ?>" <?php echo ($formSession === $sesOpt) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($sesOpt); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td>Title :<label style="color:#FF0000">*</label></td>
            <td>
                <input type="text" name="title" value="<?php echo htmlspecialchars($formTitle); ?>" placeholder="Enter Question Paper Title" maxlength="255" style="width:320px;" required />
            </td>
        </tr>
        <tr>
            <td>Question Paper File :<?php if (!$editRow): ?><label style="color:#FF0000">*</label><?php endif; ?></td>
            <td>
                <input type="file" name="paper_file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" <?php echo $editRow ? '' : 'required'; ?> />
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
                    <input type="submit" name="update_paper" value="Update Paper" />
                    <a href="./?pageid=upload_paper" class="btn-legacy" style="background:#64748b; margin-left:8px;">Cancel</a>
                <?php else: ?>
                    <input type="submit" name="add_paper" value="Upload Paper" />
                <?php endif; ?>
            </td>
        </tr>
    </table>
</form>

<div class="box-head">
    <h2 class="left">Uploaded Question Papers</h2>
</div>

<div class="table" style="max-height:320px; overflow:auto;">
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <th bgcolor="#6699FF"><b style="color:#000">Sr.No</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Term</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Class</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Session</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Title</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Question Paper</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Edit</b></th>
            <th bgcolor="#6699FF"><b style="color:#000">Delete</b></th>
        </tr>
        <?php if (empty($papers)): ?>
            <tr>
                <td colspan="8" align="center" style="color:#666; padding:15px;">No question papers uploaded yet.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($papers as $idx => $p): ?>
                <tr>
                    <td align="center"><?php echo $idx + 1; ?></td>
                    <td align="center"><?php echo htmlspecialchars($p['term']); ?></td>
                    <td align="center"><?php echo htmlspecialchars($p['class_name']); ?></td>
                    <td align="center"><?php echo htmlspecialchars($p['session']); ?></td>
                    <td><?php echo htmlspecialchars($p['title']); ?></td>
                    <td align="center">
                        <a href="<?php echo htmlspecialchars($p['file_path']); ?>" target="_blank" style="color:#006633; font-weight:bold;">
                            View File (<?php echo strtoupper(htmlspecialchars($p['file_type'] ?: 'FILE')); ?>)
                        </a>
                    </td>
                    <td align="center">
                        <a href="./?pageid=upload_paper&id=<?php echo (int)$p['id']; ?>" style="color:#0284c7; text-decoration:none; font-weight:bold;">Edit</a>
                    </td>
                    <td align="center">
                        <a href="./?pageid=upload_paper&did=<?php echo (int)$p['id']; ?>" onclick="return confirmPaperDelete();" style="color:#cc0000; text-decoration:none; font-weight:bold;">Delete</a>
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
