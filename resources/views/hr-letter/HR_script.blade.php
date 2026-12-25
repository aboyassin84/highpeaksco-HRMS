<script>
/* ============================================================
   STATE
   ============================================================ */
let employeeRowCount = 0;
let securityEmployeeRowCount = 0;
let manualEmployeeRowCount = 0;
let manualSecurityEmployeeRowCount = 0;
let equipmentRowCount = 0;
let tomSelectInstances = [];
let securityTomSelectInstances = [];
let tableUidCounter = 0;
const tableDataMap = {};
let savedFreeRange = null;

let financialRowCount = 0;
let financialTomSelect = null;

let freeModes = { bold: false, gold: false, navy: false, center: false };

let mainTomSelect = null;

let editingTableUid = null;
let editingTableElement = null;
let editingTablePlaceholder = null;

/* ============================================================
   HELPERS
   ============================================================ */
function getCurrencyName(c){
    const m = {'LYD':'دينار ليبي','USD':'دولار أمريكي','EUR':'يورو','GBP':'جنيه إسترليني','TND':'دينار تونسي','EGP':'جنيه مصري'};
    return m[c] || 'دينار ليبي';
}
function getCurrencySymbol(c){
    const s = {'LYD':'د.ل','USD':'$','EUR':'€','GBP':'£','TND':'د.ت','EGP':'ج.م'};
    return s[c] || 'د.ل';
}
function formatDate(d){
    if(!d) return '';
    const dt = new Date(d);
    return String(dt.getDate()).padStart(2,'0') + '/' + String(dt.getMonth()+1).padStart(2,'0') + '/' + dt.getFullYear();
}
function escapeHtml(text){
    if(!text) return '';
    return String(text).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
}
function formatMoney(num){
    const n = parseFloat(num) || 0;
    return n.toLocaleString('en-US', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
}

/* ============================================================
   FINANCIAL ORIENTATION HELPER
   ============================================================ */
function applyFinancialOrientation(){
    const lc = document.getElementById('letterContent');
    if(!lc) return;

    const orientationEl = document.getElementById('financial_orientation');
    const orientation = orientationEl ? orientationEl.value : 'landscape';
    const letterTypeEl = document.getElementById('letter_type');
    const letterType = letterTypeEl ? letterTypeEl.value : '';

    // إزالة كلاسات الاتجاه دائماً أولاً
    document.body.classList.remove('print-landscape', 'print-portrait');

    if(letterType === 'financial_statement'){
        // تفعيل print-financial دائماً في الإفادة المالية
        document.body.classList.add('print-financial');

        if(orientation === 'portrait'){
            // طولي: إزالة landscape-mode من المعاينة + إضافة print-portrait
            lc.classList.remove('landscape-mode');
            document.body.classList.add('print-portrait');
        }else{
            // عرضي (افتراضي)
            lc.classList.add('landscape-mode');
            document.body.classList.add('print-landscape');
        }
    }else{
        // باقي الإفادات: إزالة كلاسات المالية
        lc.classList.remove('landscape-mode');
        document.body.classList.remove('print-financial');
    }
}

/* ============================================================
   FINANCIAL ROWS
   ============================================================ */
function getHeaderFinancialCurrency(){
    const el = document.getElementById('financial_currency');
    return (el && el.value === 'USD') ? 'USD' : 'LYD';
}

function resolveFinancialRowCurrency(r){
    if(r && (r.currency === 'USD' || r.currency === 'LYD')) return r.currency;
    return getHeaderFinancialCurrency();
}

function sumFinancialTotals(rows){
    const totals = { LYD: 0, USD: 0 };
    (rows || []).forEach(function(r){
        const v = parseFloat(r.value) || 0;
        if(resolveFinancialRowCurrency(r) === 'USD') totals.USD += v;
        else totals.LYD += v;
    });
    return totals;
}

function formatFinancialTotalsText(totals, joiner){
    joiner = joiner || ' و ';
    const parts = [];
    if((totals.LYD || 0) > 0) parts.push(formatMoney(totals.LYD) + ' د.ل');
    if((totals.USD || 0) > 0) parts.push(formatMoney(totals.USD) + ' $');
    if(!parts.length){
        return '0 ' + (getHeaderFinancialCurrency() === 'USD' ? '$' : 'د.ل');
    }
    return parts.join(joiner);
}

function addFinancialRow(data){
    data = data || {};
    financialRowCount++;
    const rowId = 'fin_row_' + financialRowCount;
    const headerCurrency = getHeaderFinancialCurrency();
    const rowCurrency = (data.currency === 'USD' || data.currency === 'LYD') ? data.currency : headerCurrency;
    const followHeader = (data.currency === 'USD' || data.currency === 'LYD') && data.currency !== headerCurrency ? '0' : '1';
    const html =
        '<div class="financial-row" id="' + rowId + '">' +
            '<div class="row g-2">' +
                '<div class="col-md-2">' +
                    '<label class="form-label" style="font-size:11px">المستفيد</label>' +
                    '<input type="text" class="form-control fin-beneficiary" placeholder="اسم المستفيد" value="' + escapeHtml(data.beneficiary || '') + '">' +
                '</div>' +
                '<div class="col-md-3">' +
                    '<label class="form-label" style="font-size:11px">البيان</label>' +
                    '<input type="text" class="form-control fin-statement" placeholder="بيان الصرف" value="' + escapeHtml(data.statement || '') + '">' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<label class="form-label" style="font-size:11px">المصرف</label>' +
                    '<input type="text" class="form-control fin-bank" placeholder="اسم المصرف" value="' + escapeHtml(data.bank || '') + '">' +
                '</div>' +
                '<div class="col-md-1">' +
                    '<label class="form-label" style="font-size:11px">رقم الحساب</label>' +
                    '<input type="text" class="form-control fin-account" placeholder="رقم الحساب" value="' + escapeHtml(data.account || '') + '">' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<label class="form-label" style="font-size:11px">صاحب الحساب</label>' +
                    '<input type="text" class="form-control fin-holder" placeholder="صاحب الحساب" value="' + escapeHtml(data.holder || '') + '">' +
                '</div>' +
                '<div class="col-md-2">' +
                    '<label class="form-label" style="font-size:11px">القيمة والعملة</label>' +
                    '<div class="d-flex gap-1">' +
                        '<input type="number" step="0.01" min="0" class="form-control fin-value" placeholder="0" value="' + (data.value || '') + '">' +
                        '<select class="form-select fin-currency" data-follow-header="' + followHeader + '" title="عملة هذا الصف">' +
                            '<option value="LYD"' + (rowCurrency === 'LYD' ? ' selected' : '') + '>د.ل</option>' +
                            '<option value="USD"' + (rowCurrency === 'USD' ? ' selected' : '') + '>$</option>' +
                        '</select>' +
                    '</div>' +
                '</div>' +
            '</div>' +
            '<div class="mt-1 text-start">' +
                '<button type="button" class="btn-remove-employee" style="padding:4px 12px;font-size:12px" onclick="removeFinancialRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف الصف</button>' +
            '</div>' +
        '</div>';
    document.getElementById('financialRowsList').insertAdjacentHTML('beforeend', html);
    const row = document.getElementById(rowId);
    row.querySelectorAll('input, select').forEach(function(inp){
        inp.addEventListener('input', function(){ recalcFinancialTotal(); updatePreview(); scheduleAutosave(); });
        inp.addEventListener('change', function(){
            if(inp.classList.contains('fin-currency')){
                inp.dataset.followHeader = '0';
            }
            recalcFinancialTotal();
            updatePreview();
            scheduleAutosave();
        });
    });
    recalcFinancialTotal();
}

function fillDummyFinancialRows(count){
    count = count || 16;
    const list = document.getElementById('financialRowsList');
    if(list) list.innerHTML = '';
    financialRowCount = 0;
    const names = ['شركة النور','مؤسسة البركة','مكتب السلام','شركة الوفاء','مقاولات الأمل'];
    const banks = ['مصرف التجارة والتنمية','مصرف الوحدة','مصرف الجمهورية'];
    for(let i = 1; i <= count; i++){
        addFinancialRow({
            beneficiary: 'مستفيد ' + i,
            statement: 'صرف مستحقات بند ' + i,
            bank: banks[(i - 1) % banks.length],
            account: 'LY' + String(1000000 + i),
            holder: names[(i - 1) % names.length],
            value: (i * 150)
        });
    }
    const manual = document.getElementById('financial_project_manual');
    if(manual) manual.value = 'مشروع تجريبي - بنغازي';
    recalcFinancialTotal();
    if(typeof updatePreview === 'function') updatePreview();
}
window.fillDummyFinancialRows = fillDummyFinancialRows;

function removeFinancialRow(rowId){
    const row = document.getElementById(rowId);
    if(row){ row.remove(); recalcFinancialTotal(); updatePreview(); scheduleAutosave(); }
}

function collectFinancialRows(){
    const rows = [];
    document.querySelectorAll('#financialRowsList .financial-row').forEach(function(row){
        const beneficiary = (row.querySelector('.fin-beneficiary') || {}).value || '';
        const statement   = (row.querySelector('.fin-statement') || {}).value || '';
        const bank        = (row.querySelector('.fin-bank') || {}).value || '';
        const account     = (row.querySelector('.fin-account') || {}).value || '';
        const holder      = (row.querySelector('.fin-holder') || {}).value || '';
        const valueRaw    = (row.querySelector('.fin-value') || {}).value || '0';
        const value       = parseFloat(valueRaw) || 0;
        const currencySel = row.querySelector('.fin-currency');
        const currency    = (currencySel && currencySel.value === 'USD') ? 'USD' : 'LYD';
        if(!beneficiary.trim() && !statement.trim() && !bank.trim() && !account.trim() && !holder.trim() && value === 0) return;
        rows.push({ beneficiary, statement, bank, account, holder, value, currency });
    });
    return rows;
}

function recalcFinancialTotal(){
    const rows = collectFinancialRows();
    const totals = sumFinancialTotals(rows);
    const el = document.getElementById('financialTotalDisplay');
    if(el){
        el.textContent = formatFinancialTotalsText(totals, '  |  ');
    }
    return totals;
}

function getSelectedFinancialProjects(){
    const select = document.getElementById('financial_project_ids');
    const manualInput = document.getElementById('financial_project_manual');
    const names = [];

    if(select){
        Array.from(select.selectedOptions).forEach(function(opt){
            names.push(opt.text.trim());
        });
    }

    if(manualInput && manualInput.value.trim()){
        names.push(manualInput.value.trim());
    }

    return names;
}

const FINANCIAL_ROWS_PER_PAGE = 14;

function emptyFinancialCell(){
    return '<td>&nbsp;</td>';
}

function buildFinancialRowHtml(r, index, hasData, fallbackCurrency){
    const isEmpty = !r;
    const hasValue = !isEmpty && parseFloat(r.value) > 0;
    const rowCurrency = isEmpty ? fallbackCurrency : resolveFinancialRowCurrency(r);
    const currencySymbol = rowCurrency === 'USD' ? '$' : 'د.ل';
    return '<tr' + (isEmpty ? ' class="empty-row"' : '') + '>' +
        '<td>' + (index + 1) + '</td>' +
        (hasData.beneficiary ? (isEmpty ? emptyFinancialCell() : '<td>' + escapeHtml(r.beneficiary) + '</td>') : '') +
        (hasData.statement   ? (isEmpty ? emptyFinancialCell() : '<td>' + escapeHtml(r.statement)   + '</td>') : '') +
        (hasData.bank        ? (isEmpty ? emptyFinancialCell() : '<td>' + escapeHtml(r.bank)        + '</td>') : '') +
        (hasData.account     ? (isEmpty ? emptyFinancialCell() : '<td>' + escapeHtml(r.account)     + '</td>') : '') +
        (hasData.holder      ? (isEmpty ? emptyFinancialCell() : '<td>' + escapeHtml(r.holder)      + '</td>') : '') +
        (hasData.value       ? (hasValue ? '<td class="td-value">' + formatMoney(r.value) + ' ' + currencySymbol + '</td>' : emptyFinancialCell()) : '') +
    '</tr>';
}

function detectFinancialHasData(rows){
    const hasData = {
        beneficiary: false,
        statement:   false,
        bank:        false,
        account:     false,
        holder:      false,
        value:       false
    };
    if(rows && rows.length){
        rows.forEach(function(r){
            if((r.beneficiary || '').trim()) hasData.beneficiary = true;
            if((r.statement   || '').trim()) hasData.statement   = true;
            if((r.bank        || '').trim()) hasData.bank        = true;
            if((r.account     || '').trim()) hasData.account     = true;
            if((r.holder      || '').trim()) hasData.holder      = true;
            if(parseFloat(r.value) > 0)      hasData.value       = true;
        });
    } else {
        hasData.beneficiary = hasData.statement = hasData.bank = true;
        hasData.account = hasData.holder = hasData.value = true;
    }
    return hasData;
}

function buildFinancialTableHtml(rows, currency, options){
    options = options || {};
    currency = currency || getHeaderFinancialCurrency() || 'LYD';
    const currencySymbol = currency === 'USD' ? '$' : 'د.ل';
    const minRows = options.minRows != null ? options.minRows : FINANCIAL_ROWS_PER_PAGE;
    const startIndex = options.startIndex || 0;
    const showFoot = options.showFoot !== false;
    const padToMin = options.padToMin === true;
    const hasData = options.hasData || detectFinancialHasData(options.allRows || rows);
    const dataRows = rows || [];
    const totals = options.totals || sumFinancialTotals(options.allRows || dataRows);
    const mixed = (totals.LYD || 0) > 0 && (totals.USD || 0) > 0;
    const onlyUsd = (totals.USD || 0) > 0 && !(totals.LYD > 0);
    const displaySymbol = mixed ? '' : (onlyUsd ? '$' : ((totals.LYD || 0) > 0 ? 'د.ل' : currencySymbol));
    const valueHeader = mixed ? 'القيمة' : ('القيمة (' + displaySymbol + ')');

    const headerCells =
        '<th class="col-num">#</th>' +
        (hasData.beneficiary ? '<th class="col-beneficiary">المستفيد</th>'       : '') +
        (hasData.statement   ? '<th class="col-statement">البيان</th>'           : '') +
        (hasData.bank        ? '<th class="col-bank">المصرف</th>'                : '') +
        (hasData.account     ? '<th class="col-account">رقم الحساب</th>'         : '') +
        (hasData.holder      ? '<th class="col-holder">صاحب الحساب</th>'         : '') +
        (hasData.value       ? '<th class="col-value">' + valueHeader + '</th>' : '');

    let visibleColsCount = 1;
    Object.keys(hasData).forEach(function(k){ if(hasData[k]) visibleColsCount++; });

    let body = '';
    dataRows.forEach(function(r, i){
        body += buildFinancialRowHtml(r, startIndex + i, hasData, currency);
    });
    if(padToMin){
        for(let i = dataRows.length; i < minRows; i++){
            body += buildFinancialRowHtml(null, startIndex + i, hasData, currency);
        }
    }

    let tfootHtml = '';
    if(showFoot){
        if(hasData.value){
            const labelSpan = visibleColsCount - 1;
            if(mixed){
                tfootHtml =
                    '<tfoot>' +
                        '<tr>' +
                            '<td colspan="' + labelSpan + '" style="text-align:left;padding-right:20px">الإجمالي بالدينار</td>' +
                            '<td class="td-value">' + formatMoney(totals.LYD) + ' د.ل</td>' +
                        '</tr>' +
                        '<tr>' +
                            '<td colspan="' + labelSpan + '" style="text-align:left;padding-right:20px">الإجمالي بالدولار</td>' +
                            '<td class="td-value">' + formatMoney(totals.USD) + ' $</td>' +
                        '</tr>' +
                    '</tfoot>';
            }else{
                const oneTotal = onlyUsd ? totals.USD : totals.LYD;
                const oneSym = displaySymbol;
                tfootHtml =
                    '<tfoot><tr>' +
                        '<td colspan="' + labelSpan + '" style="text-align:left;padding-right:20px">الإجمالي</td>' +
                        '<td class="td-value">' + formatMoney(oneTotal) + ' ' + oneSym + '</td>' +
                    '</tr></tfoot>';
            }
        }else{
            tfootHtml =
                '<tfoot><tr>' +
                    '<td colspan="' + visibleColsCount + '" style="text-align:left;padding-right:20px">الإجمالي</td>' +
                '</tr></tfoot>';
        }
    }

    return '<div class="financial-table-wrap"><table class="financial-table">' +
        '<thead><tr>' + headerCells + '</tr></thead>' +
        '<tbody>' + body + '</tbody>' +
        tfootHtml +
    '</table></div>';
}

/* ============================================================
   حفظ آخر موضع للمؤشر
   ============================================================ */
document.addEventListener('selectionchange', function(){
    const editor = document.getElementById('freeLetterEditor');
    const sel = window.getSelection();
    if(!editor || !sel.rangeCount) return;
    if(editor.contains(sel.anchorNode) && editor.contains(sel.focusNode)){
        savedFreeRange = sel.getRangeAt(0).cloneRange();
    }
});

/* ============================================================
   TABLE MODAL
   ============================================================ */
function captureCurrentTableData(){
    const container = document.getElementById('tablePreviewContainer');
    if(!container) return { headers: [], rowsData: [] };

    const headers = [];
    container.querySelectorAll('.table-header-input').forEach(function(input){
        headers.push(input.value);
    });

    const rowsData = [];
    const rowInputs = container.querySelectorAll('.table-cell-input');
    if(rowInputs.length === 0) return { headers, rowsData };

    let maxRow = 0;
    rowInputs.forEach(function(inp){
        const r = parseInt(inp.dataset.row) || 0;
        if(r > maxRow) maxRow = r;
    });

    for(let r = 0; r <= maxRow; r++){
        const row = [];
        const rowCells = container.querySelectorAll('.table-cell-input[data-row="'+r+'"]');
        if(rowCells.length === 0) continue;
        let maxCol = 0;
        rowCells.forEach(function(inp){
            const c = parseInt(inp.dataset.col) || 0;
            if(c > maxCol) maxCol = c;
        });
        for(let c = 0; c <= maxCol; c++){
            const input = container.querySelector('.table-cell-input[data-row="'+r+'"][data-col="'+c+'"]');
            row.push(input ? input.value : '');
        }
        rowsData.push(row);
    }

    return { headers, rowsData };
}

function openTableModal(){
    editingTableUid = null;
    editingTableElement = null;
    editingTablePlaceholder = null;

    const titleEl = document.getElementById('tableModalTitle');
    if(titleEl) titleEl.innerHTML = '<i class="fas fa-table"></i> إدراج جدول جديد';

    document.getElementById('tablePreviewContainer').innerHTML = '';
    document.getElementById('tableCols').value = 3;
    document.getElementById('tableRows').value = 3;
    document.getElementById('tableHeader').checked = true;
    document.getElementById('tableModal').classList.add('active');
    generateTablePreview();
}

function closeTableModal(){
    if(editingTableUid && editingTableElement && editingTablePlaceholder){
        editingTableElement.style.display = '';
        if(editingTablePlaceholder.parentNode){
            editingTablePlaceholder.parentNode.removeChild(editingTablePlaceholder);
        }
    }

    editingTableUid = null;
    editingTableElement = null;
    editingTablePlaceholder = null;

    document.getElementById('tableModal').classList.remove('active');
}

function generateTablePreview(){
    const previous = captureCurrentTableData();

    const cols = Math.max(2, Math.min(30, parseInt(document.getElementById('tableCols').value) || 3));
    const rows = Math.max(1, Math.min(200, parseInt(document.getElementById('tableRows').value) || 3));
    const hasHeader = document.getElementById('tableHeader').checked;

    document.getElementById('tableCols').value = cols;
    document.getElementById('tableRows').value = rows;

    const container = document.getElementById('tablePreviewContainer');

    let html = '<table>';

    if(hasHeader){
        html += '<thead><tr>';
        for(let c = 0; c < cols; c++){
            const savedHeader = previous.headers[c] || '';
            html += '<th><input type="text" class="table-header-input" '
                  + 'placeholder="عنوان ' + (c+1) + '" data-col="' + c + '" '
                  + 'value="' + escapeHtml(savedHeader) + '"></th>';
        }
        html += '</tr></thead>';
    }

    html += '<tbody>';
    for(let r = 0; r < rows; r++){
        html += '<tr>';
        for(let c = 0; c < cols; c++){
            const savedValue = (previous.rowsData[r] && previous.rowsData[r][c]) || '';
            html += '<td><input type="text" class="table-cell-input" '
                  + 'data-row="' + r + '" data-col="' + c + '" '
                  + 'value="' + escapeHtml(savedValue) + '"></td>';
        }
        html += '</tr>';
    }
    html += '</tbody></table>';

    container.innerHTML = html;
}

function buildTableHtml(table, uid){
    const id = uid || ('tbl_' + (++tableUidCounter));
    let html = '<table class="free-letter-table" data-uid="'+id+'" contenteditable="false">';
    if(table.hasHeader && table.headers.some(h=>h)){
        html += '<thead><tr>';
        table.headers.forEach(h=>{ html += '<th>'+escapeHtml(h||'')+'</th>'; });
        html += '</tr></thead>';
    }
    html += '<tbody>';
    let hasAnyRow = false;
    table.rows.forEach(row=>{
        if(row.every(c=>!c)) return;
        hasAnyRow = true;
        html += '<tr>';
        row.forEach(c=>{ html += '<td>'+escapeHtml(c||'')+'</td>'; });
        html += '</tr>';
    });
    if(!hasAnyRow){
        html += '<tr>';
        for(let c=0;c<table.cols;c++) html += '<td></td>';
        html += '</tr>';
    }
    html += '</tbody></table>';
    return html;
}

function insertTableToLetter(){
    const container = document.getElementById('tablePreviewContainer');
    const cols = parseInt(document.getElementById('tableCols').value) || 3;
    const rows = parseInt(document.getElementById('tableRows').value) || 3;
    const hasHeader = document.getElementById('tableHeader').checked;

    let headers = [];
    if(hasHeader){
        container.querySelectorAll('.table-header-input').forEach(i=>headers.push(i.value.trim()));
    }
    let dataRows = [];
    for(let r=0;r<rows;r++){
        let row = [];
        for(let c=0;c<cols;c++){
            const input = container.querySelector('.table-cell-input[data-row="'+r+'"][data-col="'+c+'"]');
            row.push(input ? input.value.trim() : '');
        }
        dataRows.push(row);
    }

    const tableData = { headers, rows: dataRows, hasHeader, cols, rowsCount: rows };

    if(editingTableUid && editingTableElement){
        const uid = editingTableUid;
        tableDataMap[uid] = tableData;

        const temp = document.createElement('div');
        temp.innerHTML = buildTableHtml(tableData, uid);
        const newTableEl = temp.firstChild;

        editingTableElement.parentNode.replaceChild(newTableEl, editingTableElement);

        if(editingTablePlaceholder && editingTablePlaceholder.parentNode){
            editingTablePlaceholder.parentNode.removeChild(editingTablePlaceholder);
        }

        editingTableUid = null;
        editingTableElement = null;
        editingTablePlaceholder = null;

        const editor = document.getElementById('freeLetterEditor');
        const r = document.createRange();
        r.setStartAfter(newTableEl);
        r.collapse(true);
        const sel = window.getSelection();
        sel.removeAllRanges();
        sel.addRange(r);
        savedFreeRange = r.cloneRange();

        container.innerHTML = '';

        syncFreeBody();
        setTimeout(function(){
            renderFreeLetterTablesChips();
            updatePreview();
        }, 30);

        closeTableModal();
        if(typeof scheduleAutosave === 'function') scheduleAutosave();
        return;
    }

    const uid = 'tbl_' + (++tableUidCounter);
    tableDataMap[uid] = tableData;

    const editor = document.getElementById('freeLetterEditor');
    const sel = window.getSelection();

    let range;
    if(savedFreeRange && editor.contains(savedFreeRange.startContainer) && editor.contains(savedFreeRange.endContainer)){
        range = savedFreeRange.cloneRange();
    }else{
        range = document.createRange();
        range.selectNodeContents(editor);
        range.collapse(false);
    }
    editor.focus();
    sel.removeAllRanges();
    sel.addRange(range);

    const host = closestCenter(sel.anchorNode, editor) || outermostStyled(sel.anchorNode, editor);
    if(host && sel.isCollapsed) splitHostAtCaret(host);

    range = sel.getRangeAt(0);
    range.deleteContents();
    range.collapse(true);

    const temp = document.createElement('div');
    temp.innerHTML = buildTableHtml(tableData, uid);
    const tableEl = temp.firstChild;

    const beforeBr = document.createElement('br');
    const afterBr = document.createElement('br');
    const frag = document.createDocumentFragment();
    frag.appendChild(beforeBr);
    frag.appendChild(tableEl);
    frag.appendChild(afterBr);
    range.insertNode(frag);

    const newRange = document.createRange();
    newRange.setStartAfter(afterBr);
    newRange.collapse(true);
    sel.removeAllRanges();
    sel.addRange(newRange);
    savedFreeRange = newRange.cloneRange();

    container.innerHTML = '';

    syncFreeBody();
    setTimeout(function(){
        renderFreeLetterTablesChips();
        updatePreview();
    }, 30);

    closeTableModal();
    if(typeof scheduleAutosave === 'function') scheduleAutosave();
}

function editTableByUid(uid){
    const tableEl = document.querySelector('table.free-letter-table[data-uid="'+uid+'"]');
    if(!tableEl) return;

    const headers = [];
    tableEl.querySelectorAll('thead th').forEach(th=>headers.push(th.textContent.trim()));

    const rows = [];
    tableEl.querySelectorAll('tbody tr').forEach(tr=>{
        const row = [];
        tr.querySelectorAll('td').forEach(td=>row.push(td.textContent.trim()));
        rows.push(row);
    });

    const cols = rows[0] ? rows[0].length : (headers.length || 3);
    const hasHeader = headers.length > 0;

    document.getElementById('tablePreviewContainer').innerHTML = '';
    document.getElementById('tableCols').value = cols;
    document.getElementById('tableRows').value = rows.length || 1;
    document.getElementById('tableHeader').checked = hasHeader;
    generateTablePreview();

    if(hasHeader){
        document.querySelectorAll('#tablePreviewContainer .table-header-input').forEach((input,i)=>{
            if(headers[i]) input.value = headers[i];
        });
    }
    rows.forEach((row,r)=>{
        row.forEach((cell,c)=>{
            const input = document.querySelector('#tablePreviewContainer .table-cell-input[data-row="'+r+'"][data-col="'+c+'"]');
            if(input) input.value = cell;
        });
    });

    const titleEl = document.getElementById('tableModalTitle');
    if(titleEl) titleEl.innerHTML = '<i class="fas fa-edit"></i> تعديل الجدول';

    editingTableUid = uid;
    editingTableElement = tableEl;

    const placeholder = document.createElement('span');
    placeholder.setAttribute('data-edit-placeholder', uid);
    placeholder.style.display = 'none';
    tableEl.parentNode.insertBefore(placeholder, tableEl);
    editingTablePlaceholder = placeholder;

    tableEl.style.display = 'none';

    document.getElementById('tableModal').classList.add('active');
}

function renderFreeLetterTablesChips(){
    const editor = document.getElementById('freeLetterEditor');
    const container = document.getElementById('freeLetterTables');
    const badgeCount = document.getElementById('freeEditorTablesCount');
    const wrap = document.getElementById('freeEditorWrap');
    if(!editor || !container) return;

    const tables = editor.querySelectorAll('table.free-letter-table');

    if(wrap) wrap.classList.toggle('has-tables', tables.length > 0);
    if(badgeCount) badgeCount.textContent = tables.length;

    if(tables.length === 0){
        container.innerHTML = '';
        return;
    }

    let html = '';
    tables.forEach(function(tbl, i){
        const uid = tbl.dataset.uid || '';
        let cols = 0;
        let rowsCount = 0;

        if(uid && tableDataMap[uid]){
            cols = tableDataMap[uid].cols || 0;
            rowsCount = tableDataMap[uid].rowsCount || (tableDataMap[uid].rows ? tableDataMap[uid].rows.length : 0);
        }

        if(cols === 0 || rowsCount === 0){
            const firstRow = tbl.querySelector('tr');
            if(firstRow) cols = firstRow.children.length;
            rowsCount = tbl.querySelectorAll('tbody tr').length;
            if(rowsCount === 0){
                const allRows = tbl.querySelectorAll('tr');
                const hasHead = tbl.querySelector('thead') !== null;
                rowsCount = hasHead ? Math.max(0, allRows.length - 1) : allRows.length;
            }
        }

        html += '<div class="attachment-chip">'
              +   '<div class="chip-info"><i class="fas fa-table"></i>'
              +     '<span>جدول '+(i+1)+': '+cols+' أعمدة × '+rowsCount+' صفوف</span>'
              +   '</div>'
              +   '<div class="chip-actions">'
              +     '<button type="button" class="btn-edit-chip" onclick="editTableByUid(\''+uid+'\')"><i class="fas fa-edit"></i> تعديل</button>'
              +     '<button type="button" class="btn-remove-chip" onclick="removeTableByUid(\''+uid+'\')"><i class="fas fa-trash"></i> حذف</button>'
              +   '</div>'
              + '</div>';
    });
    container.innerHTML = html;
}

function removeTableByUid(uid){
    if(!confirm('حذف الجدول؟')) return;
    const tableEl = document.querySelector('table.free-letter-table[data-uid="'+uid+'"]');
    if(tableEl) tableEl.remove();
    delete tableDataMap[uid];
    renderFreeLetterTablesChips();
    syncFreeBody();
    updatePreview();
    if(typeof scheduleAutosave === 'function') scheduleAutosave();
}

function serializeFree(root){
    const EMPTY_LINE = '<p class="fl-empty">&nbsp;</p>';
    let html = '';
    let currentParagraph = '';
    let afterBreak = false;

    function flushParagraph(){
        const trimmed = currentParagraph.trim();
        if(trimmed){
            html += '<p>' + trimmed + '</p>';
        }
        currentParagraph = '';
    }

    function lineBreak(){
        if(currentParagraph.trim()) flushParagraph();
        else if(afterBreak) html += EMPTY_LINE;
        afterBreak = true;
    }

    function paint(text, parent){
        const clean = String(text || '').replace(/\u200b/g,'');
        if(!clean) return;
        const parts = clean.split(/\r\n|\n|\r/);
        parts.forEach(function(part, idx){
            if(idx > 0) lineBreak();
            if(!part) return;
            afterBreak = false;
            let fragment = escapeHtml(part);
            const cs = parent ? getComputedStyle(parent) : null;
            const weight = cs ? cs.fontWeight : '400';
            const rgb = cs ? cs.color.replace(/\s/g,'') : '';
            const isBold = weight === 'bold' || Number(weight) >= 600;
            const isGold = rgb === 'rgb(201,168,76)';
            const isNavy = rgb === 'rgb(29,78,216)';
            if(isNavy) fragment = '<span class="fl-navy">'+fragment+'</span>';
            else if(isGold) fragment = '<span class="fl-gold">'+fragment+'</span>';
            if(isBold) fragment = '<strong class="fl-bold">'+fragment+'</strong>';
            currentParagraph += fragment;
        });
    }

    function walk(node){
        if(node.nodeType === 3){
            paint(node.textContent, node.parentElement);
            return;
        }
        if(node.nodeType !== 1) return;
        const tag = node.tagName;

        if(tag === 'TABLE'){
            flushParagraph();
            html += '<div class="table-block">' + node.outerHTML + '</div>';
            afterBreak = true;
            return;
        }

        if(tag === 'BR'){
            lineBreak();
            return;
        }

        if(node.dataset && node.dataset.align === 'center'){
            flushParagraph();
            const prev = currentParagraph;
            currentParagraph = '';
            node.childNodes.forEach(walk);
            const inner = currentParagraph;
            currentParagraph = prev;
            const trimmed = inner.trim();
            if(trimmed){
                html += '<p class="fl-center">' + trimmed + '</p>';
            }
            afterBreak = true;
            return;
        }

        if((tag === 'DIV' || tag === 'P') && node !== root){
            flushParagraph();
            const emptyLine = !node.textContent.replace(/\u200b/g,'').trim() && !node.querySelector('table');
            node.childNodes.forEach(walk);
            flushParagraph();
            if(emptyLine) html += EMPTY_LINE;
            afterBreak = true;
            return;
        }

        node.childNodes.forEach(walk);
    }

    walk(root);
    flushParagraph();

    while(html.endsWith(EMPTY_LINE)) html = html.slice(0, -EMPTY_LINE.length);
    return html;
}

function syncFreeBody(){
    const editor = document.getElementById('freeLetterEditor');
    const hidden = document.getElementById('free_letter_body');
    if(!editor || !hidden) return;
    editor.classList.toggle('is-empty', !editor.textContent.replace(/\u200b/g,'').trim() && !editor.querySelector('table'));
    hidden.value = serializeFree(editor);
    hidden.dispatchEvent(new Event('input'));
}

function wantedColor(){
    if(freeModes.gold) return 'rgb(201,168,76)';
    if(freeModes.navy) return 'rgb(29,78,216)';
    return '';
}
function caretStyleMatches(editor){
    const sel = window.getSelection();
    if(!sel.rangeCount || !editor.contains(sel.anchorNode)) return false;
    const parent = sel.anchorNode.nodeType === 3 ? sel.anchorNode.parentElement : sel.anchorNode;
    if(!parent || parent === editor) return !freeModes.bold && !freeModes.gold && !freeModes.navy;
    const cs = getComputedStyle(parent);
    const bold = cs.fontWeight === 'bold' || Number(cs.fontWeight) >= 600;
    if(bold !== freeModes.bold) return false;
    const rgb = cs.color.replace(/\s/g,'');
    const want = wantedColor();
    if(!want) return rgb !== 'rgb(201,168,76)' && rgb !== 'rgb(29,78,216)';
    return rgb === want;
}
function outermostStyled(node, editor){
    let el = node && node.nodeType === 3 ? node.parentElement : node;
    let found = null;
    while(el && el !== editor){
        const tag = el.tagName;
        const styled = tag === 'B' || tag === 'STRONG' || tag === 'FONT' || (el.style && (el.style.fontWeight || el.style.color));
        if(styled) found = el;
        el = el.parentElement;
    }
    return found;
}
function splitHostAtCaret(host){
    const sel = window.getSelection();
    if(!sel.rangeCount) return;
    const range = sel.getRangeAt(0);
    if(!host.contains(range.startContainer)) return;
    const tail = document.createRange();
    tail.selectNodeContents(host);
    tail.setStart(range.startContainer, range.startOffset);
    const frag = tail.extractContents();
    const rest = host.cloneNode(false);
    rest.appendChild(frag);
    const keepRest = rest.textContent.replace(/\u200b/g,'').length > 0 || !!rest.querySelector('br');
    if(keepRest) host.parentNode.insertBefore(rest, host.nextSibling);
    const emptyHost = !host.textContent.replace(/\u200b/g,'').length && !host.querySelector('br');
    const r = document.createRange();
    if(emptyHost){
        const ref = host.nextSibling;
        const parent = host.parentNode;
        host.remove();
        if(ref) r.setStartBefore(ref);
        else{ r.selectNodeContents(parent); r.collapse(false); }
    }else if(keepRest){
        r.setStartBefore(rest);
    }else{
        r.setStartAfter(host);
    }
    r.collapse(true);
    sel.removeAllRanges();
    sel.addRange(r);
}
function closestCenter(node, editor){
    let el = node && node.nodeType === 3 ? node.parentElement : node;
    while(el && el !== editor){
        if(el.dataset && el.dataset.align === 'center') return el;
        el = el.parentElement;
    }
    return null;
}
function startCenteredLine(){
    const editor = document.getElementById('freeLetterEditor');
    const sel = window.getSelection();
    if(!editor || !sel) return;
    if(document.activeElement !== editor) editor.focus();
    if(!sel.rangeCount || !editor.contains(sel.anchorNode)){
        const end = document.createRange();
        end.selectNodeContents(editor);
        end.collapse(false);
        sel.removeAllRanges();
        sel.addRange(end);
    }
    if(closestCenter(sel.anchorNode, editor)) return;
    const host = outermostStyled(sel.anchorNode, editor);
    if(host) splitHostAtCaret(host);
    const block = document.createElement('div');
    block.dataset.align = 'center';
    block.style.textAlign = 'center';
    const span = document.createElement('span');
    span.style.fontWeight = freeModes.bold ? '700' : '400';
    if(freeModes.gold) span.style.color = '#C9A84C';
    else if(freeModes.navy) span.style.color = '#1D4ED8';
    const marker = document.createTextNode('\u200b');
    span.appendChild(marker);
    block.appendChild(span);
    if(!editor.textContent.replace(/\u200b/g,'').trim() && !editor.querySelector('table')){
        editor.innerHTML = '';
        editor.appendChild(block);
    }else{
        const range = sel.getRangeAt(0);
        range.collapse(true);
        range.insertNode(block);
    }
    const nr = document.createRange();
    nr.setStart(marker, 1);
    nr.collapse(true);
    sel.removeAllRanges();
    sel.addRange(nr);
}
function leaveCenteredLine(){
    const editor = document.getElementById('freeLetterEditor');
    const sel = window.getSelection();
    if(!editor || !sel.rangeCount) return;
    const block = closestCenter(sel.anchorNode, editor);
    if(!block) return;
    const empty = !block.textContent.replace(/\u200b/g,'').trim();
    const r = document.createRange();
    if(empty){
        const after = block.nextSibling;
        block.remove();
        if(after) r.setStartBefore(after);
        else{ r.selectNodeContents(editor); r.collapse(false); }
    }else{
        r.setStartAfter(block);
    }
    r.collapse(true);
    sel.removeAllRanges();
    sel.addRange(r);
    if(freeModes.bold || freeModes.gold || freeModes.navy) insertTypingSpan();
}
function insertTypingSpan(){
    const sel = window.getSelection();
    if(!sel.rangeCount) return;
    const span = document.createElement('span');
    span.style.fontWeight = freeModes.bold ? '700' : '400';
    if(freeModes.gold) span.style.color = '#C9A84C';
    else if(freeModes.navy) span.style.color = '#1D4ED8';
    const marker = document.createTextNode('\u200b');
    span.appendChild(marker);
    const range = sel.getRangeAt(0);
    range.insertNode(span);
    const nr = document.createRange();
    nr.setStart(marker, 1);
    nr.collapse(true);
    sel.removeAllRanges();
    sel.addRange(nr);
}
function syncTypingStyle(fromToggle){
    const editor = document.getElementById('freeLetterEditor');
    if(!editor) return;
    const sel = window.getSelection();
    if(document.activeElement !== editor) editor.focus();
    if(!sel.rangeCount || !editor.contains(sel.anchorNode)){
        const r = document.createRange();
        r.selectNodeContents(editor);
        r.collapse(false);
        sel.removeAllRanges();
        sel.addRange(r);
    }
    if(!sel.isCollapsed) return;
    if(fromToggle){
        const inCenter = !!closestCenter(sel.anchorNode, editor);
        if(freeModes.center && !inCenter){ startCenteredLine(); syncFreeBody(); return; }
        if(!freeModes.center && inCenter){ leaveCenteredLine(); syncFreeBody(); return; }
    }
    if(caretStyleMatches(editor)) return;
    const host = outermostStyled(sel.anchorNode, editor);
    if(host) splitHostAtCaret(host);
    if(freeModes.bold || freeModes.gold || freeModes.navy) insertTypingSpan();
}
function toggleFreeMode(kind){
    if(kind === 'gold'){
        freeModes.gold = !freeModes.gold;
        if(freeModes.gold) freeModes.navy = false;
    }else if(kind === 'navy'){
        freeModes.navy = !freeModes.navy;
        if(freeModes.navy) freeModes.gold = false;
    }else if(kind === 'center'){
        freeModes.center = !freeModes.center;
    }else{
        freeModes.bold = !freeModes.bold;
    }
    document.querySelectorAll('.fmt-btn').forEach(function(btn){
        btn.classList.toggle('is-on', !!freeModes[btn.dataset.mode]);
    });
    syncTypingStyle(kind === 'center');
}

/* ============================================================
   التوقيعات
   ============================================================ */
function updateSignatures(signatureType){
    const sigCeo = document.getElementById('sigCeo');
    const sigHr = document.getElementById('sigHr');
    const sigCustom = document.getElementById('sigCustom');
    const sigCustom2 = document.getElementById('sigCustom2');
    const sigArea = document.getElementById('signatureArea');
    const customFields = document.getElementById('customSignatureFields');

    if(customFields) customFields.style.display = (signatureType === 'custom' || signatureType === 'custom_two') ? 'block' : 'none';

    [sigCeo, sigHr, sigCustom, sigCustom2].forEach(function(el){ if(el) el.style.display = 'none'; });
    sigArea.classList.remove('single');

    if(signatureType === 'custom'){
        sigCustom.style.display = 'block';
        sigArea.classList.add('single');
        const titleEl = document.getElementById('custom_signature_title');
        const nameEl = document.getElementById('custom_signature_name');
        document.getElementById('sigCustomTitle').textContent = (titleEl && titleEl.value.trim()) || '................';
        document.getElementById('sigCustomName').textContent = (nameEl && nameEl.value.trim()) || '................';
    } else if(signatureType === 'custom_two'){
        sigCustom.style.display = 'block';
        sigCustom2.style.display = 'block';
        const t1 = document.getElementById('custom_signature_title');
        const n1 = document.getElementById('custom_signature_name');
        const t2 = document.getElementById('custom_signature_title_2');
        const n2 = document.getElementById('custom_signature_name_2');
        document.getElementById('sigCustomTitle').textContent = (t1 && t1.value.trim()) || '................';
        document.getElementById('sigCustomName').textContent = (n1 && n1.value.trim()) || '................';
        document.getElementById('sigCustomTitle2').textContent = (t2 && t2.value.trim()) || '................';
        document.getElementById('sigCustomName2').textContent = (n2 && n2.value.trim()) || '................';
    } else if(signatureType === 'ceo_only'){
        sigCeo.style.display = 'block';
        sigArea.classList.add('single');
    } else if(signatureType === 'hr_only'){
        sigHr.style.display = 'block';
        sigArea.classList.add('single');
    } else {
        sigCeo.style.display = 'block';
        sigHr.style.display = 'block';
    }
}

function updatePreview(){
    const letterType = document.getElementById('letter_type').value;
    const showSalary = document.getElementById('showSalary').checked;
    const showStampEl = document.getElementById('showStamp');
    const showStamp = showStampEl ? showStampEl.checked : false;
    const recipient = document.getElementById('recipient').value || '';
    const reference = document.getElementById('reference_number').value || '................';
    const signatureType = document.getElementById('signature_type').value || 'both';
    const stampOverlay = document.getElementById('stampOverlay');
    if(stampOverlay) stampOverlay.style.display = showStamp ? 'block' : 'none';

    const mainEmp = document.querySelector('#employee_id option:checked');
    const name = mainEmp ? mainEmp.dataset.name || '' : '';
    const job = mainEmp ? mainEmp.dataset.job || '' : '';
    const dept = mainEmp ? mainEmp.dataset.department || '' : '';
    const salary = mainEmp ? parseFloat(mainEmp.dataset.salary) || 0 : 0;
    const currency = mainEmp ? mainEmp.dataset.currency || 'LYD' : 'LYD';
    const hireDate = mainEmp ? mainEmp.dataset.hire || '' : '';
    const gender = mainEmp ? mainEmp.dataset.gender || 'male' : 'male';
    const nationality = mainEmp ? mainEmp.dataset.nationality || '' : '';
    const idNumber = mainEmp ? mainEmp.dataset.idNumber || '' : '';
    const jobNumber = mainEmp ? mainEmp.dataset.jobNumber || '' : '';
    const bankName = mainEmp ? mainEmp.dataset.bankName || '' : '';
    const bankAccount = mainEmp ? (mainEmp.dataset.bankAccount || '') : '';

    const subject = document.getElementById('subject').value || 'رسالة إجازة عمل';
    const subjectFree = document.getElementById('subject_free') ? document.getElementById('subject_free').value || '' : '';
    const leaveStart = document.getElementById('leave_start_date').value;
    const leaveEnd = document.getElementById('end_date').value;
    const terminationReason = document.getElementById('termination_reason').value;
    const otherReason = document.getElementById('other_reason').value;
    const projectId = document.getElementById('project_id').value;
    const projectName = projectId ? document.querySelector('#project_id option:checked').text : '';
    const workFrom = document.getElementById('work_from').value;
    const workTo = document.getElementById('work_to').value;
    const travelDate = document.getElementById('travel_date').value;
    const destination = document.getElementById('destination').value || '';
    const freeLetterTitle = document.getElementById('free_letter_title') ? (document.getElementById('free_letter_title').value || '').trim() : '';
    const freeEditor = document.getElementById('freeLetterEditor');
    const freeLetterBody = freeEditor ? serializeFree(freeEditor) : (document.getElementById('free_letter_body') ? document.getElementById('free_letter_body').value || '' : '');

    const additionalEmployees = [];
    document.querySelectorAll('.emp-select').forEach(sel=>{
        const s = sel.querySelector('option:checked');
        if(s && s.value) additionalEmployees.push({ id: s.value, name: s.dataset.name || '', nationality: s.dataset.nationality || '', passport: s.dataset.idNumber || '', job: s.dataset.job || '', is_registered: true });
    });
    const manualEmployees = [];
    document.querySelectorAll('.manual-emp-name').forEach(input=>{
        const row = input.closest('.employee-row');
        const nv = input.value || '';
        const pv = row ? row.querySelector('.manual-emp-passport').value || '' : '';
        const nv2 = row ? row.querySelector('.manual-emp-nationality').value || '' : '';
        if(nv) manualEmployees.push({ name: nv, passport: pv, nationality: nv2, is_registered: false });
    });
    const allExternalEmployees = [...additionalEmployees, ...manualEmployees];

    const securityEmployees = [];
    document.querySelectorAll('.sec-emp-select').forEach(sel=>{
        const s = sel.querySelector('option:checked');
        if(s && s.value) securityEmployees.push({ id: s.value, name: s.dataset.name || '', nationality: s.dataset.nationality || '', passport: s.dataset.idNumber || '', job: s.dataset.job || '', is_registered: true });
    });
    const manualSecurityEmployees = [];
    document.querySelectorAll('.manual-sec-emp-name').forEach(input=>{
        const row = input.closest('.employee-row');
        const nv = input.value || '';
        const pv = row ? row.querySelector('.manual-sec-emp-passport').value || '' : '';
        const nv2 = row ? row.querySelector('.manual-sec-emp-nationality').value || '' : '';
        if(nv) manualSecurityEmployees.push({ name: nv, passport: pv, nationality: nv2, is_registered: false });
    });
    const allSecurityEmployees = [...securityEmployees, ...manualSecurityEmployees];

    const equipmentItems = [];
    document.querySelectorAll('#equipmentList .employee-row').forEach(row=>{
        const t = row.querySelector('.equipment-type');
        const c = row.querySelector('.equipment-count');
        if(t && c && t.value.trim()) equipmentItems.push({ type: t.value.trim(), count: c.value.trim() || '1' });
    });

    const fromCity = document.getElementById('from_city').value || 'بنغازي';
    const toCity = document.getElementById('to_city').value || '';
    const driverName = document.getElementById('driver_name').value || '';
    const driverLicense = document.getElementById('driver_license').value || '';
    const driverLicenseGrade = document.getElementById('driver_license_grade').value || '';
    const vehiclePlateNumber = document.getElementById('vehicle_plate_number').value || '';
    const inspectionPlateNumber = document.getElementById('inspection_plate_number').value || '8/93334';
    const securityToCity = document.getElementById('security_to_city').value || 'درنة';

    // ===== تاريخ الإفادة =====
    const letterDateInput = document.getElementById('letter_date');
    let dateStr;
    if (letterDateInput && letterDateInput.value) {
        const d = new Date(letterDateInput.value + 'T00:00:00');
        dateStr = String(d.getDate()).padStart(2,'0') + '/' + String(d.getMonth()+1).padStart(2,'0') + '/' + d.getFullYear();
    } else {
        const now = new Date();
        dateStr = String(now.getDate()).padStart(2,'0') + '/' + String(now.getMonth()+1).padStart(2,'0') + '/' + now.getFullYear();
    }
    document.querySelectorAll('.display-date').forEach(el=>el.textContent = dateStr);
    document.querySelectorAll('.display-reference').forEach(el=>el.textContent = reference);

    updateSignatures(signatureType);

    const employmentWord = gender === 'female' ? 'تعمل' : 'يعمل';
    const employmentWordPast = gender === 'female' ? 'عملت' : 'عمل';
    const employeeRef = gender === 'female' ? 'الموظفة' : 'السيد';
    const employeeRef2 = gender === 'female' ? 'الموظفة' : 'الموظف';

    let bodyHtml = '';
    let title = 'إفادة رسمية';

    const nameDisplay = name || '................';
    const jobDisplay = job || '................';
    const nationalityDisplay = nationality || '................';
    const idNumberDisplay = idNumber || '................';
    const hireDateDisplay = hireDate || '................';
    const jobNumberDisplay = jobNumber || '................';
    const deptDisplay = dept || '................';
    const salaryDisplay = salary > 0 ? salary.toFixed(2) : '0.00';
    const currencySymbol = getCurrencySymbol(currency);
    const currencyName = getCurrencyName(currency);
    const salaryText = showSalary && salary > 0 ? ('كما يتقاضى ' + employeeRef + ' المذكور راتباً شهرياً قدره (' + salaryDisplay + ' ' + currencySymbol + ' ' + currencyName + ').') : '';

    switch(letterType){
       case 'financial_statement': {
            title = 'إفادة مالية';
            const finRows = collectFinancialRows();
            const finTotals = sumFinancialTotals(finRows);
            const projects = getSelectedFinancialProjects();
            const projectsText = projects.length > 0 ? projects.join(' - ') : '';

            const finCurrencyEl = document.getElementById('financial_currency');
            const finCurrency = finCurrencyEl ? finCurrencyEl.value : 'LYD';

            const totalText = formatFinancialTotalsText(finTotals, ' و ');
            const projectSentence = projectsText
                ? ' لمشروع <span class="highlight">' + escapeHtml(projectsText) + '</span>'
                : '';
            bodyHtml =
                '<p class="free-letter-recipient" style="text-align:right;font-weight:800;font-size:16px;text-indent:0">السادة / الإدارة المالية</p>' +
                '<p style="text-indent:0;font-weight:700;font-size:16px;margin:12px 0;line-height:2">نأمل منكم اعتماد صرف قيمة (<span class="highlight">' + totalText + '</span>)' + projectSentence + ' وبياناتها كالآتي:</p>' +
                buildFinancialTableHtml(finRows, finCurrency, { totals: finTotals, allRows: finRows }) +
                '<p class="financial-closing">وتفضلوا بقبول فائق الاحترام والتقدير،</p>';
            break;
        }
        case 'free_letter': {
            title = freeLetterTitle;
            const formattedBody = freeLetterBody;
            bodyHtml = ''
                + (recipient ? '<p class="free-letter-recipient">إلى / ' + recipient + '</p>' : '')
                + (subjectFree ? '<p class="free-letter-subject">الموضوع / ' + subjectFree + '</p>' : '')
                + '<div class="free-letter-greeting">تحية طيبة وبعد....</div>'
                + (formattedBody ? '<div class="free-letter-body">' + formattedBody + '</div>' : '')
                + '<div class="free-letter-closing">وتفضلوا بقبول فائق الاحترام والتقدير،</div>';
            break;
        }
        case 'work_certificate':
            title = 'إفادة عمل';
            bodyHtml = '<p>إلى / ' + (recipient || 'من يهمه الأمر') + '</p>'
                + '<p>نفيد نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي) ونعمل في عدة مشروعات تحت إشراف صندوق التنمية وإعادة إعمار ليبيا.</p>'
                + '<p>بأن ' + employeeRef + ' <span class="employee-name">' + nameDisplay + '</span> ' + (nationalityDisplay !== '................' ? nationalityDisplay : '') + ' الجنسية ' + (idNumberDisplay !== '................' ? 'يحمل جواز سفر (' + idNumberDisplay + ')' : '') + ' ' + employmentWord + ' لدى الشركة بصفته <span class="highlight">' + jobDisplay + '</span>، ولا يزال على رأس ' + (employmentWord === 'تعمل' ? 'عملها' : 'عمله') + ' حتى تاريخ إصدار هذه الإفادة.</p>'
                + (salaryText ? '<p>' + salaryText + '</p>' : '')
                + '<p>وقد أعطيت له هذه الإفادة بناءً على طلبه لتقديمها إلى ' + (recipient || 'من يهمه الأمر') + '.</p>'
                + '<p class="text-center">وتفضلوا بقبول فائق الاحترام والتقدير..</p>';
            break;
        case 'service_termination': {
            title = 'إفادة إنهاء خدمة';
            const endDateDisplay = leaveEnd ? formatDate(leaveEnd) : '................';
            const reasonDisplay = terminationReason === 'أسباب أخرى' ? (otherReason || 'أسباب أخرى') : (terminationReason || '................');
            bodyHtml = '<p>نحن في شركة القمم العالية القابضة للمقاولات والاستثمار العقاري نفيدكم بأنه قد تم إنهاء خدمة ' + employeeRef2 + ' الموضحة بياناته أدناه اعتباراً من تاريخ <span class="highlight">' + endDateDisplay + '</span>.</p>'
                + '<p class="section-title">بيانات الموظف:</p>'
                + '<p>الاسم الكامل: <span class="highlight">' + nameDisplay + '</span></p>'
                + '<p>الرقم الوظيفي: <span class="highlight">' + jobNumberDisplay + '</span></p>'
                + '<p>المسمى الوظيفي: <span class="highlight">' + jobDisplay + '</span></p>'
                + '<p>القسم: <span class="highlight">' + deptDisplay + '</span></p>'
                + '<p>تاريخ بداية العمل: <span class="highlight">' + hireDateDisplay + '</span></p>'
                + '<p>تاريخ نهاية الخدمة: <span class="highlight">' + endDateDisplay + '</span></p>'
                + '<p>سبب إنهاء الخدمة: <span class="highlight">' + reasonDisplay + '</span></p>'
                + '<p class="signature-line">توقيع الموظف: ...............................</p>';
            break;
        }
        case 'bank_certificate': {
            title = 'إفادة مصرفية';
            const projectDisplay = projectName || '................';
            bodyHtml = '<p>إلى / ' + (recipient || 'مدير المصرف المحترم') + '</p>'
                + '<p>نفيدكم نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري، ومقرها بنغازي – ليبيا،</p>'
                + '<p>بأن ' + employeeRef + ' <span class="employee-name">' + nameDisplay + '</span> ' + (nationalityDisplay !== '................' ? nationalityDisplay : '') + ' الجنسية' + (idNumberDisplay !== '................' ? '، يحمل جواز سفر رقم (' + idNumberDisplay + ')' : '') + (jobNumberDisplay !== '................' ? ' والرقم الوظيفي (' + jobNumberDisplay + ')' : '') + '، ' + employmentWord + ' لدينا بالشركة منذ تاريخ <span class="highlight">' + hireDateDisplay + '</span></p>'
                + '<p>ويشغل حالياً وظيفة <span class="highlight">' + jobDisplay + '</span>' + (projectDisplay !== '................' ? '، في مشروع ' + projectDisplay : '') + '.</p>'
                + (salaryText ? '<p>' + salaryText + '</p>' : '')
                + (bankName ? '<p>حسابه المصرفي لدى ' + bankName + (bankAccount ? ' برقم ' + bankAccount : '') + '.</p>' : '')
                + '<p class="text-center">وتفضلوا بقبول فائق الاحترام والتقدير،</p>';
            break;
        }
        case 'leave_certificate': {
            title = 'إفادة إجازة عمل';
            const leaveStartDisplay = leaveStart ? formatDate(leaveStart) : '................';
            const leaveEndDisplay2 = leaveEnd ? formatDate(leaveEnd) : '................';
            bodyHtml = '<p>إلى ' + (recipient || 'من يهمه الأمر') + '</p>'
                + '<p>الموضوع/ ' + subject + '</p>'
                + '<p>تحية طيبة وبعد....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي) نفيدكم بأن ' + employeeRef + ':</p>'
                + '<p><span class="employee-name">' + nameDisplay + '</span> - ' + (nationalityDisplay !== '................' ? nationalityDisplay : '') + ' الجنسية' + (idNumberDisplay !== '................' ? ' - وتحمل جواز سفر رقم/ (' + idNumberDisplay + ')' : '') + '.</p>'
                + '<p>' + employmentWord + ' لدينا بوظيفة <span class="highlight">' + jobDisplay + '</span>' + (salaryText ? ' وتتقاضى راتباً شهرياً مقداره (' + salaryDisplay + ') ' + currencySymbol + '.' : '') + '</p>'
                + '<p>وبناءً على طلبه، فقد تم منحه إجازة لغرض السفر ابتداءً من تاريخ <span class="highlight">' + leaveStartDisplay + '</span> إلى <span class="highlight">' + leaveEndDisplay2 + '</span>.</p>';
            break;
        }
        case 'experience_certificate': {
            title = 'شهادة خبرة';
            const workFromDisplay = workFrom ? formatDate(workFrom) : '................';
            const workToDisplay = workTo ? formatDate(workTo) : '................';
            bodyHtml = '<p>تشهد شركة القمم العالية القابضة للمقاولات والاستثمار العقاري بأن ' + employeeRef + ':</p>'
                + '<p>(<span class="employee-name">' + nameDisplay + '</span>) ' + (nationalityDisplay !== '................' ? nationalityDisplay : '') + ' الجنسية.</p>'
                + '<p>قد ' + employmentWordPast + ' لدى الشركة بوظيفة <span class="highlight">' + jobDisplay + '</span>، وذلك خلال الفترة من <span class="highlight">' + workFromDisplay + '</span> إلى <span class="highlight">' + workToDisplay + '</span></p>'
                + '<p>وخلال فترة عمله بالشركة، أثبت كفاءةً ومهنيةً والتزامًا في أداء مهامه الوظيفية.</p>'
                + '<p class="text-center">وتفضلوا بقبول فائق الاحترام</p>';
            break;
        }
        case 'travel_permit': {
            title = 'تصريح وعدم ممانعة سفر';
            const travelDateDisplay = travelDate ? formatDate(travelDate) : '................';
            const destinationDisplay = destination || '................';
            const leaveEndDisplay3 = leaveEnd ? formatDate(leaveEnd) : '................';
            bodyHtml = '<p>تحية طيبة وبعد.....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي)،</p>'
                + '<p>نفيدكم علماً بأن ' + employeeRef + ' <span class="employee-name">' + nameDisplay + '</span> ' + (nationalityDisplay !== '................' ? nationalityDisplay : '') + ' الجنسية' + (idNumberDisplay !== '................' ? ' رقم جواز السفر (' + idNumberDisplay + ')' : '') + ' ' + employmentWord + ' لدينا بوظيفة/ <span class="highlight">' + jobDisplay + '</span> وذلك خلال الفترة من <span class="highlight">' + hireDateDisplay + '</span> إلى <span class="highlight">' + leaveEndDisplay3 + '</span>.</p>'
                + '<p>وبناءً عليه، نصرّح بموجب هذا الكتاب بعدم ممانعتنا في سفره من مدينة بنغازي – دولة ليبيا إلى <span class="highlight">' + destinationDisplay + '</span>، اعتباراً من تاريخ <span class="highlight">' + travelDateDisplay + '</span>.</p>';
            break;
        }
        case 'external_security': {
            title = 'إفادة للأمن الخارجي';
            let employeeListHtml = '';
            if(allExternalEmployees.length === 0) employeeListHtml = '<li style="color:#999">لا يوجد موظفين مضافة</li>';
            else allExternalEmployees.forEach(emp=>{
                employeeListHtml += '<li>الاسم / <span class="highlight">' + (emp.name || '................') + '</span> &nbsp;&nbsp; الجنسية / <span class="highlight">' + (emp.nationality || '................') + '</span> &nbsp;&nbsp; رقم الجواز / <span class="highlight">' + (emp.passport || '................') + '</span></li>';
            });
            bodyHtml = '<p>إلى / ' + (recipient || 'الأخوة جهاز الأمن الخارجي المحترمين') + '</p>'
                + '<p>تحية طيبة وبعد .....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي).</p>'
                + '<p>نفيدكم علماً بأن الموظفين الموضحين أدناه يعملون لدى الشركة:</p>'
                + '<ul class="employee-list">' + employeeListHtml + '</ul>'
                + '<p>وعليه...... بأنه لا توجد عليهم أي التزامات أو مستحقات تجاه الشركة، ولا مانع لدينا من سفرهم إلى دولة ليبيا.</p>';
            break;
        }
        case 'security_patrol_employees': {
            title = 'إفادة للدوريات الأمنية';
            let securityListHtml = '';
            if(allSecurityEmployees.length === 0) securityListHtml = '<li style="color:#999">لا يوجد موظفين مضافة</li>';
            else{
                let counter = 1;
                allSecurityEmployees.forEach(emp=>{
                    securityListHtml += '<li><span class="num">' + counter + '</span>الاسم / <span class="highlight">' + (emp.name || '................') + '</span> &nbsp;&nbsp; الجنسية / <span class="highlight">' + (emp.nationality || '................') + '</span> &nbsp;&nbsp; رقم الجواز / <span class="highlight">' + (emp.passport || '................') + '</span></li>';
                    counter++;
                });
            }
            bodyHtml = '<p>إلى / ' + (recipient || 'السادة/ الدوريات والبوابات الأمنية المحترمون') + '</p>'
                + '<p>تحية طيبة وبعد...</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي).</p>'
                + '<p>نفيدكم بأن الموظفين المذكورة أسمائهم أدناه يعملون لدى شركتنا، وقد تم تكليفهم بمهام عمل تستوجب انتقالهم من مدينة بنغازي إلى مدينة <span class="highlight">' + securityToCity + '</span>، وهم:</p>'
                + '<ul class="employee-list">' + securityListHtml + '</ul>'
                + '<p class="text-center">وتفضلوا بقبول فائق الاحترام والتقدير.</p>';
            break;
        }
        case 'security_patrol_equipment': {
            title = 'إفادة نقل معدات';
            const fromCityDisplay = fromCity || '................';
            const toCityDisplay = toCity || '................';
            let equipmentListHtml = '';
            let totalEquipment = 0;
            if(equipmentItems.length === 0) equipmentListHtml = '<li style="color:#999;grid-column:span 2">لم يتم إضافة معدات</li>';
            else equipmentItems.forEach((item,index)=>{
                const count = parseInt(item.count) || 0;
                totalEquipment += count;
                equipmentListHtml += '<li><span class="num">' + (index+1) + '.</span>عدد <span class="highlight">' + item.count + '</span> ' + item.type + '</li>';
            });
            bodyHtml = '<p>إلى / ' + (recipient || 'السادة/ الدوريات والبوابات الأمنية المحترمون') + '</p>'
                + '<p>تحية طيبة وبعد.....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها (بنغازي).</p>'
                + '<p>نفيدكم بأن الشركة تقوم بنقل عدد <span class="highlight">' + totalEquipment + '</span> من المعدات مملوكة للشركة، من مدينة <span class="highlight">' + fromCityDisplay + '</span> إلى مدينة <span class="highlight">' + toCityDisplay + '</span>، وهي كالتالي:</p>'
                + '<ul class="equipment-grid">' + equipmentListHtml + '</ul>'
                + '<p class="driver-info-title">وبيانات السائق المكلف بالنقل:</p>'
                + '<div class="driver-info"><span>الاسم: <span class="highlight">' + (driverName || '................') + '</span></span><span>رقم الرخصة: <span class="highlight">' + (driverLicense || '................') + '</span></span><span>درجة الرخصة: <span class="highlight">' + (driverLicenseGrade || '................') + '</span></span></div>'
                + '<p>شاكرين لكم حسن تعاونكم ودعمكم الدائم.</p>';
            break;
        }
        case 'oil_change_request': {
            title = 'طلب تغيير زيت مركبة';
            let selectedServices = [];
            document.querySelectorAll('input[name="oil_services[]"]:checked').forEach(cb=>{
                if(cb.value === 'custom'){
                    const cv = document.getElementById('oil_service_custom').value.trim();
                    if(cv) selectedServices.push(cv);
                }else selectedServices.push(cb.value);
            });
            let servicesListHtml = '';
            if(selectedServices.length === 0) servicesListHtml = '<li style="color:#999">لم يتم تحديد أي خدمات</li>';
            else selectedServices.forEach(s=>{ servicesListHtml += '<li><span class="check">✓</span> ' + s + '</li>'; });
            bodyHtml = '<p>إلى السادة المحترمين / شركة واصل الليبية</p>'
                + '<p>الموضوع / طلب تغيير زيت مركبة</p>'
                + '<p>تحية طيبة وبعد....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها بنغازي</p>'
                + '<p>نطلب إجراء أعمال الصيانة اللازمة للمركبة ذات رقم اللوحة <span class="highlight">' + vehiclePlateNumber + '</span>، والمتمثلة في الآتي :</p>'
                + '<ul class="vehicle-list">' + servicesListHtml + '</ul>'
                + '<p class="text-center">وتفضلوا بقبول فائق الاحترام</p>';
            break;
        }
        case 'vehicle_inspection_request':
            title = 'طلب الكشف على مركبة';
            bodyHtml = '<p>إلى السادة المحترمين / شركة واصل الليبية</p>'
                + '<p>الموضوع / طلب الكشف على مركبة</p>'
                + '<p>تحية طيبة وبعد....</p>'
                + '<p>نحن شركة القمم العالية القابضة للمقاولات والاستثمار العقاري ومقرها بنغازي.</p>'
                + '<p>نطلب منكم إجراء الكشف على المركبة رقم اللوحة <span class="highlight">' + inspectionPlateNumber + '</span>، وذلك للتأكد من حالتها الفنية.</p>'
                + '<p style="text-align:center">وتفضلوا بقبول فائق الاحترام</p>';
            break;
        default:
            bodyHtml = '<p>يرجى اختيار نوع الإفادة</p>';
    }

    const letterBodyEl = document.getElementById('letterBody');
    letterBodyEl.innerHTML = bodyHtml;
    const hasTable = letterType === 'free_letter' && letterBodyEl.querySelector('.free-letter-table');
    if(hasTable) letterBodyEl.classList.add('has-table');
    else letterBodyEl.classList.remove('has-table');

    const letterTitleEl = document.getElementById('letterTitle');
    const letterTitleBox = letterTitleEl.closest('.letter-title-box');
    if(letterType === 'free_letter' && !title){
        letterTitleEl.textContent = '';
        if(letterTitleBox) letterTitleBox.style.display = 'none';
    }else{
        letterTitleEl.textContent = title;
        if(letterTitleBox) letterTitleBox.style.display = '';
    }

    // ✅ ضمان وضع الإفادة المالية (Landscape أو Portrait)
    applyFinancialOrientation();
}

/* ============================================================
   EMPLOYEE ROWS
   ============================================================ */
function addEmployeeRow(selectedId){
    employeeRowCount++;
    const rowId = 'emp_row_' + employeeRowCount;
    const selectId = 'emp_select_' + employeeRowCount;
    let optionsHtml = '<option value="">-- اختر الموظف --</option>';
    @foreach($employees as $emp)
        optionsHtml += '<option value="{{ $emp->id }}" data-name="{{ $emp->name }}" data-job="{{ $emp->job_title }}" data-nationality="{{ $emp->nationality ?? '' }}" data-id-number="{{ $emp->id_number ?? '' }}">{{ $emp->name }} - {{ $emp->job_title }} (رقم وظيفي: {{ $emp->job_number ?? 'EMP-' . str_pad($emp->id, 4, '0', STR_PAD_LEFT) }})</option>';
    @endforeach
    const html = '<div class="employee-row" id="' + rowId + '"><div class="row g-2"><div class="col-md-8"><label class="form-label" style="font-size:12px">اختر الموظف</label><select name="employee_ids[]" id="' + selectId + '" class="form-select emp-select" required>' + optionsHtml + '</select></div><div class="col-md-4 d-flex align-items-end"><button type="button" class="btn-remove-employee" onclick="removeEmployeeRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف</button></div></div></div>';
    document.getElementById('employeeList').insertAdjacentHTML('beforeend', html);
    const tomSelect = new TomSelect('#' + selectId, {
        create: false, sortField: 'text', searchField: ['text'], maxItems: 1,
        placeholder: 'ابحث عن موظف...', diacritics: true, maxOptions: 50,
        render: {
            option: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="option"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge">' + escape(jn) + '</span>' : '') + '</div>';
            },
            item: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="item"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge-item">' + escape(jn) + '</span>' : '') + '</div>';
            }
        }
    });
    tomSelectInstances.push(tomSelect);
    tomSelect.on('change', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
    if(selectedId) tomSelect.setValue(selectedId);
}
function removeEmployeeRow(rowId){
    const row = document.getElementById(rowId);
    if(row){
        const select = row.querySelector('.emp-select');
        if(select){
            const idx = tomSelectInstances.findIndex(t=>t.input.id === select.id);
            if(idx !== -1){ tomSelectInstances[idx].destroy(); tomSelectInstances.splice(idx,1); }
        }
        row.remove(); updatePreview();
        if(typeof scheduleAutosave === 'function') scheduleAutosave();
    }
}
function addManualEmployeeRow(){
    manualEmployeeRowCount++;
    const rowId = 'manual_emp_row_' + manualEmployeeRowCount;
    const html = '<div class="employee-row" id="' + rowId + '" style="border-color:#C9A84C;background:#fcf9f0"><div class="row g-2"><div class="col-md-4"><label class="form-label" style="font-size:12px">الاسم كاملاً <span class="required">*</span></label><input type="text" name="external_employee_names[]" class="form-control manual-emp-name" placeholder="محمد علي الفيتوري" required></div><div class="col-md-3"><label class="form-label" style="font-size:12px">رقم الجواز <span class="required">*</span></label><input type="text" name="external_employee_passports[]" class="form-control manual-emp-passport" placeholder="LY123456" required></div><div class="col-md-3"><label class="form-label" style="font-size:12px">الجنسية</label><input type="text" name="external_employee_nationalities[]" class="form-control manual-emp-nationality" placeholder="ليبي"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn-remove-employee" onclick="removeManualEmployeeRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف</button></div></div></div>';
    document.getElementById('employeeList').insertAdjacentHTML('beforeend', html);
    document.querySelectorAll('#' + rowId + ' input').forEach(el=>{
        el.addEventListener('input', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
        el.addEventListener('change', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
    });
}
function removeManualEmployeeRow(rowId){
    const row = document.getElementById(rowId);
    if(row){ row.remove(); updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); }
}

function addSecurityEmployeeRow(selectedId){
    securityEmployeeRowCount++;
    const rowId = 'sec_emp_row_' + securityEmployeeRowCount;
    const selectId = 'sec_emp_select_' + securityEmployeeRowCount;
    let optionsHtml = '<option value="">-- اختر الموظف --</option>';
    @foreach($employees as $emp)
        optionsHtml += '<option value="{{ $emp->id }}" data-name="{{ $emp->name }}" data-job="{{ $emp->job_title }}" data-nationality="{{ $emp->nationality ?? '' }}" data-id-number="{{ $emp->id_number ?? '' }}">{{ $emp->name }} - {{ $emp->job_title }} (رقم وظيفي: {{ $emp->job_number ?? 'EMP-' . str_pad($emp->id, 4, '0', STR_PAD_LEFT) }})</option>';
    @endforeach
    const html = '<div class="employee-row" id="' + rowId + '"><div class="row g-2"><div class="col-md-8"><label class="form-label" style="font-size:12px">اختر الموظف</label><select name="security_employee_ids[]" id="' + selectId + '" class="form-select sec-emp-select" required>' + optionsHtml + '</select></div><div class="col-md-4 d-flex align-items-end"><button type="button" class="btn-remove-employee" onclick="removeSecurityEmployeeRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف</button></div></div></div>';
    document.getElementById('securityEmployeeList').insertAdjacentHTML('beforeend', html);
    const tomSelect = new TomSelect('#' + selectId, {
        create: false, sortField: 'text', searchField: ['text'], maxItems: 1,
        placeholder: 'ابحث عن موظف...', diacritics: true, maxOptions: 50,
        render: {
            option: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="option"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge">' + escape(jn) + '</span>' : '') + '</div>';
            },
            item: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="item"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge-item">' + escape(jn) + '</span>' : '') + '</div>';
            }
        }
    });
    securityTomSelectInstances.push(tomSelect);
    tomSelect.on('change', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
    if(selectedId) tomSelect.setValue(selectedId);
}
function removeSecurityEmployeeRow(rowId){
    const row = document.getElementById(rowId);
    if(row){
        const select = row.querySelector('.sec-emp-select');
        if(select){
            const idx = securityTomSelectInstances.findIndex(t=>t.input.id === select.id);
            if(idx !== -1){ securityTomSelectInstances[idx].destroy(); securityTomSelectInstances.splice(idx,1); }
        }
        row.remove(); updatePreview();
        if(typeof scheduleAutosave === 'function') scheduleAutosave();
    }
}
function addManualSecurityEmployeeRow(){
    manualSecurityEmployeeRowCount++;
    const rowId = 'manual_sec_emp_row_' + manualSecurityEmployeeRowCount;
    const html = '<div class="employee-row" id="' + rowId + '" style="border-color:#C9A84C;background:#fcf9f0"><div class="row g-2"><div class="col-md-4"><label class="form-label" style="font-size:12px">الاسم كاملاً <span class="required">*</span></label><input type="text" name="security_employee_names[]" class="form-control manual-sec-emp-name" placeholder="محمد علي الفيتوري" required></div><div class="col-md-3"><label class="form-label" style="font-size:12px">رقم الجواز <span class="required">*</span></label><input type="text" name="security_employee_passports[]" class="form-control manual-sec-emp-passport" placeholder="LY123456" required></div><div class="col-md-3"><label class="form-label" style="font-size:12px">الجنسية</label><input type="text" name="security_employee_nationalities[]" class="form-control manual-sec-emp-nationality" placeholder="ليبي"></div><div class="col-md-2 d-flex align-items-end"><button type="button" class="btn-remove-employee" onclick="removeManualSecurityEmployeeRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف</button></div></div></div>';
    document.getElementById('securityEmployeeList').insertAdjacentHTML('beforeend', html);
    document.querySelectorAll('#' + rowId + ' input').forEach(el=>{
        el.addEventListener('input', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
        el.addEventListener('change', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
    });
}
function removeManualSecurityEmployeeRow(rowId){
    const row = document.getElementById(rowId);
    if(row){ row.remove(); updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); }
}

function addEquipmentRow(equipmentType, equipmentCount){
    equipmentType = equipmentType || '';
    equipmentCount = equipmentCount || '';
    equipmentRowCount++;
    const rowId = 'equipment_row_' + equipmentRowCount;
    const html = '<div class="employee-row" id="' + rowId + '" style="border-color:#C9A84C;background:#fcf9f0;margin-bottom:8px;padding:10px"><div class="row g-2"><div class="col-md-5"><label class="form-label" style="font-size:12px">نوع المعدة <span class="required">*</span></label><input type="text" name="equipment_types[]" class="form-control equipment-type" value="' + equipmentType + '" required style="height:38px;font-size:13px"></div><div class="col-md-3"><label class="form-label" style="font-size:12px">العدد <span class="required">*</span></label><input type="number" name="equipment_counts[]" class="form-control equipment-count" value="' + equipmentCount + '" min="1" required style="height:38px;font-size:13px"></div><div class="col-md-4 d-flex align-items-end"><button type="button" class="btn-remove-employee" onclick="removeEquipmentRow(\'' + rowId + '\')"><i class="fas fa-trash"></i> حذف</button></div></div></div>';
    document.getElementById('equipmentList').insertAdjacentHTML('beforeend', html);
    document.querySelectorAll('#' + rowId + ' input').forEach(el=>{
        el.addEventListener('input', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
        el.addEventListener('change', function(){ updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); });
    });
}
function removeEquipmentRow(rowId){
    const row = document.getElementById(rowId);
    if(row){ row.remove(); updatePreview(); if(typeof scheduleAutosave === 'function') scheduleAutosave(); }
}
function addDefaultEquipment(){ addEquipmentRow('مولدات كهربائية','2'); }
function addDefaultEmployees(){ addEmployeeRow(); addEmployeeRow(); }
function addDefaultSecurityEmployees(){ addSecurityEmployeeRow(); addSecurityEmployeeRow(); addSecurityEmployeeRow(); }

/* ============================================================
   الطباعة
   ============================================================ */
function cleanupPrint(){
    const r = document.getElementById('printRoot');
    if(r) r.remove();
    document.body.classList.remove('hr-print-multipage');
    // إزالة قاعدة @page الديناميكية بعد الطباعة
    if(dynamicPageStyleEl && dynamicPageStyleEl.parentNode){
        dynamicPageStyleEl.parentNode.removeChild(dynamicPageStyleEl);
        dynamicPageStyleEl = null;
    }
}

/* ✅ حقن @page ديناميكياً قبل الطباعة — يُجبر المتصفح على الاتجاه الصحيح */
let dynamicPageStyleEl = null;

function injectDynamicPageRule(orientation){
    // حذف أي قاعدة @page سابقة حقناها
    if(dynamicPageStyleEl && dynamicPageStyleEl.parentNode){
        dynamicPageStyleEl.parentNode.removeChild(dynamicPageStyleEl);
    }
    dynamicPageStyleEl = document.createElement('style');
    dynamicPageStyleEl.setAttribute('data-dynamic-page', 'true');

    const pageName = orientation === 'portrait' ? 'financial-portrait' : 'financial';

    // نضع @page جديد يُغطي القديم — المتصفح يستخدم آخر قاعدة @page بنفس الاسم
    dynamicPageStyleEl.textContent = `
        @page ${pageName} {
            size: A4 ${orientation};
            margin: 0;
        }
        @page {
            size: A4 ${orientation};
            margin: 0;
        }
        @media print {
            html, body {
                margin: 0 !important;
                padding: 0 !important;
            }
        }
    `;

    // إضافته إلى نهاية <head> ليتغلب على الأنماط السابقة
    document.head.appendChild(dynamicPageStyleEl);
}

function getHrLetterType(){
    const el = document.getElementById('letter_type');
    return el ? el.value : '';
}

function isHrPrintLandscape(){
    return document.body.classList.contains('print-financial') && document.body.classList.contains('print-landscape');
}

function measurePrintAvail(wrap){
    const cs = getComputedStyle(wrap);
    return wrap.clientHeight
        - (parseFloat(cs.paddingTop) || 0)
        - (parseFloat(cs.paddingBottom) || 0)
        - 6;
}

function applyFitScale(box, minScale){
    minScale = (typeof minScale === 'number') ? minScale : 0.4;
    const wrap = box.parentElement;
    const avail = measurePrintAvail(wrap);
    let s = 1;
    for(let i = 0; i < 8; i++){
        box.style.transform = s < 1 ? 'scale(' + s + ')' : '';
        box.style.width = s < 1 ? (100 / s) + '%' : '100%';
        const h = box.offsetHeight * s;
        if(h <= avail || s <= minScale) break;
        s = Math.max(minScale, s * (avail / h) * 0.98);
    }
    return { scale: s, height: box.offsetHeight * (s < 1 ? s : 1), avail: avail };
}

function contentFitsPrint(box, avail){
    return box.offsetHeight <= avail + 1;
}

function cloneHrLetterPage(src){
    const clone = src.cloneNode(true);
    clone.removeAttribute('id');
    clone.querySelectorAll('[id]').forEach(function(e){ e.removeAttribute('id'); });
    clone.querySelectorAll('[contenteditable]').forEach(function(e){ e.removeAttribute('contenteditable'); });
    const wrap = clone.querySelector('.letter-content-wrap');
    const stamp = wrap ? wrap.querySelector('.stamp-overlay') : null;
    if(wrap){
        Array.from(wrap.children).forEach(function(el){
            if(!el.classList.contains('stamp-overlay') && !el.classList.contains('bg-logo-watermark')){
                el.remove();
            }
        });
    }
    const box = document.createElement('div');
    box.className = 'fit-box';
    if(wrap) wrap.insertBefore(box, wrap.firstChild);
    if(stamp) stamp.style.display = 'none';
    return { page: clone, wrap: wrap, box: box, stamp: stamp };
}

function collectHrBodyUnits(letterText){
    const units = [];
    if(!letterText) return units;
    Array.from(letterText.children).forEach(function(child){
        if(child.classList.contains('free-letter-body')){
            Array.from(child.children).forEach(function(inner){
                units.push({ node: inner, inFreeBody: true });
            });
        } else {
            units.push({ node: child, inFreeBody: false });
        }
    });
    return units;
}

function ensureHrLetterText(box, hasTable){
    let text = box.querySelector('.letter-text');
    if(!text){
        text = document.createElement('div');
        text.className = 'letter-text' + (hasTable ? ' has-table' : '');
        box.appendChild(text);
    }
    return text;
}

function ensureHrFreeBody(letterText){
    let body = null;
    Array.from(letterText.children).forEach(function(child){
        if(child.classList.contains('free-letter-body')) body = child;
    });
    if(!body){
        body = document.createElement('div');
        body.className = 'free-letter-body';
        letterText.appendChild(body);
    }
    return body;
}

function hrUnitTarget(box, unit, hasTable){
    const letterText = ensureHrLetterText(box, hasTable);
    return unit.inFreeBody ? ensureHrFreeBody(letterText) : letterText;
}

function isHrTableLike(node){
    if(!node || node.nodeType !== 1) return false;
    return node.matches('table, .table-block, .financial-table-wrap') || !!node.querySelector('table');
}

function getHrTableEl(node){
    return node.tagName === 'TABLE' ? node : node.querySelector('table');
}

function buildHrTableChunk(sourceNode, sourceTable, rows, from, to, includeFoot){
    const table = sourceTable.cloneNode(false);
    const thead = sourceTable.querySelector('thead');
    const tfoot = sourceTable.querySelector('tfoot');
    if(thead) table.appendChild(thead.cloneNode(true));
    const tbody = document.createElement('tbody');
    for(let i = from; i < to; i++) tbody.appendChild(rows[i].cloneNode(true));
    table.appendChild(tbody);
    if(includeFoot && tfoot) table.appendChild(tfoot.cloneNode(true));
    if(sourceNode.tagName === 'TABLE') return table;
    const wrap = sourceNode.cloneNode(false);
    wrap.appendChild(table);
    return wrap;
}

function tryAddHrTable(unit, box, avail, hasTable){
    const target = hrUnitTarget(box, unit, hasTable);
    const full = unit.node.cloneNode(true);
    target.appendChild(full);
    if(contentFitsPrint(box, avail)) return { leftover: null };
    target.removeChild(full);

    const sourceTable = getHrTableEl(unit.node);
    if(!sourceTable) return { leftover: unit };

    const rows = Array.from(sourceTable.querySelectorAll('tbody tr'));
    if(!rows.length) return { leftover: unit };

    let count = 0;
    for(let i = 1; i <= rows.length; i++){
        const chunk = buildHrTableChunk(unit.node, sourceTable, rows, 0, i, i === rows.length);
        target.appendChild(chunk);
        const ok = contentFitsPrint(box, avail);
        target.removeChild(chunk);
        if(!ok) break;
        count = i;
    }

    if(count === 0){
        const pageHasRows = !!box.querySelector('.letter-text td, .letter-text li, .letter-text p');
        if(pageHasRows) return { leftover: unit };
        target.appendChild(buildHrTableChunk(unit.node, sourceTable, rows, 0, 1, rows.length === 1));
        if(rows.length === 1) return { leftover: null };
        return { leftover: { node: buildHrTableChunk(unit.node, sourceTable, rows, 1, rows.length, true), inFreeBody: unit.inFreeBody } };
    }

    target.appendChild(buildHrTableChunk(unit.node, sourceTable, rows, 0, count, count === rows.length));
    if(count >= rows.length) return { leftover: null };
    return { leftover: { node: buildHrTableChunk(unit.node, sourceTable, rows, count, rows.length, true), inFreeBody: unit.inFreeBody } };
}

function paginateHrLetter(src, root){
    const titleBox = src.querySelector('.letter-title-box');
    const letterText = src.querySelector('#letterBody, .letter-text');
    const signature = src.querySelector('#signatureArea, .signature-section');
    const hasTable = !!(letterText && (letterText.classList.contains('has-table') || letterText.querySelector('table')));
    const queue = collectHrBodyUnits(letterText);
    const pages = [];

    function newPage(isFirst){
        const created = cloneHrLetterPage(src);
        root.appendChild(created.page);
        created.avail = measurePrintAvail(created.wrap);
        if(titleBox && titleBox.style.display !== 'none'){
            created.box.appendChild(titleBox.cloneNode(true));
        }
        pages.push(created);
        return created;
    }

    let current = newPage(true);
    let guard = 0;
    while(queue.length && guard < 500){
        guard++;
        const unit = queue.shift();
        if(isHrTableLike(unit.node)){
            const res = tryAddHrTable(unit, current.box, current.avail, hasTable);
            if(!res.leftover) continue;
            current = newPage(false);
            queue.unshift(res.leftover);
            continue;
        }
        const target = hrUnitTarget(current.box, unit, hasTable);
        const added = unit.node.cloneNode(true);
        target.appendChild(added);
        if(contentFitsPrint(current.box, current.avail)) continue;
        target.removeChild(added);
        if(target.classList.contains('free-letter-body') && !target.children.length) target.remove();
        const hasBody = !!current.box.querySelector('.letter-text p, .letter-text td, .letter-text li, .letter-text table');
        if(!hasBody){
            hrUnitTarget(current.box, unit, hasTable).appendChild(unit.node.cloneNode(true));
            continue;
        }
        current = newPage(false);
        queue.unshift(unit);
    }

    if(signature){
        const sigClone = signature.cloneNode(true);
        current.box.appendChild(sigClone);
        if(!contentFitsPrint(current.box, current.avail) && current.box.querySelector('.letter-text')){
            current.box.removeChild(sigClone);
            current = newPage(false);
            current.box.appendChild(signature.cloneNode(true));
        }
    }

    if(pages.length){
        const lastStamp = pages[pages.length - 1].stamp;
        if(lastStamp) lastStamp.style.display = '';
    }
    if(pages.length > 1){
        const total = pages.length;
        pages.forEach(function(created, index){
            let note = created.box.querySelector('.print-continue-label');
            if(!note){
                note = document.createElement('div');
                note.className = 'print-continue-label';
                created.box.insertBefore(note, created.box.firstChild);
            }
            note.textContent = 'تابع ' + (index + 1) + '/' + total;
        });
        root.classList.add('has-multiple-pages');
        document.body.classList.add('hr-print-multipage');
    }
}

function paginateFinancialLetter(src, root){
    const allRows = collectFinancialRows();
    const finCurrencyEl = document.getElementById('financial_currency');
    const currency = finCurrencyEl ? finCurrencyEl.value : 'LYD';
    const grandTotals = sumFinancialTotals(allRows);
    const hasData = detectFinancialHasData(allRows);
    const chunks = [];
    if(!allRows.length){
        chunks.push([]);
    }else{
        for(let i = 0; i < allRows.length; i += FINANCIAL_ROWS_PER_PAGE){
            chunks.push(allRows.slice(i, i + FINANCIAL_ROWS_PER_PAGE));
        }
    }

    chunks.forEach(function(chunk, pageIndex){
        const isLast = pageIndex === chunks.length - 1;
        const clone = src.cloneNode(true);
        clone.removeAttribute('id');
        clone.querySelectorAll('[id]').forEach(function(e){ e.removeAttribute('id'); });
        clone.querySelectorAll('[contenteditable]').forEach(function(e){ e.removeAttribute('contenteditable'); });

        const letterText = clone.querySelector('.letter-text');
        if(letterText){
            const tableWrap = letterText.querySelector('.financial-table-wrap');
            const tableHtml = buildFinancialTableHtml(chunk, currency, {
                startIndex: pageIndex * FINANCIAL_ROWS_PER_PAGE,
                minRows: FINANCIAL_ROWS_PER_PAGE,
                padToMin: false,
                showFoot: isLast,
                hasData: hasData,
                allRows: allRows,
                totals: grandTotals
            });
            if(tableWrap){
                tableWrap.outerHTML = tableHtml;
            }else{
                letterText.insertAdjacentHTML('beforeend', tableHtml);
            }
            if(!isLast){
                const closing = letterText.querySelector('.financial-closing');
                if(closing) closing.remove();
            }
        }

        if(!isLast){
            const sig = clone.querySelector('.signature-section');
            if(sig) sig.remove();
            const stamp = clone.querySelector('.stamp-overlay');
            if(stamp) stamp.style.display = 'none';
        }

        if(chunks.length > 1){
            let note = clone.querySelector('.print-continue-label');
            if(!note){
                note = document.createElement('div');
                note.className = 'print-continue-label';
                const titleBox = clone.querySelector('.letter-title-box');
                if(titleBox && titleBox.parentNode){
                    titleBox.parentNode.insertBefore(note, titleBox);
                }else{
                    const wrap = clone.querySelector('.letter-content-wrap');
                    if(wrap) wrap.insertBefore(note, wrap.firstChild);
                }
            }
            note.textContent = 'تابع ' + (pageIndex + 1) + '/' + chunks.length;
        }

        root.appendChild(clone);
    });

    if(chunks.length > 1){
        root.classList.add('has-multiple-pages');
        document.body.classList.add('hr-print-multipage');
    }
}

function preparePrint(){
    cleanupPrint();

    const src = document.getElementById('letterContent');
    if(!src) return;

    const isFinancial = document.body.classList.contains('print-financial');
    const isPortrait = document.body.classList.contains('print-portrait');
    const letterType = getHrLetterType();
    const shouldPaginate = (letterType === 'free_letter');
    const landscape = isHrPrintLandscape();

    if(isFinancial){
        injectDynamicPageRule(isPortrait ? 'portrait' : 'landscape');
        const root = document.createElement('div');
        root.id = 'printRoot';
        document.body.appendChild(root);
        paginateFinancialLetter(src, root);
        return;
    }

    injectDynamicPageRule('portrait');

    const root = document.createElement('div');
    root.id = 'printRoot';

    const clone = src.cloneNode(true);
    clone.removeAttribute('id');
    clone.querySelectorAll('[id]').forEach(function(e){ e.removeAttribute('id'); });
    clone.querySelectorAll('[contenteditable]').forEach(function(e){ e.removeAttribute('contenteditable'); });

    const wrap = clone.querySelector('.letter-content-wrap');
    const box = document.createElement('div');
    box.className = 'fit-box';

    Array.from(wrap.children).forEach(function(el){
        if(!el.classList.contains('stamp-overlay') && !el.classList.contains('bg-logo-watermark')) {
            box.appendChild(el);
        }
    });
    wrap.insertBefore(box, wrap.firstChild);

    root.appendChild(clone);
    document.body.appendChild(root);
    root.classList.add('measuring');
    if(landscape) root.classList.add('measuring-landscape');

    const minScale = shouldPaginate ? 0.85 : 0.4;
    const fit = applyFitScale(box, minScale);

    if(!shouldPaginate || fit.height <= fit.avail){
        root.classList.remove('measuring');
        return;
    }

    root.innerHTML = '';
    paginateHrLetter(src, root);
    root.classList.remove('measuring');
}
window.addEventListener('beforeprint', preparePrint);
window.addEventListener('afterprint', cleanupPrint);

/* ============================================================
   AUTOSAVE / DRAFTS
   ============================================================ */
const AUTOSAVE_KEY = 'hr_letter_autosave_v1';
const DRAFTS_KEY = 'hr_letter_drafts_v1';
const AUTOSAVE_DELAY = 2000;

let autosaveTimer = null;
let isRestoring = false;

function hasRealContent(data){
    if(!data) return false;
    if(!data.letter_type) return false;

    if(data.employee_id) return true;
    if(data.recipient && data.recipient.trim()) return true;
    if(data.reference_number && data.reference_number.trim()) return true;
    if(data.subject && data.subject.trim()) return true;
    if(data.subject_free && data.subject_free.trim()) return true;
    if(data.free_letter_title && data.free_letter_title.trim()) return true;
    if(data.destination && data.destination.trim()) return true;
    if(data.driver_name && data.driver_name.trim()) return true;
    if(data.to_city && data.to_city.trim()) return true;

    if(data.free_letter_html){
        const tmp = data.free_letter_html.replace(/<br\s*\/?>/gi,'').replace(/&nbsp;/g,'').replace(/\s/g,'');
        if(tmp.length > 0 && tmp.indexOf('<p></p>') === -1) return true;
    }

    if(data.external_employees && data.external_employees.length > 0) return true;
    if(data.security_employees && data.security_employees.length > 0) return true;
    if(data.equipment && data.equipment.length > 0) return true;
    if(data.financial_rows && data.financial_rows.length > 0) return true;
    if(data.financial_project_ids && data.financial_project_ids.length > 0) return true;
    if(data.financial_project_manual && data.financial_project_manual.trim()) return true;

    if(data.leave_start_date) return true;
    if(data.end_date) return true;
    if(data.work_from) return true;
    if(data.travel_date) return true;

    if(data.showSalary) return true;
    if(data.letter_date && data.letter_date.trim()) return true;

    return false;
}

function collectFormData(){
    const data = {
        version: 2,
        saved_at: new Date().toISOString(),
        letter_type: document.getElementById('letter_type').value,
        employee_id: document.getElementById('employee_id').value,
        recipient: document.getElementById('recipient').value,
        reference_number: document.getElementById('reference_number').value,
        signature_type: document.getElementById('signature_type').value,
        showSalary: document.getElementById('showSalary').checked,
        showStamp: document.getElementById('showStamp') ? document.getElementById('showStamp').checked : false,
        letter_design: document.getElementById('letter_design').value,

        letter_date: document.getElementById('letter_date') ? document.getElementById('letter_date').value : '',

        custom_signature_title: document.getElementById('custom_signature_title').value,
        custom_signature_name: document.getElementById('custom_signature_name').value,
        custom_signature_title_2: document.getElementById('custom_signature_title_2') ? document.getElementById('custom_signature_title_2').value : '',
        custom_signature_name_2: document.getElementById('custom_signature_name_2') ? document.getElementById('custom_signature_name_2').value : '',

        subject: document.getElementById('subject').value,
        subject_free: document.getElementById('subject_free') ? document.getElementById('subject_free').value : '',
        free_letter_title: document.getElementById('free_letter_title') ? document.getElementById('free_letter_title').value : '',
        leave_start_date: document.getElementById('leave_start_date').value,
        end_date: document.getElementById('end_date').value,
        termination_reason: document.getElementById('termination_reason').value,
        other_reason: document.getElementById('other_reason').value,
        project_id: document.getElementById('project_id').value,
        work_from: document.getElementById('work_from').value,
        work_to: document.getElementById('work_to').value,
        travel_date: document.getElementById('travel_date').value,
        destination: document.getElementById('destination').value,
        security_to_city: document.getElementById('security_to_city').value,
        from_city: document.getElementById('from_city').value,
        to_city: document.getElementById('to_city').value,
        driver_name: document.getElementById('driver_name').value,
        driver_license: document.getElementById('driver_license').value,
        driver_license_grade: document.getElementById('driver_license_grade').value,
        vehicle_plate_number: document.getElementById('vehicle_plate_number').value,
        inspection_plate_number: document.getElementById('inspection_plate_number').value,

        oil_services: [],
        oil_service_custom: document.getElementById('oil_service_custom').value,
        service_custom_checked: document.getElementById('service_custom').checked,

        free_letter_body: document.getElementById('free_letter_body').value,
        free_letter_html: document.getElementById('freeLetterEditor').innerHTML,

        external_employees: [],
        security_employees: [],
        equipment: [],
        financial_rows: [],
        financial_project_ids: [],
    };

    document.querySelectorAll('input[name="oil_services[]"]:checked').forEach(cb=>{
        data.oil_services.push(cb.value);
    });

    document.querySelectorAll('#employeeList .employee-row').forEach(row=>{
        const select = row.querySelector('.emp-select');
        const manualName = row.querySelector('.manual-emp-name');
        if(select && select.value){
            data.external_employees.push({ type: 'registered', id: select.value });
        }else if(manualName && manualName.value){
            data.external_employees.push({
                type: 'manual',
                name: manualName.value,
                passport: row.querySelector('.manual-emp-passport').value,
                nationality: row.querySelector('.manual-emp-nationality').value,
            });
        }
    });

    document.querySelectorAll('#securityEmployeeList .employee-row').forEach(row=>{
        const select = row.querySelector('.sec-emp-select');
        const manualName = row.querySelector('.manual-sec-emp-name');
        if(select && select.value){
            data.security_employees.push({ type: 'registered', id: select.value });
        }else if(manualName && manualName.value){
            data.security_employees.push({
                type: 'manual',
                name: manualName.value,
                passport: row.querySelector('.manual-sec-emp-passport').value,
                nationality: row.querySelector('.manual-sec-emp-nationality').value,
            });
        }
    });

    document.querySelectorAll('#equipmentList .employee-row').forEach(row=>{
        const type = row.querySelector('.equipment-type');
        const count = row.querySelector('.equipment-count');
        if(type && type.value.trim()){
            data.equipment.push({ type: type.value, count: count.value });
        }
    });

    data.financial_rows = collectFinancialRows();
    const finSelect = document.getElementById('financial_project_ids');
    if(finSelect){
        data.financial_project_ids = Array.from(finSelect.selectedOptions).map(function(o){ return o.value; });
    }
    const finManualInput = document.getElementById('financial_project_manual');
    data.financial_project_manual = finManualInput ? finManualInput.value : '';

    const finCurEl = document.getElementById('financial_currency');
    data.financial_currency = finCurEl ? finCurEl.value : 'LYD';

    const finOrientEl = document.getElementById('financial_orientation');
    data.financial_orientation = finOrientEl ? finOrientEl.value : 'landscape';

    return data;
}

function restoreFormData(data){
    if(!data) return;
    isRestoring = true;

    try {
        clearCurrentForm(true);

        const letterTypeSelect = document.getElementById('letter_type');
        letterTypeSelect.value = data.letter_type || '';
        letterTypeSelect.dispatchEvent(new Event('change'));
        if(typeof syncLetterTypeLabel === 'function') syncLetterTypeLabel();

        setTimeout(function(){
            if(data.employee_id && mainTomSelect){
                mainTomSelect.setValue(data.employee_id);
            }

            const simpleFields = ['recipient','reference_number','subject','subject_free',
    'free_letter_title','leave_start_date','end_date','termination_reason',
    'other_reason','project_id','work_from','work_to','travel_date',
    'destination','security_to_city','from_city','to_city','driver_name',
    'driver_license','driver_license_grade','vehicle_plate_number',
    'inspection_plate_number','oil_service_custom','custom_signature_title',
    'custom_signature_name','financial_project_manual','letter_date',
    'custom_signature_title_2','custom_signature_name_2','financial_currency',
    'financial_orientation'];

            simpleFields.forEach(function(id){
                const el = document.getElementById(id);
                if(el && data[id] !== undefined) el.value = data[id];
            });

            if(document.getElementById('showSalary')) document.getElementById('showSalary').checked = !!data.showSalary;
            if(document.getElementById('showStamp')) document.getElementById('showStamp').checked = !!data.showStamp;
            if(document.getElementById('service_custom')) {
                document.getElementById('service_custom').checked = !!data.service_custom_checked;
                document.getElementById('customServiceField').style.display = data.service_custom_checked ? 'block' : 'none';
            }
            if(data.termination_reason === 'أسباب أخرى'){
                document.getElementById('otherReasonField').style.display = 'block';
            }

            document.querySelectorAll('input[name="oil_services[]"]').forEach(function(cb){
                cb.checked = (data.oil_services || []).indexOf(cb.value) !== -1;
            });

            if(document.getElementById('signature_type')){
                document.getElementById('signature_type').value = data.signature_type || 'both';
            }

            if(data.letter_design && typeof applyLetterDesign === 'function'){
                applyLetterDesign(data.letter_design);
            }

            const freeEditor = document.getElementById('freeLetterEditor');
            if(freeEditor && data.free_letter_html){
                freeEditor.innerHTML = data.free_letter_html;
                if(typeof syncFreeBody === 'function') syncFreeBody();
                if(typeof renderFreeLetterTablesChips === 'function') renderFreeLetterTablesChips();

                freeEditor.querySelectorAll('table.free-letter-table').forEach(function(tbl){
                    const uid = tbl.dataset.uid;
                    if(uid){
                        const headers = [];
                        tbl.querySelectorAll('thead th').forEach(th=>headers.push(th.textContent.trim()));
                        const rows = [];
                        tbl.querySelectorAll('tbody tr').forEach(tr=>{
                            const row = [];
                            tr.querySelectorAll('td').forEach(td=>row.push(td.textContent.trim()));
                            rows.push(row);
                        });
                        tableDataMap[uid] = {
                            headers: headers,
                            rows: rows,
                            hasHeader: headers.length > 0,
                            cols: rows[0] ? rows[0].length : headers.length,
                            rowsCount: rows.length
                        };
                    }
                });
            }

            (data.external_employees || []).forEach(function(emp){
                if(emp.type === 'registered'){
                    addEmployeeRow(emp.id);
                }else{
                    addManualEmployeeRow();
                    const rows = document.querySelectorAll('#employeeList .employee-row');
                    const last = rows[rows.length - 1];
                    if(last){
                        last.querySelector('.manual-emp-name').value = emp.name || '';
                        last.querySelector('.manual-emp-passport').value = emp.passport || '';
                        last.querySelector('.manual-emp-nationality').value = emp.nationality || '';
                    }
                }
            });

            (data.security_employees || []).forEach(function(emp){
                if(emp.type === 'registered'){
                    addSecurityEmployeeRow(emp.id);
                }else{
                    addManualSecurityEmployeeRow();
                    const rows = document.querySelectorAll('#securityEmployeeList .employee-row');
                    const last = rows[rows.length - 1];
                    if(last){
                        last.querySelector('.manual-sec-emp-name').value = emp.name || '';
                        last.querySelector('.manual-sec-emp-passport').value = emp.passport || '';
                        last.querySelector('.manual-sec-emp-nationality').value = emp.nationality || '';
                    }
                }
            });

            (data.equipment || []).forEach(function(eq){
                addEquipmentRow(eq.type, eq.count);
            });

            if(data.financial_project_ids && data.financial_project_ids.length > 0){
                setTimeout(function(){
                    if(financialTomSelect){
                        financialTomSelect.setValue(data.financial_project_ids);
                    }else{
                        const sel = document.getElementById('financial_project_ids');
                        if(sel){
                            Array.from(sel.options).forEach(function(o){
                                o.selected = data.financial_project_ids.indexOf(o.value) !== -1;
                            });
                        }
                    }
                }, 250);
            }
            if(data.financial_rows && data.financial_rows.length > 0){
                setTimeout(function(){
                    document.getElementById('financialRowsList').innerHTML = '';
                    financialRowCount = 0;
                    data.financial_rows.forEach(function(r){ addFinancialRow(r); });
                    recalcFinancialTotal();
                }, 300);
            }

            setTimeout(function(){
                // ✅ إعادة تطبيق الاتجاه بعد الاسترجاع
                applyFinancialOrientation();
                if(typeof updatePreview === 'function') updatePreview();
                isRestoring = false;
            }, 400);

        }, 150);

    } catch(err){
        console.error('خطأ في استرجاع المسودة:', err);
        isRestoring = false;
    }
}

function scheduleAutosave(){
    if(isRestoring) return;
    clearTimeout(autosaveTimer);
    autosaveTimer = setTimeout(function(){
        try {
            const data = collectFormData();
            if(!hasRealContent(data)){
                localStorage.removeItem(AUTOSAVE_KEY);
                return;
            }
            localStorage.setItem(AUTOSAVE_KEY, JSON.stringify(data));
            updateAutosaveStatus('تم الحفظ التلقائي', data.saved_at);
        } catch(e){
            console.warn('فشل الحفظ التلقائي:', e);
        }
    }, AUTOSAVE_DELAY);
}

function updateAutosaveStatus(text, iso){
    const statusEl = document.getElementById('autosaveStatus');
    const timeEl = document.getElementById('lastSavedAt');
    if(statusEl) statusEl.textContent = text;
    if(timeEl && iso){
        const d = new Date(iso);
        timeEl.textContent = 'آخر حفظ: ' + d.toLocaleTimeString('ar-LY', {hour:'2-digit', minute:'2-digit'});
    }
}

function loadDrafts(){
    try {
        return JSON.parse(localStorage.getItem(DRAFTS_KEY) || '[]');
    } catch(e){ return []; }
}
function saveDrafts(drafts){
    try {
        localStorage.setItem(DRAFTS_KEY, JSON.stringify(drafts));
        updateDraftsCount();
    } catch(e){
        alert('فشل حفظ المسودة. قد تكون مساحة التخزين ممتلئة.');
    }
}
function updateDraftsCount(){
    const el = document.getElementById('draftsCount');
    if(el) el.textContent = loadDrafts().length;
}

function saveDraftManually(){
    const data = collectFormData();
    if(!data.letter_type){
        alert('يرجى اختيار نوع الإفادة أولاً.');
        return;
    }
    if(!hasRealContent(data)){
        alert('لا يوجد محتوى فعلي لحفظه. املأ النموذج أولاً.');
        return;
    }
    const defaultName = 'مسودة - ' + getLetterTypeName(data.letter_type) + ' - ' + new Date().toLocaleString('ar-LY');
    const name = prompt('اسم المسودة:', defaultName);
    if(!name) return;
    const drafts = loadDrafts();
    drafts.unshift({
        id: 'draft_' + Date.now(),
        name: name,
        saved_at: data.saved_at,
        data: data
    });
    if(drafts.length > 50) drafts.length = 50;
    saveDrafts(drafts);
    updateAutosaveStatus('تم حفظ المسودة: ' + name, data.saved_at);
}

function openDraftsList(){
    const drafts = loadDrafts();
    const container = document.getElementById('draftsListContainer');
    if(!container) return;

    if(drafts.length === 0){
        container.innerHTML = '<div class="drafts-empty"><i class="fas fa-inbox"></i><p>لا توجد مسودات محفوظة</p></div>';
    }else{
        let html = '';
        drafts.forEach(function(d){
            const date = new Date(d.saved_at);
            const typeName = getLetterTypeName(d.data.letter_type);
            html += '<div class="draft-item">'
                  +   '<div class="draft-info">'
                  +     '<div class="draft-name">' + escapeHtml(d.name) + '</div>'
                  +     '<div class="draft-meta">'
                  +       '<span><i class="fas fa-tag"></i> ' + escapeHtml(typeName) + '</span>'
                  +       '<span><i class="fas fa-clock"></i> ' + date.toLocaleString('ar-LY') + '</span>'
                  +     '</div>'
                  +   '</div>'
                  +   '<div class="draft-actions">'
                  +     '<button type="button" class="btn-open" onclick="loadDraftById(\'' + d.id + '\')"><i class="fas fa-folder-open"></i> فتح</button>'
                  +     '<button type="button" class="btn-del" onclick="deleteDraftById(\'' + d.id + '\')"><i class="fas fa-trash"></i></button>'
                  +   '</div>'
                  + '</div>';
        });
        container.innerHTML = html;
    }
    document.getElementById('draftsModal').classList.add('active');
}
function closeDraftsList(){
    document.getElementById('draftsModal').classList.remove('active');
}

function loadDraftById(id){
    const drafts = loadDrafts();
    const draft = drafts.find(d => d.id === id);
    if(!draft) return;
    if(!confirm('سيتم استبدال محتوى النموذج الحالي. هل تريد المتابعة؟')) return;
    restoreFormData(draft.data);
    closeDraftsList();
    updateAutosaveStatus('تم فتح: ' + draft.name, draft.saved_at);
}

function deleteDraftById(id){
    if(!confirm('حذف هذه المسودة نهائياً؟')) return;
    const drafts = loadDrafts().filter(d => d.id !== id);
    saveDrafts(drafts);

    if(drafts.length === 0){
        localStorage.removeItem(AUTOSAVE_KEY);
        updateAutosaveStatus('الحفظ التلقائي مُفعّل', null);
        const timeEl = document.getElementById('lastSavedAt');
        if(timeEl) timeEl.textContent = '';
    }

    openDraftsList();
}

function clearCurrentForm(silent){
    if(!silent && !confirm('مسح كل البيانات الحالية؟')) return;

    isRestoring = true;
    try {
        tomSelectInstances.forEach(t => t.destroy());
        tomSelectInstances = [];
        securityTomSelectInstances.forEach(t => t.destroy());
        securityTomSelectInstances = [];

        document.getElementById('letterForm').reset();

        const _ld = document.getElementById('letter_date');
        if (_ld) {
            const _t = new Date();
            const _yyyy = _t.getFullYear();
            const _mm = String(_t.getMonth() + 1).padStart(2, '0');
            const _dd = String(_t.getDate()).padStart(2, '0');
            _ld.value = _yyyy + '-' + _mm + '-' + _dd;
            _ld.max = _yyyy + '-' + _mm + '-' + _dd;
        }

        document.getElementById('freeLetterEditor').innerHTML = '';
        document.getElementById('employeeList').innerHTML = '';
        document.getElementById('securityEmployeeList').innerHTML = '';
        document.getElementById('equipmentList').innerHTML = '';
        document.getElementById('freeLetterTables').innerHTML = '';
        document.getElementById('financialRowsList').innerHTML = '';
        financialRowCount = 0;
        document.getElementById('customServiceField').style.display = 'none';
        document.getElementById('otherReasonField').style.display = 'none';
        document.getElementById('freeEditorWrap').classList.remove('has-tables');
        Object.keys(tableDataMap).forEach(k => delete tableDataMap[k]);

        if(financialTomSelect) financialTomSelect.clear();
        const totalDisplay = document.getElementById('financialTotalDisplay');
        if(totalDisplay) totalDisplay.textContent = '0 د.ل';
        const _finCurReset = document.getElementById('financial_currency');
        if(_finCurReset) _finCurReset.value = 'LYD';
        const _finOrReset = document.getElementById('financial_orientation');
        if(_finOrReset) _finOrReset.value = 'landscape';

        // إزالة كلاسات الاتجاه والمالية من المعاينة والـ body
        document.getElementById('letterContent').classList.remove('landscape-mode');
        document.body.classList.remove('print-financial', 'print-landscape', 'print-portrait');

        if(mainTomSelect) mainTomSelect.clear();
        document.getElementById('letter_type').value = '';
        document.getElementById('signature_type').value = 'both';
        if(typeof applyLetterDesign === 'function') applyLetterDesign('corporate');

        document.getElementById('letter_type').dispatchEvent(new Event('change'));

        if(!silent){
            localStorage.removeItem(AUTOSAVE_KEY);
            updateAutosaveStatus('نموذج جديد', null);
            document.getElementById('lastSavedAt').textContent = '';
        }

        setTimeout(function(){
            if(typeof updatePreview === 'function') updatePreview();
            isRestoring = false;
        }, 100);
    } catch(e){
        console.error(e);
        isRestoring = false;
    }
}

function getLetterTypeName(val){
    const map = {
        work_certificate: 'إفادة عمل',
        service_termination: 'إنهاء خدمة',
        bank_certificate: 'إفادة مصرفية',
        leave_certificate: 'إجازة عمل',
        experience_certificate: 'شهادة خبرة',
        travel_permit: 'تصريح سفر',
        external_security: 'الأمن الخارجي',
        security_patrol_employees: 'دوريات - موظفين',
        security_patrol_equipment: 'دوريات - معدات',
        oil_change_request: 'تغيير زيت',
        vehicle_inspection_request: 'كشف مركبة',
        free_letter: 'إفادة حرة',
        financial_statement: 'إفادة مالية',
    };
    return map[val] || 'غير محدد';
}

function tryRestoreAutosave(){
    if(new URLSearchParams(window.location.search).get('dummy') === '1') return;
    try {
        const raw = localStorage.getItem(AUTOSAVE_KEY);
        if(!raw) return;
        const data = JSON.parse(raw);
        if(!data || !data.letter_type){
            localStorage.removeItem(AUTOSAVE_KEY);
            return;
        }

        if(!hasRealContent(data)){
            localStorage.removeItem(AUTOSAVE_KEY);
            return;
        }

        const savedAt = new Date(data.saved_at);
        const ago = Math.round((Date.now() - savedAt.getTime()) / 60000);
        let agoText = '';
        if(ago < 1) agoText = 'قبل لحظات';
        else if(ago < 60) agoText = 'قبل ' + ago + ' دقيقة';
        else if(ago < 1440) agoText = 'قبل ' + Math.round(ago/60) + ' ساعة';
        else agoText = 'قبل ' + Math.round(ago/1440) + ' يوم';

        if(confirm('يوجد مسودة محفوظة تلقائياً (' + agoText + ').\nهل تريد استرجاعها؟')){
            restoreFormData(data);
            updateAutosaveStatus('تم استرجاع المسودة', data.saved_at);
        }else{
            localStorage.removeItem(AUTOSAVE_KEY);
        }
    } catch(e){
        localStorage.removeItem(AUTOSAVE_KEY);
    }
}

/* ============================================================
   INIT
   ============================================================ */
$(document).ready(function(){
    mainTomSelect = new TomSelect('#employee_id', {
        create: false, sortField: 'text', searchField: ['text'], maxItems: 1,
        placeholder: 'ابحث عن موظف بالاسم أو الرقم الوظيفي', diacritics: true, maxOptions: 50,
        render: {
            option: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="option"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge">' + escape(jn) + '</span>' : '') + '</div>';
            },
            item: function(data, escape){
                const m = data.text.match(/\(رقم وظيفي: (.*?)\)/);
                const jn = m ? m[1] : '';
                const dt = data.text.replace(/\s*\(رقم وظيفي:.*?\)\s*/,'').trim();
                return '<div class="item"><span>' + escape(dt) + '</span>' + (jn ? '<span class="job-id-badge-item">' + escape(jn) + '</span>' : '') + '</div>';
            }
        }
    });
    mainTomSelect.on('change', function(){ updatePreview(); scheduleAutosave(); });

    function toggleDynamicFields(letterType){
        document.querySelectorAll('.dynamic-fields').forEach(el=>{
            el.classList.remove('active');
            el.style.display = 'none';
        });
        const mainField = document.getElementById('mainEmployeeField');
        const employeeSelect = document.getElementById('employee_id');
        if(['external_security','security_patrol_employees','security_patrol_equipment','oil_change_request','vehicle_inspection_request','free_letter','financial_statement'].indexOf(letterType) !== -1){
            mainField.classList.add('hide-field');
            employeeSelect.removeAttribute('required');
        }else{
            mainField.classList.remove('hide-field');
            employeeSelect.setAttribute('required','required');
        }

        const recipientWrapEl = document.getElementById('recipientWrap');
        if(recipientWrapEl) recipientWrapEl.style.display = '';
        if(letterType === 'service_termination' || letterType === 'experience_certificate'){
            if(recipientWrapEl) recipientWrapEl.style.display = 'none';
        }

        const recipientField = document.getElementById('recipient');
        const subjectField = document.getElementById('subject');

        if(letterType === 'financial_statement'){
            recipientField.value = 'الإدارة المالية';
            document.getElementById('financialField').classList.add('active');
            document.getElementById('financialField').style.display = 'block';
            if(recipientWrapEl) recipientWrapEl.style.display = 'none';
            applyFinancialOrientation();
            if(new URLSearchParams(window.location.search).get('dummy') === '1'){
                fillDummyFinancialRows(16);
            }else if(document.querySelectorAll('#financialRowsList .financial-row').length === 0){
                addFinancialRow();
            }
            if(!financialTomSelect){
                financialTomSelect = new TomSelect('#financial_project_ids', {
                    plugins: ['remove_button'],
                    maxItems: null,
                    placeholder: 'اختر المشاريع (يمكن اختيار أكثر من واحد)',
                    searchField: ['text'],
                    sortField: 'text',
                    hideSelected: false,
                    render: {
                        item: function(data, escape){
                            return '<div class="item">' + escape(data.text) + '</div>';
                        }
                    }
                });
                financialTomSelect.on('change', function(){ updatePreview(); scheduleAutosave(); });
            }
        }
        else if(letterType === 'free_letter'){
            recipientField.value = '';
            document.getElementById('freeLetterField').classList.add('active');
            document.getElementById('freeLetterField').style.display = 'block';
        }
        else if(letterType === 'external_security'){
            recipientField.value = 'الأخوة جهاز الأمن الخارجي المحترمين';
            document.getElementById('externalSecurityField').classList.add('active');
            document.getElementById('externalSecurityField').style.display = 'block';
            if(document.querySelectorAll('#employeeList .employee-row').length === 0) addDefaultEmployees();
        }
        else if(letterType === 'security_patrol_employees'){
            recipientField.value = 'السادة/ الدوريات والبوابات الأمنية المحترمون';
            document.getElementById('securityPatrolEmployeesField').classList.add('active');
            document.getElementById('securityPatrolEmployeesField').style.display = 'block';
            if(document.querySelectorAll('#securityEmployeeList .employee-row').length === 0) addDefaultSecurityEmployees();
        }
        else if(letterType === 'security_patrol_equipment'){
            recipientField.value = 'السادة/ الدوريات والبوابات الأمنية المحترمون';
            document.getElementById('equipmentTransferField').classList.add('active');
            document.getElementById('equipmentTransferField').style.display = 'block';
            if(document.querySelectorAll('#equipmentList .employee-row').length === 0) addDefaultEquipment();
        }
        else if(letterType === 'oil_change_request'){
            recipientField.value = 'شركة واصل الليبية';
            subjectField.value = 'طلب تغيير زيت مركبة';
            document.getElementById('oilChangeField').classList.add('active');
            document.getElementById('oilChangeField').style.display = 'block';
        }
        else if(letterType === 'vehicle_inspection_request'){
            recipientField.value = 'شركة واصل الليبية';
            subjectField.value = 'طلب الكشف على مركبة';
            document.getElementById('vehicleInspectionField').classList.add('active');
            document.getElementById('vehicleInspectionField').style.display = 'block';
        }
        else if(letterType === 'service_termination'){
            document.getElementById('leaveEndField').classList.add('active');
            document.getElementById('leaveEndField').style.display = 'block';
            document.getElementById('terminationReasonField').classList.add('active');
            document.getElementById('terminationReasonField').style.display = 'block';
            document.getElementById('end_date').setAttribute('required','required');
            document.getElementById('termination_reason').setAttribute('required','required');
        }
        else if(letterType === 'bank_certificate'){
            document.getElementById('projectField').classList.add('active');
            document.getElementById('projectField').style.display = 'block';
        }
        else if(letterType === 'leave_certificate'){
            document.getElementById('subjectField').classList.add('active');
            document.getElementById('subjectField').style.display = 'block';
            document.getElementById('leaveStartField').classList.add('active');
            document.getElementById('leaveStartField').style.display = 'block';
            document.getElementById('leaveEndField').classList.add('active');
            document.getElementById('leaveEndField').style.display = 'block';
            document.getElementById('leave_start_date').setAttribute('required','required');
            document.getElementById('end_date').setAttribute('required','required');
        }
        else if(letterType === 'experience_certificate'){
            document.getElementById('workPeriodField').classList.add('active');
            document.getElementById('workPeriodField').style.display = 'block';
            document.getElementById('work_from').setAttribute('required','required');
            document.getElementById('work_to').setAttribute('required','required');
        }
        else if(letterType === 'travel_permit'){
            document.getElementById('travelDateField').classList.add('active');
            document.getElementById('travelDateField').style.display = 'block';
            document.getElementById('destinationField').classList.add('active');
            document.getElementById('destinationField').style.display = 'block';
            document.getElementById('leaveEndField').classList.add('active');
            document.getElementById('leaveEndField').style.display = 'block';
            document.getElementById('travel_date').setAttribute('required','required');
            document.getElementById('destination').setAttribute('required','required');
            document.getElementById('end_date').setAttribute('required','required');
        }

        if(letterType !== 'external_security'){
            document.getElementById('employeeList').innerHTML = '';
            tomSelectInstances.forEach(t=>t.destroy());
            tomSelectInstances = [];
        }
        if(letterType !== 'security_patrol_employees'){
            document.getElementById('securityEmployeeList').innerHTML = '';
            securityTomSelectInstances.forEach(t=>t.destroy());
            securityTomSelectInstances = [];
        }
        if(letterType !== 'security_patrol_equipment'){
            document.getElementById('equipmentList').innerHTML = '';
        }

        if(letterType !== 'financial_statement'){
            document.getElementById('letterContent').classList.remove('landscape-mode');
            document.body.classList.remove('print-financial', 'print-landscape', 'print-portrait');
        }

        const referenceField = document.getElementById('referenceField');
        const freeMetaRow = document.getElementById('freeMetaRow');
        const freeTitleCol = document.getElementById('freeTitleCol');
        if(referenceField && recipientWrapEl && freeMetaRow && freeTitleCol){
            referenceField.classList.remove('col-md-6','col-md-4');
            if(letterType === 'free_letter'){
                referenceField.classList.add('col-md-4');
                freeMetaRow.insertBefore(referenceField, freeTitleCol);
            }else{
                referenceField.classList.add('col-md-4');
                recipientWrapEl.after(referenceField);
            }
        }

        // ✅ ضمان تطبيق الاتجاه بعد تغيير النوع
        applyFinancialOrientation();
    }
    window.toggleDynamicFields = toggleDynamicFields;

    document.getElementById('termination_reason').addEventListener('change', function(){
        document.getElementById('otherReasonField').style.display = this.value === 'أسباب أخرى' ? 'block' : 'none';
    });
    document.getElementById('letter_type').addEventListener('change', function(){
        toggleDynamicFields(this.value);
        setTimeout(updatePreview, 100);
    });
    document.getElementById('signature_type').addEventListener('change', updatePreview);

    function applyLetterDesign(design){
        const allowed = ['corporate','geometric','luxury','emdad','asas'];
        if(allowed.indexOf(design) === -1) design = 'corporate';
        const preview = document.getElementById('letterContent');
        preview.classList.remove('design-corporate','design-geometric','design-luxury','design-emdad','design-asas');
        preview.classList.add('design-' + design);
        document.getElementById('letter_design').value = design;
        document.querySelectorAll('.design-option').forEach(btn=>btn.classList.toggle('active', btn.dataset.design === design));
        const names = {
            corporate: 'الشركة الرسمي',
            geometric: 'هندسي مبتكر',
            luxury: 'فاخر عالمي',
emdad: 'شركة إمداد',
    asas: 'شركة أساس'
    };
        const nameEl = document.getElementById('activeDesignName');
        if(nameEl) nameEl.textContent = names[design] || names.corporate;
    }
    window.applyLetterDesign = applyLetterDesign;

    document.querySelectorAll('.design-option').forEach(btn=>btn.addEventListener('click', function(){
        applyLetterDesign(this.dataset.design);
        scheduleAutosave();
    }));
    applyLetterDesign(document.getElementById('letter_design').value || 'corporate');

    const designToggle = document.getElementById('designToggle');
    const designCollapse = document.getElementById('designCollapse');
    if(designToggle && designCollapse){
        designToggle.addEventListener('click', function(){
            const open = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', open ? 'false' : 'true');
            designCollapse.classList.toggle('open', !open);
        });
    }
    const optionsToggle = document.getElementById('optionsToggle');
    const optionsCollapse = document.getElementById('optionsCollapse');
    if(optionsToggle && optionsCollapse){
        optionsToggle.addEventListener('click', function(){
            const open = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', open ? 'false' : 'true');
            optionsCollapse.classList.toggle('open', !open);
        });
    }

    const letterTypeTrigger = document.getElementById('letterTypeTrigger');
    const letterTypeMenu = document.getElementById('letterTypeMenu');
    const letterTypeLabel = document.getElementById('letterTypeLabel');
    const letterTypeSelect = document.getElementById('letter_type');
    function syncLetterTypeLabel(){
        const current = letterTypeSelect.options[letterTypeSelect.selectedIndex];
        const text = current && current.value ? current.text : 'اختر نوع الإفادة';
        letterTypeLabel.textContent = text;
        letterTypeLabel.classList.toggle('placeholder', !letterTypeSelect.value);
        document.querySelectorAll('.lt-item').forEach(function(item){
            item.classList.toggle('active', item.dataset.value === letterTypeSelect.value);
        });
    }
    window.syncLetterTypeLabel = syncLetterTypeLabel;

    const letterTypeSearch = document.getElementById('letterTypeSearch');
    function filterLetterTypes(query){
        const q = (query || '').trim().toLowerCase();
        letterTypeMenu.querySelectorAll('.lt-item').forEach(function(item){
            const text = (item.textContent || '').toLowerCase();
            const match = q === '' || text.indexOf(q) !== -1;
            item.classList.toggle('is-hidden', !match);
        });
        letterTypeMenu.querySelectorAll('.lt-title').forEach(function(title){
            let next = title.nextElementSibling;
            let visible = false;
            while(next && !next.classList.contains('lt-title')){
                if(next.classList.contains('lt-item') && !next.classList.contains('is-hidden')) visible = true;
                next = next.nextElementSibling;
            }
            title.classList.toggle('is-hidden', q !== '' && !visible);
        });
    }
    if(letterTypeSearch){
        letterTypeSearch.addEventListener('input', function(){
            filterLetterTypes(this.value);
        });
        letterTypeSearch.addEventListener('click', function(e){ e.stopPropagation(); });
    }
    letterTypeTrigger.addEventListener('click', function(e){
        e.stopPropagation();
        const open = letterTypeMenu.classList.toggle('open');
        this.setAttribute('aria-expanded', open ? 'true' : 'false');
        this.classList.toggle('open', open);
        if(open && letterTypeSearch){
            letterTypeSearch.value = '';
            filterLetterTypes('');
            setTimeout(function(){ letterTypeSearch.focus(); }, 30);
        }
    });
    document.querySelectorAll('.lt-item').forEach(function(item){
        item.addEventListener('click', function(){
            letterTypeSelect.value = this.dataset.value;
            letterTypeSelect.dispatchEvent(new Event('change'));
            syncLetterTypeLabel();
            letterTypeMenu.classList.remove('open');
            letterTypeTrigger.setAttribute('aria-expanded','false');
            letterTypeTrigger.classList.remove('open');
        });
    });
    document.addEventListener('click', function(){
        letterTypeMenu.classList.remove('open');
        letterTypeTrigger.setAttribute('aria-expanded','false');
        letterTypeTrigger.classList.remove('open');
    });
    syncLetterTypeLabel();

    const freeEditorEl = document.getElementById('freeLetterEditor');
    if(freeEditorEl){
        let composing = false;
        freeEditorEl.addEventListener('compositionstart', function(){
            composing = true;
            if(freeModes.center && !closestCenter(window.getSelection().anchorNode, freeEditorEl)) startCenteredLine();
        });
        freeEditorEl.addEventListener('compositionend', function(){
            composing = false;
            syncFreeBody();
            renderFreeLetterTablesChips();
            scheduleAutosave();
        });
        freeEditorEl.addEventListener('beforeinput', function(e){
            if(composing || !freeModes.center || e.inputType !== 'insertText') return;
            const sel = window.getSelection();
            if(!sel.rangeCount || closestCenter(sel.anchorNode, freeEditorEl)) return;
            e.preventDefault();
            startCenteredLine();
            if(e.data) document.execCommand('insertText', false, e.data);
            syncFreeBody();
        });
        freeEditorEl.addEventListener('keydown', function(e){
            if(e.key !== 'Enter' || composing) return;
            const sel = window.getSelection();
            const block = closestCenter(sel.anchorNode, freeEditorEl);
            if(freeModes.center){
                e.preventDefault();
                if(block){
                    const r = document.createRange();
                    r.setStartAfter(block);
                    r.collapse(true);
                    sel.removeAllRanges();
                    sel.addRange(r);
                }
                startCenteredLine();
                syncFreeBody();
                renderFreeLetterTablesChips();
                return;
            }
            if(block){
                e.preventDefault();
                leaveCenteredLine();
                syncFreeBody();
                renderFreeLetterTablesChips();
                return;
            }
            e.preventDefault();
            document.execCommand('insertLineBreak');
            syncFreeBody();
            renderFreeLetterTablesChips();
        });
        freeEditorEl.addEventListener('input', function(){
            if(!composing){
                syncFreeBody();
                renderFreeLetterTablesChips();
                scheduleAutosave();
            }
        });
        freeEditorEl.addEventListener('mouseup', function(){ if(!composing) setTimeout(syncTypingStyle, 0); });
        freeEditorEl.addEventListener('keyup', function(e){
            if(composing) return;
            if(['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End','Enter'].indexOf(e.key) !== -1) syncTypingStyle();
        });
        freeEditorEl.addEventListener('paste', function(e){
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text');
            if(freeModes.center && !closestCenter(window.getSelection().anchorNode, freeEditorEl)) startCenteredLine();
            document.execCommand('insertText', false, text);
            syncFreeBody();
            renderFreeLetterTablesChips();
            scheduleAutosave();
        });
    }

    // ===== تعيين تاريخ الإفادة الافتراضي =====
    const letterDateEl = document.getElementById('letter_date');
    if (letterDateEl) {
        const _today = new Date();
        const _yyyy = _today.getFullYear();
        const _mm = String(_today.getMonth() + 1).padStart(2, '0');
        const _dd = String(_today.getDate()).padStart(2, '0');
        letterDateEl.value = _yyyy + '-' + _mm + '-' + _dd;
        letterDateEl.max = _yyyy + '-' + _mm + '-' + _dd;
        letterDateEl.addEventListener('change', function(){
            if (this.value && this.value > this.max) {
                alert('لا يمكن اختيار تاريخ مستقبلي. سيتم إرجاع التاريخ إلى اليوم.');
                this.value = this.max;
            }
            updatePreview();
            scheduleAutosave();
        });
        letterDateEl.addEventListener('input', function(){
            if (this.value && this.max && this.value > this.max) {
                this.value = this.max;
            }
            updatePreview();
            scheduleAutosave();
        });
    }

    ['custom_signature_title','custom_signature_name','custom_signature_title_2','custom_signature_name_2'].forEach(function(id){
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function(){ updatePreview(); scheduleAutosave(); });
            el.addEventListener('change', function(){ updatePreview(); scheduleAutosave(); });
        }
    });

    const elements = ['employee_id','recipient','showSalary','showStamp','reference_number','subject','leave_start_date','end_date','termination_reason','other_reason','project_id','work_from','work_to','travel_date','destination','from_city','to_city','driver_name','driver_license','driver_license_grade','security_to_city','vehicle_plate_number','inspection_plate_number','oil_service_custom','free_letter_title','free_letter_body','subject_free','custom_signature_title','custom_signature_name','custom_signature_title_2','custom_signature_name_2','letter_date'];
    elements.forEach(id=>{
        const el = document.getElementById(id);
        if(el){
            el.addEventListener('change', function(){ updatePreview(); scheduleAutosave(); });
            el.addEventListener('keyup', function(){ updatePreview(); scheduleAutosave(); });
            el.addEventListener('input', function(){ updatePreview(); scheduleAutosave(); });
        }
    });

    const finManualInput = document.getElementById('financial_project_manual');
    if(finManualInput){
        finManualInput.addEventListener('input', function(){ updatePreview(); scheduleAutosave(); });
        finManualInput.addEventListener('change', function(){ updatePreview(); scheduleAutosave(); });
    }

    // ✅ مستمع تغيير العملة المالية
    const finCurrencyEl = document.getElementById('financial_currency');
    if(finCurrencyEl){
        finCurrencyEl.addEventListener('change', function(){
            const next = getHeaderFinancialCurrency();
            document.querySelectorAll('#financialRowsList .fin-currency').forEach(function(sel){
                if(sel.dataset.followHeader !== '0'){
                    sel.value = next;
                }
            });
            recalcFinancialTotal();
            updatePreview();
            scheduleAutosave();
        });
    }

    // ✅ مستمع تغيير اتجاه الطباعة المالي
    const finOrientEl = document.getElementById('financial_orientation');
    if(finOrientEl){
        finOrientEl.addEventListener('change', function(){
            applyFinancialOrientation();
            updatePreview();
            scheduleAutosave();
        });
    }

    document.getElementById('service_custom').addEventListener('change', function(){
        document.getElementById('customServiceField').style.display = this.checked ? 'block' : 'none';
        if(this.checked) document.getElementById('oil_service_custom').setAttribute('required','required');
        else document.getElementById('oil_service_custom').removeAttribute('required');
        updatePreview();
        scheduleAutosave();
    });
    document.querySelectorAll('input[name="oil_services[]"]').forEach(cb=>cb.addEventListener('change', function(){
        updatePreview();
        scheduleAutosave();
    }));

    document.getElementById('tableModal').addEventListener('click', function(e){
        if(e.target === this) closeTableModal();
    });
    document.getElementById('draftsModal').addEventListener('click', function(e){
        if(e.target === this) closeDraftsList();
    });
    document.addEventListener('keydown', function(e){
        if(e.key === 'Escape'){
            closeTableModal();
            closeDraftsList();
            const menu = document.getElementById('letterTypeMenu');
            const trigger = document.getElementById('letterTypeTrigger');
            if(menu) menu.classList.remove('open');
            if(trigger){ trigger.setAttribute('aria-expanded','false'); trigger.classList.remove('open'); }
        }
    });

    if(new URLSearchParams(window.location.search).get('dummy') === '1'){
        document.getElementById('letter_type').value = 'financial_statement';
        if(typeof syncLetterTypeLabel === 'function') syncLetterTypeLabel();
        toggleDynamicFields('financial_statement');
    }else{
        toggleDynamicFields(document.getElementById('letter_type').value);
    }
    setTimeout(updatePreview, 200);

    updateDraftsCount();

    window.addEventListener('beforeunload', function(){
        if(isRestoring) return;
        try {
            const data = collectFormData();
            if(hasRealContent(data)){
                localStorage.setItem(AUTOSAVE_KEY, JSON.stringify(data));
            }
        } catch(e){}
    });

    setTimeout(tryRestoreAutosave, 500);

    window.submitAndPrint = function(){
        const originalTitle = document.title;
        // ✅ ضمان الاتجاه الصحيح قبل الطباعة (عرضي أو طولي)
        applyFinancialOrientation();
        const letterTitle = document.getElementById('letterTitle').textContent || 'إفادة رسمية';
        const now = new Date();
        document.title = letterTitle + ' - ' + String(now.getDate()).padStart(2,'0') + '-' + String(now.getMonth()+1).padStart(2,'0') + '-' + now.getFullYear();
        if(typeof syncFreeBody === 'function') syncFreeBody();
        window.print();
        setTimeout(function(){ document.title = originalTitle; }, 1000);
    };
});
</script>