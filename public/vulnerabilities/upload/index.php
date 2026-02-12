<?php
require_once '../../../config/config.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>File Upload</h2>

    <p>Upload an image file.</p>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="uploaded_file" required><br><br>
        <button type="submit">Upload</button>
    </form>

    <hr>

    <?php

    $level = security_level();
    $upload_dir = '../../uploads/';
    $web_path_prefix = '/uploads/'; // URL path
    $filesystem_base = realpath(__DIR__ . '/../../uploads');


    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploaded_file'])) {

        $file = $_FILES['uploaded_file'];
        $filename = basename($file['name']);
        $tmp_path = $file['tmp_name'];
        $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if ($level === 'low') {

            // LOW: No validation
            $destination = $upload_dir . $filename;

            if (move_uploaded_file($tmp_path, $destination)) {
                $full_path = realpath($destination);
                $web_url = $web_path_prefix . $filename;

                echo "<p style='color:green;'>File uploaded successfully.</p>";
                echo "<p><strong>Filesystem Path:</strong> $full_path</p>";
                echo "<p><strong>Access URL:</strong> <a href='$web_url' target='_blank'>$web_url</a></p>";
            }
        } elseif ($level === 'medium') {

            // MEDIUM: Check extension only
            $allowed = ['jpg', 'jpeg', 'png'];

            if (in_array($file_ext, $allowed)) {

                $destination = $upload_dir . $filename;

                if (move_uploaded_file($tmp_path, $destination)) {

                    $full_path = realpath($destination);
                    $web_url = $web_path_prefix . $filename;

                    echo "<p style='color:green;'>File uploaded successfully.</p>";
                    echo "<p><strong>Filesystem Path:</strong> $full_path</p>";
                    echo "<p><strong>Access URL:</strong> <a href='$web_url' target='_blank'>$web_url</a></p>";
                }
            } else {
                echo "<p style='color:red;'>Invalid file type.</p>";
            }
        } elseif ($level === 'high') {

            // HIGH: Check extension + MIME type
            $allowed = ['jpg', 'jpeg', 'png'];
            $mime = mime_content_type($tmp_path);

            if (
                in_array($file_ext, $allowed) &&
                in_array($mime, ['image/jpeg', 'image/png'])
            ) {

                $destination = $upload_dir . $filename;

                if (move_uploaded_file($tmp_path, $destination)) {

                    $full_path = realpath($destination);
                    $web_url = $web_path_prefix . $filename;

                    echo "<p style='color:green;'>File uploaded successfully.</p>";
                    echo "<p><strong>Filesystem Path:</strong> $full_path</p>";
                    echo "<p><strong>Access URL:</strong> <a href='$web_url' target='_blank'>$web_url</a></p>";
                }
            } else {
                echo "<p style='color:red;'>Invalid file.</p>";
            }
        } elseif ($level === 'impossible') {

            // IMPOSSIBLE: Strong validation + random name
            $allowed = ['jpg', 'jpeg', 'png'];
            $mime = mime_content_type($tmp_path);

            if (
                in_array($file_ext, $allowed) &&
                in_array($mime, ['image/jpeg', 'image/png'])
            ) {

                $new_name = bin2hex(random_bytes(16)) . '.' . $file_ext;
                $destination = $upload_dir . $new_name;

                if (move_uploaded_file($tmp_path, $destination)) {

                    $full_path = realpath($destination);
                    $web_url = $web_path_prefix . $new_name;

                    echo "<p style='color:green;'>File uploaded securely.</p>";
                    echo "<p><strong>Filesystem Path:</strong> $full_path</p>";
                    echo "<p><strong>Access URL:</strong> <a href='$web_url' target='_blank'>$web_url</a></p>";
                }
            } else {
                echo "<p style='color:red;'>Invalid file.</p>";
            }
        }
    }
    ?>

</div>

<?php include '../../includes/footer.php'; ?>