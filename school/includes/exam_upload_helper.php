<?php
/**
 * Shared database schema, file upload validation, soft-delete, and legacy UI helpers
 * for Examination Admin upload submodules (Upload Paper & Upload Exam Timetable).
 */

if (!function_exists('exam_upload_ensure_tables')) {
    /**
     * Auto-creates the exam_uploaded_papers and exam_timetable_uploads tables if missing.
     *
     * @throws RuntimeException If table creation fails.
     */
    function exam_upload_ensure_tables(mysqli $con): void
    {
        $sqlPapers = "
            CREATE TABLE IF NOT EXISTS `exam_uploaded_papers` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `term` varchar(100) NOT NULL,
                `class_name` varchar(100) NOT NULL,
                `session` varchar(20) NOT NULL,
                `title` varchar(255) NOT NULL,
                `file_path` varchar(255) NOT NULL,
                `original_filename` varchar(255) DEFAULT NULL,
                `file_type` varchar(20) DEFAULT NULL,
                `file_size` int(11) DEFAULT NULL,
                `school` varchar(50) NOT NULL,
                `created_by` varchar(100) DEFAULT NULL,
                `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
                `deleted_at` datetime DEFAULT NULL,
                `deleted_by` varchar(100) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `idx_eup_school_session_del` (`school`, `session`, `is_deleted`),
                KEY `idx_eup_term_class` (`term`, `class_name`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

        $sqlTimetable = "
            CREATE TABLE IF NOT EXISTS `exam_timetable_uploads` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `title` varchar(255) NOT NULL,
                `short_desc` text DEFAULT NULL,
                `file_path` varchar(255) NOT NULL,
                `original_filename` varchar(255) DEFAULT NULL,
                `file_type` varchar(20) DEFAULT NULL,
                `file_size` int(11) DEFAULT NULL,
                `session` varchar(20) NOT NULL,
                `school` varchar(50) NOT NULL,
                `created_by` varchar(100) DEFAULT NULL,
                `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
                `deleted_at` datetime DEFAULT NULL,
                `deleted_by` varchar(100) DEFAULT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `idx_etu_school_session_del` (`school`, `session`, `is_deleted`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

        if (!mysqli_query($con, $sqlPapers)) {
            throw new RuntimeException('Failed to initialize exam_uploaded_papers table: ' . mysqli_error($con));
        }
        if (!mysqli_query($con, $sqlTimetable)) {
            throw new RuntimeException('Failed to initialize exam_timetable_uploads table: ' . mysqli_error($con));
        }
    }
}

if (!function_exists('exam_upload_validate_and_save')) {
    /**
     * Validates an uploaded file and moves it into school/upload/<subDir>/.
     *
     * @return array|null Metadata array when a file is uploaded, or null if optional and omitted.
     * @throws InvalidArgumentException|RuntimeException On validation or storage errors.
     */
    function exam_upload_validate_and_save(
        string $fieldName,
        string $subDir,
        string $prefix,
        bool $required = true,
        int $maxBytes = 10485760
    ): ?array {
        if (!isset($_FILES[$fieldName])) {
            if ($required) {
                throw new InvalidArgumentException('Please select a file to upload.');
            }
            return null;
        }

        $file = $_FILES[$fieldName];
        $errCode = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($errCode === UPLOAD_ERR_NO_FILE) {
            if ($required) {
                throw new InvalidArgumentException('Please select a file to upload.');
            }
            return null;
        }

        $errorMap = [
            UPLOAD_ERR_INI_SIZE   => 'Uploaded file exceeds the server upload_max_filesize limit.',
            UPLOAD_ERR_FORM_SIZE  => 'Uploaded file exceeds the form MAX_FILE_SIZE limit.',
            UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded. Please try again.',
            UPLOAD_ERR_NO_TMP_DIR => 'Server error: missing temporary upload folder.',
            UPLOAD_ERR_CANT_WRITE => 'Server error: failed to write uploaded file to disk.',
            UPLOAD_ERR_EXTENSION  => 'Upload blocked by a PHP extension.',
        ];

        if ($errCode !== UPLOAD_ERR_OK) {
            throw new RuntimeException($errorMap[$errCode] ?? 'Unknown file upload error (code ' . (int)$errCode . ').');
        }

        $tmpName = $file['tmp_name'] ?? '';
        if (empty($tmpName) || !is_uploaded_file($tmpName)) {
            throw new RuntimeException('Invalid uploaded file source.');
        }

        $fileSize = (int)($file['size'] ?? 0);
        if ($fileSize <= 0) {
            throw new InvalidArgumentException('Uploaded file is empty.');
        }
        if ($fileSize > $maxBytes) {
            $maxMb = round($maxBytes / 1048576, 1);
            throw new InvalidArgumentException("File size exceeds the maximum allowed limit of {$maxMb} MB.");
        }

        $origName = basename((string)($file['name'] ?? 'file'));
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new InvalidArgumentException('Invalid file type. Allowed formats: PDF, DOC, DOCX, JPG, JPEG, PNG.');
        }

        if (function_exists('finfo_open')) {
            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = @finfo_file($finfo, $tmpName);
                @finfo_close($finfo);
                $allowedMimes = [
                    'pdf'  => ['application/pdf', 'application/x-pdf'],
                    'doc'  => ['application/msword', 'application/vnd.ms-office', 'application/octet-stream', 'application/x-ole-storage'],
                    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
                    'jpg'  => ['image/jpeg', 'image/pjpeg'],
                    'jpeg' => ['image/jpeg', 'image/pjpeg'],
                    'png'  => ['image/png'],
                ];
                if ($mime && isset($allowedMimes[$ext]) && !in_array($mime, $allowedMimes[$ext], true)) {
                    throw new InvalidArgumentException('File content does not match its extension (' . htmlspecialchars($mime) . ').');
                }
            }
        }

        $subDirClean = trim(str_replace(['..', '\\'], ['', '/'], $subDir), '/');
        $schoolRoot = dirname(__DIR__);
        $targetDir = $schoolRoot . DIRECTORY_SEPARATOR . 'upload' . DIRECTORY_SEPARATOR . $subDirClean;

        if (!is_dir($targetDir) && !@mkdir($targetDir, 0755, true)) {
            throw new RuntimeException('Failed to create upload directory. Please check folder permissions.');
        }

        $uniqueName = $prefix . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetPath = $targetDir . DIRECTORY_SEPARATOR . $uniqueName;

        if (!@move_uploaded_file($tmpName, $targetPath)) {
            throw new RuntimeException('Failed to save the uploaded file on the server.');
        }

        return [
            'file_path'         => 'upload/' . $subDirClean . '/' . $uniqueName,
            'original_filename' => $origName,
            'file_type'         => $ext,
            'file_size'         => $fileSize,
            'abs_path'          => $targetPath,
        ];
    }
}

if (!function_exists('exam_upload_delete_physical_file')) {
    /**
     * Safely removes a physical file stored inside school/upload/ (used for rollback/cleanup).
     */
    function exam_upload_delete_physical_file(?string $relPath): void
    {
        if (empty($relPath)) {
            return;
        }
        $normalized = ltrim(str_replace('\\', '/', $relPath), '/');
        if (strpos($normalized, 'upload/') !== 0 || strpos($normalized, '..') !== false) {
            return;
        }
        $absPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        if (is_file($absPath)) {
            @unlink($absPath);
        }
    }
}

if (!function_exists('exam_upload_soft_delete')) {
    /**
     * Soft-deletes a row in one of the whitelisted exam upload tables.
     *
     * @throws InvalidArgumentException|RuntimeException
     */
    function exam_upload_soft_delete(mysqli $con, string $table, int $id, string $school, string $deletedBy): void
    {
        $allowedTables = ['exam_uploaded_papers', 'exam_timetable_uploads'];
        if (!in_array($table, $allowedTables, true)) {
            throw new InvalidArgumentException('Invalid target table for deletion.');
        }
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid record ID.');
        }

        $stmt = mysqli_prepare(
            $con,
            "UPDATE `{$table}` SET is_deleted = 1, deleted_at = NOW(), deleted_by = ? WHERE id = ? AND school = ? AND is_deleted = 0"
        );
        if (!$stmt) {
            throw new RuntimeException('Database error while preparing delete: ' . mysqli_error($con));
        }

        mysqli_stmt_bind_param($stmt, 'sis', $deletedBy, $id, $school);
        if (!mysqli_stmt_execute($stmt)) {
            $err = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            throw new RuntimeException('Database error while deleting record: ' . $err);
        }
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);

        if ($affected < 1) {
            throw new RuntimeException('Record not found or already deleted.');
        }
    }
}

if (!function_exists('exam_upload_render_legacy_styles')) {
    /**
     * Outputs the legacy add_term.php compatible CSS block for Examination admin pages.
     */
    function exam_upload_render_legacy_styles(): void
    {
        echo <<<'CSS'
<style>
.enquiry{ width:100%; height:45px;background-color:#FFFFFF; margin-top:10px; border:4px #006633 solid;}
.col_4{ width:100%; height:auto; margin-left:2px; background-color:#FFFFFF;float:left; margin-top:10px;-webkit-box-shadow: 0 0 10px rgba(0,0,0, .65);
-moz-box-shadow: 0 0 10px rgba(0,0,0, .65);
box-shadow: 0 0 10px rgba(0,0,0, .65);}
::-webkit-input-placeholder { color:#000; }
:-moz-placeholder { color:#000; }
::-moz-placeholder { color:#000; }
:-ms-input-placeholder { color:#000; }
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
textarea{
    padding: 5px;
    border: solid 5px #c9c9c9;
    box-shadow: inset 0 0 0 1px #707070;
    transition: box-shadow 0.3s, border 0.3s;
    min-height: 60px;
}
input[type="text"]:focus, input[type="text"].focus {
  border: solid 5px #339933;
  background-color:#eaeaea;
}
textarea:focus{border: solid 5px #339933;background-color:#eaeaea;}
input[type=submit], input[type=button], .btn-legacy{
    border: none;
    background: #FF8500;
    color: #fff;
    box-shadow: 1px 1px 4px #DADADA;
    -moz-box-shadow: 1px 1px 4px #DADADA;
    -webkit-box-shadow: 1px 1px 4px #DADADA;
    border-radius: 3px;
    -webkit-border-radius: 3px;
    -moz-border-radius: 3px;
    padding:10px 16px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
}
input[type=submit]:hover, input[type=button]:hover, .btn-legacy:hover{
    background: #EA7B00;
    color: #fff;
}
.table{ width:100%; margin-top:10px; border-collapse:collapse;}
.table th, .table td{ padding:7px 8px; border-bottom:1px solid #ddd;}
</style>
CSS;
    }
}
