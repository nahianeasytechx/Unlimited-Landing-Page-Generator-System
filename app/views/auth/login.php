<link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/login.css">

    <div class="login-wrapper">
        <!-- Left Panel -->
        <div class="left-panel">
            <div class="brand-logo">
                <i class="fas fa-shield-alt"></i>
                <h1>Landing Page Generation</h1>
            </div>
            
            <div class="welcome-content">
                <h2>Welcome to Landing Page Generator - Your Mini E-commerce </h2>
                <p>Create Landing Page ,Manage your entire system with powerful tools and insights. Access analytics, user management, and system configurations all in one place.</p>
            </div>

            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-chart-line"></i>
                    <div class="feature-text">
                        <h4>Real-time Analytics</h4>
                        <p>Monitor your system performance</p>
                    </div>
                </div>

                <div class="feature-item">
                    <i class="fas fa-users-cog"></i>
                    <div class="feature-text">
                        <h4>Product & Order System Management</h4>
                        <p>Complete control over user access</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users-cog"></i>
                    <div class="feature-text">
                        <h4>User & Employee Management</h4>
                        <p>Complete control over user access</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="login-header">
                <h2>Admin Login</h2>
                <p>Enter your credentials to access the dashboard</p>
            </div>
            
            <?php if(!empty($error)): ?>
                <div class="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input 
                            type="text" 
                            id="username"
                            name="username" 
                            class="form-control" 
                            placeholder="Enter your username"
                            required
                            autocomplete="username"
                        >
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input 
                            type="password" 
                            id="password"
                            name="password" 
                            class="form-control" 
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password"
                        >
                    </div>
                </div>
                
                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Sign In
                </button>
            </form>
            
            <div class="forgot-password">
                <a href="#"><i class="fas fa-question-circle"></i> Forgot Password?</a>
            </div>
        </div>
    </div>
