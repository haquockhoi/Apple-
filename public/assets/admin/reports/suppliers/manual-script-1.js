// Tách thủ công từ resources/views/admin/reports/suppliers.blade.php - script 1
const __apple_cfg_admin_reports_suppliers_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/suppliers.blade.php#1', error);
        return {};
    }
})();

(() => {
    const DATA_URL = __apple_cfg_admin_reports_suppliers_blade_php_1.e0;
    const EXPORT_URL = __apple_cfg_admin_reports_suppliers_blade_php_1.e1;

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
