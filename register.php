<?php

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $usn = strtoupper(trim($_POST["usn"] ?? ""));
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $branch = $_POST["branch"] ?? "";
    $year = $_POST["year"] ?? "";
    $events = $_POST["events"] ?? [];
    $agree = $_POST["agree"] ?? "";

    if (strlen($name) < 3) {
        $errors[] = "Enter a full name with at least 3 characters.";
    }

    if (!preg_match("/^4MR\d{2}[A-Z]{2}\d{3}$/", $usn)) {
        $errors[] = "Enter a valid USN, for example 4MR22CS001.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (!preg_match("/^[6-9]\d{9}$/", $phone)) {
        $errors[] = "Enter a valid 10-digit Indian mobile number.";
    }

    $validBranches = ["CSE", "ISE", "ECE", "AIML", "ME", "CV"];

    if (!in_array($branch, $validBranches, true)) {
        $errors[] = "Choose a valid branch.";
    }

    if (!in_array($year, ["1", "2", "3", "4"], true)) {
        $errors[] = "Choose your year of study.";
    }

    $validEvents = ["Coding contest", "Web design", "Quiz", "Robotics"];

    if (!is_array($events)) {
        $events = [];
    }

    $events = array_values(array_intersect($events, $validEvents));

    if (count($events) === 0) {
        $errors[] = "Choose at least one event.";
    }

    if ($agree !== "yes") {
        $errors[] = "Please accept the Techfest rules.";
    }

    if (empty($errors)) {
        $success = true;
        $regNo = "TF26-" . substr($usn, 5);
    }

} else {
    $errors[] = "Please submit the registration form first.";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registration Result</title>
    <link rel="stylesheet" href="app.css">
</head>

<body>

<div class="card">

<?php if ($success): ?>

    <h1>Registration Successful!</h1>

    <p class="ok">
        Your Techfest 2026 registration is complete.
    </p>

    <h2>Registration Details</h2>

    <table class="details">

        <tr>
            <th>Registration Number</th>
            <td><?php echo h($regNo); ?></td>
        </tr>

        <tr>
            <th>Full Name</th>
            <td><?php echo h($name); ?></td>
        </tr>

        <tr>
            <th>USN</th>
            <td><?php echo h($usn); ?></td>
        </tr>

        <tr>
            <th>Email</th>
            <td><?php echo h($email); ?></td>
        </tr>

        <tr>
            <th>Mobile Number</th>
            <td><?php echo h($phone); ?></td>
        </tr>

        <tr>
            <th>Branch</th>
            <td><?php echo h($branch); ?></td>
        </tr>

        <tr>
            <th>Year of Study</th>
            <td><?php echo h($year); ?></td>
        </tr>

        <tr>
            <th>Selected Events</th>
            <td><?php echo h(implode(", ", $events)); ?></td>
        </tr>

    </table>

    <br>

    <div class="no-print">
        <button onclick="window.print()">Print</button>
        <a href="apply.html">Register Another Student</a>
    </div>

<?php else: ?>

    <h1>Registration Failed</h1>

    <p>Please correct the following errors:</p>

    <ul class="problems">

        <?php foreach ($errors as $error): ?>

            <li><?php echo h($error); ?></li>

        <?php endforeach; ?>

    </ul>

    <a href="apply.html">Go Back to Registration Form</a>

<?php endif; ?>

</div>

</body>
</html>