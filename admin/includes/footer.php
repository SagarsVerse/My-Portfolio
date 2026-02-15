</main>
</div>
<script>
    // Simple active nav highter
    const path = window.location.pathname;
    const page = path.split("/").pop();
    const links = {
        'dashboard.php': 'nav-dashboard',
        'manage-projects.php': 'nav-projects',
        'manage-articles.php': 'nav-blog',
        'manage-skills.php': 'nav-skills',
        'manage-updates.php': 'nav-timeline',
        'manage-messages.php': 'nav-messages',
        'manage-socials.php': 'nav-socials',
        'settings.php': 'nav-settings'
    };
    if (links[page]) {
        document.getElementById(links[page]).classList.add('active');
        document.getElementById('page-title').innerText = document.getElementById(links[page]).innerText.trim();
    }
</script>
</body>

</html>