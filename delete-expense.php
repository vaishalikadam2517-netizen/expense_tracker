<?php
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

if (isset($_GET['id'])) {
    $expense_id = (int)$_GET['id'];
    $user_id = getCurrentUserId();
    
    $sql = "DELETE FROM expenses WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $expense_id, $user_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Expense deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete expense";
    }
    mysqli_stmt_close($stmt);
}

header('Location: dashboard.php');
exit();
?>