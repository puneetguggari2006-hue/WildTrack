
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = htmlspecialchars($_POST["name"]);
$email = htmlspecialchars($_POST["email"]);
$phone = htmlspecialchars($_POST["phone"]);
$college = htmlspecialchars($_POST["college"]);
$qualification = htmlspecialchars($_POST["qualification"]);
$domain = htmlspecialchars($_POST["domain"]);
$duration = htmlspecialchars($_POST["duration"]);
$skills = htmlspecialchars($_POST["skills"]);

} else {
    header("Location: index.html");
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Application Submitted!</h1>
    <p>Thank you for applying for the internship.</p>

    <h3>Applicant Details</h3>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>Email:</b> <?php echo $email; ?></p>
    <p><b>Phone:</b> <?php echo $phone; ?></p>
    <p><b>College:</b> <?php echo $college; ?></p>
    <p><b>Qualification:</b> <?php echo $qualification; ?></p>
    <p><b>Domain:</b> <?php echo $domain; ?></p>
    <p><b>Duration:</b> <?php echo $duration; ?></p>
    <p><b>Skills:</b> <?php echo $skills; ?></p>

    <button onclick="window.print()">Print Application</button>

    <a href="index.html">
        <button type="button">Back to Home</button>
    </a>

</div>

</body>
</html>
