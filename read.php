<?php
require 'db_config.php';

$result = $conn->query("SELECT * FROM patients ORDER BY id DESC");

$rows = '';
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $rows .= '<tr>';
        $rows .= '<td>' . htmlspecialchars($row['patient_id']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['full_name']) . '</td>';
        $rows .= '<td>' . (int)$row['age'] . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['gender']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['contact_number']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['diagnosis']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['assigned_doctor']) . '</td>';
        $rows .= '<td>' . htmlspecialchars($row['visit_date']) . '</td>';
        $rows .= '<td><span class="badge status-' . strtolower($row['status']) . '">' . htmlspecialchars($row['status']) . '</span></td>';
        $rows .= '<td class="actions">';
        $rows .= '<a class="btn btn-edit" href="update.php?id=' . (int)$row['id'] . '">Edit</a> ';
        $rows .= '<a class="btn btn-delete" href="#" data-id="' . (int)$row['id'] . '" data-name="' . htmlspecialchars($row['full_name']) . '">Delete</a>';
        $rows .= '</td>';
        $rows .= '</tr>';
    }
} else {
    $rows = '<tr><td colspan="10" class="empty">No patient records found.</td></tr>';
}
?>
<table class="clinic-table">
    <thead>
        <tr>
            <th>Patient ID</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Contact</th>
            <th>Diagnosis</th>
            <th>Assigned Doctor</th>
            <th>Visit Date</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?= $rows ?>
    </tbody>
</table>
