	<header class="header-section">
		<div class="header-bottom">
			<?php $active_page = basename($_SERVER['PHP_SELF']); ?>
			<div class="container" style="display: flex; align-items: center; justify-content: space-between; max-width: 100%; padding: 0 40px;">
				<div class="site-logo" style="flex: 0 0 auto; display: flex; align-items: center; margin-right: 60px;">
					<a href="index.php" style="text-decoration: none; white-space: nowrap;">
						<h3 style="color: #ffffff; font-family: 'Outfit', sans-serif; font-weight: 800; margin: 0; font-size: 24px; letter-spacing: 2px; text-shadow: 0 2px 10px rgba(0,0,0,0.5);">ELITE GYM NEPAL</h3>
					</a>
				</div>
                <div class="menu-wrapper" style="flex: 1; display: flex; justify-content: flex-end;">
				    <ul class="main-menu" style="margin: 0; padding-top: 0; display: flex; align-items: center; gap: 10px;">
					    <li style="margin: 0 15px;"><a href="index.php" class="<?php echo ($active_page == 'index.php' || $active_page == '') ? 'active' : ''; ?>">Home</a></li>
					    <li style="margin: 0 15px;"><a href="about.php" class="<?php echo ($active_page == 'about.php') ? 'active' : ''; ?>">About</a></li>
					    <li style="margin: 0 15px;"><a href="coaches.php" class="<?php echo ($active_page == 'coaches.php') ? 'active' : ''; ?>">Coaches</a></li>
					    <li style="margin: 0 15px;"><a href="contact.php" class="<?php echo ($active_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
					    
					    <?php if(!isset($_SESSION['uid']) || strlen($_SESSION['uid'])==0): ?>
						    <?php if(!isset($_SESSION['adminid']) || strlen($_SESSION['adminid'])==0): ?>
			                <li style="margin: 0 15px;"><a href="admin/" class="<?php echo (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) ? 'active' : ''; ?>">Admin</a></li>
                            <li style="margin: 0 15px;"><a href="login.php" class="<?php echo ($active_page == 'login.php') ? 'active' : ''; ?>">Login</a></li>
						    <?php else: ?>
							<li style="margin: 0 15px;"><a href="admin/index.php">Admin Dashboard</a></li>
							<li style="margin: 0 15px;"><a href="logout.php" class="btn btn-sm btn-danger text-white px-4" style="border-radius: 30px; font-weight: 700;">Logout</a></li>
							<?php endif; ?>
					    <?php else :?>
						    <li style="margin: 0 15px;"><a href="booking-history.php" class="<?php echo ($active_page == 'booking-history.php') ? 'active' : ''; ?>">History</a></li>
                            <li style="margin: 0 15px;"><a href="profile.php" class="<?php echo ($active_page == 'profile.php') ? 'active' : ''; ?>">Profile</a></li>
                            <li style="margin: 0 15px;"><a href="changepassword.php" class="<?php echo ($active_page == 'changepassword.php') ? 'active' : ''; ?>">Settings</a></li>
                            <li style="margin: 0 25px;"><a href="logout.php" class="btn btn-sm btn-danger text-white px-4" style="border-radius: 30px; font-weight: 700; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);">Logout</a></li>
						<?php endif;?>
				    </ul>
                </div>
                <div style="flex: 1;"></div>
			</div>
		</div>
	</header>