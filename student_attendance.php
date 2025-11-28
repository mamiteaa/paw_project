<?php
session_start();

// Only allow students
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location: login.php");
    exit;
}

require_once "db_connect.php";
$conn = connect_db();

// Get student's group
$sql = "SELECT group_id FROM group_students WHERE student_id = :sid LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->execute([":sid" => $_SESSION["user_id"]]);
$group = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$group) {
    die("You are not assigned to any group.");
}

$group_id = $group["group_id"];

// Get student's attendance records
$sql2 = "
    SELECT 
        s.id AS session_id,
        s.date,
        c.course_name,
        a.status AS attendance_status,
        j.status AS justification_status,
        j.file_path
    FROM sessions s
    JOIN courses c ON s.course_id = c.id
    LEFT JOIN attendance a 
        ON a.session_id = s.id 
        AND a.student_id = :sid
    LEFT JOIN justifications j
        ON j.session_id = s.id 
        AND j.student_id = :sid
    WHERE s.group_id = :gid
    ORDER BY s.date DESC
";

$stmt2 = $conn->prepare($sql2);
$stmt2->execute([
    ":sid" => $_SESSION["user_id"],
    ":gid" => $group_id
]);
$sessions = $stmt2->fetchAll(PDO::FETCH_ASSOC);
// ---- CALCULATE SUMMARY ---- //
$total_sessions = count($sessions);
$present_count = 0;
$absent_count = 0;
$justified_count = 0;
$unjustified_count = 0;

foreach ($sessions as $s) {
    if ($s["attendance_status"] == "present") {
        $present_count++;
    } elseif ($s["attendance_status"] == "absent") {
        $absent_count++;

        if ($s["justification_status"] == "approved") {
            $justified_count++;
        } else {
            $unjustified_count++;
        }
    }
}

// Calculate attendance rate
$attendance_rate = $total_sessions > 0 
    ? round(($present_count / $total_sessions) * 100) 
    : 0;

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Attendance</title>
</head>
<body>

<h2>Attendance for <?php echo $_SESSION["name"]; ?></h2>
<h3>📊 Attendance Summary</h3>
<ul>
    <li>Total Sessions: <?php echo $total_sessions; ?></li>
    <li>Present: <?php echo $present_count; ?></li>
    <li>Absent: <?php echo $absent_count; ?></li>
    <li>Justified Absences: <?php echo $justified_count; ?></li>
    <li>Unjustified Absences: <?php echo $unjustified_count; ?></li>
    <li><strong>Attendance Rate:</strong> <?php echo $attendance_rate; ?>%</li>
</ul>
<br>

<table border="1" cellpadding="8">
    <tr>
        <th>Date</th>
        <th>Course</th>
        <th>Status</th>
        <th>Justification</th>
        <th>Action</th>
    </tr>

    <?php foreach ($sessions as $s): ?>

        <tr>
            <td><?php echo $s["date"]; ?></td>
            <td><?php echo htmlspecialchars($s["course_name"]); ?></td>

            <td>
                <?php 
                    if ($s["attendance_status"] == "present") echo "✔ Present";
                    else if ($s["attendance_status"] == "absent") echo "❌ Absent";
                    else echo "— Not Recorded";
                ?>
            </td>

            <td>
                <?php
                    if ($s["justification_status"] == "pending") echo "⏳ Pending";
                    else if ($s["justification_status"] == "approved") echo "✔ Approved";
                    else if ($s["justification_status"] == "rejected") echo "❌ Rejected";
                    else echo "— None";
                ?>
            </td>

            <td>
                <?php if ($s["attendance_status"] == "absent" && !$s["justification_status"]): ?>
                    <form action="upload_justification.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="session_id" value="<?php echo $s["session_id"]; ?>">
                        <input type="file" name="just_file" required>
                        <button type="submit">Upload</button>
                    </form>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>

    <?php endforeach; ?>

</table>

<br><a href="student_home.php">⬅ Back</a>
<br><a href="logout.php">🚪 Logout</a>

</body>
</html>
