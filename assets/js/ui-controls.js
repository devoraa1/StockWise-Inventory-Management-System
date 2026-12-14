/* =========================================
   STOCKWISE UI CONTROLS
   Handles theme switching, sidebar navigation,
   and sidebar collapse functionality.
========================================= */

(function () {
  /* =========================================
     THEME INITIALIZATION
     Load the user's previously selected theme
     and apply it when the page is opened.
  ========================================= */

  const root = document.documentElement;
  const savedTheme = localStorage.getItem('stockwiseTheme');

  root.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';

  /* =========================================
     DASHBOARD SETUP
     Standardize the sidebar branding, navigation
     menu, and collapse button across dashboard pages.
  ========================================= */

  function setupDashboard() {
    const layout = document.querySelector('.dashboard-layout');
    const sidebar = document.querySelector('.sidebar');

    if (!layout || !sidebar) return;

    /* Normalize the sidebar brand section.
       Create a consistent brand name and subtitle
       if the required brand-copy element is missing. */

    const brand = sidebar.querySelector('.brand');

    if (brand && !brand.querySelector('.brand-copy')) {
      const label = brand.querySelector('span:not(.brand-icon)');

      if (label) {
        const copy = document.createElement('span');
        copy.className = 'brand-copy';

        copy.innerHTML = '<strong></strong><small>Inventory Management</small>';
        copy.querySelector('strong').textContent = label.textContent.trim();

        label.replaceWith(copy);
      } else {
        const heading = brand.querySelector('h2');
        const name = heading ? heading.textContent.trim() : 'StockWise';

        if (heading) heading.remove();

        if (!brand.querySelector('.brand-icon')) {
          const mark = document.createElement('span');
          mark.className = 'brand-icon';
          mark.textContent = 'S';
          brand.prepend(mark);
        }

        const copy = document.createElement('span');
        copy.className = 'brand-copy';

        copy.innerHTML = '<strong></strong><small>Inventory Management</small>';
        copy.querySelector('strong').textContent = name;

        brand.appendChild(copy);
      }
    }

    /* Configure sidebar navigation.
       Assign the appropriate icon and label to each
       menu link based on its PHP page filename. */

    const menu = sidebar.querySelector('.sidebar-nav');

    if (menu) {
      const icons = {
        'dashboard.php': '▦',
        'inventory.php': '▤',
        'categories.php': '▧',
        'transactions.php': '↔',
        'reports.php': '▥'
      };

      menu.querySelectorAll('a').forEach((link) => {
        const href = (link.getAttribute('href') || '')
          .split('?')[0]
          .split('/')
          .pop();

        const label = {
          'dashboard.php': 'Dashboard',
          'inventory.php': 'Inventory',
          'categories.php': 'Categories',
          'transactions.php': 'Stock Transactions',
          'reports.php': 'Reports'
        }[href];

        if (!label) return;

        link.innerHTML = '';

        const icon = document.createElement('span');
        icon.className = 'nav-icon';
        icon.setAttribute('aria-hidden', 'true');
        icon.textContent = icons[href];

        const text = document.createElement('span');
        text.textContent = label;

        link.append(icon, text);
      });
    }

    /* Create and configure the sidebar toggle.
       The button allows users to collapse or expand
       the sidebar by clicking its arrow icon. */

    if (!sidebar.querySelector('.sidebar-toggle')) {
      const toggle = document.createElement('button');

      toggle.type = 'button';
      toggle.className = 'sidebar-toggle';
      toggle.setAttribute('aria-label', 'Collapse sidebar');
      toggle.innerHTML = '‹';

      const brandNode = sidebar.querySelector('.brand');

      if (brandNode) {
        brandNode.insertAdjacentElement('afterend', toggle);
      } else {
        sidebar.prepend(toggle);
      }

      toggle.addEventListener('click', () => {
        layout.classList.toggle('sidebar-collapsed');

        const collapsed = layout.classList.contains('sidebar-collapsed');

        toggle.textContent = collapsed ? '›' : '‹';

        toggle.setAttribute(
          'aria-label',
          collapsed ? 'Expand sidebar' : 'Collapse sidebar'
        );

        localStorage.setItem(
          'stockwiseSidebarCollapsed',
          String(collapsed)
        );
      });
    }

    /* Restore the sidebar's previous state.
       Check localStorage to determine whether the
       sidebar should start collapsed or expanded. */

    const collapsed =
      localStorage.getItem('stockwiseSidebarCollapsed') === 'true';

    layout.classList.toggle('sidebar-collapsed', collapsed);

    const toggle = sidebar.querySelector('.sidebar-toggle');

    if (toggle) {
      toggle.textContent = collapsed ? '›' : '‹';

      toggle.setAttribute(
        'aria-label',
        collapsed ? 'Expand sidebar' : 'Collapse sidebar'
      );
    }
  }

  /* =========================================
     THEME CONTROL
     Create the light and dark mode button
     and handle switching between the two themes.
  ========================================= */

  function addThemeControl() {
    const host =
      document.querySelector('.topbar-right') ||
      document.querySelector('.navbar');

    if (!host || host.querySelector('.theme-toggle')) return;

    const button = document.createElement('button');

    button.type = 'button';
    button.className = 'theme-toggle';

    /* Update the theme button icon and accessibility
       labels based on the currently active theme. */

    function paint() {
      const dark = root.dataset.theme === 'dark';

      button.innerHTML = dark ? '☀' : '☾';

      button.setAttribute(
        'aria-label',
        dark ? 'Switch to light mode' : 'Switch to dark mode'
      );

      button.setAttribute(
        'title',
        dark ? 'Switch to light mode' : 'Switch to dark mode'
      );
    }

    /* Switch between light and dark mode when clicked.
       Save the selected theme so it remains active
       when the user opens another page. */

    button.addEventListener('click', () => {
      root.dataset.theme =
        root.dataset.theme === 'dark' ? 'light' : 'dark';

      localStorage.setItem('stockwiseTheme', root.dataset.theme);

      paint();
    });

    paint();
    host.appendChild(button);
  }

  /* =========================================
     PAGE INITIALIZATION
     Run the dashboard setup and create the theme
     control after the HTML document has loaded.
  ========================================= */

  document.addEventListener('DOMContentLoaded', () => {
    setupDashboard();
    addThemeControl();
  });
})();
