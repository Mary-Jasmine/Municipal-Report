<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Health App</title>
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2980b9;
            --text-color: #333;
            --light-text: #777;
            --bg-color: #f9f9f9;
            --card-bg: #fff;
            --border-color: #e0e0e0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --radius: 8px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            line-height: 1.6;
        }

        .container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: white;
            padding: 20px 0;
            transition: all 0.3s;
            box-shadow: var(--shadow);
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 600;
        }

        .sidebar-menu {
            list-style: none;
        }

        .sidebar-menu li {
            margin-bottom: 5px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .page-header p {
            color: var(--light-text);
        }

        /* Profile Card Styles */
        .profile-card {
            background-color: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 30px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background-color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin-right: 20px;
        }

        .profile-info h2 {
            font-size: 1.5rem;
            margin-bottom: 5px;
        }

        .profile-info p {
            color: var(--light-text);
        }

        .profile-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .detail-item {
            margin-bottom: 15px;
        }

        .detail-item label {
            display: block;
            font-weight: 500;
            margin-bottom: 5px;
            color: var(--light-text);
            font-size: 0.9rem;
        }

        .detail-item p {
            font-size: 1rem;
        }

        .divider {
            height: 1px;
            background-color: var(--border-color);
            margin: 25px 0;
        }

        /* Tools Section */
        .tools-section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 1.3rem;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .tool-card {
            background-color: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .tool-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .tool-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .tool-card h3 {
            font-size: 1rem;
            font-weight: 500;
        }

        /* Explore Section */
        .explore-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .explore-item {
            background-color: var(--card-bg);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 15px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }

        .explore-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .explore-icon {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .explore-item h3 {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
            }
            
            .profile-header {
                flex-direction: column;
                text-align: center;
            }
            
            .profile-avatar {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .tools-grid, .explore-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .tools-grid, .explore-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Health App</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active"><i>👤</i> User Profile</a></li>
                <li><a href="settings.html"><i>⚙️</i> Settings</a></li>
                <li><a href="#"><i>📊</i> Analytics Dashboard</a></li>
                <li><a href="#"><i>📝</i> Submit Report</a></li>
                <li><a href="#"><i>📞</i> Hotlines</a></li>
                <li><a href="#"><i>🗺️</i> Heatmap</a></li>
                <li><a href="#"><i>📢</i> Announcements</a></li>
                <li><a href="#"><i>🩹</i> First Aid Resources</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="page-header">
                <h1>User Profile</h1>
                <p>View and manage your personal information</p>
            </div>

            <!-- Profile Information Card -->
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">EV</div>
                    <div class="profile-info">
                        <h2>Elara Vance</h2>
                        <p>Registered User</p>
                    </div>
                </div>

                <div class="profile-details">
                    <div class="detail-item">
                        <label>Full Name</label>
                        <p>Elara Vance</p>
                    </div>
                    <div class="detail-item">
                        <label>Email</label>
                        <p>elara.vance@example.com</p>
                    </div>
                    <div class="detail-item">
                        <label>Contact Number</label>
                        <p>+639171234567</p>
                    </div>
                    <div class="detail-item">
                        <label>Barangay</label>
                        <p>Barangay San Roque</p>
                    </div>
                    <div class="detail-item">
                        <label>Age</label>
                        <p>32</p>
                    </div>
                    <div class="detail-item">
                        <label>Sex</label>
                        <p>Female</p>
                    </div>
                </div>

                <div class="divider"></div>

                <!-- Edit Profile Button -->
                <button class="logout-btn" id="edit-profile-btn">Edit Profile</button>
            </div>

            <!-- Official Tools Section -->
            <div class="tools-section">
                <h2 class="section-title">OFFICIAL TOOLS</h2>
                <div class="tools-grid">
                    <div class="tool-card" id="analytics-dashboard">
                        <div class="tool-icon">📊</div>
                        <h3>Analytics Dashboard</h3>
                    </div>
                    <div class="tool-card" id="submit-report">
                        <div class="tool-icon">📝</div>
                        <h3>Submit Report</h3>
                    </div>
                    <div class="tool-card" id="hotlines">
                        <div class="tool-icon">📞</div>
                        <h3>Hotlines</h3>
                    </div>
                </div>
            </div>

            <!-- Explore Section -->
            <div class="tools-section">
                <h2 class="section-title">EXPLORE</h2>
                <div class="explore-grid">
                    <div class="explore-item" id="heatmap">
                        <div class="explore-icon">🗺️</div>
                        <h3>Heatmap</h3>
                    </div>
                    <div class="explore-item" id="announcements">
                        <div class="explore-icon">📢</div>
                        <h3>Announcements</h3>
                    </div>
                    <div class="explore-item" id="first-aid">
                        <div class="explore-icon">🩹</div>
                        <h3>First Aid Resources</h3>
                    </div>
                    <div class="explore-item" id="settings">
                        <div class="explore-icon">⚙️</div>
                        <h3>Settings</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Edit Profile Button
        document.getElementById('edit-profile-btn').addEventListener('click', function() {
            alert('Edit Profile feature would open here in a real application');
            // In a real app, this would open a form to edit profile details
        });

        // Tool Cards Functionality
        document.getElementById('analytics-dashboard').addEventListener('click', function() {
            alert('Opening Analytics Dashboard...');
            // In a real app, this would navigate to the analytics dashboard
        });

        document.getElementById('submit-report').addEventListener('click', function() {
            alert('Opening Report Submission Form...');
            // In a real app, this would open the report submission form
        });

        document.getElementById('hotlines').addEventListener('click', function() {
            alert('Displaying Emergency Hotlines...');
            // In a real app, this would show a list of emergency contacts
        });

        // Explore Items Functionality
        document.getElementById('heatmap').addEventListener('click', function() {
            alert('Opening Health Heatmap...');
            // In a real app, this would show a health heatmap of the area
        });

        document.getElementById('announcements').addEventListener('click', function() {
            alert('Opening Announcements...');
            // In a real app, this would show the latest announcements
        });

        document.getElementById('first-aid').addEventListener('click', function() {
            alert('Opening First Aid Resources...');
            // In a real app, this would show first aid guides and resources
        });

        document.getElementById('settings').addEventListener('click', function() {
            window.location.href = 'settings.html';
            // Navigate to the settings page
        });
    </script>
</body>
</html>