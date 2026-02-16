<?php
require_once 'db.php';
function display_data(){
    global $con;
    $query = "select * from reservations";
    $result = mysqli_query($con, $query)
    return $result;
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="style2.css">
    <script defer>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            const sections = document.querySelectorAll('.section');




            // Function to activate the clicked section
            function activateSection(event) {
                // Remove 'active' class from all sidebar links
                sidebarLinks.forEach(link => link.classList.remove('active'));




                // Add 'active' class to the clicked link
                event.target.classList.add('active');




                // Hide all sections
                sections.forEach(section => section.classList.remove('active'));




                // Show the corresponding section based on the 'data-section' attribute
                const sectionId = event.target.getAttribute('data-section');
                const sectionToActivate = document.getElementById(sectionId);
                sectionToActivate.classList.add('active');
            }




            // Add event listeners to all sidebar links
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    event.preventDefault(); // Prevent the default anchor behavior
                    activateSection(event);
                });
            });




            // Set the first section and sidebar link to active by default
            sidebarLinks[0].classList.add('active');
            sections[0].classList.add('active');




            // Handle the review status change (Approve/Disapprove)
            document.querySelectorAll('.approve-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const row = this.closest('tr');
                    row.querySelector('.status').textContent = 'Approved';
                    row.querySelector('.approve-btn').disabled = true;
                    row.querySelector('.disapprove-btn').disabled = false;
                });
            });




            document.querySelectorAll('.disapprove-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const row = this.closest('tr');
                    row.querySelector('.status').textContent = 'Rejected';
                    row.querySelector('.approve-btn').disabled = false;
                    row.querySelector('.disapprove-btn').disabled = true;
                });
            });
        });
    </script>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <ul class="sidebar-menu">
                <li><a href="#" data-section="dashboard" class="active">Dashboard</a></li>
                <li><a href="#" data-section="reservations">Reservations</a></li>
                <li><a href="#" data-section="reviews">Reviews</a></li> <!-- Added Reviews link -->
                <li><a href="#" data-section="user-management">User Management</a></li>
                <li><a href="#" data-section="settings">Settings</a></li>
                <li><a href="#" data-section="logout">Log Out</a></li>
            </ul>
        </aside>




        <!-- Main Content -->
        <main class="content">
            <!-- Dashboard Section -->
            <section id="dashboard" class="section active">
                <header>
                    <h1>Dashboard</h1>
                    <p>Dashboard of the business</p>
                </header>
                <section class="cards">
                    <div class="card">
                        <h3>Total Reservations</h3>
                        <p>0</p>
                    </div>
                    <div class="card">
                        <h3>Active Users</h3>
                        <p>0</p>
                    </div>
                    <div class="card">
                        <h3>Pending Reservations</h3>
                        <p>0</p>
                    </div>
                </section>
                <section>
                    <h3>Recent Activity</h3>
                    <ul>
                        <li>Reservation #1 created by Kyle Romero on 2024-12-10.</li>
                        <li>User Janos Rawat updated profile on 2024-12-09.</li>
                        <li>Pending reservation #1024 for 2024-12-18.</li>
                    </ul>
                </section>
            </section>




            <!-- Reservations Section -->
            <section id="reservations" class="section">
                <header>
                    <h1>Reservations</h1>
                    <p>Room reservations</p>
                </header>
                <div>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                            <?php
                            while ($row =mysqli_fetch_assoc($result))
                            {
                            ?>
                            <td> <?php echo $row['ID'];  ?></td>
                            <td> <?php echo $row['ID'];  ?></td>
                            <td> <?php echo $row['ID'];  ?></td>
                            <td> <?php echo $row['ID'];  ?></td>
                            <td><a href = "#" class ="btn btn-primary"> Edit </a></td>
                            <td><a href = "#" class ="btn btn-primary"> Delete </a></td>
                            </tr>

                            <?php
                            }
                            
                            
                              ?>  
                            </tr>
                        </tbody>
                    </table>
                </div>
                <section>
                    <h3>Reservation Statistics</h3>
                    <ul>
                        <li>Total Reservations: 1</li>
                        <li>Pending: 10</li>
                        <li>Confirmed: 1</li>
                    </ul>
                </section>
            </section>




            <!-- Reviews Section -->
            <section id="reviews" class="section">
                <header>
                    <h1>Manage Reviews</h1>
                    <p>Filter and manage customer reviews here.</p>
                </header>
                <div>
                    <!-- Filter dropdown for review status -->
                    <label for="review-filter">Filter Reviews: </label>
                    <select id="review-filter">
                        <option value="all">All Reviews</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>Review</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="reviews-table">
                            <tr>
                                <td>1</td>
                                <td>Jomari Badong</td>
                                <td>The staffs have a very bad attitude towards their guests.</td>
                                <td class="status">Pending</td>
                                <td>
                                    <button class="approve-btn" disabled>Approve</button>
                                    <button class="disapprove-btn">Disapprove</button>
                                    <button>Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Clark Fajardo</td>
                                <td>SOLID BOSSING!!</td>
                                <td class="status">Pending</td>
                                <td>
                                    <button class="approve-btn">Approve</button>
                                    <button class="disapprove-btn" disabled>Disapprove</button>
                                    <button>Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Sashi Montilla</td>
                                <td>Perfect place for vacation</td>
                                <td class="status">Pending</td>
                                <td>
                                    <button class="approve-btn">Approve</button>
                                    <button class="disapprove-btn" disabled>Disapprove</button>
                                    <button>Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>




            <!-- User Management Section -->
            <section id="user-management" class="section">
                <header>
                    <h1>User Management</h1>
                    <p>Manage all users here.</p>
                </header>
                <div>
                    <h3>Current Users</h3>
                    <ul>
                        <li>Admin: kyle@gmail.com</li>
                        <li>User: fernan@gmail.com</li>
                        <li>User: cliff@gmail.com</li>
                    </ul>
                    <button>Add New User</button>
                </div>
            </section>




            <!-- Settings Section -->
            <section id="settings" class="section">
                <header>
                    <h1>Settings</h1>
                    <p>Adjust application settings here.</p>
                </header>
                <form>
                    <label for="site-title">Site Title:</label>
                    <input type="text" id="site-title" placeholder="Enter site title">
                    <br>
                    <label for="email">Admin Email:</label>
                    <input type="email" id="email" placeholder="Enter admin email">
                    <br>
                    <label for="timezone">Timezone:</label>
                    <select id="timezone">
                        <option value="utc">UTC</option>
                        <option value="est">EST</option>
                        <option value="pst">PST</option>
                    </select>
                    <br>
                    <button type="submit">Save Settings</button>
                </form>
            </section>


            <!-- Log Out Section -->
            <section id="logout" class="section">
                <header>
                    <h1>Log Out</h1>
                    <p>Click the button below to log out of the admin panel.</p>
                </header>
                <button onclick="location.href='home.html'" type="button">Log Out!</button>
            </section>
        </main>
    </div>
</body>
</html>