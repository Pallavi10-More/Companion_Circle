<?php
include "db.php"; // Database connection

if (isset($_POST["import"])) {
    $filename = $_FILES["file"]["tmp_name"];

    if ($_FILES["file"]["size"] > 0) {
        $file = fopen($filename, "r");

        // Skip the header row
        fgetcsv($file);

        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            $name = $column[0];  
            $contact = $column[1];  
            $age = $column[2];  
            $address = $column[4];
            $livealone = $column[5];
            $issue = $column[6];
            $issue_name = $column[7];
            $response_date = date("Y-m-d H:i:s", strtotime($column[3]));

            // Insert into MySQL
            $sql = "INSERT INTO register (name, contact, age, address,livealone, issue, issue_name) 
                    VALUES ('$name', '$contact', '$age', '$address', '$livealone', '$issue', '$issue_name')";
            
            $conn->query($sql);
        }

        fclose($file);
        echo "Data imported successfully!";
    } else {
        echo "Invalid file!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Import Google Form Data</title>
</head>
<body>
    <h2>Upload Google Form Data (CSV)</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="file" accept=".csv" required>
        <button type="submit" name="import">Import</button>
    </form>
</body>
</html>
