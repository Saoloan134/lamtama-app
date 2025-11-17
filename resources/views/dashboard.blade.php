<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lamtama</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style> 
        :root {
            --primary-dark: #284240; /* Deep Forest Green */
            --primary-light: #3a5c5a; /* Slightly lighter for hover/active */
            --secondary-accent: #c8b8aa; /* Soft Gold */
            --light-bg: #f7f7f7;
            --text-dark: #333333;
            --text-light: #555555;
            --white: #ffffff;
            --border-color: #e0e0e0;
            --input-bg: #f0f0f0;
            --button-blue: #3b82f6; /* Blue for download PDF */
            --button-blue-hover: #2563eb;
            --shadow-light: rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--light-bg);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh; /* Pastikan main content mengisi tinggi */
        }

        @vite('resources/css/app.css')
    </head>
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
        }

        .data-table td {
            font-size: 0.95em;
            color: var(--text-dark);
        }

        .data-table tbody tr:hover {
            background-color: rgba(var(--secondary-accent), 0.1); /* Hover row */
        }

        .data-table input[type="checkbox"] {
            margin-right: 10px;
            accent-color: var(--primary-dark); /* Warna checkbox */
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .data-table a {
            color: var(--button-blue);
            text-decoration: none;
            font-weight: 500;
        }

        .data-table a:hover {
            text-decoration: underline;
        }

        /* Responsive Adjustments */
        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }
            .sidebar-header h2 {
                font-size: 1.5em;
            }
            .main-content {
                padding: 25px;
            }
            .filters {
                gap: 15px;
            }
            .filter-group {
                min-width: unset;
                flex: 1 1 45%; /* Dua kolom pada tablet */
            }
            .download-btn {
                flex: 1 1 100%; /* Tombol download di baris baru */
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                padding: 15px;
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 2px 8px var(--shadow-light);
                z-index: 100;
            }
            .sidebar-header {
                margin-bottom: 0;
                padding: 0;
            }
            .sidebar-nav {
                display: none; /* Sembunyikan nav di mobile, bisa toggle dengan JS */
            }
            .logout-form {
                display: none; /* Sembunyikan logout di mobile */
            }
            .main-content {
                padding: 20px;
            }
            .filters {
                flex-direction: column;
                gap: 15px;
            }
            .filter-group {
                width: 100%;
                flex: none;
            }
            .download-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Dashboard</h2>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#" class="active">Dashboard</a></li>
                <li><a href="#">Orders</a></li>
                <li><a href="#">Transaction</a></li>
                <li><a href="#">Package selection</a></li>
                <li><a href="#">Category</a></li>
                <li><a href="#">Customers</a></li>
                <li><a href="#">Ambulance</a></li>
                <li><a href="#">Orders</a></li>
            </ul>
        </nav>
        <form class="logout-form" method="POST" action="/logout">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <main class="main-content">
        <header class="main-header">
            <h1>Sales Information</h1>
            <div class="user-profile">
                <button class="download-btn">Download PDF</button>
                <img src="https://i.ibb.co/Lh2B1cR/profile.jpg" alt="User Profile"> </div>
        </header>

        <div class="sales-info-section">
            <div class="filters">
                <div class="filter-group"> <label for="customerID">Customer ID</label>
                    <input type="text" id="customerID" placeholder="Enter Costumer Name">
                </div>
                <div class="filter-group">
                    <label for="orderID">Order ID</label>
                    <input type="text" id="orderID" placeholder="Enter Order ID">
                </div>
                <div class="filter-group">
                    <label for="startDate">Start Date</label>
                    <input type="date" id="startDate">
                </div>
                <div class="filter-group">
                    <label for="endDate">End Date</label>
                    <input type="date" id="endDate">
                </div>
            </div>

            <div class="data-table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th><input type="checkbox" id="selectAll"></th>
                            <th>Report ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Total Sales</th>
                            <th>Total Units Sold</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA68</a></td>
                            <td>23/09/2022</td>
                            <td>Jacob Marcus</td>
                            <td>$100</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA69</a></td>
                            <td>23/09/2022</td>
                            <td>Jane Doe</td>
                            <td>$150</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA70</a></td>
                            <td>24/09/2022</td>
                            <td>John Smith</td>
                            <td>$200</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA71</a></td>
                            <td>24/09/2022</td>
                            <td>Emily White</td>
                            <td>$120</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA72</a></td>
                            <td>25/09/2022</td>
                            <td>Michael Brown</td>
                            <td>$180</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA73</a></td>
                            <td>25/09/2022</td>
                            <td>Sarah Green</td>
                            <td>$90</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA74</a></td>
                            <td>26/09/2022</td>
                            <td>David Blue</td>
                            <td>$110</td>
                            <td>$000</td>
                        </tr>
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="#">#AHGA75</a></td>
                            <td>26/09/2022</td>
                            <td>Olivia Black</td>
                            <td>$130</td>
                            <td>$000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>