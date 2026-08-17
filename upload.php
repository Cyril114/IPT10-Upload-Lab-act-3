<?php

$upload_directory = getcwd() . '/uploads/';
$relative_path = 'uploads/';

if (!is_dir($upload_directory)) {
    mkdir($upload_directory, 0777, true);
}

function handle_upload($field, $upload_directory, $relative_path) {
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $filename = basename($_FILES[$field]['name']);
    $destination = $upload_directory . $filename;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $destination)) {
        return $relative_path . $filename;
    }
    return null;
}

$text_path = handle_upload('text_file', $upload_directory, $relative_path);
$pdf_path = handle_upload('pdf_file', $upload_directory, $relative_path);
$audio_path = handle_upload('audio_file', $upload_directory, $relative_path);
$image_path = handle_upload('image_file', $upload_directory, $relative_path);
$video_path = handle_upload('video_file', $upload_directory, $relative_path);

?>
<html>
<head>
    <meta charset="utf-8">
    <title>Uploaded Files</title>
    <link rel="stylesheet" href="https://assets.ubuntu.com/v1/vanilla-framework-version-4.15.0.min.css" />
</head>
<body style="background-color: pink;">
<div class="u-fixed-width">
    <h4>Uploaded Files</h4>

    <?php if ($text_path): ?>
    <h3>Text File</h3>
    <textarea cols="70" rows="30"><?php echo htmlspecialchars(file_get_contents($upload_directory . basename($text_path))); ?></textarea>
    <?php endif; ?>

    <?php if ($pdf_path): ?>
    <h3>PDF File</h3>
    <embed src="<?php echo $pdf_path; ?>" width="700" height="500" type="application/pdf">
    <?php endif; ?>

    <?php if ($audio_path): ?>
    <h3>Audio File</h3>
    <audio controls>
        <source src="<?php echo $audio_path; ?>" type="audio/mpeg">
    </audio>
    <?php endif; ?>

    <?php if ($image_path): ?>
    <h3>Image File</h3>
    <img src="<?php echo $image_path; ?>" width="400">
    <?php endif; ?>

    <?php if ($video_path): ?>
    <h3>Video File</h3>
    <video width="500" controls>
        <source src="<?php echo $video_path; ?>" type="video/mp4">
    </video>
    <?php endif; ?>

</div>
</body>
</html>
