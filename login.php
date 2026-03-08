<?php include 'header.php'; ?>
<div class="auth-wrapper">
    <div class="glass-card auth-card animate-fade-in">
        <h2 class="text-center">Welcome Back</h2>
        <p class="text-center mb-4">Login to your account</p>
        
        <div id="msgContainer"></div>

        <form id="loginForm">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" placeholder="john@example.com" value="demo@demo.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••" value="password" required>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Login</button>
        </form>
        <p class="text-center mt-4">Don't have an account? <a href="register.php">Register</a></p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const email = form.email.value;
        const password = form.password.value;
        const msg = document.getElementById('msgContainer');
        
        try {
            const res = await fetch('api/auth.php?action=login', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email, password })
            });
            const data = await res.json();
            
            if(data.success) {
                showMessage(msg, 'success', 'Login successful! Redirecting...');
                setTimeout(() => window.location.href = 'dashboard.php', 1000);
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
