<?php
require_once '../includes/auth.php';
redirectIfNotLoggedIn();

$user_id = getCurrentUserId();

// Get all expenses for user
$sql = "SELECT title, amount, category, expense_date FROM expenses WHERE user_id = ? ORDER BY expense_date DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="expenses_' . date('Y-m-d') . '.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, ['Title', 'Amount', 'Category', 'Date']);

// Add data rows
while ($row = mysqli_fetch_assoc($result)) {
    fputcsv($output, [
        $row['title'],
        $row['amount'],
        $row['category'],
        $row['expense_date']
    ]);
}

fclose($output);
mysqli_stmt_close($stmt);
exit();
?>