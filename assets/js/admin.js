// Load Inventory
function loadInventory(search = '') {
    fetch('backend/get_inventory.php?search='+encodeURIComponent(search))
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(item => {
                let lowStockClass = item.quantity <= item.reorder_level ? 'status-badge status-pending' : '';
                let lowStockText = item.quantity <= item.reorder_level ? 'Low Stock' : '';
                html += `<tr>
                    <td>${item.part_id}</td>
                    <td>${item.part_name}</td>
                    <td>${item.part_number || '-'}</td>
                    <td>${item.quantity} ${lowStockText ? `<span class="${lowStockClass}">${lowStockText}</span>` : ''}</td>
                    <td>${item.reorder_level}</td>
                    <td>₱${parseFloat(item.unit_price).toFixed(2)}</td>
                    <td>${item.supplier || '-'}</td>
                    <td>${item.last_updated ? new Date(item.last_updated).toLocaleDateString() : '-'}</td>
                    <td>
                        <button class="btn-action" onclick="editPart(${item.part_id})"><i class="fas fa-edit"></i></button>
                        <button class="btn-action secondary" onclick="deletePart(${item.part_id})"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
            });
            document.getElementById('inventory-tbody').innerHTML = html || '<tr><td colspan="9">No parts found.</td></tr>';
        });
}

// Add Part
document.getElementById('inventoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch(this.action, { method:'POST', body:formData })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                closeModal('inventoryModal');
                loadInventory();
            }
        });
});

// Delete Part
function deletePart(id) {
    if (confirm('Delete this part?')) {
        fetch('backend/delete_inventory.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:'part_id='+id })
            .then(res => res.json())
            .then(data => {
                alert(data.message);
                if (data.success) loadInventory();
            });
    }
}

// Load Income Summary
function loadIncomeSummary() {
    fetch('backend/get_income_summary.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById('todayIncome').innerText = '₱' + parseFloat(data.today.income).toFixed(2);
            document.getElementById('weekIncome').innerText = '₱' + parseFloat(data.week.income).toFixed(2);
            document.getElementById('monthIncome').innerText = '₱' + parseFloat(data.month.income).toFixed(2);
            document.getElementById('weekExpense').innerText = '₱' + parseFloat(data.week.expense).toFixed(2);
        });
}

// Load Weekly Chart
function loadWeeklyChart() {
    fetch('backend/get_weekly_income.php')
        .then(res => res.json())
        .then(data => {
            const labels = data.map(d => d.week);
            const values = data.map(d => d.income);
            new Chart(document.getElementById('incomeChart2'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Weekly Income (₱)',
                        data: values,
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46,204,113,0.1)'
                    }]
                }
            });
        });
}

// Load Transactions
function loadTransactions() {
    fetch('backend/get_transactions.php')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(t => {
                html += `<tr>
                    <td>${new Date(t.transaction_date).toLocaleDateString()}</td>
                    <td>${t.customer_name}</td>
                    <td>${t.plate_number}</td>
                    <td>${t.concerns.substring(0,30)}...</td>
                    <td>₱${parseFloat(t.amount).toFixed(2)}</td>
                    <td>${t.payment_method}</td>
                </tr>`;
            });
            document.getElementById('transactions-tbody').innerHTML = html;
        });
}

// Load Expenses
function loadExpenses() {
    fetch('backend/get_expenses.php')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(e => {
                html += `<tr>
                    <td>${e.expense_date}</td>
                    <td>${e.description}</td>
                    <td>${e.category}</td>
                    <td>₱${parseFloat(e.amount).toFixed(2)}</td>
                    <td><button class="btn-action secondary" onclick="deleteExpense(${e.expense_id})"><i class="fas fa-trash"></i></button></td>
                </tr>`;
            });
            document.getElementById('expenses-tbody').innerHTML = html;
        });
}

// Add Expense Modal
function openAddExpenseModal() {
    // Show modal, populate form with empty fields
    document.getElementById('expenseModalTitle').innerText = 'Add Expense';
    document.getElementById('expenseForm').reset();
    document.getElementById('expenseForm').action = 'backend/add_expense.php';
    document.getElementById('expenseModal').classList.add('active');
}

// Fetch notifications count
function fetchNotifications() {
    fetch('backend/get_notifications.php')
        .then(res => res.json())
        .then(data => {
            document.querySelector('.notification-count').innerText = data.unread_count;
        });
}
setInterval(fetchNotifications, 30000);