<?php
if (isset($_GET['fileName'])) {
    $file = basename($_GET['fileName']); // security
    $filepath = $_GET['fileLocation'];

    if (file_exists('.'.$filepath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Content-Length: ' . filesize('.'.$filepath));
        readfile('.'.$filepath);
        exit;
    } else {
        echo "File not found.";
    }
}
?>