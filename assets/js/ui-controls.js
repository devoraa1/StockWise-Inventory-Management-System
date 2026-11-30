
(function () {
  const root = document.documentElement;
  const savedTheme = localStorage.getItem('stockwiseTheme');

  root.dataset.theme = savedTheme === 'dark' ? 'dark' : 'light';

  function setupDashboard() {
    const layout = document.querySelector('.dashboard-layout');
    const sidebar = document.querySelector('.sidebar');

    if (!layout || !sidebar) return;

    // Normalize the brand block across every page.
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

    // Give every menu item a stable icon and text wrapper.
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

    // Create the sidebar toggle button.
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

    // Restore the saved sidebar state.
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

  function addThemeControl() {
    const host =
      document.querySelector('.topbar-right') ||
      document.querySelector('.navbar');

    if (!host || host.querySelector('.theme-toggle')) return;

    const button = document.createElement('button');

    button.type = 'button';
    button.className = 'theme-toggle';

    // Display only the theme icon.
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

    // Switch between Light Mode and Dark Mode.
    button.addEventListener('click', () => {
      root.dataset.theme =
        root.dataset.theme === 'dark' ? 'light' : 'dark';

      localStorage.setItem('stockwiseTheme', root.dataset.theme);

      paint();
    });

    paint();
    host.appendChild(button);
  }

  document.addEventListener('DOMContentLoaded', () => {
    setupDashboard();
    addThemeControl();
  });
})();
