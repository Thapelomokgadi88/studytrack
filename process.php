<?php
    $moduleName = $_POST['moduleName'];
    $moduleCode = $_POST['moduleCode'];
    $moduleCredits = $_POST['moduleCredits'];
    $class_Hours = $_POST['classHours'];

 


    $conn = new mysqli('localhost', 'root', '', 'media');
    if ($conn->connect_error) {
        die("Connection Failed: " . $conn->connect_error);
    } else {
        $stmt = $conn->prepare("INSERT INTO register1(module_code, module_name, module_credits,class_hours) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $moduleCode, $moduleName, $moduleCredits,$classHours);
        $stmt->execute();
        echo "Updated successfully...";
        $stmt->close();
        $conn->close();
    }
?>
