<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uploaded Documents</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Uploaded Documents</h1>
        <p><a href="index.html">Upload New Document</a></p>
        <ul class="document-list">
            <?php
            include 'db_connect.php';

            $sql = "SELECT id, name, file_path, uploaded_on FROM documents ORDER BY uploaded_on DESC";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<li><a href='" . $row["file_path"] . "' target='_blank'>" . $row["name"] . "</a><span>Uploaded on: " . $row["uploaded_on"] . "</span></li>";
                }
            } else {
                echo "<li>No documents uploaded yet.</li>";
            }
            $conn->close();
            ?>
        </ul>
    </div>
</body>
</html>
