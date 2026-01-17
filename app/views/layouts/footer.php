</body>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- offcanvas script bootstrap improvised -->
<script>
        // Open main sidebar when the button is clicked
        document.getElementById('openFromRight').addEventListener('click', function() {
            var leftOffcanvas = new bootstrap.Offcanvas(document.getElementById('enhancedOffcanvas'));
            leftOffcanvas.show();
        });
        
        // Add active state to sidebar navigation items
        document.querySelectorAll('.sidebar-nav-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // Prevent default only if it's not a real navigation link
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
                
                // Remove active class from all links
                document.querySelectorAll('.sidebar-nav-link').forEach(item => {
                    item.classList.remove('active');
                });
                
                // Add active class to clicked link
                this.classList.add('active');
            });
        });
        
        // Demo options functionality
        document.getElementById('toggleAnimations').addEventListener('click', function(e) {
            e.preventDefault();
            const root = document.documentElement;
            const currentSpeed = getComputedStyle(root).getPropertyValue('--transition-speed');
            const newSpeed = currentSpeed === '0.3s' ? '0s' : '0.3s';
            root.style.setProperty('--transition-speed', newSpeed);
            
            // Update button text
            const icon = this.querySelector('i');
            if (newSpeed === '0s') {
                icon.className = 'bi bi-toggle-off me-2';
                this.innerHTML = '<i class="bi bi-toggle-off me-2"></i> Animations Off';
            } else {
                icon.className = 'bi bi-toggle-on me-2';
                this.innerHTML = '<i class="bi bi-toggle-on me-2"></i> Animations On';
            }
        });
        
        // Change sidebar width
        document.querySelectorAll('[data-width]').forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();
                const width = this.getAttribute('data-width');
                document.documentElement.style.setProperty('--sidebar-width', width + 'px');
                
                // Update active state
                document.querySelectorAll('[data-width]').forEach(el => {
                    el.classList.remove('active');
                });
                this.classList.add('active');
            });
        });
        
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Additional functionality to open right sidebar if needed
        document.getElementById('openInfoPanel').addEventListener('click', function() {
            var rightOffcanvas = new bootstrap.Offcanvas(document.getElementById('rightOffcanvas'));
            rightOffcanvas.show();
        });
    </script>

    <script>
        // Password visibility toggle
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Form submission handling with SweetAlert
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const username = formData.get('username');
            const password = formData.get('password');
            
            // Simple validation (you can add more complex validation)
            if (!username.trim() || !password.trim()) {
                showErrorAlert('Validation Error', 'Please fill in all required fields.');
                return;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Authenticating...';
            submitBtn.disabled = true;
            
            // Simulate API call (replace with actual fetch to your backend)
            setTimeout(() => {
                // In real implementation, you would send a fetch request to your PHP backend
                // For this example, we'll just submit the form normally
                // but you can replace with AJAX if needed
                
                this.submit();
            }, 1000);
        });
        
        // Function to show error alerts
        function showErrorAlert(title, message) {
            Swal.fire({
                icon: 'error',
                title: title,
                text: message,
                confirmButtonColor: '#e74a3b',
                confirmButtonText: 'Try Again',
                customClass: {
                    confirmButton: 'btn btn-danger'
                }
            });
        }
        
        // Function to show success alerts
        function showSuccessAlert(title, message) {
            Swal.fire({
                icon: 'success',
                title: title,
                text: message,
                confirmButtonColor: '#1cc88a',
                timer: 2000,
                showConfirmButton: false
            });
        }
        
        // PHP error handling with SweetAlert
        <?php if(!empty($error)): ?>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: '<?= addslashes($error) ?>',
                confirmButtonColor: '#e74a3b',
                confirmButtonText: 'OK'
            });
        });
        <?php endif; ?>
        
        // Add input animation on focus
        const inputs = document.querySelectorAll('.form-control');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.classList.add('animate__animated', 'animate__pulse');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.parentElement.classList.remove('animate__animated', 'animate__pulse');
            });
        });
    </script>
</html>