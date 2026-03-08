<?php include 'header.php'; ?>
<div class="animate-fade-in" style="margin-top: 2rem;">
    <div class="glass-card" style="margin-bottom: 2rem;">
        <form id="searchForm" class="search-form">
            <input type="text" id="searchInput" placeholder="Search for items..." required style="flex: 1;">
            <button type="submit" class="btn btn-primary" style="width: auto;">Search</button>
        </form>
    </div>

    <h2 id="searchHeading">All Items</h2>
    
    <div id="itemsContainer" class="items-grid">
        <!-- Displayed by JS API -->
        <p>Loading items...</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Check auth for Claim button logic
    const authRes = await fetch('api/auth.php?action=me');
    const authData = await authRes.json();
    const currentUserId = authData.logged_in ? String(authData.user_id) : null;

    // Load Items function
    const loadItems = async (query = '') => {
        try {
            const endpoint = query ? `api/items.php?action=search&q=${encodeURIComponent(query)}` : `api/items.php?action=all`;
            const res = await fetch(endpoint);
            const data = await res.json();
            
            document.getElementById('searchHeading').textContent = query ? `Search Results for '${query}'` : 'All Items';
            const container = document.getElementById('itemsContainer');
            
            if (data.success && data.items.length > 0) {
                container.innerHTML = data.items.map(row => {
                    // Show claim button if logged in, it's a 'found' item, and it's NOT the user's own post
                    let claimBtnHTML = '';
                    if (currentUserId && currentUserId !== String(row.user_id) && row.type === 'found') {
                        claimBtnHTML = `<a href="claim.php?item=${row.id}" class="btn btn-primary mt-4" style="font-size: 0.85rem; padding: 0.5rem; display:block; text-align:center;">Claim This Item</a>`;
                    }
                    
                    return `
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
                            ${claimBtnHTML}
                        </div>
                    `;
                }).join('');
            } else {
                container.innerHTML = `
                    <div class="glass-card text-center" style="grid-column: 1 / -1; padding: 4rem 2rem;">
                        <p style="font-size: 1.2rem; margin-bottom: 1rem;">No items found.</p>
                    </div>`;
            }
        } catch (err) {
            console.error("Failed to load items", err);
        }
    };

    // Initial Load (handle GET param if passed from index search bar)
    const urlParams = new URLSearchParams(window.location.search);
    const initialKeyword = urlParams.get('search') || '';
    if(initialKeyword) {
        document.getElementById('searchInput').value = initialKeyword;
    }
    loadItems(initialKeyword);

    // Form Submit
    document.getElementById('searchForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const kw = document.getElementById('searchInput').value;
        // Update URL to be shareable
        const newUrl = kw ? `search.php?search=${encodeURIComponent(kw)}` : 'search.php';
        window.history.pushState({}, '', newUrl);
        loadItems(kw);
    });
});
</script>
<?php include 'footer.php'; ?>
