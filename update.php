<?php
require 'db_config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: index.html');
    exit;
}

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

    $stmt = $conn->prepare(
        "UPDATE patients
         SET patient_id = ?, full_name = ?, age = ?, gender = ?, contact_number = ?,
             diagnosis = ?, assigned_doctor = ?, visit_date = ?, status = ?
         WHERE id = ?"
    );
    $stmt->bind_param('ssissssssi', $patient_id, $full_name, $age, $gender, $contact, $diagnosis, $assigned_doctor, $visit_date, $status, $id);

    if ($stmt->execute()) {
        header('Location: index.html');
        exit;
    } else {
        $error = 'Could not update patient: ' . $conn->error;
    }
}

$patient = $conn->query("SELECT * FROM patients WHERE id = $id")->fetch_assoc();

if (!$patient) {
    header('Location: index.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Patient - Clinic Patient Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <h1>Clinic Patient Records</h1>
        <nav>
            <a href="index.html">Patient List</a>
            <a href="create.php">Add Patient</a>
            <a href="http://localhost:81/" target="_blank">Doctor Directory API</a>
        </nav>
    </header>

    <main class="container">
        <div class="card">
            <h2>Edit Patient</h2>

            <?php if (!empty($error)): ?>
                <p class="alert alert-error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form method="post" action="update.php?id=<?= (int)$patient['id'] ?>" id="patient-form">
                <div class="form-grid">
                    <label>Patient ID
                        <input type="text" name="patient_id" value="<?= htmlspecialchars($patient['patient_id']) ?>" required>
                    </label>
                    <label>Full Name
                        <input type="text" name="full_name" value="<?= htmlspecialchars($patient['full_name']) ?>" required>
                    </label>
                    <label>Age
                        <input type="number" name="age" min="0" max="130" value="<?= (int)$patient['age'] ?>">
                    </label>
                    <label>Gender
                        <select name="gender">
                            <option value="Male" <?= $patient['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= $patient['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= $patient['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </label>
                    <label>Contact Number
                        <input type="text" name="contact_number" value="<?= htmlspecialchars($patient['contact_number']) ?>">
                    </label>
                    <label>Visit Date
                        <input type="date" name="visit_date" value="<?= htmlspecialchars($patient['visit_date']) ?>">
                    </label>
                    <label>Diagnosis
                        <input type="text" name="diagnosis" value="<?= htmlspecialchars($patient['diagnosis']) ?>">
                    </label>
                    <label>Assigned Doctor
                        <select name="assigned_doctor" id="doctor-select" data-current="<?= htmlspecialchars($patient['assigned_doctor']) ?>">
                            <option value="">Loading doctors…</option>
                        </select>
                        <small class="hint">Populated live from Doctor Directory microservice (port 81)</small>
                    </label>
                    <label>Status
                        <select name="status">
                            <option value="Active" <?= $patient['status'] === 'Active' ? 'selected' : '' ?>>Active</option>
                            <option value="Discharged" <?= $patient['status'] === 'Discharged' ? 'selected' : '' ?>>Discharged</option>
                        </select>
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Patient</button>
                    <a href="index.html" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </main>

    <script src="script.js"></script>
</body>
</html>
