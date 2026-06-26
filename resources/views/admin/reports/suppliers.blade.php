@extends('layouts.admin')

@section('title', 'Báo cáo nhà cung cấp')

@section('content')
<style>
:root{
    --sr-blue:#0d6efd;--sr-border:#d7e1eb;--sr-bg:#eef3f8;
    --sr-text:#162235;--sr-muted:#748197;--sr-viewer:#94a1af
}
.sr-page{padding:18px 14px 10px;background:var(--sr-bg);min-height:calc(100vh - 164px)}
.sr-title{font-size:24px;font-weight:800;color:var(--sr-text);margin:0 0 12px}
.sr-shell{display:grid;grid-template-columns:242px minmax(0,1fr);gap:12px;height:calc(100vh - 245px);min-height:570px}
.sr-sidebar{background:#fff;border-radius:8px;overflow:auto;padding:12px;position:sticky;top:0}
.sr-main{background:var(--sr-viewer);border-radius:8px;overflow:auto;position:relative}
.sr-group{padding:0 0 12px;margin-bottom:12px;border-bottom:1px solid #e6edf4}
.sr-group:last-child{border-bottom:0;margin-bottom:0}
.sr-label{display:block;font-weight:700;font-size:14px;margin:0 0 8px}
.sr-label .dot{color:var(--sr-blue)}
.sr-select,.sr-input{width:100%;height:34px;border:1px solid #cfdbe8;border-radius:7px;background:#fff;padding:0 10px;font-size:13px}
.sr-select:focus,.sr-input:focus{outline:0;border-color:var(--sr-blue);box-shadow:0 0 0 2px rgba(13,110,253,.1)}
.sr-export{height:34px;width:100%;border:1px solid #cfdbe8;background:#fff;border-radius:7px;display:flex;align-items:center;gap:8px;padding:0 12px;cursor:pointer;font-size:13px}
.sr-export:hover{border-color:var(--sr-blue);color:var(--sr-blue)}
.sr-pills{display:flex;gap:8px}
.sr-pill{height:34px;border:1px solid #ccd8e5;border-radius:18px;background:#fff;padding:0 16px;cursor:pointer;font-size:13px}
.sr-pill.active{background:var(--sr-blue);border-color:var(--sr-blue);color:#fff}
.sr-radio-row{display:grid;grid-template-columns:18px minmax(0,1fr);align-items:center;gap:7px;margin:8px 0}
.sr-radio-row input{width:16px;height:16px;accent-color:var(--sr-blue)}
.sr-time-btn{height:34px;width:100%;border:1px solid #cfdbe8;background:#fff;border-radius:7px;padding:0 10px;display:flex;align-items:center;justify-content:space-between;cursor:pointer;font-size:13px}
.sr-time-btn.active{border-color:var(--sr-blue)}
.sr-toolbar{position:sticky;top:0;z-index:5;height:38px;display:flex;justify-content:center;align-items:center;gap:12px;background:var(--sr-viewer);color:#fff}
.sr-tool{width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center;border:0;background:transparent;color:#fff;cursor:pointer;padding:0}
.sr-tool svg{width:17px;height:17px;stroke:currentColor;fill:none;stroke-width:1.8}
.sr-pagebox{width:36px;height:24px;border:0;background:#fff;text-align:center}
.sr-paper-wrap{min-width:860px;padding:24px 84px 40px}
.sr-paper{background:#fff;margin:0 auto;box-shadow:0 1px 8px rgba(15,23,42,.18);min-height:760px;padding:24px 28px;transform-origin:top center}
.sr-paper.vertical{width:820px}
.sr-paper.horizontal{width:1120px;min-height:690px}
.sr-created{font-size:12px;margin-bottom:4px}
.sr-report-title{text-align:center;font-size:25px;font-weight:800;margin:6px 0}
.sr-sub{text-align:center;font-size:13px;line-height:1.7}
.sr-table{width:100%;border-collapse:collapse;margin-top:28px;font-size:13px}
.sr-table th{background:#aee3f8;border:1px solid #d3dde7;padding:9px 8px;text-align:center}
.sr-table td{border-bottom:1px solid #d8e0e8;padding:9px 8px}
.sr-table td.num{text-align:right}
.sr-summary td{background:#fff8cf;font-weight:700}
.sr-empty{text-align:center;color:#7b8797;font-style:italic;padding:28px!important}
.sr-notice{margin-top:18px;padding:10px 12px;border:1px solid #f0d58c;background:#fff8dc;border-radius:6px;color:#6b5200;font-size:13px}
.sr-chart-area{background:#fff;min-height:100%;padding:22px 28px}
.sr-chart-title{text-align:center;font-size:15px;margin:0 0 18px}
.sr-chart-empty{height:430px;display:flex;align-items:center;justify-content:center;color:#718096}
.sr-bars{display:flex;flex-direction:column;gap:16px;padding:10px 12px 20px}
.sr-bar-row{display:grid;grid-template-columns:210px minmax(0,1fr) 110px;align-items:center;gap:10px}
.sr-bar-label{font-size:12px;text-align:right;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.sr-bar-track{height:26px;background:linear-gradient(to right,transparent 0,transparent calc(20% - 1px),#e3e8ef calc(20% - 1px),#e3e8ef 20%,transparent 20%,transparent calc(40% - 1px),#e3e8ef calc(40% - 1px),#e3e8ef 40%,transparent 40%,transparent calc(60% - 1px),#e3e8ef calc(60% - 1px),#e3e8ef 60%,transparent 60%,transparent calc(80% - 1px),#e3e8ef calc(80% - 1px),#e3e8ef 80%,transparent 80%)}
.sr-bar{height:100%;background:var(--sr-blue);min-width:2px}
.sr-bar-value{font-size:12px;color:#475569}
.sr-popover{position:fixed;z-index:99999;background:#fff;border-radius:10px;box-shadow:0 14px 40px rgba(15,23,42,.25);display:none}
.sr-popover.open{display:block}
.sr-preset{width:710px;padding:18px}
.sr-preset-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:22px}
.sr-preset h4{margin:0 0 10px;font-size:13px}
.sr-preset button{border:1px solid #d6e0ea;background:#fff;border-radius:18px;padding:7px 12px;margin:0 4px 8px 0;cursor:pointer}
.sr-preset button:hover,.sr-preset button.selected{background:var(--sr-blue);border-color:var(--sr-blue);color:#fff}
.sr-calendar{width:610px;padding:14px 16px 12px}
.sr-range-label{font-size:14px;color:#64748b;margin-bottom:12px}
.sr-range-label strong{color:#111827}
.sr-cal-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px}
.sr-cal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px}
.sr-cal-head button{width:26px;height:26px;border:1px solid #d7e0e9;background:#fff;border-radius:7px;cursor:pointer}
.sr-cal-title{font-weight:700;font-size:14px}
.sr-week,.sr-days{display:grid;grid-template-columns:repeat(7,1fr);gap:3px}
.sr-week div{font-size:12px;text-align:center;color:#94a3b8;padding:5px 0}
.sr-day{height:32px;border:0;background:transparent;border-radius:50%;cursor:pointer;font-size:13px}
.sr-day.muted{color:#b5c0cc}
.sr-day.in-range{background:#e7f1ff;border-radius:0}
.sr-day.selected{background:var(--sr-blue);color:#fff;border-radius:50%}
.sr-cal-footer{display:flex;justify-content:space-between;align-items:center;border-top:1px solid #e5ebf1;margin:12px -16px -12px;padding:12px 16px}
.sr-link-btn{border:0;background:transparent;color:var(--sr-blue);cursor:pointer}
.sr-footer-actions{display:flex;gap:8px}
.sr-secondary,.sr-primary{height:34px;border-radius:7px;padding:0 14px;cursor:pointer}
.sr-secondary{border:1px solid #cfdbe8;background:#fff}
.sr-primary{border:1px solid var(--sr-blue);background:var(--sr-blue);color:#fff}
.sr-loading{position:absolute;inset:0;background:rgba(255,255,255,.56);display:none;align-items:center;justify-content:center;z-index:20}
.sr-loading.show{display:flex}
.sr-loading span{background:#fff1b7;padding:11px 60px;border-radius:3px;color:#7b5b00}
@media(max-width:1000px){.sr-shell{grid-template-columns:220px minmax(0,1fr)}.sr-paper-wrap{padding:24px}.sr-preset{width:620px}}
</style>

<div class="sr-page">
    <h1 class="sr-title">Báo cáo nhà cung cấp</h1>

    <div class="sr-shell">
        <aside class="sr-sidebar">
            <div class="sr-group">
                <button class="sr-export" id="srExportBtn" type="button">
                    <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 20h14"/>
                    </svg>
                    Xuất tất cả
                </button>
            </div>

            <div class="sr-group">
                <label class="sr-label">Kiểu hiển thị <span class="dot">•</span></label>
                <div class="sr-pills">
                    <button class="sr-pill active" data-view="chart" type="button">Biểu đồ</button>
                    <button class="sr-pill" data-view="report" type="button">Báo cáo</button>
                </div>
            </div>

            <div class="sr-group" id="srOrientationGroup" style="display:none">
                <select class="sr-select" id="srOrientation">
                    <option value="vertical">Hiển thị dọc</option>
                    <option value="horizontal">Hiển thị ngang</option>
                </select>
            </div>

            <div class="sr-group">
                <label class="sr-label">Mối quan tâm</label>
                <select class="sr-select" id="srInterest">
                    <option value="import">Nhập hàng</option>
                    <option value="debt">Công nợ</option>
                    <option value="products">Hàng nhập theo NCC</option>
                </select>
            </div>

            <div class="sr-group">
                <label class="sr-label">Thời gian</label>

                <label class="sr-radio-row">
                    <input type="radio" name="sr_time_mode" value="preset" checked>
                    <button class="sr-time-btn active" id="srPresetBtn" type="button">
                        <span id="srPresetText">Tuần này</span><span>›</span>
                    </button>
                </label>

                <label class="sr-radio-row">
                    <input type="radio" name="sr_time_mode" value="custom">
                    <button class="sr-time-btn" id="srCustomBtn" type="button">
                        <span>Tùy chỉnh</span>
                        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    </button>
                </label>
            </div>

            <div class="sr-group">
                <label class="sr-label">Nhà cung cấp</label>
                <input class="sr-input" id="srSupplier" placeholder="Theo mã, tên, số điện thoại">
            </div>
        </aside>

        <section class="sr-main">
            <div class="sr-loading" id="srLoading"><span>Đang tải báo cáo...</span></div>

            <div id="srChartView">
                <div class="sr-chart-area">
                    <h3 class="sr-chart-title" id="srChartTitle"></h3>
                    <div id="srChartBody"></div>
                </div>
            </div>

            <div id="srReportView" style="display:none">
                <div class="sr-toolbar">
                    <button class="sr-tool" id="srRefresh" title="Tải lại">
                        <svg viewBox="0 0 24 24"><path d="M20 11a8 8 0 1 0 2 5"/><path d="M20 4v7h-7"/></svg>
                    </button>
                    <button class="sr-tool" title="Trang đầu"><svg viewBox="0 0 24 24"><path d="M6 5v14M18 6l-8 6 8 6z"/></svg></button>
                    <button class="sr-tool" title="Trang trước"><svg viewBox="0 0 24 24"><path d="M15 6l-6 6 6 6"/></svg></button>
                    <input class="sr-pagebox" value="1" readonly><span>/ 1</span>
                    <button class="sr-tool" title="Trang sau"><svg viewBox="0 0 24 24"><path d="M9 6l6 6-6 6"/></svg></button>
                    <button class="sr-tool" title="Trang cuối"><svg viewBox="0 0 24 24"><path d="M18 5v14M6 6l8 6-8 6z"/></svg></button>
                    <button class="sr-tool" id="srToolbarExport" title="Xuất file"><svg viewBox="0 0 24 24"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 20h14"/></svg></button>
                    <button class="sr-tool" id="srPrint" title="In"><svg viewBox="0 0 24 24"><path d="M6 9V3h12v6"/><rect x="5" y="14" width="14" height="7"/><path d="M5 17H3V9h18v8h-2"/></svg></button>
                    <button class="sr-tool" id="srZoomOut" title="Thu nhỏ"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M7 10h6"/></svg></button>
                    <button class="sr-tool" id="srZoomIn" title="Phóng to"><svg viewBox="0 0 24 24"><circle cx="10" cy="10" r="6"/><path d="M14.5 14.5L21 21M10 7v6M7 10h6"/></svg></button>
                </div>

                <div class="sr-paper-wrap">
                    <div class="sr-paper vertical" id="srPaper">
                        <div class="sr-created" id="srCreated"></div>
                        <div class="sr-report-title" id="srReportTitle"></div>
                        <div class="sr-sub" id="srRange"></div>
                        <div class="sr-sub">Chi nhánh: Chi nhánh trung tâm</div>

                        <table class="sr-table">
                            <thead id="srTableHead"></thead>
                            <tbody id="srTableBody"></tbody>
                        </table>

                        <div class="sr-notice" id="srNotice" style="display:none"></div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="sr-popover sr-preset" id="srPresetPopover">
    <div class="sr-preset-grid">
        <div><h4>Theo ngày</h4><button data-preset="today">Hôm nay</button><button data-preset="yesterday">Hôm qua</button></div>
        <div><h4>Theo tuần</h4><button data-preset="this_week" class="selected">Tuần này</button><button data-preset="last_week">Tuần trước</button><button data-preset="last_7_days">7 ngày qua</button></div>
        <div><h4>Theo tháng</h4><button data-preset="this_month">Tháng này</button><button data-preset="last_month">Tháng trước</button><button data-preset="last_30_days">30 ngày qua</button></div>
        <div><h4>Theo quý</h4><button data-preset="this_quarter">Quý này</button><button data-preset="last_quarter">Quý trước</button></div>
        <div><h4>Theo năm</h4><button data-preset="this_year">Năm nay</button><button data-preset="last_year">Năm trước</button></div>
    </div>
</div>

<div class="sr-popover sr-calendar" id="srCalendarPopover">
    <div class="sr-range-label">Từ ngày: <strong id="srFromText"></strong> - Đến ngày: <strong id="srToText"></strong></div>
    <div class="sr-cal-grid">
        <div>
            <div class="sr-cal-head"><button type="button" id="srPrevMonth">‹</button><div class="sr-cal-title" id="srLeftTitle"></div><span style="width:26px"></span></div>
            <div class="sr-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div>
            <div class="sr-days" id="srLeftDays"></div>
        </div>
        <div>
            <div class="sr-cal-head"><span style="width:26px"></span><div class="sr-cal-title" id="srRightTitle"></div><button type="button" id="srNextMonth">›</button></div>
            <div class="sr-week"><div>T2</div><div>T3</div><div>T4</div><div>T5</div><div>T6</div><div>T7</div><div>CN</div></div>
            <div class="sr-days" id="srRightDays"></div>
        </div>
    </div>
    <div class="sr-cal-footer">
        <button type="button" class="sr-link-btn" id="srTodayBtn">Hôm nay</button>
        <div class="sr-footer-actions">
            <button type="button" class="sr-secondary" id="srCancelRange">Bỏ qua</button>
            <button type="button" class="sr-primary" id="srApplyRange">Tạo báo cáo</button>
        </div>
    </div>
</div>

<script>
(() => {
    const DATA_URL = @json(route('admin.reports.suppliers.data'));
    const EXPORT_URL = @json(route('admin.reports.suppliers.export'));

    const state = {
        view:'chart',orientation:'vertical',interest:'import',timeMode:'preset',
        preset:'this_week',from:new Date(),to:new Date(),
        leftMonth:new Date(new Date().getFullYear(),new Date().getMonth(),1),
        zoom:1,debounce:null
    };

    const presetLabels = {
        today:'Hôm nay',yesterday:'Hôm qua',this_week:'Tuần này',last_week:'Tuần trước',
        last_7_days:'7 ngày qua',this_month:'Tháng này',last_month:'Tháng trước',
        last_30_days:'30 ngày qua',this_quarter:'Quý này',last_quarter:'Quý trước',
        this_year:'Năm nay',last_year:'Năm trước'
    };

    const $ = s => document.querySelector(s);
    const $$ = s => [...document.querySelectorAll(s)];
    const pad = v => String(v).padStart(2,'0');
    const ymd = d => `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
    const dmy = d => `${pad(d.getDate())}/${pad(d.getMonth()+1)}/${d.getFullYear()}`;
    const parseYmd = v => {const [y,m,d]=v.split('-').map(Number);return new Date(y,m-1,d)};
    const addMonths = (d,n) => new Date(d.getFullYear(),d.getMonth()+n,1);
    const dayKey = d => new Date(d.getFullYear(),d.getMonth(),d.getDate()).getTime();
    const sameDay = (a,b) => a&&b&&dayKey(a)===dayKey(b);

    function esc(v){
        return String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    }
    function money(v){return Number(v||0).toLocaleString('vi-VN')}
    function format(v,type){
        if(type==='money') return money(v);
        if(type==='number') return Number(v||0).toLocaleString('vi-VN');
        if(type==='nullable'&&(v===null||v===undefined||v==='')) return 'Chưa có dữ liệu';
        return esc(v);
    }
    function params(){
        return new URLSearchParams({
            interest:state.interest,time_mode:state.timeMode,preset:state.preset,
            from:ymd(state.from),to:ymd(state.to),supplier:$('#srSupplier').value.trim()
        });
    }

    async function loadReport(){
        $('#srLoading').classList.add('show');
        try{
            const res=await fetch(`${DATA_URL}?${params()}`,{headers:{'X-Requested-With':'XMLHttpRequest'}});
            if(!res.ok) throw new Error(`HTTP ${res.status}`);
            renderReport(await res.json());
        }catch(e){
            console.error(e);
            $('#srChartTitle').textContent='Không tải được dữ liệu';
            $('#srChartBody').innerHTML='<div class="sr-chart-empty">Có lỗi khi tải báo cáo. Kiểm tra log Laravel.</div>';
            $('#srTableHead').innerHTML='';
            $('#srTableBody').innerHTML='<tr><td class="sr-empty">Có lỗi khi tải báo cáo.</td></tr>';
        }finally{$('#srLoading').classList.remove('show')}
    }

    function renderReport(data){
        $('#srChartTitle').textContent=data.chart_title||'';
        renderChart(data.chart||[],data.notice||'');
        $('#srCreated').textContent=`Ngày lập: ${data.created_at||''}`;
        $('#srReportTitle').textContent=data.title||'';
        $('#srRange').textContent=data.range_label||'';
        $('#srTableHead').innerHTML=`<tr>${(data.columns||[]).map(c=>`<th>${esc(c.label)}</th>`).join('')}</tr>`;

        let html='';
        if(data.rows?.length){
            html+=`<tr class="sr-summary">${data.columns.map((c,i)=>{
                if(i===0){
                    const count=data.summary?.supplier_count??data.summary?.item_count??data.rows.length;
                    return `<td>${data.interest==='products'?'SL mặt hàng':'SL NCC'}: ${count}</td>`;
                }
                const v=data.summary?.[c.key];
                return v===undefined?'<td></td>':`<td class="${['money','number'].includes(c.type)?'num':''}">${format(v,c.type)}</td>`;
            }).join('')}</tr>`;
            html+=data.rows.map(r=>`<tr>${data.columns.map(c=>`<td class="${['money','number'].includes(c.type)?'num':''}">${format(r[c.key],c.type)}</td>`).join('')}</tr>`).join('');
        }else{
            html=`<tr><td class="sr-empty" colspan="${Math.max(1,data.columns?.length||1)}">Báo cáo không có dữ liệu</td></tr>`;
        }
        $('#srTableBody').innerHTML=html;
        if(data.notice){$('#srNotice').textContent=data.notice;$('#srNotice').style.display='block'}
        else{$('#srNotice').style.display='none'}
    }

    function renderChart(items,notice){
        if(!items.length){
            $('#srChartBody').innerHTML=`<div class="sr-chart-empty">${esc(notice||'Không có dữ liệu phù hợp')}</div>`;
            return;
        }
        const max=Math.max(...items.map(i=>Number(i.value||0)),1);
        $('#srChartBody').innerHTML=`<div class="sr-bars">${items.map(i=>{
            const w=Math.max(.4,Number(i.value||0)/max*100);
            return `<div class="sr-bar-row">
                <div class="sr-bar-label" title="${esc(i.label)}">${esc(i.label)}</div>
                <div class="sr-bar-track"><div class="sr-bar" style="width:${w}%"></div></div>
                <div class="sr-bar-value">${money(i.value)}</div>
            </div>`;
        }).join('')}</div>`;
    }

    function switchView(view){
        state.view=view;
        $$('.sr-pill').forEach(b=>b.classList.toggle('active',b.dataset.view===view));
        $('#srChartView').style.display=view==='chart'?'':'none';
        $('#srReportView').style.display=view==='report'?'':'none';
        $('#srOrientationGroup').style.display=view==='report'?'':'none';
    }
    function setOrientation(v){
        state.orientation=v;
        $('#srPaper').classList.toggle('vertical',v==='vertical');
        $('#srPaper').classList.toggle('horizontal',v==='horizontal');
    }
    function setTimeMode(v){
        state.timeMode=v;
        $$('input[name="sr_time_mode"]').forEach(i=>i.checked=i.value===v);
        $('#srPresetBtn').classList.toggle('active',v==='preset');
        $('#srCustomBtn').classList.toggle('active',v==='custom');
    }
    function closePopovers(){$$('.sr-popover.open').forEach(p=>p.classList.remove('open'))}
    function positionPopover(pop,trigger,width,height){
        const r=trigger.getBoundingClientRect(),pad=12;
        let left=r.right+12,top=r.top;
        if(left+width>window.innerWidth-pad) left=Math.max(pad,window.innerWidth-width-pad);
        if(top+height>window.innerHeight-pad) top=Math.max(pad,window.innerHeight-height-pad);
        pop.style.left=`${left}px`;pop.style.top=`${top}px`;
    }
    function togglePopover(pop,trigger,width,height){
        const open=pop.classList.contains('open');closePopovers();
        if(!open){positionPopover(pop,trigger,width,height);pop.classList.add('open')}
    }

    function calendarHtml(month){
        const first=new Date(month.getFullYear(),month.getMonth(),1);
        const offset=(first.getDay()+6)%7;
        const start=new Date(first.getFullYear(),first.getMonth(),1-offset);
        let html='';
        for(let i=0;i<42;i++){
            const d=new Date(start.getFullYear(),start.getMonth(),start.getDate()+i);
            const muted=d.getMonth()!==month.getMonth();
            const selected=sameDay(d,state.from)||sameDay(d,state.to);
            const range=dayKey(d)>=dayKey(state.from)&&dayKey(d)<=dayKey(state.to);
            html+=`<button type="button" class="sr-day ${muted?'muted':''} ${range?'in-range':''} ${selected?'selected':''}" data-date="${ymd(d)}">${d.getDate()}</button>`;
        }
        return html;
    }
    function renderCalendars(){
        const right=addMonths(state.leftMonth,1);
        $('#srLeftTitle').textContent=`Tháng ${state.leftMonth.getMonth()+1} ${state.leftMonth.getFullYear()}`;
        $('#srRightTitle').textContent=`Tháng ${right.getMonth()+1} ${right.getFullYear()}`;
        $('#srLeftDays').innerHTML=calendarHtml(state.leftMonth);
        $('#srRightDays').innerHTML=calendarHtml(right);
        $('#srFromText').textContent=dmy(state.from);
        $('#srToText').textContent=dmy(state.to);
        $$('.sr-day').forEach(btn=>btn.addEventListener('click',()=>{
            const d=parseYmd(btn.dataset.date);
            if(!state.from||(state.from&&state.to)){state.from=d;state.to=d}
            else if(d<state.from){state.to=state.from;state.from=d}
            else state.to=d;
            renderCalendars();
        }));
    }
    function exportReport(){window.location.href=`${EXPORT_URL}?${params()}`}

    $$('.sr-pill').forEach(b=>b.addEventListener('click',()=>switchView(b.dataset.view)));
    $('#srOrientation').addEventListener('change',e=>setOrientation(e.target.value));
    $('#srInterest').addEventListener('change',e=>{state.interest=e.target.value;loadReport()});

    $('#srPresetBtn').addEventListener('click',e=>{
        e.preventDefault();setTimeMode('preset');
        togglePopover($('#srPresetPopover'),$('#srPresetBtn'),710,270);
    });
    $('#srCustomBtn').addEventListener('click',e=>{
        e.preventDefault();setTimeMode('custom');renderCalendars();
        togglePopover($('#srCalendarPopover'),$('#srCustomBtn'),610,430);
    });
    $$('[data-preset]').forEach(b=>b.addEventListener('click',()=>{
        state.preset=b.dataset.preset;
        $('#srPresetText').textContent=presetLabels[state.preset]||'Tuần này';
        $$('[data-preset]').forEach(x=>x.classList.toggle('selected',x===b));
        closePopovers();loadReport();
    }));

    $('#srPrevMonth').addEventListener('click',()=>{state.leftMonth=addMonths(state.leftMonth,-1);renderCalendars()});
    $('#srNextMonth').addEventListener('click',()=>{state.leftMonth=addMonths(state.leftMonth,1);renderCalendars()});
    $('#srTodayBtn').addEventListener('click',()=>{
        const t=new Date();state.from=new Date(t.getFullYear(),t.getMonth(),t.getDate());
        state.to=new Date(t.getFullYear(),t.getMonth(),t.getDate());
        state.leftMonth=new Date(t.getFullYear(),t.getMonth(),1);renderCalendars();
    });
    $('#srCancelRange').addEventListener('click',closePopovers);
    $('#srApplyRange').addEventListener('click',()=>{setTimeMode('custom');closePopovers();loadReport()});

    $('#srSupplier').addEventListener('input',()=>{
        clearTimeout(state.debounce);state.debounce=setTimeout(loadReport,350);
    });

    $('#srExportBtn').addEventListener('click',exportReport);
    $('#srToolbarExport').addEventListener('click',exportReport);
    $('#srRefresh').addEventListener('click',loadReport);
    $('#srPrint').addEventListener('click',()=>window.print());
    $('#srZoomIn').addEventListener('click',()=>{
        state.zoom=Math.min(1.35,state.zoom+.1);$('#srPaper').style.transform=`scale(${state.zoom})`;
    });
    $('#srZoomOut').addEventListener('click',()=>{
        state.zoom=Math.max(.7,state.zoom-.1);$('#srPaper').style.transform=`scale(${state.zoom})`;
    });

    document.addEventListener('click',e=>{
        if(!e.target.closest('.sr-popover')&&!e.target.closest('#srPresetBtn')&&!e.target.closest('#srCustomBtn')) closePopovers();
    });
    window.addEventListener('resize',closePopovers);

    renderCalendars();switchView('chart');setOrientation('vertical');loadReport();
})();
</script>

{{-- SUPPLIER_EXPORT_VISIBILITY_FIX_START --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    function findExportContainer() {
        const exportButton =
            document.getElementById('srExportBtn') ||
            [...document.querySelectorAll('button')].find(btn =>
                btn.textContent.trim().includes('Xuất tất cả')
            );

        if (!exportButton) return null;

        return exportButton.closest('.sr-group') || exportButton.parentElement;
    }

    function findOrientationContainer() {
        return document.getElementById('srOrientationGroup') ||
            document.getElementById('srOrientation')?.closest('.sr-group') ||
            document.getElementById('srOrientation')?.parentElement;
    }

    function applySupplierView(view) {
        const exportContainer = findExportContainer();
        const orientationContainer = findOrientationContainer();

        const isReport = view === 'report';

        if (exportContainer) {
            exportContainer.style.setProperty(
                'display',
                isReport ? 'block' : 'none',
                'important'
            );
        }

        if (orientationContainer) {
            orientationContainer.style.setProperty(
                'display',
                isReport ? 'block' : 'none',
                'important'
            );
        }
    }

    function currentView() {
        const activeButton = [...document.querySelectorAll('[data-view]')]
            .find(btn => btn.classList.contains('active'));

        if (activeButton?.dataset.view) {
            return activeButton.dataset.view;
        }

        const reportButton = [...document.querySelectorAll('button')]
            .find(btn => btn.textContent.trim() === 'Báo cáo');

        return reportButton?.classList.contains('active')
            ? 'report'
            : 'chart';
    }

    // Áp dụng ngay khi mở trang
    applySupplierView(currentView());

    // Bắt đúng hai nút Biểu đồ và Báo cáo
    document.addEventListener('click', function (event) {
        const button = event.target.closest('button');
        if (!button) return;

        const label = button.textContent.trim();
        const dataView = button.dataset.view;

        if (dataView === 'chart' || label === 'Biểu đồ') {
            setTimeout(() => applySupplierView('chart'), 0);
        }

        if (dataView === 'report' || label === 'Báo cáo') {
            setTimeout(() => applySupplierView('report'), 0);
        }
    }, true);

    // Chống script cũ bật lại nút Xuất tất cả
    const observer = new MutationObserver(function () {
        applySupplierView(currentView());
    });

    document.querySelectorAll('[data-view]').forEach(button => {
        observer.observe(button, {
            attributes: true,
            attributeFilter: ['class']
        });
    });

    setTimeout(() => applySupplierView(currentView()), 200);
    setTimeout(() => applySupplierView(currentView()), 800);
});
</script>
{{-- SUPPLIER_EXPORT_VISIBILITY_FIX_END --}}

@endsection
