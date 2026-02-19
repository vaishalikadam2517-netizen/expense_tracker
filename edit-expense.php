<?php
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

$expense_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = getCurrentUserId();

// Fetch expense
$sql = "SELECT * FROM expenses WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $expense_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$expense = mysqli_fetch_assoc($result);

if (!$expense) {
    $_SESSION['error'] = "Expense not found";
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = sanitizeInput($_POST['title']);
    $amount = sanitizeInput($_POST['amount']);
    $category = sanitizeInput($_POST['category']);
    $expense_date = sanitizeInput($_POST['expense_date']);
    
    $errors = [];
    
    if (empty($title)) $errors[] = "Title is required";
    if (empty($amount) || !is_numeric($amount) || $amount <= 0) $errors[] = "Valid amount is required";
    if (empty($expense_date)) $errors[] = "Date is required";
    
    if (empty($errors)) {
        $update_sql = "UPDATE expenses SET title = ?, amount = ?, category = ?, expense_date = ? WHERE id = ? AND user_id = ?";
        $update_stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($update_stmt, "sdssii", $title, $amount, $category, $expense_date, $expense_id, $user_id);
        
        if (mysqli_stmt_execute($update_stmt)) {
            $_SESSION['success'] = "Expense updated successfully!";
            header('Location: dashboard.php');
            exit();
        } else {
            $errors[] = "Failed to update expense";
        }
        mysqli_stmt_close($update_stmt);
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Expense</h4>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?php echo htmlspecialchars($expense['title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (₹)</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="amount" name="amount" value="<?php echo $expense['amount']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Category</label>
                        <select class="form-control" id="category" name="category" required>
                            <option value="Food" <?php echo $expense['category'] == 'Food' ? 'selected' : ''; ?>>Food</option>
                            <option value="Transport" <?php echo $expense['category'] == 'Transport' ? 'selected' : ''; ?>>Transport</option>
                            <option value="Shopping" <?php echo $expense['category'] == 'Shopping' ? 'selected' : ''; ?>>Shopping</option>
                            <option value="Bills" <?php echo $expense['category'] == 'Bills' ? 'selected' : ''; ?>>Bills</option>
                            <option value="Entertainment" <?php echo $expense['category'] == 'Entertainment' ? 'selected' : ''; ?>>Entertainment</option>
                            <option value="Other" <?php echo $expense['category'] == 'Other' ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="expense_date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="expense_date" name="expense_date" value="<?php echo $expense['expense_date']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Expense</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
mysqli_stmt_close($stmt);
include 'includes/footer.php';
?>