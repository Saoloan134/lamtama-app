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
            --primary-dark: #284240;
            --primary-light: #3a5c5a;
            --secondary-accent: #c8b8aa;
            --light-bg: #f7f7f7;
            --text-dark: #333333;
            --text-light: #555555;
            --white: #ffffff;
            --border-color: #e0e0e0;
            --input-bg: #f0f0f0;
            --button-blue: #3b82f6;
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
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--primary-dark);
            color: var(--white);
            padding: 20px;
            display: flex;
            flex-direction: column;
        }

        .sidebar-header {
            padding: 20px 0;
            margin-bottom: 20px;
            border-bottom: 1px solid var(--primary-light);
        }

        .sidebar-header h2 {
            margin: 0;
            font-size: 1.8em;
            color: var(--white);
        }

        .sidebar-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav a {
            color: var(--white);
            text-decoration: none;
            padding: 12px 15px;
            display: block;
            border-radius: 6px;
            margin-bottom: 5px;
            transition: background-color 0.3s;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background-color: var(--primary-light);
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
            background-color: var(--light-bg);
        }

        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .main-header h1 {
            margin: 0;
            font-size: 2em;
            color: var(--text-dark);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        /* Filters Section */
        .filters {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            min-width: 200px;
            flex: 1;
        }

        .filter-group label {
            margin-bottom: 8px;
            color: var(--text-light);
            font-weight: 500;
        }

        .filter-group input {
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
        }

        /* Table Styles */
        .data-table-container {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 4px var(--shadow-light);
            overflow: hidden;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .data-table th {
            background-color: var(--light-bg);
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Button Styles */
        .download-btn {
            background-color: var(--button-blue);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .download-btn:hover {
            background-color: var(--button-blue-hover);
        }

        .logout-button {
            background-color: transparent;
            color: var(--white);
            border: 1px solid var(--white);
            padding: 10px;
            width: 100%;
            margin-top: auto;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .logout-button:hover {
            background-color: var(--white);
            color: var(--primary-dark);
        }

        /* Stats Cards */
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: var(--white);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px var(--shadow-light);
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            color: var(--text-light);
            font-size: 0.9em;
            text-transform: uppercase;
        }

        .stat-card .value {
            font-size: 1.8em;
            font-weight: 600;
            color: var(--primary-dark);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }
            
            .filters {
                flex-direction: column;
            }
            
            .filter-group {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 10px;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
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
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Customers</a></li>
                <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a></li>
                <li><a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">Packages</a></li>
                <li><a href="{{ route('admin.coffins.index') }}" class="{{ request()->routeIs('admin.coffins.*') ? 'active' : '' }}">Tipe Peti</a></li>
                <li><a href="{{ route('admin.ambulances.index') }}" class="{{ request()->routeIs('admin.ambulances.*') ? 'active' : '' }}">Ambulances</a></li>
            </ul>
        </nav>
        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    <main class="main-content">
        <header class="main-header">
            <h1>Sales Information</h1>
            <div class="user-profile">
                <button class="download-btn">Download PDF</button>
                <img src="https://i.ibb.co/Lh2B1cR/profile.jpg" alt="User Profile">
            </div>
        </header>

        <div class="stats-container">
            <div class="stat-card">
                <h3>Today's Orders</h3>
                <div class="value">{{ $metrics['daily_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card">
                <h3>Monthly Orders</h3>
                <div class="value">{{ $metrics['total_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card">
                <h3>Monthly Revenue</h3>
                <div class="value">Rp {{ number_format($metrics['monthly_revenue'] ?? 0, 0, ',', '.') }}</div>
            </div>
            <div class="stat-card">
                <h3>Pending Orders</h3>
                <div class="value">{{ $metrics['pending_orders'] ?? 0 }}</div>
            </div>
        </div>

        <div class="sales-info-section">
            <div class="filters">
                <div class="filter-group">
                    <label for="customerID">Customer ID</label>
                    <input type="text" id="customerID" placeholder="Enter Customer Name">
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
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Package</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recent_orders as $order)
                        <tr>
                            <td><input type="checkbox"></td>
                            <td><a href="{{ route('admin.orders.show', $order->id) }}">#{{ $order->id }}</a></td>
                            <td>{{ $order->created_at->format('d/m/Y') }}</td>
                            <td>{{ $order->customer->name ?? 'N/A' }}</td>
                            <td>{{ $order->package->name ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($order->status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
