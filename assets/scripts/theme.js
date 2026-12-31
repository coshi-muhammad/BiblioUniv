// loaded right after the header so the theme is set before the page content shows
(function () {
  const root = document.documentElement;
  const button = document.getElementById("theme-toggle");

  function apply(theme) {
    root.dataset.theme = theme;
    button.textContent = theme === "dark" ? "Light mode" : "Dark mode";
  }

  const system = matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
  apply(localStorage.getItem("theme") || system);

  button.addEventListener("click", function () {
    const theme = root.dataset.theme === "dark" ? "light" : "dark";
    apply(theme);
    localStorage.setItem("theme", theme);
  });
})();
