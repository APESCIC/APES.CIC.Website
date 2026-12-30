<script>
(function () {
  var theme = "light";
  try {
    var stored = window.localStorage.getItem("apes-theme");
    if (stored === "dark" || stored === "light") {
      theme = stored;
    }
  } catch (error) {
    theme = "light";
  }
  document.documentElement.setAttribute("data-theme", theme);
  document.documentElement.style.colorScheme = theme;
  var meta = document.querySelector('meta[name="theme-color"]');
  if (meta) {
    meta.setAttribute("content", theme === "dark" ? "#102226" : "#008C8C");
  }
})();
</script>
