<?php include 'header.php'; ?>
<div class="glass-card animate-fade-in" style="margin-top: 2rem;">
    <h2>Welcome to your Dashboard <span id="userNameDisplay"></span></h2>
    <p>Manage your reported items below.</p>
    
    <div style="margin: 2rem 0; display: flex; gap: 1rem;">
        <a href="post_lost.php" class="btn btn-primary" style="width: auto; background: linear-gradient(135deg, #ef4444, #f87171);">+ Report Lost Item</a>
        <a href="post_found.php" class="btn" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); color: #6ee7b7; width: auto;">+ Report Found Item</a>
    </div>

    <h3>Your Items</h3>
    <div id="itemsContainer" class="items-grid">
        <!-- Displayed by JS -->
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Check if user is logged in
    const authRes = await fetch('api/auth.php?action=me');
    const authData = await authRes.json();
    if (!authData.logged_in) {
        window.location.href = 'login.php';
        return;
    }
    
    document.getElementById('userNameDisplay').textContent = `- ${authData.name}`;

    // Load items
    try {
        const res = await fetch('api/items.php?action=my_items');
        const data = await res.json();
        
        const container = document.getElementById('itemsContainer');
        
        if (data.success && data.items.length > 0) {
            container.innerHTML = data.items.map(row => `
                <div class="glass-card item-card">
                    ${row.image ? `<img src="uploads/${row.image}" alt="Item Image" class="item-image" style="height: 250px;">` : `<div class="item-image" style="display:flex; align-items:center; justify-content:center; color: var(--text-muted); border: 1px dashed var(--glass-border); height: 250px;">No Image</div>`}
                    <h4>${row.title}</h4>
                    <p style="font-size: 0.9rem; flex: 1; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 0.5rem; margin-bottom: 0.5rem;">${row.description}</p>
                    
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem; background: rgba(0,0,0,0.2); padding: 0.75rem; border-radius: 8px;">
                        <strong style="color: #fff;">Posted By:</strong> ${row.poster_name}<br>
                        <strong style="color: #fff;">Contact:</strong> ${row.poster_phone || 'N/A'}<br>
                        <strong style="color: #fff;">Email:</strong> <a href="mailto:${row.poster_email}" style="color:var(--primary);">${row.poster_email}</a>
                    </div>

                    <div class="item-meta">
                        <span>📍 ${row.location}</span>
                        <span class="badge badge-${row.type}">${row.type.charAt(0).toUpperCase() + row.type.slice(1)}</span>
                    </div>
                </div>
            `).join('');
        } else {
            container.innerHTML = `<p class="text-muted" style="grid-column: 1 / -1;">You haven't posted any items yet.</p>`;
        }
    } catch (err) {
        console.error("Dashboard error", err);
    }
});
</script>
<?php include 'footer.php'; ?>
