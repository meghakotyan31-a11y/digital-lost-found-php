<?php include 'header.php'; ?>
<div style="max-width: 600px; margin: 2rem auto;">
    <div class="glass-card animate-fade-in">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0; color: #fca5a5;">Report a Lost Item</h2>
            <span class="badge badge-lost">Lost</span>
        </div>
        <p class="mb-4">Provide details about the item you lost to help the community find it.</p>
        
        <div id="msgContainer"></div>

        <form id="postLostForm" enctype="multipart/form-data">
            <input type="hidden" name="type" value="lost">
            <div class="form-group">
                <label for="title">Item Name</label>
                <input type="text" name="title" id="title" placeholder="e.g., Black Leather Wallet" required>
            </div>
            <div class="form-group">
                <label for="description">Description (Color, brand, identifying features)</label>
                <textarea name="description" id="description" placeholder="Describe the item in detail..." required></textarea>
            </div>
            <div class="form-group">
                <label for="location">Location Lost</label>
                <input type="text" name="location" id="location" placeholder="e.g., Central Park bus stop" required>
            </div>
            <div class="form-group">
                <label for="date">Date Lost</label>
                <input type="date" name="date" id="date" required>
            </div>
            <div class="form-group">
                <label for="image">Upload Image (Optional but recommended)</label>
                <div style="padding: 1rem; border: 1px dashed var(--glass-border); border-radius: 8px; text-align: center; background: rgba(0,0,0,0.2);">
                    <input type="file" name="image" id="image" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4" style="background: linear-gradient(135deg, #ef4444, #f87171);">Post Lost Item</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Basic Auth Guard
    const authRes = await fetch('api/auth.php?action=me');
    const authData = await authRes.json();
    if (!authData.logged_in) {
        window.location.href = 'login.php';
        return;
    }

    const form = document.getElementById('postLostForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const msg = document.getElementById('msgContainer');
        const formData = new FormData(form);
        
        try {
            const res = await fetch('api/items.php', {
                method: 'POST',
                body: formData
            });
            const data = await res.json();
            
            if(data.success) {
                showMessage(msg, 'success', data.message + ' <a href="dashboard.php" style="color:white;text-decoration:underline;">View Dashboard</a>');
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
