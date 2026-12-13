
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>User Profiles</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Free DataTables 3.1.8 CSS -->
    <link rel="stylesheet"
          href="https://cdn.datatables.net/3.1.8/css/dataTables.dataTables.min.css">

    <!-- Free DataTables 3.1.8 JavaScript -->
    <script src="https://cdn.datatables.net/3.1.8/js/dataTables.min.js"></script>

    <style>
        /* Page styling */
        body {
            font-family: Arial, sans-serif;
        }

        /* Card layout */
        #profileCards {
            display: none;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }

        .profile-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .profile-card h3 {
            font-size: 17px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
        }

        .profile-detail {
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        .profile-label {
            display: block;
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .profile-value {
            font-size: 14px;
            color: #374151;
        }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        /* Toggle button */
        #viewToggle {
            background: #2563eb;
            color: white;
            padding: 9px 16px;
            border-radius: 7px;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }

        #viewToggle:hover {
            background: #1d4ed8;
        }

        /* Table wrapper */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        /* Search input */
        .dt-search input {
            border: 1px solid #d1d5db !important;
            border-radius: 7px !important;
            padding: 8px 12px !important;
            margin-left: 8px !important;
        }

        /* Page length dropdown */
        .dt-length select {
            border: 1px solid #d1d5db !important;
            border-radius: 6px !important;
            padding: 5px 8px !important;
        }

        @media (max-width: 600px) {
            body {
                padding: 12px;
            }

            #profileCards {
                grid-template-columns: 1fr;
            }
        }
    </style>

</head>

<body class="bg-gray-50 p-6">

    <div class="max-w-6xl mx-auto bg-white shadow-md rounded-lg overflow-hidden">

        <!-- Heading -->
        <div class="px-6 py-4 border-b border-gray-200">

            <h2 class="text-xl font-semibold text-gray-800">
                User Profiles (18 Records)
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Manage and view user profile information.
            </p>

        </div>

        <div class="p-6">

            <!-- Card / Table Toggle -->
            <div class="flex justify-end mb-5">

                <button type="button" id="viewToggle">
                    View Cards
                </button>

            </div>

            <!-- Table Container -->
            <div class="table-container">

                <table id="demoTable"
                       class="display w-full text-sm">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role / Type</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>Joined Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td>1</td>
                            <td>Aarav Sharma</td>
                            <td>aarav.sharma@example.com</td>
                            <td>Admin</td>
                            <td>Mumbai</td>
                            <td>Active</td>
                            <td>2025-01-12</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Priya Patel</td>
                            <td>priya.patel@example.com</td>
                            <td>Editor</td>
                            <td>Pune</td>
                            <td>Active</td>
                            <td>2025-01-18</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Rohan Kulkarni</td>
                            <td>rohan.k@example.com</td>
                            <td>User</td>
                            <td>Kolhapur</td>
                            <td>Inactive</td>
                            <td>2025-02-03</td>
                        </tr>

                        <tr>
                            <td>4</td>
                            <td>Sneha Deshmukh</td>
                            <td>sneha.d@example.com</td>
                            <td>Manager</td>
                            <td>Nagpur</td>
                            <td>Active</td>
                            <td>2025-02-14</td>
                        </tr>

                        <tr>
                            <td>5</td>
                            <td>Vikram Joshi</td>
                            <td>vikram.joshi@example.com</td>
                            <td>User</td>
                            <td>Bengaluru</td>
                            <td>Pending</td>
                            <td>2025-03-01</td>
                        </tr>

                        <tr>
                            <td>6</td>
                            <td>Ananya Nair</td>
                            <td>ananya.nair@example.com</td>
                            <td>Editor</td>
                            <td>Kochi</td>
                            <td>Active</td>
                            <td>2025-03-10</td>
                        </tr>

                        <tr>
                            <td>7</td>
                            <td>Kabir Verma</td>
                            <td>kabir.verma@example.com</td>
                            <td>User</td>
                            <td>Delhi</td>
                            <td>Active</td>
                            <td>2025-03-22</td>
                        </tr>

                        <tr>
                            <td>8</td>
                            <td>Meera Iyer</td>
                            <td>meera.iyer@example.com</td>
                            <td>Admin</td>
                            <td>Chennai</td>
                            <td>Active</td>
                            <td>2025-04-05</td>
                        </tr>

                        <tr>
                            <td>9</td>
                            <td>Aditya Rao</td>
                            <td>aditya.rao@example.com</td>
                            <td>User</td>
                            <td>Hyderabad</td>
                            <td>Inactive</td>
                            <td>2025-04-19</td>
                        </tr>

                        <tr>
                            <td>10</td>
                            <td>Kavya Menon</td>
                            <td>kavya.menon@example.com</td>
                            <td>Manager</td>
                            <td>Thiruvananthapuram</td>
                            <td>Active</td>
                            <td>2025-05-02</td>
                        </tr>

                        <tr>
                            <td>11</td>
                            <td>Siddharth Malhotra</td>
                            <td>sid.malhotra@example.com</td>
                            <td>User</td>
                            <td>Jaipur</td>
                            <td>Pending</td>
                            <td>2025-05-15</td>
                        </tr>

                        <tr>
                            <td>12</td>
                            <td>Neha Gupta</td>
                            <td>neha.gupta@example.com</td>
                            <td>Editor</td>
                            <td>Lucknow</td>
                            <td>Active</td>
                            <td>2025-06-08</td>
                        </tr>

                        <tr>
                            <td>13</td>
                            <td>Arjun Mehta</td>
                            <td>arjun.mehta@example.com</td>
                            <td>User</td>
                            <td>Ahmedabad</td>
                            <td>Active</td>
                            <td>2025-06-21</td>
                        </tr>

                        <tr>
                            <td>14</td>
                            <td>Divya Reddy</td>
                            <td>divya.reddy@example.com</td>
                            <td>Manager</td>
                            <td>Visakhapatnam</td>
                            <td>Inactive</td>
                            <td>2025-07-04</td>
                        </tr>

                        <tr>
                            <td>15</td>
                            <td>Karan Singh</td>
                            <td>karan.singh@example.com</td>
                            <td>User</td>
                            <td>Chandigarh</td>
                            <td>Active</td>
                            <td>2025-07-19</td>
                        </tr>

                        <tr>
                            <td>16</td>
                            <td>Pooja Choudhary</td>
                            <td>pooja.c@example.com</td>
                            <td>Editor</td>
                            <td>Indore</td>
                            <td>Pending</td>
                            <td>2025-08-11</td>
                        </tr>

                        <tr>
                            <td>17</td>
                            <td>Nikhil Patil</td>
                            <td>nikhil.patil@example.com</td>
                            <td>Admin</td>
                            <td>Nashik</td>
                            <td>Active</td>
                            <td>2025-08-29</td>
                        </tr>

                        <tr>
                            <td>18</td>
                            <td>Riya Sen</td>
                            <td>riya.sen@example.com</td>
                            <td>Admin</td>
                            <td>Chennai</td>
                            <td>Active</td>
                            <td>2025-04-05</td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Cards Container -->
            <div id="profileCards"></div>

        </div>

    </div>


    <!-- DataTables Initialization and Custom Card View -->
    <script>

        // Initialize DataTables
        const table = new DataTable('#demoTable', {

            searching: true,

            paging: true,

            ordering: true,

            pageLength: 10,

            lengthMenu: [5, 10, 25, 50],

            order: [[0, 'asc']],

            layout: {

                topStart: 'pageLength',

                topEnd: {
                    search: {
                        placeholder: 'Search profiles...'
                    }
                },

                bottomStart: 'info',

                bottomEnd: 'paging'

            }

        });


        // Get HTML elements
        const viewToggle = document.getElementById('viewToggle');

        const profileCards = document.getElementById('profileCards');

        const demoTable = document.getElementById('demoTable');


        // Track current view
        let isCardView = false;


        // Convert text to safe HTML
        function escapeHtml(value) {

            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

        }


        // Generate cards from currently displayed DataTables rows
        function renderCards() {

            profileCards.innerHTML = '';

            const currentRows = table
                .rows({
                    page: 'current',
                    search: 'applied',
                    order: 'applied'
                })
                .nodes()
                .toArray();

            currentRows.forEach(function(row) {

                const cells = Array.from(row.querySelectorAll('td'))
                    .map(function(cell) {
                        return cell.textContent.trim();
                    });

                const id = cells[0] || '';
                const name = cells[1] || '';
                const email = cells[2] || '';
                const role = cells[3] || '';
                const city = cells[4] || '';
                const status = cells[5] || '';
                const joinedDate = cells[6] || '';

                let statusClass = 'status-pending';

                if (status.toLowerCase() === 'active') {
                    statusClass = 'status-active';
                } else if (status.toLowerCase() === 'inactive') {
                    statusClass = 'status-inactive';
                }

                const card = document.createElement('div');

                card.className = 'profile-card';

                card.innerHTML = `
                    <div class="flex justify-between items-start gap-3 mb-4">

                        <div>
                            <h3>${escapeHtml(name)}</h3>
                            <p class="text-xs text-gray-400">
                                Profile ID: ${escapeHtml(id)}
                            </p>
                        </div>

                        <span class="status ${statusClass}">
                            ${escapeHtml(status)}
                        </span>

                    </div>

                    <div class="profile-detail">
                        <span class="profile-label">Email</span>
                        <span class="profile-value">
                            ${escapeHtml(email)}
                        </span>
                    </div>

                    <div class="profile-detail">
                        <span class="profile-label">Role / Type</span>
                        <span class="profile-value">
                            ${escapeHtml(role)}
                        </span>
                    </div>

                    <div class="profile-detail">
                        <span class="profile-label">City</span>
                        <span class="profile-value">
                            ${escapeHtml(city)}
                        </span>
                    </div>

                    <div class="profile-detail">
                        <span class="profile-label">Joined Date</span>
                        <span class="profile-value">
                            ${escapeHtml(joinedDate)}
                        </span>
                    </div>
                `;
                profileCards.appendChild(card);
            });
        }

        // Refresh cards whenever DataTables redraws
        table.on('draw', function() {
            if (isCardView) {
                renderCards();
            }
        });

        // Switch between Table View and Card View
        viewToggle.addEventListener('click', function() {
            isCardView = !isCardView;
            if (isCardView) {
                // Generate cards
                renderCards();
                // Hide table, show cards
                demoTable.style.display = 'none';
                profileCards.style.display = 'grid';
                viewToggle.textContent = 'View Table';
            } else {
                // Show table, hide cards
                demoTable.style.display = '';
                profileCards.style.display = 'none';
                viewToggle.textContent = 'View Cards';
                // Recalculate table column widths
                table.columns.adjust().draw(false);
            }

        });

    </script>

</body>

</html>
