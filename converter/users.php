<?php
require_once 'php/config.php';
require_once 'php/icons.php';

// Session is already started by config.php

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Sanitize and validate session data
$userId = (int)$_SESSION['user_id'];
if ($userId <= 0) {
    header('Location: login.php');
    exit();
}

// Connect to database
$conn = getDB();
if (!$conn) {
    header('Location: login.php');
    exit();
}

// Get user data
$stmt = $conn->prepare("SELECT id, fullname, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
closeDB($conn);

// Security checks
if (!$user) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

$isLoggedIn = true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ConvertPro - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            color: #1e293b;
        }
        
        .brand-icon {
            font-size: 1.8rem;
        }
        
        .nav-links {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 8px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
            font-size: 0.9rem;
        }
        
        .btn-outline {
            border: 1px solid #e2e8f0;
            color: #475569;
            background: white;
        }
        
        .btn-outline:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        
        .btn-primary {
            background: #2563eb;
            color: white;
        }
        
        .btn-primary:hover {
            background: #1d4ed8;
        }
        
        .btn-danger {
            background: #ef4444;
            color: white;
        }
        
        .btn-danger:hover {
            background: #dc2626;
        }
        
        .btn-small {
            font-size: 0.85rem;
            padding: 6px 12px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #f8fafc;
            padding: 6px 15px;
            border-radius: 10px;
        }
        
        .profile-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            margin: 20px 30px;
            border: 1px solid #e2e8f0;
        }
        
        .profile-card h2 {
            margin-bottom: 20px;
            color: #1e293b;
            font-size: 1.5rem;
        }
        
        .profile-info {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .profile-info p {
            padding: 10px;
            background: #f8fafc;
            border-radius: 8px;
            margin: 0;
        }
        
        .editable-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .editable-field label {
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
        }
        
        .editable-field input {
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.9rem;
            max-width: 350px;
            transition: all 0.2s;
        }
        
        .editable-field input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .users-section {
            margin: 20px 30px 30px 30px;
        }
        
        .users-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .users-header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .users-header-left h2 {
            color: #1e293b;
            font-size: 1.3rem;
        }
        
        .users-count {
            background: #eff6ff;
            color: #2563eb;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .table-wrapper {
            overflow-x: auto;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            background: white;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        
        thead {
            background: #f8fafc;
        }
        
        th {
            padding: 14px 18px;
            text-align: left;
            font-weight: 600;
            color: #475569;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        td {
            padding: 14px 18px;
            color: #1e293b;
            border-bottom: 1px solid #e2e8f0;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover td {
            background: #f8fafc;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }
        
        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .user-name {
            font-weight: 600;
        }
        
        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #ecfdf5;
            color: #065f46;
        }
        
        .loading-state, .empty-state, .error-state {
            padding: 60px 20px;
            text-align: center;
            color: #64748b;
        }
        
        button {
            background: #2563eb;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        button:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
            }
            .users-header {
                flex-direction: column;
                align-items: stretch;
            }
            th, td {
                padding: 10px 12px;
            }
            .profile-card {
                margin: 15px;
                padding: 20px;
            }
            .users-section {
                margin: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container fade-in">
        <div class="card">
            <!-- Navbar -->
            <div class="navbar">
                <a href="index.php" class="nav-brand">
                    <span class="brand-icon">🔄</span>
                    ConvertPro
                </a>
                <div class="nav-links">
                    <a href="converter.php" class="btn btn-outline btn-small">📊 Converter</a>
                    <a href="calculator.php" class="btn btn-outline btn-small">⚡ Calc</a>
                    <div class="user-info">
                        👤 <?php echo htmlspecialchars($user['fullname']); ?>
                        <button onclick="handleLogout()" class="btn btn-danger btn-small">🚪 Logout</button>
                    </div>
                </div>
            </div>

            <!-- Profile Section -->
            <div class="profile-card">
                <h2>Your Profile</h2>
                <div class="profile-info">
                    <p><strong>User ID:</strong> <?php echo $user['id']; ?></p>
                    <div class="editable-field">
                        <label for="fullname">Full Name:</label>
                        <input type="text" id="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>">
                    </div>
                    <div class="editable-field">
                        <label for="email">Email Address:</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                    </div>
                    <div class="editable-field">
                        <label for="password">New Password (leave blank to keep current):</label>
                        <input type="password" id="password" placeholder="Enter new password">
                    </div>
                    <button onclick="saveProfile()">💾 Save Changes</button>
                </div>
            </div>

            <!-- Users List Section -->
            <div class="users-section">
                <div class="users-header">
                    <div class="users-header-left">
                        <h2>Users</h2>
                        <span class="users-count" id="totalCount">Loading...</span>
                    </div>
                    <div>
                        <button onclick="exportToPDF()" class="btn btn-primary">📄 Export PDF</button>
                    </div>
                </div>
                <div class="table-wrapper">
                    <table id="usersTable">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Registered Date</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody">
                            <tr>
                                <td colspan="4">
                                    <div class="loading-state">
                                        <p>Loading users...</p>
                                    </div>
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>
    
    <script>
        // Global variables - declared once
        let allUsers = [];
        let currentUser = {
            id: <?php echo $user['id']; ?>,
            fullname: '<?php echo addslashes($user['fullname']); ?>',
            email: '<?php echo addslashes($user['email']); ?>'
        };

        // Logout function
        function handleLogout() {
            fetch('php/logout.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    window.location.href = 'login.php';
                } else {
                    alert('Logout failed. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                window.location.href = 'login.php';
            });
        }

        // Save profile changes
        function saveProfile() {
            const fullname = document.getElementById('fullname').value.trim();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            if (!fullname || !email) {
                alert('Please fill in all required fields.');
                return;
            }

            const data = {
                fullname: fullname,
                email: email,
                password: password
            };

            fetch('php/update_user.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    alert('✅ Profile updated successfully!');
                    location.reload();
                } else {
                    alert('❌ ' + (result.message || 'Failed to update profile'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while saving your profile');
            });
        }

        // Load all users
        async function loadUsers() {
            const tbody = document.getElementById('usersTableBody');
            try {
                const response = await fetch('php/get_users.php');
                const data = await response.json();
                
                if (data.success) {
                    allUsers = data.users;
                    renderUsersTable(data.users);
                    document.getElementById('totalCount').textContent = data.total + ' users';
                } else {
                    tbody.innerHTML = '<tr><td colspan="4"><div class="error-state"><p>' + (data.message || 'Failed to load users') + '</p></div></td></tr>';
                }
            } catch (err) {
                console.error('Error loading users:', err);
                tbody.innerHTML = '<tr><td colspan="4"><div class="error-state"><p>❌ Failed to load users. Please refresh the page.</p></div></td></tr>';
            }
        }

        // Render users table
        function renderUsersTable(users) {
            const tbody = document.getElementById('usersTableBody');
            
            if (!users || users.length === 0) {
                tbody.innerHTML = '<tr><td colspan="4"><div class="empty-state"><p>📭 No users registered yet.</p></div></td></tr>';
                return;
            }

            let html = '';
            for (let i = 0; i < users.length; i++) {
                const user = users[i];
                const initials = user.fullname.split(' ').map(n => n[0]).join('').slice(0, 2).toUpperCase();
                const date = new Date(user.created_at);
                const formattedDate = date.toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'short', 
                    day: 'numeric',
                    hour: '2-digit', 
                    minute: '2-digit'
                });
                
                html += `
                    <tr>
                        <td>
                            <div class="user-cell">
                                <div class="user-avatar">${escapeHtml(initials)}</div>
                                <div>
                                    <div class="user-name">${escapeHtml(user.fullname)}</div>
                                </div>
                            </div>
                        </td>
                        <td>${escapeHtml(user.email)}</td>
                        <td><span class="status-badge">✓ Active</span></td>
                        <td style="color:#64748b;font-size:0.85rem;">${escapeHtml(formattedDate)}</td>
                    </tr>
                `;
            }
            
            tbody.innerHTML = html;
        }

        // Escape HTML to prevent XSS
        function escapeHtml(str) {
            if (!str) return '';
            return String(str).replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }

        // Export to PDF
        function exportToPDF() {
            if (allUsers.length === 0) {
                alert('No users to export.');
                return;
            }

            // Check if jsPDF is loaded
            if (typeof window.jspdf === 'undefined') {
                alert('PDF library is loading. Please try again in a moment.');
                return;
            }

            try {
                const { jsPDF } = window.jspdf;
                const doc = new jsPDF('landscape', 'mm', 'a4');
                
                // Header
                doc.setFontSize(22);
                doc.setFont('helvetica', 'bold');
                doc.setTextColor(37, 99, 235);
                doc.text('ConvertPro - Registered Users', 14, 20);
                
                // Subtitle
                doc.setFontSize(10);
                doc.setFont('helvetica', 'normal');
                doc.setTextColor(100, 116, 139);
                const dateStr = new Date().toLocaleDateString('en-US', { 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit', 
                    minute: '2-digit'
                });
                doc.text('Generated on: ' + dateStr, 14, 28);
                doc.text('Total Users: ' + allUsers.length, 14, 34);
                
                // Prepare table data
                const tableData = [];
                for (let i = 0; i < allUsers.length; i++) {
                    const user = allUsers[i];
                    const date = new Date(user.created_at);
                    const formattedDate = date.toLocaleDateString('en-US', { 
                        year: 'numeric', 
                        month: 'short', 
                        day: 'numeric'
                    });
                    tableData.push([i + 1, user.fullname, user.email, 'Active', formattedDate]);
                }

                // Generate table
                doc.autoTable({
                    startY: 42,
                    head: [['#', 'Full Name', 'Email', 'Status', 'Registered Date']],
                    body: tableData,
                    theme: 'grid',
                    headStyles: {
                        fillColor: [37, 99, 235],
                        textColor: 255,
                        fontStyle: 'bold',
                        fontSize: 10,
                        halign: 'center'
                    },
                    bodyStyles: {
                        fontSize: 9,
                        cellPadding: 3
                    },
                    alternateRowStyles: {
                        fillColor: [248, 250, 252]
                    },
                    margin: { top: 42, left: 14, right: 14 }
                });

                // Footer
                const pageCount = doc.internal.getNumberOfPages();
                for (let i = 1; i <= pageCount; i++) {
                    doc.setPage(i);
                    doc.setFontSize(8);
                    doc.setTextColor(148, 163, 184);
                    doc.text('ConvertPro - Confidential', 14, doc.internal.pageSize.height - 10);
                    doc.text('Page ' + i + ' of ' + pageCount, doc.internal.pageSize.width - 30, doc.internal.pageSize.height - 10);
                }

                // Save PDF
                const fileName = 'ConvertPro_Users_' + new Date().toISOString().slice(0, 10) + '.pdf';
                doc.save(fileName);
                
            } catch (error) {
                console.error('PDF Export Error:', error);
                alert('Failed to generate PDF. Please try again.');
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadUsers();
        });
    </script>
</body>
</html>