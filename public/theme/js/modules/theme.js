const STORAGE_KEY = "apes-theme";

function readStoredTheme() {
  try {
    const stored = window.localStorage.getItem(STORAGE_KEY);
    if (stored === "dark" || stored === "light") {
      return stored;
    }
  } catch (error) {
    return null;
  }
  return null;
}

function writeStoredTheme(theme) {
  try {
    window.localStorage.setItem(STORAGE_KEY, theme);
    return true;
  } catch (error) {
    return false;
  }
}

function applyTheme(theme) {
  const next = theme === "dark" ? "dark" : "light";
  document.documentElement.setAttribute("data-theme", next);
  document.documentElement.style.colorScheme = next;
  const meta = document.querySelector('meta[name="theme-color"]');
  if (meta) {
    meta.setAttribute("content", next === "dark" ? "#102226" : "#008C8C");
  }
  document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
    const dark = next === "dark";
    button.setAttribute("aria-pressed", dark ? "true" : "false");
    button.setAttribute("aria-label", dark ? "Use light theme" : "Use dark theme");
    const label = button.querySelector("[data-theme-toggle-label]");
    if (label) {
      label.textContent = dark ? "Light theme" : "Dark theme";
    }
  });
}

export function initTheme() {
  const stored = readStoredTheme();
  applyTheme(stored === "dark" ? "dark" : "light");

  document.querySelectorAll("[data-theme-toggle]").forEach((button) => {
    button.addEventListener("click", () => {
      const current = document.documentElement.getAttribute("data-theme") === "dark" ? "dark" : "light";
      const next = current === "dark" ? "light" : "dark";
      writeStoredTheme(next);
      applyTheme(next);
    });
  });
}
