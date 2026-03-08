<?php
$item_id = isset($_GET['item']) ? htmlspecialchars($_GET['item']) : '';
include 'header.php'; 
?>
<div style="max-width: 600px; margin: 2rem auto;">
    <div class="glass-card animate-fade-in">
        <h2 style="margin-bottom: 0.5rem;">Claim This Item</h2>
        <p class="mb-4">Please provide proof that this item belongs to you (e.g., serial number, hidden details, etc.).</p>
        
        <div id="msgContainer"></div>

        <form id="claimForm">
            <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
            <div class="form-group">
                <label for="proof">Proof of Ownership</label>
                <textarea name="proof" id="proof" placeholder="Describe identifying marks, contents, or serial numbers..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary mt-4">Submit Claim</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', async () => {
    // Setup Guard
    const authRes = await fetch('api/auth.php?action=me');
    const authData = await authRes.json();
    if (!authData.logged_in) {
        window.location.href = 'login.php';
        return;
    }

    const form = document.getElementById('claimForm');
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const payload = {
            item_id: form.item_id.value,
            proof: form.proof.value
        };
        const msg = document.getElementById('msgContainer');
        
        try {
            const res = await fetch('api/claims.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            
            if(data.success) {
                showMessage(msg, 'success', data.message + ' <a href="dashboard.php" style="color:white; text-decoration:underline;">Back to Dashboard</a>');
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
