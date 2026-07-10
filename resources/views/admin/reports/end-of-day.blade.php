@extends('layouts.admin')

@section('title', 'Báo cáo cuối ngày')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/end-of-day/index-style-1.css') }}?v=1">

<link rel="stylesheet" href="{{ asset('assets/admin/reports/end-of-day/index-style-2.css') }}?v=2">


<div class="report-page">
    <aside class="report-sidebar">
        <div class="fg">
            <label>Kiểu hiển thị <span style="color:#0d6efd">•</span></label>
            <div class="report-pill">Báo cáo</div>
        </div>

        <hr class="sidebar-line">

        <div class="fg">
            <select id="displayMode">
                <option value="vertical" {{ $display === 'vertical' ? 'selected' : '' }}>Hiển thị dọc</option>
                <option value="horizontal" {{ $display === 'horizontal' ? 'selected' : '' }}>Hiển thị ngang</option>
            </select>
        </div>

        <div class="fg">
            <label>Mối quan tâm</label>
            <select id="reportConcern">
                <option value="sales">Bán hàng</option>
                <option value="orders">Đặt hàng</option>
                <option value="products">Hàng hóa</option>
                <option value="customers">Khách hàng</option>
                <option value="employees">Nhân viên</option>
                <option value="finance">Tài chính</option>
            </select>
        </div>

        <div class="fg">
            <label>Thời gian</label>

            <label class="radio-row">
                <input id="timeSingle" type="radio" name="time_type" value="single" checked>
                <div class="field-icon" style="flex:1">
                    <input id="singleDate" type="text" value="{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}" readonly>
                    <span>›</span>
                </div>
            </label>

            <div class="date-row">
                <div class="field-icon"><input id="fromTime" type="text" placeholder="Từ" readonly><span>◷</span></div>
                <div class="field-icon"><input id="toTime" type="text" placeholder="Đến" readonly><span>◷</span></div>
            </div>

            <label class="radio-row">
                <input id="timeCustom" type="radio" name="time_type" value="custom">
                <div class="field-icon" style="flex:1">
                    <input id="customRange" type="text" value="Tùy chỉnh" readonly>
                    <span>▣</span>
                </div>
            </label>
        </div>

        <div class="fg"><label>Khách hàng</label><input id="customerKeyword" type="text" placeholder="Theo mã, tên, số điện thoại"></div>

        <div class="fg">
            <label>Nhân viên</label>
            <select id="employeeFilter"><option value="">Chọn nhân viên</option><option>nguyễn đức hiếu</option><option>T</option></select>
        </div>

        <div class="fg">
            <label>Người tạo</label>
            <select id="creatorFilter"><option value="">Chọn người tạo</option><option>admin</option><option>banana</option></select>
        </div>

        <div class="fg">
            <label>Phương thức thanh toán</label>
            <select id="paymentFilter"><option value="">Chọn phương thức thanh toán</option><option>Tiền mặt</option><option>Thẻ</option><option>Chuyển khoản</option><option>Ví</option></select>
        </div>

        <div class="fg">
            <label>Phương thức bán hàng</label>
            <select id="saleMethodFilter"><option value="">Chọn phương thức bán hàng</option><option>Không giao hàng</option><option>Giao hàng</option></select>
        </div>
    </aside>

    <section class="report-main">
        <div class="report-toolbar">
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></span>
            <input value="1" style="width:36px;height:24px;text-align:center;border:0"><span>/ 1</span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
            <span id="reportExportButton"
                  class="report-tool"
                  title="Xuất báo cáo bằng Queue">
                <svg viewBox="0 0 24 24">
                    <path d="M12 13v8"/>
                    <path d="M8 17l4 4 4-4"/>
                    <path d="M20.4 16.4A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/>
                </svg>
            </span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M5 12h14"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
            <span class="report-tool"><svg viewBox="0 0 24 24"><path d="M8 3H5a2 2 0 0 0-2 2v3"/><path d="M16 3h3a2 2 0 0 1 2 2v3"/><path d="M8 21H5a2 2 0 0 1-2-2v-3"/><path d="M16 21h3a2 2 0 0 0 2-2v-3"/></svg></span>
        </div>

        <div id="paper" class="paper {{ $display === 'horizontal' ? 'horizontal' : 'vertical' }}">
            <div class="paper-body">
                <div class="report-created">Ngày lập: {{ now()->format('d/m/Y H:i') }}</div>
                <div class="report-title">Báo cáo cuối ngày về bán hàng</div>
                <div class="report-sub"></div>
                <table id="reportTable" class="report-table">
                    <thead id="reportHead"></thead>
                    <tbody id="reportBody"></tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<div id="reportExportToast"
     class="report-export-toast"
     role="status">
</div>

<div id="dateModal" class="rp-pop rp-date">
    <b>Chọn ngày: <span id="dateModalText"></span></b>
    <div class="rp-cal-head"><button type="button" id="prevMonth">‹</button><b id="monthTitle"></b><button type="button" id="nextMonth">›</button></div>
    <div id="calendarGrid" class="rp-cal-grid"></div>
</div>

<div id="timeModal" class="rp-pop rp-time"></div>

<script>
const DATA_URL = "{{ route('admin.reports.end-of-day.data') }}";

const EXPORT_CREATE_URL =
    "{{ route('admin.reports.end-of-day.export.create') }}";

const EXPORT_STATUS_URL =
    "{{ route('admin.reports.end-of-day.export.status', ['token' => '__TOKEN__']) }}";

const EXPORT_DOWNLOAD_URL =
    "{{ route('admin.reports.end-of-day.export.download', ['token' => '__TOKEN__']) }}";

const CSRF_TOKEN = "{{ csrf_token() }}";
let currentMonth = 5;
let currentYear = 2026;
let activeDateInput = null;

function money(n){return Number(n||0).toLocaleString('en-US')}

function getFilters(){
    return {
        display: displayMode.value,
        interest: reportConcern.value,
        date: singleDate.value,
        from_time: fromTime.value,
        to_time: toTime.value,
        customer: customerKeyword.value,
        employee: employeeFilter.value,
        creator: creatorFilter.value,
        payment: paymentFilter.value,
        sale_method: saleMethodFilter.value,
        time_type: timeCustom.checked ? 'custom' : 'single',
        custom_range: customRange.value
    };
}

function renderRows(data){
    paper.className = 'paper ' + (data.display === 'horizontal' ? 'horizontal' : 'vertical');
    document.querySelector('.report-title').textContent = data.title;
    document.querySelector('.report-sub').innerHTML =
        `Ngày bán: ${data.date}<br>Ngày thanh toán: ${data.date}<br>Chi nhánh: Chi nhánh trung tâm`;

    if(data.display === 'horizontal'){
        reportHead.innerHTML = `<tr><th>Mã chứng từ</th><th>Khách hàng</th><th>Nhân viên</th><th>Thời gian</th><th>SL</th><th>Tổng tiền hàng</th><th>Giảm giá</th><th>Doanh thu</th><th>Thu khác</th><th>VAT</th><th>Làm tròn</th><th>Phí trả hàng</th><th>Thực thu</th><th>Ghi nợ</th></tr>`;
        reportBody.innerHTML = `<tr class="report-total"><td>⊞ Hóa đơn: ${data.count || 0}</td><td>${customerKeyword.value || ''}</td><td>${employeeFilter.value || ''}</td><td>${fromTime.value || ''} ${toTime.value ? '- ' + toTime.value : ''}</td><td>${data.quantity || 0}</td><td>${money(data.total)}</td><td>0</td><td>${money(data.total)}</td><td>0</td><td>0</td><td>0</td><td>0</td><td>${money(data.total)}</td><td>0</td></tr>`;
    }else{
        reportHead.innerHTML = `<tr><th>Mã giao dịch</th><th>Thời gian</th><th>SL</th><th>Doanh thu</th><th>Thu khác</th><th>VAT</th><th>Làm tròn</th><th>Phí trả hàng</th><th>Thực thu</th></tr>`;
        reportBody.innerHTML = `<tr class="report-total"><td>⊞ Hóa đơn: ${data.count || 0}</td><td>${fromTime.value || ''} ${toTime.value ? '- ' + toTime.value : ''}</td><td>${data.quantity || 0}</td><td>${money(data.total)}</td><td>0</td><td>0</td><td>0</td><td>0</td><td>${money(data.total)}</td></tr>`;
    }
}

function loadReport(){
    const params = new URLSearchParams(getFilters());
    fetch(DATA_URL + '?' + params.toString(), {headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json())
        .then(renderRows)
        .catch(()=>renderRows({display:displayMode.value,title:'Báo cáo cuối ngày về bán hàng',date:singleDate.value,total:791670000,quantity:33}));
}


function showExportToast(message, type = ''){
    const toast = document.getElementById('reportExportToast');

    toast.textContent = message;
    toast.className = 'report-export-toast';

    if(type){
        toast.classList.add(type);
    }

    toast.style.display = 'block';
}

function hideExportToastLater(){
    setTimeout(function(){
        document.getElementById('reportExportToast').style.display = 'none';
    }, 4000);
}

function waitMilliseconds(milliseconds){
    return new Promise(resolve => setTimeout(resolve, milliseconds));
}

async function pollReportExport(token){
    const statusUrl = EXPORT_STATUS_URL.replace(
        '__TOKEN__',
        encodeURIComponent(token)
    );

    const downloadUrl = EXPORT_DOWNLOAD_URL.replace(
        '__TOKEN__',
        encodeURIComponent(token)
    );

    for(let attempt = 0; attempt < 120; attempt++){
        await waitMilliseconds(1000);

        const response = await fetch(statusUrl, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json().catch(() => ({}));

        if(!response.ok){
            throw new Error(
                data.message || 'Không kiểm tra được trạng thái xuất file.'
            );
        }

        showExportToast(
            data.message || 'Đang xử lý báo cáo...'
        );

        if(data.status === 'completed'){
            showExportToast(
                'Đã tạo xong file. Đang tải xuống...',
                'success'
            );

            window.location.href = downloadUrl;
            hideExportToastLater();
            return;
        }

        if(data.status === 'failed'){
            throw new Error(
                data.message || 'Tạo file báo cáo thất bại.'
            );
        }
    }

    throw new Error(
        'Quá thời gian chờ tạo báo cáo.'
    );
}

async function startReportExport(){
    const button = document.getElementById(
        'reportExportButton'
    );

    button.classList.add('is-busy');
    showExportToast(
        'Đang gửi yêu cầu xuất báo cáo...'
    );

    try{
        const response = await fetch(EXPORT_CREATE_URL, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(getFilters())
        });

        const data = await response.json().catch(() => ({}));

        if(!response.ok || !data.ok || !data.token){
            throw new Error(
                data.message || 'Không tạo được yêu cầu xuất file.'
            );
        }

        showExportToast(
            data.message || 'Yêu cầu đã được đưa vào Queue.'
        );

        await pollReportExport(data.token);
    }catch(error){
        console.error(error);

        showExportToast(
            error.message || 'Có lỗi khi xuất báo cáo.',
            'error'
        );

        hideExportToastLater();
    }finally{
        button.classList.remove('is-busy');
    }
}

function showDateModal(input){
    activeDateInput = input;
    const r = input.getBoundingClientRect();
    dateModal.style.left = (r.right + 8) + 'px';
    dateModal.style.top = r.top + 'px';
    dateModal.style.display = 'block';
    dateModalText.textContent = input.value;
    buildCalendar();
}

function buildCalendar(){
    calendarGrid.innerHTML = '';
    monthTitle.textContent = `Tháng ${currentMonth + 1} ${currentYear}`;
    ['T2','T3','T4','T5','T6','T7','CN'].forEach(d=>calendarGrid.innerHTML += `<div>${d}</div>`);
    const first = new Date(currentYear,currentMonth,1);
    const start = (first.getDay()+6)%7;
    const days = new Date(currentYear,currentMonth+1,0).getDate();
    for(let i=0;i<start;i++) calendarGrid.innerHTML += `<span></span>`;
    for(let d=1;d<=days;d++){
        const val = String(d).padStart(2,'0') + '/' + String(currentMonth+1).padStart(2,'0') + '/' + currentYear;
        calendarGrid.innerHTML += `<button type="button" data-date="${val}" class="${val===singleDate.value?'active':''}">${d}</button>`;
    }
    calendarGrid.querySelectorAll('[data-date]').forEach(btn=>{
        btn.onclick = function(){
            activeDateInput.value = this.dataset.date;
            dateModal.style.display = 'none';
            loadReport();
        };
    });
}

function showTimeModal(input){
    const r = input.getBoundingClientRect();
    timeModal.innerHTML = '';
    for(let h=0;h<24;h++){
        ['00','30'].forEach(m=>{
            const v = String(h).padStart(2,'0') + ':' + m;
            timeModal.innerHTML += `<div data-time="${v}">${v}</div>`;
        });
    }
    timeModal.style.left = r.left + 'px';
    timeModal.style.top = (r.bottom + 4) + 'px';
    timeModal.style.display = 'block';
    timeModal.querySelectorAll('[data-time]').forEach(x=>{
        x.onclick = function(){
            input.value = this.dataset.time;
            timeModal.style.display = 'none';
            loadReport();
        };
    });
}

document.addEventListener('DOMContentLoaded', function(){
    loadReport();

    document.getElementById('reportExportButton')
        .addEventListener('click', startReportExport);

    [displayMode,reportConcern,employeeFilter,creatorFilter,paymentFilter,saleMethodFilter].forEach(el=>el.addEventListener('change', loadReport));
    customerKeyword.addEventListener('input', loadReport);

    singleDate.onclick = function(){timeSingle.checked=true;showDateModal(this)};
    customRange.onclick = function(){timeCustom.checked=true;showDateModal(this)};
    fromTime.onclick = function(){showTimeModal(this)};
    toTime.onclick = function(){showTimeModal(this)};

    prevMonth.onclick = function(){currentMonth--;if(currentMonth<0){currentMonth=11;currentYear--}buildCalendar()};
    nextMonth.onclick = function(){currentMonth++;if(currentMonth>11){currentMonth=0;currentYear++}buildCalendar()};

    document.addEventListener('click', function(e){
        if(!dateModal.contains(e.target) && e.target!==singleDate && e.target!==customRange) dateModal.style.display='none';
        if(!timeModal.contains(e.target) && e.target!==fromTime && e.target!==toTime) timeModal.style.display='none';
    });
});
</script>
@endsection


