<?php if(isset($_SESSION['user_id'])): ?>
            <ul>
                <li style="margin-left: auto;"><a href="web_homepage.php">Home</a></li>
                <li><a href="web_about.php">About</a></li>
                <li><a href="bhouse_catalog.php">Boarding Houses</a></li>
               
                <div class="user-profile" onclick="toggleUserMenu()" style="margin-left: auto;">
                <img src="../assets/profile-picture.png" alt="User" class="user-img">
                <span class="username">Rio</span>
                <div class="user-dropdown" id="userDropdown">
                    <a href="profile.php">👤 Profile</a>
                    <a href="settings.php">⚙️ Settings</a>
                    <a href="#" onclick="confirmLogout(event)">🚪 Logout</a>
                </div>
                </div>

            </ul>
        <?php else: ?>
            <ul>
                <li><a href="web_homepage.php">Home</a></li>
                <li><a href="web_about.php">About</a></li>
                <li><a href="bhouse_catalog.php">Boarding Houses</a></li>
                <li><a href="web_login.php">Login</a></li>
            </ul>
<?php endif; ?>