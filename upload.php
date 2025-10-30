<?php
include 'db_connect.php';

if (isset($_POST['submit'])) {
    $documentName = $_POST['documentName'];

    // File upload path
    $targetDir = "uploads/";
    $fileName = basename($_FILES["documentFile"]["name"]);
    $targetFilePath = $targetDir . uniqid() . "_" . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // Allow certain file formats
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf', 'doc', 'docx', 'txt');
    if (in_array($fileType, $allowTypes)) {
        // Upload file to server
        if (move_uploaded_file($_FILES["documentFile"]["tmp_name"], $targetFilePath)) {
            // Insert image file name into database
            $stmt = $conn->prepare("INSERT INTO documents (name, file_path, uploaded_on) VALUES (?, ?, NOW())");
            $stmt->bind_param("ss", $documentName, $targetFilePath);
            
            if ($stmt->execute()) {
                echo "<script>alert('The document " . $fileName . " has been uploaded successfully.'); window.location.href='index.html';</script>";
            } else {
                echo "<script>alert('File upload failed, please try again.'); window.location.href='index.html';</script>";
            }
            $stmt->close();
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.'); window.location.href='index.html';</script>";
        }
    } else {
        echo "<script>alert('Sorry, only JPG, JPEG, PNG, GIF, PDF, DOC, DOCX, & TXT files are allowed to upload.'); window.location.href='index.html';</script>";
    }
} else {
    echo "<script>window.location.href='index.html';</script>";
}

$conn->close();
?>
