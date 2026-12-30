
const themeToggle = document.querySelector("#theme-toggle");
const html = document.documentElement;

if (themeToggle) {
    themeToggle.addEventListener("click", () => {
        const currentTheme = html.getAttribute("data-bs-theme");
        const newTheme = currentTheme === "light" ? "dark" : "light";

        html.setAttribute("data-bs-theme", newTheme);

        themeToggle.textContent =
            newTheme === "dark" ? " Mode clair" : " Mode sombre";
    });
}
