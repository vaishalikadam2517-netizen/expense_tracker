$(document).ready(function() {
    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
    
    // Load more expenses with AJAX
    let currentPage = 1;
    let loading = false;
    
    $(window).scroll(function() {
        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
            if (!loading) {
                loadMoreExpenses();
            }
        }
    });
    
    function loadMoreExpenses() {
        loading = true;
        currentPage++;
        
        $.ajax({
            url: 'ajax/load-expenses.php',
            type: 'GET',
            data: { page: currentPage },
            dataType: 'json',
            success: function(expenses) {
                if (expenses.length > 0) {
                    let html = '';
                    expenses.forEach(function(expense) {
                        let badgeClass = 'secondary';
                        if (expense.category === 'Food') badgeClass = 'warning';
                        else if (expense.category === 'Transport') badgeClass = 'info';
                        else if (expense.category === 'Shopping') badgeClass = 'success';
                        else if (expense.category === 'Bills') badgeClass = 'danger';
                        
                        let date = new Date(expense.expense_date);
                        let formattedDate = date.toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'short', 
                            day: 'numeric' 
                        });
                        
                        html += '<tr>' +
                            '<td data-label="Title">' + expense.title + '</td>' +
                            '<td data-label="Category"><span class="badge bg-' + badgeClass + '">' + expense.category + '</span></td>' +
                            '<td data-label="Amount">$' + parseFloat(expense.amount).toFixed(2) + '</td>' +
                            '<td data-label="Date">' + formattedDate + '</td>' +
                            '<td data-label="Actions">' +
                                '<a href="edit-expense.php?id=' + expense.id + '" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a> ' +
                                '<a href="delete-expense.php?id=' + expense.id + '" class="btn btn-sm btn-danger" onclick="return confirm(\'Are you sure?\')"><i class="fas fa-trash"></i></a>' +
                            '</td>' +
                        '</tr>';
                    });
                    
                    $('tbody').append(html);
                }
                loading = false;
            },
            error: function() {
                loading = false;
            }
        });
    }
    
    // Form validation
    $('form').on('submit', function(e) {
        let valid = true;
        
        $(this).find('input[required]').each(function() {
            if (!$(this).val().trim()) {
                $(this).addClass('is-invalid');
                valid = false;
            } else {
                $(this).removeClass('is-invalid');
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert('Please fill in all required fields');
        }
    });
    
    // Real-time amount formatting
    $('#amount').on('input', function() {
        let value = $(this).val();
        if (value && !isNaN(value) && value > 0) {
            $(this).removeClass('is-invalid');
        } else {
            $(this).addClass('is-invalid');
        }
    });
});