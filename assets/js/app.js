document.addEventListener('DOMContentLoaded', () => {
    // Reveal animations on scroll
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    document.querySelectorAll('.glass-card, .item-card').forEach((el) => {
        el.style.opacity = '0';
        el.style.animationFillMode = 'forwards';
        observer.observe(el);
    });

    // File input visual feedback
    const fileInputs = document.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            if (fileName) {
                let fileNameDisplay = this.nextElementSibling;
                if (!fileNameDisplay || !fileNameDisplay.classList.contains('file-name-display')) {
                    fileNameDisplay = document.createElement('span');
                    fileNameDisplay.className = 'file-name-display';
                    fileNameDisplay.style.fontSize = '0.85rem';
                    fileNameDisplay.style.color = 'var(--text-muted)';
                    fileNameDisplay.style.marginLeft = '1rem';
                    this.parentNode.insertBefore(fileNameDisplay, this.nextSibling);
                }
                fileNameDisplay.textContent = fileName;
            }
        });
    });

    // API Integration: Auth Check
    checkAuthStatus();
});

// Update Navbar based on Auth Status
async function checkAuthStatus() {
    try {
        const res = await fetch('api/auth.php?action=me');
        const data = await res.json();
        
        const navLinks = document.querySelector('.nav-links');
        if (data.logged_in) {
            navLinks.innerHTML = `
                <a href="search.php" class="nav-link">Search Items</a>
                <a href="post_lost.php" class="nav-link">Post Lost</a>
                <a href="post_found.php" class="nav-link">Post Found</a>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="#" onclick="logoutUser()" class="nav-btn">Logout (${data.name})</a>
            `;
        } else {
            navLinks.innerHTML = `
                <a href="search.php" class="nav-link">Search Items</a>
                <a href="login.php" class="nav-link">Login</a>
                <a href="register.php" class="nav-btn">Register</a>
            `;
        }
    } catch(err) {
        console.error("Error checking auth:", err);
    }
}

async function logoutUser() {
    await fetch('api/auth.php?action=logout', { method: 'POST' });
    window.location.href = 'index.php';
}

// Display Messages inside forms
function showMessage(container, type, text) {
    if(!container) return;
    const isError = type === 'error';
    const bg = isError ? 'rgba(239, 68, 68, 0.1)' : 'rgba(16, 185, 129, 0.1)';
    const color = isError ? 'var(--danger)' : 'var(--success)';
    container.innerHTML = `<div style="color: ${color}; margin-bottom: 1rem; text-align: center; background: ${bg}; padding: 0.5rem; border-radius: 8px;">${text}</div>`;
}
