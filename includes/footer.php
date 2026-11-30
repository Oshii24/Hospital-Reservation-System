
</main>

<footer class="bg-dark text-light text-center py-3 mt-auto">
    <small>
        &copy; <?= date('Y') ?> City Hospital &middot;
        CCS2305 Web Programming Project
    </small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Our own JavaScript (bonus): confirm popups, password check, counter, fading messages -->
<script src="js/main.js"></script>

<script>
    const toggleButton = document.getElementById("themeToggle");

    if (toggleButton) {

        const savedTheme = localStorage.getItem("theme");

        if (savedTheme === "dark") {
            document.body.classList.add("dark-mode");
            toggleButton.innerHTML = "☀️ Light Mode";
        }

        toggleButton.addEventListener("click", function () {

            document.body.classList.toggle("dark-mode");

            if (document.body.classList.contains("dark-mode")) {

                localStorage.setItem("theme", "dark");
                toggleButton.innerHTML = "☀️ Light Mode";

            } else {

                localStorage.setItem("theme", "light");
                toggleButton.innerHTML = "🌙 Dark Mode";

            }
        });
    }
</script>

</body>
</html>
