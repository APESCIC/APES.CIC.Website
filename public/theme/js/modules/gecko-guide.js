const STORAGE_KEY = "apesGeckoGuideMinimized";

function readMinimized() {
  try {
    return window.sessionStorage.getItem(STORAGE_KEY) === "1";
  } catch (error) {
    return false;
  }
}

function writeMinimized(minimized) {
  try {
    if (minimized) {
      window.sessionStorage.setItem(STORAGE_KEY, "1");
    } else {
      window.sessionStorage.removeItem(STORAGE_KEY);
    }
  } catch (error) {
    // Session storage can be unavailable; keep the in-memory UI state only.
  }
}

export function initGeckoGuide() {
  const root = document.querySelector("[data-gecko-guide]");

  if (!root) {
    return;
  }

  const minimizeButton = root.querySelector("[data-gecko-guide-minimize]");
  const restoreButton = root.querySelector("[data-gecko-guide-restore]");

  if (!minimizeButton || !restoreButton) {
    return;
  }

  minimizeButton.hidden = false;

  function setMinimized(minimized) {
    root.classList.toggle("is-minimized", minimized);
    restoreButton.hidden = !minimized;
    writeMinimized(minimized);
  }

  minimizeButton.addEventListener("click", () => {
    setMinimized(true);
    restoreButton.focus();
  });

  restoreButton.addEventListener("click", () => {
    setMinimized(false);
    minimizeButton.focus();
  });

  setMinimized(readMinimized());
}
