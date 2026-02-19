<?php
require_once 'includes/auth.php';
redirectIfNotLoggedIn();

$user_id = getCurrentUserId();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// Get total expenses count
$count_sql = "SELECT COUNT(*) as total FROM expenses WHERE user_id = ?";
$count_stmt = mysqli_prepare($conn, $count_sql);
mysqli_stmt_bind_param($count_stmt, "i", $user_id);
mysqli_stmt_execute($count_stmt);
$count_result = mysqli_stmt_get_result($count_stmt);
$total_expenses = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_expenses / $limit);

// Get total amount
$total_sql = "SELECT SUM(amount) as total FROM expenses WHERE user_id = ?";
$total_stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($total_stmt, "i", $user_id);
mysqli_stmt_execute($total_stmt);
$total_result = mysqli_stmt_get_result($total_stmt);
$total_amount = mysqli_fetch_assoc($total_result)['total'] ?? 0;

// Get expenses with pagination
$sql = "SELECT * FROM expenses WHERE user_id = ? ORDER BY expense_date DESC, created_at DESC LIMIT ? OFFSET ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iii", $user_id, $limit, $offset);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Welcome, <?php echo htmlspecialchars(getCurrentUsername()); ?>!</h5>
                <h2 class="display-4"><?php echo number_format($total_amount, 2); ?>₹</h2>
                <p class="mb-0">Total Expenses</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Your Expenses</h5>
            </div>
            <div class="card-body">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($expense = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($expense['title']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $expense['category'] == 'Food' ? 'warning' : 
                                                    ($expense['category'] == 'Transport' ? 'info' : 
                                                    ($expense['category'] == 'Shopping' ? 'success' : 
                                                    ($expense['category'] == 'Bills' ? 'danger' : 'secondary'))); 
                                            ?>">
                                                <?php echo $expense['category']; ?>
                                            </span>
                                        </td>
                                        <td>₹<?php echo number_format($expense['amount'], 2); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                                        <td>
                                            <a href="edit-expense.php?id=<?php echo $expense['id']; ?>" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="delete-expense.php?id=<?php echo $expense['id']; ?>" 
                                               class="btn btn-sm btn-danger" 
                                               onclick="return confirm('Are you sure you want to delete this expense?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if ($total_pages > 1): ?>
                        <nav>
                            <ul class="pagination justify-content-center">
                                <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a>
                                </li>
                                
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                    </li>
                                <?php endfor; ?>
                                
                                <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                    
                    <div class="mt-3">
                        <a href="ajax/export-csv.php" class="btn btn-success">
                            <i class="fas fa-file-csv"></i> Export to CSV
                        </a>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No expenses found. <a href="add-expense.php">Add your first expense</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php
mysqli_stmt_close($stmt);
mysqli_stmt_close($count_stmt);
mysqli_stmt_close($total_stmt);
include 'includes/footer.php';
?>