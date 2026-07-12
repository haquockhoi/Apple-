// Tách thủ công từ resources/views/admin/reports/end-of-day.blade.php - script 1
const __apple_cfg_admin_reports_end_of_day_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/end-of-day.blade.php#1', error);
        return {};
    }
})();

const DATA_URL = "" + __apple_cfg_admin_reports_end_of_day_blade_php_1.e0 + "";

const EXPORT_CREATE_URL =
    "" + __apple_cfg_admin_reports_end_of_day_blade_php_1.e1 + "";

const EXPORT_STATUS_URL =
    "" + __apple_cfg_admin_reports_end_of_day_blade_php_1.e2 + "";

const EXPORT_DOWNLOAD_URL =
    "" + __apple_cfg_admin_reports_end_of_day_blade_php_1.e3 + "";

const CSRF_TOKEN = "" + __apple_cfg_admin_reports_end_of_day_blade_php_1.e4 + "";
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
