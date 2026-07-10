@extends('layouts.admin')

@section('title', 'Báo cáo nhà cung cấp')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/suppliers/index-style-1.css') }}?v=1">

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
<script src="{{ asset('assets/admin/reports/suppliers/index-script-1.js') }}?v=1"></script>
{{-- SUPPLIER_EXPORT_VISIBILITY_FIX_END --}}

@endsection
