<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Evonile — Availability Poster Studio')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/evonil_logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/evonil_logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/evonil_logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @yield('content')
    <script>
        window.initEvonileDataTable = function (cfg) {
            const tbody = document.getElementById(cfg.tbodyId);
            if (!tbody) return null;

            const emptyRow = document.getElementById(cfg.emptyId);
            const infoEl = document.getElementById(cfg.infoId);
            const pagEl = document.getElementById(cfg.paginationId);
            const searchEl = document.getElementById(cfg.searchId);
            const lengthEl = document.getElementById(cfg.lengthId);
            const statusEl = cfg.statusId ? document.getElementById(cfg.statusId) : null;
            const tableEl = tbody.closest('table');
            const numericCols = new Set(cfg.numericCols || []);

            const state = {
                search: '',
                status: 'all',
                length: lengthEl ? (parseInt(lengthEl.value, 10) || 10) : 10,
                page: 1,
                sortCol: cfg.defaultSortCol || null,
                sortDir: cfg.defaultSortDir || 'asc',
            };

            function render() {
                const allRows = Array.from(tbody.querySelectorAll('tr.dt-row'));
                const q = state.search.trim().toLowerCase();

                const filtered = allRows.filter((row) => {
                    const matchStatus = !statusEl || state.status === 'all' || row.dataset.status === state.status;
                    const matchSearch = !q || (row.dataset.search || '').includes(q);
                    return matchStatus && matchSearch;
                });

                if (state.sortCol) {
                    filtered.sort((a, b) => {
                        const av = a.dataset[state.sortCol] || '';
                        const bv = b.dataset[state.sortCol] || '';
                        if (numericCols.has(state.sortCol)) {
                            const diff = (parseFloat(av) || 0) - (parseFloat(bv) || 0);
                            return state.sortDir === 'asc' ? diff : -diff;
                        }
                        const cmp = av.localeCompare(bv);
                        return state.sortDir === 'asc' ? cmp : -cmp;
                    });
                    filtered.forEach((row) => tbody.insertBefore(row, emptyRow));
                }

                if (tableEl) {
                    tableEl.querySelectorAll('span.dt-sort-ind').forEach((ind) => {
                        if (ind.dataset.col === state.sortCol) {
                            ind.innerHTML = state.sortDir === 'asc' ? '&#9650;' : '&#9660;';
                            ind.classList.remove('text-slate-400');
                            ind.classList.add('text-[#EC008C]');
                        } else {
                            ind.innerHTML = '&#8597;';
                            ind.classList.add('text-slate-400');
                            ind.classList.remove('text-[#EC008C]');
                        }
                    });
                }

                const total = filtered.length;
                const perPage = state.length === -1 ? Math.max(total, 1) : state.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (state.page > totalPages) state.page = totalPages;

                const startIdx = (state.page - 1) * perPage;
                const endIdx = Math.min(startIdx + perPage, total);

                allRows.forEach((r) => r.classList.add('hidden'));
                filtered.slice(startIdx, endIdx).forEach((r) => r.classList.remove('hidden'));
                if (emptyRow) emptyRow.classList.toggle('hidden', total > 0);

                if (infoEl) {
                    infoEl.textContent = total === 0
                        ? 'Showing 0 of 0 entries'
                        : `Showing ${startIdx + 1} to ${endIdx} of ${total} entries`;
                }

                if (pagEl) {
                    pagEl.innerHTML = '';
                    if (total > 0 && totalPages > 1) {
                        const addBtn = (label, targetPage, disabled, active) => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = label;
                            btn.disabled = disabled;
                            btn.className = active
                                ? 'px-2.5 py-1 rounded-lg bg-[#1D1B5A] text-white font-bold cursor-pointer'
                                : (disabled
                                    ? 'px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed'
                                    : 'px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer');
                            if (!disabled && !active) {
                                btn.addEventListener('click', () => {
                                    state.page = targetPage;
                                    render();
                                });
                            }
                            pagEl.appendChild(btn);
                        };
                        addBtn('Prev', state.page - 1, state.page === 1, false);
                        for (let p = 1; p <= totalPages; p++) {
                            if (totalPages > 7 && p > 2 && p < totalPages - 1 && Math.abs(p - state.page) > 1) {
                                if (p === 3 || p === totalPages - 2) {
                                    const dots = document.createElement('span');
                                    dots.textContent = '…';
                                    dots.className = 'px-1 text-slate-400';
                                    pagEl.appendChild(dots);
                                }
                                continue;
                            }
                            addBtn(String(p), p, false, p === state.page);
                        }
                        addBtn('Next', state.page + 1, state.page === totalPages, false);
                    }
                }
            }

            if (tableEl) {
                tableEl.querySelectorAll('th[data-sort]').forEach((th) => {
                    th.addEventListener('click', () => {
                        const col = th.dataset.sort;
                        if (state.sortCol === col) {
                            state.sortDir = state.sortDir === 'asc' ? 'desc' : 'asc';
                        } else {
                            state.sortCol = col;
                            state.sortDir = numericCols.has(col) ? 'desc' : 'asc';
                        }
                        state.page = 1;
                        render();
                    });
                });
            }

            searchEl?.addEventListener('input', (e) => {
                state.search = e.target.value;
                state.page = 1;
                render();
            });
            lengthEl?.addEventListener('change', (e) => {
                state.length = parseInt(e.target.value, 10) || 10;
                state.page = 1;
                render();
            });
            statusEl?.addEventListener('change', (e) => {
                state.status = e.target.value;
                state.page = 1;
                render();
            });

            render();
            return { render };
        };

        window.initEvonileGallery = function (cfg) {
            const grid = document.getElementById(cfg.gridId);
            if (!grid) return null;

            const emptyEl = document.getElementById(cfg.emptyId);
            const infoEl = document.getElementById(cfg.infoId);
            const pagEl = document.getElementById(cfg.paginationId);
            const searchEl = document.getElementById(cfg.searchId);
            const lengthEl = document.getElementById(cfg.lengthId);
            const items = Array.from(grid.querySelectorAll(cfg.itemSelector));

            const state = {
                search: '',
                length: lengthEl ? (parseInt(lengthEl.value, 10) || 12) : 12,
                page: 1,
            };

            function render() {
                const q = state.search.trim().toLowerCase();
                const filtered = items.filter((el) => !q || (el.dataset.search || '').includes(q));
                const total = filtered.length;
                const perPage = state.length === -1 ? Math.max(total, 1) : state.length;
                const totalPages = Math.max(1, Math.ceil(total / perPage));
                if (state.page > totalPages) state.page = totalPages;

                const startIdx = (state.page - 1) * perPage;
                const endIdx = Math.min(startIdx + perPage, total);

                items.forEach((el) => el.classList.add('hidden'));
                filtered.slice(startIdx, endIdx).forEach((el) => el.classList.remove('hidden'));
                if (emptyEl) emptyEl.classList.toggle('hidden', total > 0);

                if (infoEl) {
                    infoEl.textContent = total === 0
                        ? 'Showing 0 of 0 items'
                        : `Showing ${startIdx + 1} to ${endIdx} of ${total} items`;
                }

                if (pagEl) {
                    pagEl.innerHTML = '';
                    if (total > 0 && totalPages > 1) {
                        const addBtn = (label, targetPage, disabled, active) => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = label;
                            btn.disabled = disabled;
                            btn.className = active
                                ? 'px-2.5 py-1 rounded-lg bg-[#1D1B5A] text-white font-bold cursor-pointer'
                                : (disabled
                                    ? 'px-2.5 py-1 rounded-lg border border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed'
                                    : 'px-2.5 py-1 rounded-lg border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 font-semibold cursor-pointer');
                            if (!disabled && !active) {
                                btn.addEventListener('click', () => {
                                    state.page = targetPage;
                                    render();
                                });
                            }
                            pagEl.appendChild(btn);
                        };
                        addBtn('Prev', state.page - 1, state.page === 1, false);
                        for (let p = 1; p <= totalPages; p++) {
                            addBtn(String(p), p, false, p === state.page);
                        }
                        addBtn('Next', state.page + 1, state.page === totalPages, false);
                    }
                }
            }

            searchEl?.addEventListener('input', (e) => {
                state.search = e.target.value;
                state.page = 1;
                render();
            });
            lengthEl?.addEventListener('change', (e) => {
                state.length = parseInt(e.target.value, 10) || 12;
                state.page = 1;
                render();
            });

            render();
            return { render };
        };
    </script>
    @stack('scripts')
</body>
</html>
