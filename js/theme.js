/* ==========================================================================
   ARTISAN GROCERY - THEME SWITCHER CONTROLLER (LIGHT / DARK MODE)
   Manages data-theme attribute on root element with localStorage persistence.
   ========================================================================== */

class ThemeController {
  constructor() {
    this.currentTheme = localStorage.getItem('artisan_theme') || 'light';
    this.init();
  }

  init() {
    this.applyTheme(this.currentTheme);
    document.addEventListener('DOMContentLoaded', () => this.updateUI());
  }

  applyTheme(theme) {
    this.currentTheme = theme;
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('artisan_theme', theme);
    this.updateUI();
  }

  toggleTheme() {
    const newTheme = this.currentTheme === 'dark' ? 'light' : 'dark';
    this.applyTheme(newTheme);
    if (window.Components && Components.showToast) {
      Components.showToast(`Switched to ${newTheme === 'dark' ? 'Midnight Emerald' : 'Warm Cream'} Theme`);
    }
  }

  updateUI() {
    const buttons = document.querySelectorAll('.theme-toggle-btn');
    buttons.forEach(btn => {
      if (this.currentTheme === 'dark') {
        btn.innerHTML = '<i class="ri-sun-line" style="color: #DA9C28;"></i>';
        btn.setAttribute('title', 'Switch to Light Mode');
      } else {
        btn.innerHTML = '<i class="ri-moon-clear-line" style="color: #052E1C;"></i>';
        btn.setAttribute('title', 'Switch to Dark Mode');
      }
    });
  }
}

const Theme = new ThemeController();
