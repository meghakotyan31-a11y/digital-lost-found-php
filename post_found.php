<?php include 'header.php'; ?>
<div style="max-width: 600px; margin: 2rem auto;">
    <div class="glass-card animate-fade-in">
        <div style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h2 style="margin: 0; color: #6ee7b7;">Report a Found Item</h2>
            <span class="badge badge-found">Found</span>
        </div>
        <p class="mb-4">Help return a found item to its rightful owner.</p>
        
        <div id="msgContainer"></div>

        <form id="postFoundForm" enctype="multipart/form-data">
            <input type="hidden" name="type" value="found">
            <div class="form-group">
                <label for="title">Item Name</label>
                <input type="text" name="title" id="title" placeholder="e.g., Set of keys with blue keychain" required>
            </div>
            <div class="form-group">
                <label for="description">Description (Be vague on specific details to verify the true owner)</label>
                <textarea name="description" id="description" placeholder="Describe the item..." required></textarea>
            </div>
            <div class="form-group">
                <label for="location">Location Found</label>
                <input type="text" name="location" id="location" placeholder="e.g., Library 2nd floor" required>
            </div>
            <div class="form-group">
                <label for="date">Date Found</label>
                <input type="date" name="date" id="date" required>
            </div>
            <div class="form-group">
                <label for="image">Upload Image (Optional)</label>
                <div style="padding: 1rem; border: 1px dashed var(--glass-border); border-radius: 8px; text-align: center; background: rgba(0,0,0,0.2);">
                    <input type="file" name="image" id="image" accept="image/*">
                </div>
            </div>
            <button type="submit" class="btn btn-primary mt-4" style="background: linear-gradient(135deg, #10b981, #34d399);">Post Found Item</button>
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

    const form = document.getElementById('postFoundForm');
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
