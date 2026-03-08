<?php include 'header.php'; ?>
<div class="auth-wrapper">
    <div class="glass-card auth-card animate-fade-in">
        <h2 class="text-center">Create an Account</h2>
        <p class="text-center mb-4">Join our community to post or claim items.</p>
        
        <div id="msgContainer"></div>

        <form id="registerForm">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" name="name" id="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="john@example.com" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number (Optional)</label>
                <input type="tel" name="phone" id="phone" placeholder="+1 234 567 8900">
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Register</button>
        </form>
        <p class="text-center mt-4">Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            name: form.name.value,
            email: form.email.value,
            phone: form.phone.value,
            password: form.password.value
        };
        const msg = document.getElementById('msgContainer');
        
        try {
            const res = await fetch('api/auth.php?action=register', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            
            if(data.success) {
                showMessage(msg, 'success', 'Registration successful! <a href="login.php" style="color:white; text-decoration:underline;">Login here</a>');
                form.reset();
            } else {
                showMessage(msg, 'error', data.message);
            }
        } catch (err) {
            showMessage(msg, 'error', 'Network connection failed.');
        }
    });
});
</script>
<?php include 'footer.php'; ?>
