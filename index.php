<?php include 'header.php'; ?>
<div class="hero">
    <h1>Find What's Lost, <br>Return What's Found</h1>
    <p>A community-driven digital platform helping you match lost items with their rightful owners.</p>
    
    <div class="glass-card" style="margin-top: 2rem;">
        <form action="search.php" method="get" class="search-form">
            <input type="text" name="search" placeholder="Search for items (e.g., 'Keys', 'Wallet')" required>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>

    <div style="margin-top: 3rem; display: flex; gap: 1rem; justify-content: center;">
        <a href="post_lost.php" class="btn btn-primary" style="width: auto;">I Lost Something</a>
        <a href="post_found.php" class="btn" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); color: white; width: auto;">I Found Something</a>
    </div>
</div>
<?php include 'footer.php'; ?>
