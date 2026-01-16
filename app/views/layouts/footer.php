</body>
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