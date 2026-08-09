<?php
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id    = trim($_POST['patient_id'] ?? '');
    $full_name     = trim($_POST['full_name'] ?? '');
    $age           = (int)($_POST['age'] ?? 0);
    $gender        = $_POST['gender'] ?? 'Other';
    $contact       = trim($_POST['contact_number'] ?? '');
    $diagnosis     = trim($_POST['diagnosis'] ?? '');
    $assigned_doctor = trim($_POST['assigned_doctor'] ?? '');
    $visit_date    = $_POST['visit_date'] ?? '';
    $status        = $_POST['status'] ?? 'Active';

    if ($patient_id === '' || $full_name === '') {
        $error = 'Patient ID and Full Name are required.';
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO patients (patient_id, full_name, age, gender, contact_number, diagnosis, assigned_doctor, visit_date, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param('ssissssss', $patient_id, $full_name, $age, $gender, $contact, $diagnosis, $assigned_doctor, $visit_date, $status);

        if ($stmt->execute()) {
            header('Location: index.html');
            exit;
        } else {
            $error = 'Could not save patient: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Patient - Clinic Patient Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <h1>Clinic Patient Records</h1>
        <nav>
            <a href="index.html">Patient List</a>
            <a href="create.php" class="active">Add Patient</a>
            <a href="http://localhost:81/" target="_blank">Doctor Directory API</a>
        </nav>
    </header>

    <main class="container">
        <div class="card">
            <h2>Add New Patient</h2>

            <?php if (!empty($error)): ?>
                <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post" action="create.php" id="patient-form">
                <div class="form-grid">
                    <label>Patient ID
                        <input type="text" name="patient_id" placeholder="e.g. PT-0004" required>
                    </label>
                    <label>Full Name
                        <input type="text" name="full_name" placeholder="Full name" required>
                    </label>
                    <label>Age
                        <input type="number" name="age" min="0" max="130">
                    </label>
                    <label>Gender
                        <select name="gender">
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </label>
                    <label>Contact Number
                        <input type="text" name="contact_number" placeholder="e.g. 09171234567">
                    </label>
                    <label>Visit Date
                        <input type="date" name="visit_date">
                    </label>
                    <label>Diagnosis
                        <input type="text" name="diagnosis" placeholder="Diagnosis">
                    </label>
                    <label>Assigned Doctor
                        <select name="assigned_doctor" id="doctor-select">
                            <option value="">Loading doctors…</option>
                        </select>
                        <small class="hint">Populated live from Doctor Directory microservice (port 81)</small>
                    </label>
                    <label>Status
                        <select name="status">
                            <option value="Active">Active</option>
                            <option value="Discharged">Discharged</option>
                        </select>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Patient</button>
                    <a href="index.html" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>
