<!DOCTYPE html>
<html>
<head>
    <title>Study Tracker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            margin: 0;
            padding: 0;
        }

        h1 {
            background-color: #0074cc;
            color: #fff;
            padding: 10px;
            text-align: center;
        }

        h2 {
            margin-top: 20px;
            color: #0074cc;
        }

        #moduleContainer {
            margin-top: 10px;
        }

        #moduleContainer div {
            background-color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 5px;
            margin: 5px 0;
            border: 1px solid #ccc;
        }

        #remainingHoursContainer {
            margin-top: 20px;
        }

        #remainingHoursContainer div {
            background-color: #fff;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
        }

        button {
            background-color: #0074cc;
            color: #fff;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            cursor: pointer;
        }

        button:hover {
            background-color: #005ea4;
        }
    </style>
</head>
<body>
    <h1>Study Tracker</h1>

    <h2>Add Modules</h2>

    <div id="moduleContainer">
	        <form id="moduleForm">
            <label for="moduleCode">Module Code:</label>
            <input type="text" name="moduleCode" id="moduleCode" placeholder="Module Code">
            <label for="moduleName">Module Name:</label>
            <input type="text" name="moduleName" id="moduleName" placeholder="Module Name">
            <label for="moduleCredits">Number of Credits:</label>
            <input type="number" name="moduleCredits" id="moduleCredits" placeholder="Credits">
            <label for="classHours">Class Hours per Week:</label>
            <input type="number" name="classHours" id="classHours" placeholder="Class Hours">
            <button type="submit">Add Module</button>
			
        </form>
    </div>
	<?php
// Establish a database connection. Replace these details with your actual database credentials.
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "register";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to add modules to the database
function addModules($modules, $conn) {
    $sql = "INSERT INTO modules (code, name, credits, class_hours) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        foreach ($modules as $module) {
            $code = $module['code'];
            $name = $module['name'];
            $credits = $module['credits'];
            $classHours = $module['classHours'];
            $stmt->bind_param("ssii", $code, $name, $credits, $classHours);
            $stmt->execute();
        }
        $stmt->close();
    } else {
        echo "Error preparing the statement: " . $conn->error;
    }
}

// Function to record study hours in the database
function recordStudyHours($moduleID, $date, $hours, $conn) {
    $sql = "INSERT INTO study_hours (module_id, date, hours) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("iss", $moduleID, $date, $hours);
        $stmt->execute();
        $stmt->close();
    } else {
        echo "Error preparing the statement: " . $conn->error;
    }
}

// Handle POST requests for adding modules
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'addModules') {
    $modules = $_POST['modules'];
    addModules($modules, $conn);
}

// Handle POST requests for recording study hours
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'recordStudyHours') {
    $moduleID = $_POST['moduleID'];
    $date = $_POST['date'];
    $hours = $_POST['hours'];
    recordStudyHours($moduleID, $date, $hours, $conn);
}

// Close the database connection
$conn->close();
?>
    <h2>Semester Details</h2>
    <!-- Weeks and start date input fields -->
	<label for="semesterWeeks">Number of Weeks:</label>
    <input type="number" id="semesterWeeks" name="semesterWeeks" placeholder="Enter number of weeks">
    
    <label for="semesterStartDate">Start Date:</label>
    <input type="date" id="semesterStartDate" name="semesterStartDate">

    <h2>Record Study Hours</h2>
    <!-- Study hours input fields -->
	<form id="studyHoursForm">
        <label for="moduleID">Select Module:</label>
        <select name="moduleID" id="moduleID">
            <option value="1">NMUF622 - Multimedia Application Development</option>
            <!-- Add options for other modules dynamically based on the modules you've added -->
        </select>
        
        <label for="studyDate">Study Date:</label>
        <input type="date" name="studyDate" id="studyDate">
        
        <label for="studyHours">Study Hours:</label>
        <input type="number" name="studyHours" id="studyHours" placeholder="Enter study hours">
        
        <button type="submit">Record Study Hours</button>
    </form>

    <h2>Remaining Study Hours</h2>
    <div id="remainingHoursContainer"></div>
	     <!-- Display the remaining study hours here dynamically using PHP -->
        <?php
        // Database connection parameters
        $servername = "127.0.0.1"; // Change to your database server
        $username = "root"; // Change to your database username
        $password = ""; // Change to your database password
        $dbname = "module"; // Change to your database name

        // Create a connection to the MySQL database
        $conn = new mysqli($servername, $username, $password, $dbname);

        // Check the connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Retrieve module data from the database
        $sql = "SELECT * FROM modules";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Calculate remaining study hours for each module (this is a simplified example)
                $remainingHours = $row["credits"] * 15 - $recordedHours; // Replace $recordedHours with actual recorded hours from the database
                echo "<p>Module: " . $row["name"] . " | Remaining Study Hours: " . $remainingHours . "</p>";
            }
        }

        // Close the database connection
        $conn->close();
        ?>
    </div>
	

    <script>
        // JavaScript code
        let modules = [];

        // Function to add a new module to the form
        function addModule() {
            const moduleContainer = document.getElementById('moduleContainer');
            const moduleDiv = document.createElement('div');
            moduleDiv.innerHTML = `
                <input type="text" placeholder="Module Code">
                <input type="text" placeholder="Module Name">
                <input type="number" placeholder="Credits">
                <input type="number" placeholder="Class Hours">
            `;
            moduleContainer.appendChild(moduleDiv);
        }

        document.getElementById('addModule').addEventListener('click', addModule);

        // Function to handle form submission (add modules)
        function addModules() {
            const moduleElements = document.querySelectorAll('#moduleContainer div');
            modules = Array.from(moduleElements).map((moduleDiv) => {
                const [code, name, credits, classHours] = moduleDiv.querySelectorAll('input');
                return {
                    code: code.value,
                    name: name.value,
                    credits: parseInt(credits.value),
                    classHours: parseInt(classHours.value)
                };
            });

            // Send the module data to the server (PHP) for database insertion
            // You need to implement this part on the server side.
        }

        // Function to calculate and display remaining study hours
        function calculateRemainingHours() {
            const remainingHoursContainer = document.getElementById('remainingHoursContainer');
            remainingHoursContainer.innerHTML = '';

            modules.forEach((module) => {
                // Calculate remaining self-study hours based on recorded hours
                // You need to fetch and calculate the recorded hours from the database (PHP).

                const remainingHours = module.credits * 15 - recordedHoursForModule; // Replace recordedHoursForModule with actual recorded hours.

                const moduleDiv = document.createElement('div');
                moduleDiv.innerHTML = `
                    <p>Module: ${module.name}</p>
                    <p>Remaining Study Hours: ${remainingHours}</p>
                `;
                remainingHoursContainer.appendChild(moduleDiv);
            });
        }

        // Add event listeners for form submission and displaying remaining hours
        // Add your logic to handle form submission and fetching recorded hours.

        // Sample event listeners (update these with your actual implementation):
        document.getElementById('addModulesButton').addEventListener('click', addModules);
        document.getElementById('calculateRemainingHoursButton').addEventListener('click', calculateRemainingHours);
    </script>


<?php
// Database connection parameters
$servername = "localhost:3306";  // Change to your database server
$username = "root";  // Change to your database username
$password = "";  // Change to your database password
$dbname = "register";  // Change to your database name

// Create a connection to the MySQL database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Now you have a valid database connection ($conn) to work with.

// Example: Execute a simple SQL query to retrieve data
$sql = "SELECT * FROM modules";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "Module Code: " . $row["code"] . " | Module Name: " . $row["name"] . "<br>";
        // You can process and display the retrieved data as needed
    }
} else {
    echo "No modules found in the database.";
}

// Close the database connection when you're done
$conn->close();
?>

	<h1>Module List</h1>
	 <?php
    // Database connection parameters
    $servername = "localhost:3306"; // Change to your database server
    $username = "root"; // Change to your database username
    $password = ""; // Change to your database password
    $dbname = "register"; // Change to your database name

    // Create a connection to the MySQL database
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check the connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Execute a SQL query to retrieve data
    $sql = "SELECT * FROM modules";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<ul>";
        while ($row = $result->fetch_assoc()) {
            echo "<li>Module Code: " . $row["code"] . " | Module Name: " . $row["name"] . "</li>";
            // You can display additional module details here if needed
        }
        echo "</ul>";
    } else {
        echo "No modules found in the database.";
    }

    // Close the database connection
    $conn->close();
    ?>

    <a href="index.html">Back to Home</a>
</body>
</html>
