(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            fn();
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    function addLineRow(table) {
        var tbody = table.querySelector('tbody');
        if (!tbody) { return; }
        var first = tbody.querySelector('tr');
        if (!first) { return; }
        var clone = first.cloneNode(true);
        clone.querySelectorAll('input, select, textarea').forEach(function (el) {
            if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            } else {
                el.value = '';
            }
        });
        tbody.appendChild(clone);
        renumber(table);
        var select = clone.querySelector('select[name="akun_id[]"]');
        if (select) { select.focus(); }
    }

    function renumber(table) {
        table.querySelectorAll('tbody tr').forEach(function (row, idx) {
            var cell = row.querySelector('.line-no');
            if (cell) { cell.textContent = String(idx + 1); }
        });
    }

    function fillTemplate(table, tpl) {
        if (!tpl || !tpl.lines) { return; }
        var tbody = table.querySelector('tbody');
        if (!tbody) { return; }
        var existing = tbody.querySelector('tr[data-line-row]');
        if (!existing) { return; }
        tbody.innerHTML = '';
        tpl.lines.forEach(function (line) {
            var row = existing.cloneNode(true);
            row.querySelectorAll('input, select, textarea').forEach(function (el) {
                var name = el.getAttribute('name');
                if (name === 'akun_id[]') {
                    el.value = String(line.akun_id || '');
                } else if (name === 'posisi[]') {
                    el.value = line.posisi || 'debit';
                } else if (name === 'keterangan[]') {
                    el.value = line.keterangan || '';
                } else if (el.type === 'checkbox') {
                    el.checked = false;
                } else {
                    el.value = '';
                }
            });
            tbody.appendChild(row);
        });
        renumber(table);
    }

    ready(function () {
        var table = document.getElementById('journalLinesTable');
        if (table) {
            var addBtn = document.getElementById('addJournalLine');
            if (addBtn) {
                addBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    addLineRow(table);
                });
            }
            table.addEventListener('click', function (e) {
                var btn = e.target.closest('.remove-line');
                if (!btn) { return; }
                e.preventDefault();
                var rows = table.querySelectorAll('tbody tr');
                if (rows.length <= 2) {
                    alert('Jurnal minimal memiliki 2 baris detail.');
                    return;
                }
                var tr = btn.closest('tr');
                if (tr) { tr.parentNode.removeChild(tr); }
                renumber(table);
            });
            renumber(table);

            var tplSelect = document.getElementById('templateSelect');
            if (tplSelect) {
                tplSelect.addEventListener('change', function () {
                    var data = window.accountingTemplates || {};
                    var val = tplSelect.value;
                    if (val && data[val]) {
                        fillTemplate(table, data[val]);
                    }
                });
            }
            var balanceInfo = document.getElementById('journalBalanceInfo');
            var recalc = function () {
                if (!balanceInfo) { return; }
                var debit = 0;
                var kredit = 0;
                table.querySelectorAll('input[name="debit[]"]').forEach(function (el) {
                    debit += parseMoney(el.value);
                });
                table.querySelectorAll('input[name="kredit[]"]').forEach(function (el) {
                    kredit += parseMoney(el.value);
                });
                balanceInfo.textContent = 'Total Debit: ' + formatMoney(debit) + ' | Total Kredit: ' + formatMoney(kredit) + (Math.abs(debit - kredit) < 0.005 ? ' (Seimbang)' : ' (Belum seimbang)');
                balanceInfo.className = Math.abs(debit - kredit) < 0.005 ? 'small text-success font-weight-bold' : 'small text-danger font-weight-bold';
            };
            var parseMoney = function (v) {
                v = String(v || '').replace(/[^0-9,.-]/g, '');
                if (v.indexOf(',') >= 0 && v.indexOf('.') >= 0) {
                    v = v.replace(/\./g, '').replace(',', '.');
                } else if (v.indexOf(',') >= 0) {
                    v = v.replace(',', '.');
                }
                var n = parseFloat(v);
                return isNaN(n) ? 0 : n;
            };
            var formatMoney = function (n) {
                return n.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            };
            table.addEventListener('input', recalc);
            recalc();
        }

        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var msg = form.getAttribute('data-confirm') || 'Yakin melanjutkan aksi ini?';
                if (!window.confirm(msg)) {
                    e.preventDefault();
                }
            });
        });

        var cashForm = document.getElementById('cashForm');
        if (cashForm) {
            var jenis = cashForm.querySelector('select[name="jenis"]');
            var targetWrap = cashForm.querySelector('[data-target-wrap]');
            var lawanWrap = cashForm.querySelector('[data-lawan-wrap]');
            var applyJenis = function () {
                if (!jenis) { return; }
                var v = jenis.value;
                if (targetWrap) { targetWrap.style.display = v === 'transfer' ? '' : 'none'; }
                if (lawanWrap) { lawanWrap.style.display = v === 'transfer' ? 'none' : ''; }
            };
            if (jenis) {
                jenis.addEventListener('change', applyJenis);
                applyJenis();
            }
        }
    });
})();
