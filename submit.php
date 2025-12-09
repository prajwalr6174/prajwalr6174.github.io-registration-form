<?php
// Collect data safely
$fullname = htmlspecialchars($_POST['fullname'] ?? '');
$usn      = htmlspecialchars($_POST['usn'] ?? '');
$email    = htmlspecialchars($_POST['email'] ?? '');
$phone    = htmlspecialchars($_POST['phone'] ?? '');
$dob      = htmlspecialchars($_POST['dob'] ?? '');
$gender   = htmlspecialchars($_POST['gender'] ?? '');
$course   = htmlspecialchars($_POST['course'] ?? '');
$branch   = htmlspecialchars($_POST['branch'] ?? '');
$semester = htmlspecialchars($_POST['semester'] ?? '');
$mode     = htmlspecialchars($_POST['mode'] ?? '');
$domain   = htmlspecialchars($_POST['domain'] ?? '');
$address  = nl2br(htmlspecialchars($_POST['address'] ?? ''));

// Skills (array)
$skills = $_POST['skills'] ?? [];
if (is_array($skills)) {
    $skills = array_map('htmlspecialchars', $skills);
    $skillsList = implode(', ', $skills);
} else {
    $skillsList = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="app-wrapper">
    <header class="app-header">
      <div>
        <h1>Application Submitted Successfully ✅</h1>
        <p>Here are the details you provided</p>
      </div>
    </header>

    <main class="glass-card">
      <h2>Registration Details</h2>
      <table class="details-table">
        <tr><th>Full Name</th><td><?php echo $fullname; ?></td></tr>
        <tr><th>USN</th><td><?php echo $usn; ?></td></tr>
        <tr><th>Email</th><td><?php echo $email; ?></td></tr>
        <tr><th>Phone</th><td><?php echo $phone; ?></td></tr>
        <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
        <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>
        <tr><th>Course</th><td><?php echo $course; ?></td></tr>
        <tr><th>Branch</th><td><?php echo $branch; ?></td></tr>
        <tr><th>Semester</th><td><?php echo $semester; ?></td></tr>
        <tr><th>Study Mode</th><td><?php echo $mode; ?></td></tr>
        <tr><th>Preferred Domain</th><td><?php echo $domain; ?></td></tr>
        <tr><th>Technical Skills</th><td><?php echo $skillsList; ?></td></tr>
        <tr><th>Address</th><td><?php echo $address; ?></td></tr>
      </table>
    </main>
  </div>
</body>
</html>
