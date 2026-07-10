@extends('layouts.admin')

@section('title', 'Báo cáo hàng hóa')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/reports/products/index-style-1.css') }}?v=1">

<div class="pr-page">
    <h1 class="pr-title">Báo cáo hàng hóa</h1>

    <aside class="pr-sidebar">
        <div class="pr-section">
            <button id="prExport" type="button" class="pr-btn pr-export">
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M12 12v6"/><path d="m9 15 3 3 3-3"/></svg>
                <span>Xuất tất cả</span>
            </button>
        </div>

        <div class="pr-section">
            <label class="pr-label">Kiểu hiển thị <span class="pr-dot">•</span></label>
            <div class="pr-row">
                <button type="button" class="pr-pill active" data-view="chart">Biểu đồ</button>
                <button type="button" class="pr-pill" data-view="report">Báo cáo</button>
            </div>
            <select id="prOrientation" class="pr-control" style="display:none">
                <option value="vertical">Hiển thị dọc</option>
                <option value="horizontal">Hiển thị ngang</option>
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-row"><input id="prMerge" type="checkbox" class="pr-check"><span>Gộp hàng hóa cùng loại</span></label>
            <label class="pr-row"><input id="prGroupCategory" type="checkbox" class="pr-check"><span>Gộp theo nhóm hàng</span></label>
        </div>

        <div class="pr-section">
            <label class="pr-label">Mối quan tâm</label>
            <select id="prInterest" class="pr-control">
                <option value="sales">Bán hàng</option>
                <option value="profit">Lợi nhuận</option>
                <option value="inventory_value">Giá trị kho</option>
                <option value="stock_summary">Xuất nhập tồn</option>
                <option value="stock_detail">Xuất nhập tồn chi tiết</option>
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-label">Thời gian</label>
            <label class="pr-time-line">
                <input id="prPresetRadio" type="radio" name="pr_time" class="pr-radio" checked>
                <button id="prPresetBtn" type="button" class="pr-btn"><span>Tuần này</span><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
            </label>
            <label class="pr-time-line">
                <input id="prCustomRadio" type="radio" name="pr_time" class="pr-radio">
                <button id="prCustomBtn" type="button" class="pr-btn"><span>Tùy chỉnh</span><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg></button>
            </label>
        </div>

        <div class="pr-section">
            <label class="pr-label">Hàng hóa</label>
            <input id="prProduct" class="pr-control" placeholder="Theo mã, tên hàng">
        </div>

        <div class="pr-section">
            <label class="pr-label">Loại hàng</label>
            <select id="prType" class="pr-control">
                <option value="">Chọn loại hàng</option>
                @foreach($productTypes as $type)
                    <option value="{{ $type['value'] }}">{{ $type['label'] }}</option>
                @endforeach
            </select>
        </div>

        <div class="pr-section">
            <label class="pr-label">Nhóm hàng</label>
            <button id="prCategoryBtn" type="button" class="pr-btn"><span>Chọn nhóm hàng</span><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></button>
        </div>
    </aside>

    <section id="prMain" class="pr-main chart-mode">
        <div id="prChartWrap" class="pr-chart-wrap"></div>
        <div id="prReportWrap" style="display:none">
            <div class="pr-toolbar">
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M9 14 4 9l5-5"/><path d="M4 9h10a6 6 0 0 1 0 12h-1"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m15 14 5-5-5-5"/><path d="M20 9H10a6 6 0 0 0 0 12h1"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 3v6h-6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M11 19 4 12l7-7"/><path d="M20 19 13 12l7-7"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></svg></span>
                <input value="1" style="width:36px;height:24px;text-align:center;border:0"><span>/ 1</span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="m13 19 7-7-7-7"/><path d="m4 19 7-7-7-7"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M12 13v8"/><path d="M8 17l4 4 4-4"/><path d="M20.4 16.4A5 5 0 0 0 18 7h-1.3A8 8 0 1 0 4 15.3"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v8H6z"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M5 12h14"/></svg></span>
                <span class="pr-tool"><svg viewBox="0 0 24 24"><path d="M12 5v14"/><path d="M5 12h14"/></svg></span>
            </div>
            <div id="prPaper" class="pr-paper vertical">
                <div class="pr-paper-body">
                    <div id="prCreated" class="pr-created"></div>
                    <div id="prReportTitle" class="pr-report-title"></div>
                    <div id="prReportSub" class="pr-report-sub"></div>
                    <div id="prNote" class="pr-note"></div>
                    <table class="pr-table"><thead id="prHead"></thead><tbody id="prBody"></tbody></table>
                </div>
            </div>
        </div>
    </section>
</div>

<div id="prPresetPop" class="pr-pop pr-preset">
    <div class="pr-preset-grid">
        <div><h4>Theo ngày</h4><button class="pr-chip" data-preset="today">Hôm nay</button><button class="pr-chip" data-preset="yesterday">Hôm qua</button></div>
        <div><h4>Theo tuần</h4><button class="pr-chip active" data-preset="this_week">Tuần này</button><button class="pr-chip" data-preset="last_week">Tuần trước</button><button class="pr-chip" data-preset="last_7_days">7 ngày qua</button></div>
        <div><h4>Theo tháng</h4><button class="pr-chip" data-preset="this_month">Tháng này</button><button class="pr-chip" data-preset="last_month">Tháng trước</button><button class="pr-chip" data-preset="last_30_days">30 ngày qua</button></div>
        <div><h4>Theo quý</h4><button class="pr-chip" data-preset="this_quarter">Quý này</button><button class="pr-chip" data-preset="last_quarter">Quý trước</button></div>
        <div><h4>Theo năm</h4><button class="pr-chip" data-preset="this_year">Năm nay</button><button class="pr-chip" data-preset="last_year">Năm trước</button></div>
    </div>
</div>

<div id="prRangePop" class="pr-pop pr-range">
    <div id="prRangeHead" class="pr-range-head"></div>
    <div class="pr-cal-wrap"><div id="prCal1"></div><div id="prCal2"></div></div>
    <div class="pr-range-foot"><button id="prToday" class="pr-link" type="button">Hôm nay</button><div><button id="prCancelRange" type="button">Bỏ qua</button><button id="prApplyRange" class="primary" type="button">Tạo báo cáo</button></div></div>
</div>

<div id="prCategoryPop" class="pr-pop pr-category">
    <div class="pr-cat-head">Nhóm hàng</div>
    <div class="pr-cat-search"><svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg><input id="prCategorySearch" placeholder="Tìm kiếm"></div>
    <div id="prCategoryList" class="pr-cat-list"></div>
    <div class="pr-cat-foot"><button id="prSelectAllCat" class="pr-link" type="button">Chọn tất cả</button><button id="prApplyCat" class="pr-primary" type="button">Áp dụng</button></div>
</div>

<script>
(() => {
    const $ = s => document.querySelector(s);
    const $$ = s => Array.from(document.querySelectorAll(s));
    const categories = @json($categories);
    const routes = {
        data: @json(route('admin.reports.products.data')),
        export: @json(route('admin.reports.products.export')),
    };

    const state = {
        view: 'chart', orientation: 'vertical', interest: 'sales',
        dateMode: 'preset', preset: 'this_week', from: '', to: '',
        product: '', productType: '', categoryIds: [],
        merge: false, groupCategory: false,
        selectedStart: new Date(), selectedEnd: new Date(), calendarMonth: new Date(new Date().getFullYear(), new Date().getMonth(), 1),
    };

    let openPopup = null;
    let debounceTimer = null;

    function esc(v){return String(v ?? '').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]))}
    function money(v){return Number(v||0).toLocaleString('vi-VN')}
    function number(v){return Number(v||0).toLocaleString('vi-VN')}
    function format(v,t){return t==='money'?money(v):t==='number'?number(v):esc(v)}
    function ymd(d){return `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`}
    function dmy(d){return `${String(d.getDate()).padStart(2,'0')}/${String(d.getMonth()+1).padStart(2,'0')}/${d.getFullYear()}`}

    function params(){
        const p = new URLSearchParams({
            view:state.view,orientation:state.orientation,interest:state.interest,date_mode:state.dateMode,preset:state.preset,
            from:state.from,to:state.to,product:state.product,product_type:state.productType,
            category_ids:state.categoryIds.join(','),merge_same_type:state.merge?'1':'0',group_by_category:state.groupCategory?'1':'0'
        });
        return p;
    }

    function position(pop, anchor, width){
        const r = anchor.getBoundingClientRect();
        const left = Math.min(r.left, window.innerWidth-width-16);
        const top = Math.min(r.bottom+6, window.innerHeight-pop.offsetHeight-16);
        pop.style.left = Math.max(12,left)+'px'; pop.style.top = Math.max(12,top)+'px';
    }
    function closeAll(){ $$('.pr-pop.show').forEach(x=>x.classList.remove('show')); openPopup=null }
    function togglePop(key,pop,anchor,width){
        if(openPopup===key){closeAll();return}
        closeAll(); openPopup=key; pop.classList.add('show'); requestAnimationFrame(()=>position(pop,anchor,width));
    }

    function presetLabel(key){return ({today:'Hôm nay',yesterday:'Hôm qua',this_week:'Tuần này',last_week:'Tuần trước',last_7_days:'7 ngày qua',this_month:'Tháng này',last_month:'Tháng trước',last_30_days:'30 ngày qua',this_quarter:'Quý này',last_quarter:'Quý trước',this_year:'Năm nay',last_year:'Năm trước'})[key]||'Tuần này'}

    function renderChart(data){
        const wrap=$('#prChartWrap');
        if(!data.charts?.length){wrap.innerHTML='<div class="pr-empty">Không có dữ liệu phù hợp</div>';return}
        wrap.innerHTML=data.charts.map(chart=>{
            const max=Math.max(...chart.values,1);
            const rows=chart.labels.map((label,i)=>`<div class="pr-chart-row"><div class="pr-chart-name" title="${esc(label)}">${esc(label)}</div><div class="pr-chart-bar-track"><div class="pr-chart-bar" style="width:${Math.max(1,(Number(chart.values[i]||0)/max)*100)}%"></div></div><div class="pr-chart-value">${chart.format==='money'?money(chart.values[i]):number(chart.values[i])}</div></div>`).join('');
            return `<div class="pr-chart-card"><div class="pr-chart-title">${esc(chart.title)}</div><div class="pr-chart">${rows||'<div class="pr-empty">Không có dữ liệu phù hợp</div>'}</div></div>`
        }).join('')
    }

    function renderReport(data){
        $('#prCreated').textContent='Ngày lập: '+data.generated_at;
        $('#prReportTitle').textContent=data.title;
        $('#prReportSub').innerHTML=`${esc(data.range_label)}<br>Chi nhánh: ${esc(data.branch)}<br>Bảng giá: Tất cả`;
        $('#prNote').textContent=data.note||'';
        $('#prPaper').className='pr-paper '+state.orientation;
        $('#prHead').innerHTML='<tr>'+data.columns.map(c=>`<th>${esc(c.label)}</th>`).join('')+'</tr>';
        let body='';
        if(data.summary&&Object.keys(data.summary).length){body+=`<tr class="pr-summary">${data.columns.map(c=>`<td>${format(data.summary[c.key],c.type)}</td>`).join('')}</tr>`}
        body+=data.rows.length?data.rows.map(r=>`<tr>${data.columns.map(c=>`<td>${format(r[c.key],c.type)}</td>`).join('')}</tr>`).join(''):`<tr><td colspan="${data.columns.length}" class="pr-empty">Báo cáo không có dữ liệu</td></tr>`;
        $('#prBody').innerHTML=body;
    }

    async function load(){
        try{
            const res=await fetch(routes.data+'?'+params().toString(),{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
            const data=await res.json();
            renderChart(data); renderReport(data);
        }catch(e){
            $('#prChartWrap').innerHTML='<div class="pr-empty">Không tải được dữ liệu báo cáo</div>';
        }
    }

    function setView(v){
        state.view=v; $$('.pr-pill').forEach(b=>b.classList.toggle('active',b.dataset.view===v));
        $('#prOrientation').style.display=v==='report'?'block':'none';
        $('#prChartWrap').style.display=v==='chart'?'block':'none'; $('#prReportWrap').style.display=v==='report'?'block':'none';
        $('#prMain').className='pr-main '+(v==='report'?'report-mode':'chart-mode'); load();
    }

    function renderCalendar(container,month){
        const names=['T2','T3','T4','T5','T6','T7','CN'];
        const first=new Date(month.getFullYear(),month.getMonth(),1); const start=(first.getDay()+6)%7;
        const daysIn=new Date(month.getFullYear(),month.getMonth()+1,0).getDate(); const prevDays=new Date(month.getFullYear(),month.getMonth(),0).getDate();
        let cells='';
        for(let i=0;i<42;i++){
            let d,muted=false;
            if(i<start){d=new Date(month.getFullYear(),month.getMonth()-1,prevDays-start+i+1);muted=true}
            else if(i>=start+daysIn){d=new Date(month.getFullYear(),month.getMonth()+1,i-start-daysIn+1);muted=true}
            else d=new Date(month.getFullYear(),month.getMonth(),i-start+1);
            const selected=ymd(d)===ymd(state.selectedStart)||ymd(d)===ymd(state.selectedEnd);
            cells+=`<button type="button" class="pr-day ${muted?'muted':''} ${selected?'selected':''}" data-date="${ymd(d)}">${d.getDate()}</button>`;
        }
        container.innerHTML=`<div class="pr-cal-head"><button type="button" data-prev>‹</button><strong>Tháng ${month.getMonth()+1} ${month.getFullYear()}</strong><button type="button" data-next>›</button></div><div class="pr-week">${names.map(x=>`<span>${x}</span>`).join('')}</div><div class="pr-days">${cells}</div>`;
    }
    function renderCalendars(){
        renderCalendar($('#prCal1'),state.calendarMonth); renderCalendar($('#prCal2'),new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()+1,1));
        $('#prRangeHead').textContent=`Từ ngày: ${dmy(state.selectedStart)} - Đến ngày: ${dmy(state.selectedEnd)}`;
        $$('#prRangePop [data-date]').forEach(btn=>btn.onclick=()=>{
            const d=new Date(btn.dataset.date+'T00:00:00');
            if(!state._pickStart){state.selectedStart=d;state.selectedEnd=d;state._pickStart=true}else{state.selectedEnd=d;if(state.selectedEnd<state.selectedStart)[state.selectedStart,state.selectedEnd]=[state.selectedEnd,state.selectedStart];state._pickStart=false}
            renderCalendars();
        });
        $$('#prRangePop [data-prev]').forEach(b=>b.onclick=()=>{state.calendarMonth=new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()-1,1);renderCalendars()});
        $$('#prRangePop [data-next]').forEach(b=>b.onclick=()=>{state.calendarMonth=new Date(state.calendarMonth.getFullYear(),state.calendarMonth.getMonth()+1,1);renderCalendars()});
    }

    function renderCategories(filter=''){
        const chosen=new Set(state.categoryIds.map(String));
        const list=categories.filter(c=>c.name.toLowerCase().includes(filter.toLowerCase()));
        $('#prCategoryList').innerHTML=list.map(c=>`<label class="pr-cat-item"><input type="checkbox" class="pr-check" value="${c.id}" ${chosen.has(String(c.id))?'checked':''}><span>${esc(c.name)} (${c.count})</span></label>`).join('')||'<div class="pr-empty">Không có nhóm hàng</div>';
    }

    $$('.pr-pill').forEach(b=>b.onclick=()=>setView(b.dataset.view));
    $('#prOrientation').onchange=e=>{state.orientation=e.target.value;load()};
    $('#prInterest').onchange=e=>{state.interest=e.target.value;load()};
    $('#prMerge').onchange=e=>{state.merge=e.target.checked;load()};
    $('#prGroupCategory').onchange=e=>{state.groupCategory=e.target.checked;load()};
    $('#prType').onchange=e=>{state.productType=e.target.value;load()};
    $('#prProduct').oninput=e=>{state.product=e.target.value;clearTimeout(debounceTimer);debounceTimer=setTimeout(load,350)};
    $('#prPresetBtn').onclick=e=>{togglePop('preset',$('#prPresetPop'),e.currentTarget,710)};
    $('#prCustomBtn').onclick=e=>{renderCalendars();togglePop('range',$('#prRangePop'),e.currentTarget,610)};
    $$('#prPresetPop [data-preset]').forEach(b=>b.onclick=()=>{state.dateMode='preset';state.preset=b.dataset.preset;$('#prPresetRadio').checked=true;$('#prPresetBtn span').textContent=presetLabel(state.preset);$$('#prPresetPop .pr-chip').forEach(x=>x.classList.toggle('active',x===b));closeAll();load()});
    $('#prToday').onclick=()=>{state.selectedStart=new Date();state.selectedEnd=new Date();renderCalendars()};
    $('#prCancelRange').onclick=closeAll;
    $('#prApplyRange').onclick=()=>{state.dateMode='custom';state.from=ymd(state.selectedStart);state.to=ymd(state.selectedEnd);$('#prCustomRadio').checked=true;$('#prCustomBtn span').textContent=`${dmy(state.selectedStart)} - ${dmy(state.selectedEnd)}`;closeAll();load()};
    $('#prPresetRadio').onchange=()=>{state.dateMode='preset';load()}; $('#prCustomRadio').onchange=()=>{state.dateMode='custom';renderCalendars()};
    $('#prCategoryBtn').onclick=e=>{renderCategories();togglePop('category',$('#prCategoryPop'),e.currentTarget,390)};
    $('#prCategorySearch').oninput=e=>renderCategories(e.target.value);
    $('#prSelectAllCat').onclick=()=>{$$('#prCategoryList input').forEach(x=>x.checked=true)};
    $('#prApplyCat').onclick=()=>{state.categoryIds=$$('#prCategoryList input:checked').map(x=>Number(x.value));$('#prCategoryBtn span').textContent=state.categoryIds.length?`Đã chọn ${state.categoryIds.length} nhóm`:'Chọn nhóm hàng';closeAll();load()};
    $('#prExport').onclick=()=>{window.location.href=routes.export+'?'+params().toString()};
    document.addEventListener('click',e=>{if(!e.target.closest('.pr-pop')&&!e.target.closest('#prPresetBtn')&&!e.target.closest('#prCustomBtn')&&!e.target.closest('#prCategoryBtn'))closeAll()});
    window.addEventListener('resize',closeAll);

    load();
})();
</script>

{{-- PRODUCT_REPORT_GROUP_CHECKBOX_TOGGLE_V2 --}}
<script src="{{ asset('assets/admin/reports/products/index-script-1.js') }}?v=1"></script>

@endsection
