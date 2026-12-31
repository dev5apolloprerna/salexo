/* Menu button, and labels for icon-only links in tables. No dependencies. */
(function () {
    var body = document.body;
    var toggle = document.getElementById('sx-menu-toggle');
    var small = window.matchMedia('(max-width: 1024px)');
    var KEY = 'salexo-menu-closed';

    function remember(closed) { try { localStorage.setItem(KEY, closed ? '1' : '0'); } catch (e) {} }
    function sync() {
        if (!toggle) return;
        var open = small.matches ? body.classList.contains('sx-menu-open') : !body.classList.contains('sx-menu-closed');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (toggle) {
        try { if (localStorage.getItem(KEY) === '1') body.classList.add('sx-menu-closed'); } catch (e) {}
        toggle.addEventListener('click', function () {
            if (small.matches) body.classList.toggle('sx-menu-open');
            else remember(body.classList.toggle('sx-menu-closed'));
            sync();
        });
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('sx-menu-backdrop')) { body.classList.remove('sx-menu-open'); sync(); }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && body.classList.contains('sx-menu-open')) { body.classList.remove('sx-menu-open'); sync(); toggle.focus(); }
        });
        sync();
    }

    // Keep the current page in view when the menu is longer than the screen.
    var current = document.querySelector('.sx-menu .is-current');
    var scroller = document.querySelector('.sx-menu-scroll');
    if (current && scroller && current.offsetTop > scroller.clientHeight - 60) scroller.scrollTop = current.offsetTop - scroller.clientHeight / 2;

    // Tell each list which column holds the serial number and which the name.
    document.querySelectorAll('.main-content .table.datatable').forEach(function (table) {
        var heads = Array.from(table.querySelectorAll('thead tr:first-child th')).map(function (th) { return th.textContent.trim().toLowerCase(); });
        var numbered = /^(sr\.?\s*no\.?|s\.?no\.?|no\.?|#|id)$/.test(heads[0] || '');
        var name = heads[numbered ? 1 : 0] || '';
        if (numbered) table.classList.add('sx-numbered');
        if (/name|party|company|source|reason|customer/.test(name)) table.classList.add(numbered ? 'sx-name-2' : 'sx-name-1');
    });

    var ACTIONS = [
        [/fa-(edit|pen|pencil)/, 'Edit', ''],
        [/fa-trash/, 'Delete', 'is-delete'],
        [/fa-key/, 'Change password', 'is-key'],
        [/fa-plus/, 'Add', 'is-add'],
        [/fa-(eye|history)/, 'View', 'is-view'],
        [/fa-file-pdf/, 'Download PDF', 'is-pdf'],
        [/fa-whatsapp/, 'Share on WhatsApp', 'is-share'],
        [/fa-copy/, 'Copy', 'is-copy']
    ];
    document.querySelectorAll('.main-content .table td a').forEach(function (link) {
        var icon = link.querySelector('i');
        if (!icon || link.textContent.trim() !== '' || link.querySelector('img')) return;
        link.classList.remove('btn', 'btn-sm', 'btn-primary', 'btn-success', 'btn-info', 'btn-danger');
        link.classList.add('sx-act');
        link.closest('td').classList.add('sx-actions');
        link.closest('table').classList.add('sx-has-actions');
        ACTIONS.some(function (a) {
            if (!a[0].test(icon.className)) return false;
            if (a[2]) link.classList.add(a[2]);
            if (!link.title) link.title = a[1];
            // These links lead nowhere until the document has a product line.
            if (/is-(pdf|share)/.test(a[2]) && link.getAttribute('href') === '#' && !link.dataset.bsToggle && !link.hasAttribute('onclick')) {
                link.classList.add('is-off');
                link.setAttribute('aria-disabled', 'true');
                link.title = link.title + ' (add a product first)';
                link.addEventListener('click', function (e) { e.preventDefault(); });
            }
            return true;
        });
        if (link.title && !link.getAttribute('aria-label')) link.setAttribute('aria-label', link.title);
    });

    // Dates stay on one line, with the time below.
    document.querySelectorAll('.main-content .table td').forEach(function (cell) {
        var match = !cell.children.length && cell.textContent.trim().match(/^(\d{2}-\d{2}-\d{4})(?:\s+(\d{2}:\d{2}(?::\d{2})?(?: [AP]M)?))?$/);
        if (!match) return;
        cell.classList.add('sx-nowrap');
        if (match[2]) {
            cell.textContent = match[1];
            var time = document.createElement('span');
            time.className = 'sx-sub-line';
            time.textContent = match[2];
            cell.appendChild(time);
        }
    });

    // Tables without a scroll wrapper would push the page sideways on phones.
    document.querySelectorAll('.main-content .card table.table').forEach(function (table) {
        if (table.closest('.table-responsive, .table-wrapper')) return;
        var wrap = document.createElement('div');
        wrap.className = 'table-responsive';
        table.parentNode.insertBefore(wrap, table);
        wrap.appendChild(table);
    });

    // Row buttons stay on one line. Only when the list is too wide for the page do they fold into two rows.
    function foldActions() {
        document.querySelectorAll('.main-content .table-responsive').forEach(function (wrap) {
            var cells = Array.from(wrap.querySelectorAll('td.sx-actions')).filter(function (cell) { return cell.querySelectorAll('a.sx-act').length > 3; });
            if (!cells.length) return;
            cells.forEach(function (cell) { cell.classList.remove('is-many'); });
            if (wrap.scrollWidth <= wrap.clientWidth + 1) return;
            cells.forEach(function (cell) {
                cell.style.setProperty('--per-row', Math.ceil(cell.querySelectorAll('a.sx-act').length / 2));
                cell.classList.add('is-many');
            });
        });
    }
    foldActions();
    window.addEventListener('load', foldActions);
    window.addEventListener('resize', foldActions);
})();
