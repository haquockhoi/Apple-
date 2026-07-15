// Tách thủ công từ resources/views/admin/reports/products.blade.php - script 1
const __apple_cfg_admin_reports_products_blade_php_1 = (() => {
    try {
        return JSON.parse(document.currentScript?.dataset.config || '{}');
    } catch (error) {
        console.error('Không đọc được cấu hình JavaScript: admin/reports/products.blade.php#1', error);
        return {};
    }
})();

(() => {
    const $ = s => document.querySelector(s);
    const $$ = s => Array.from(document.querySelectorAll(s));
    const categories = __apple_cfg_admin_reports_products_blade_php_1.e0;
    const routes = {
        data: __apple_cfg_admin_reports_products_blade_php_1.e1,
        export: __apple_cfg_admin_reports_products_blade_php_1.e2,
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

        if(!data.charts?.length){
            wrap.innerHTML='<div class="pr-empty">Không có dữ liệu phù hợp</div>';
            return;
        }

        const niceAxisMax=(rawValue,format)=>{
            const value=Math.max(0,Number(rawValue||0));

            if(value<=0){
                return format==='money'?1000000:1;
            }

            if(format!=='money'){
                return Math.max(1,Math.ceil(value));
            }

            const power=Math.pow(
                10,
                Math.floor(Math.log10(value))
            );

            const normalized=value/power;

            if(normalized<=1){
                return 1*power;
            }

            if(normalized<=2){
                return 2*power;
            }

            if(normalized<=5){
                return 5*power;
            }

            return 10*power;
        };

        const axisLabel=(value,format)=>{
            const amount=Number(value||0);

            if(format!=='money'){
                return number(amount);
            }

            if(amount>=1000000000){
                const scaled=amount/1000000000;

                return `${Number.isInteger(scaled)
                    ? scaled
                    : scaled.toFixed(1)} tỷ`;
            }

            if(amount>=1000000){
                const scaled=amount/1000000;

                return `${Number.isInteger(scaled)
                    ? scaled
                    : scaled.toFixed(1)} tr`;
            }

            if(amount>=1000){
                const scaled=amount/1000;

                return `${Number.isInteger(scaled)
                    ? scaled
                    : scaled.toFixed(1)} nghìn`;
            }

            return money(amount);
        };

        wrap.innerHTML=data.charts.map(chart=>{
            const values=(chart.values||[])
                .map(value=>Number(value||0));

            const rawMax=Math.max(...values,0);
            const axisMax=niceAxisMax(rawMax,chart.format);
            const axisMaxText=axisLabel(
                axisMax,
                chart.format
            );

            const rows=(chart.labels||[]).map((label,index)=>{
                const value=Number(values[index]||0);

                const percent=Math.max(
                    value>0?1:0,
                    Math.min(100,(value/axisMax)*100)
                );

                const valueText=chart.format==='money'
                    ? money(value)
                    : number(value);

                return `<div class="pr-kv5-row">
                    <div
                        class="pr-kv5-name"
                        title="${esc(label)}"
                    >
                        ${esc(label)}
                    </div>

                    <div class="pr-kv5-plot">
                        <div
                            class="pr-kv5-bar"
                            style="width:${percent}%"
                        ></div>

                        <span class="pr-kv5-value">
                            ${valueText}
                        </span>
                    </div>
                </div>`;
            }).join('');

            return `<section class="pr-kv5-card">
                <div class="pr-kv5-title">
                    ${esc(chart.title)}
                </div>

                <div class="pr-kv5-frame">
                    <div class="pr-kv5-body">
                        ${rows}
                    </div>

                    <span class="pr-kv5-axis pr-kv5-axis-zero">
                        0
                    </span>

                    <span class="pr-kv5-axis pr-kv5-axis-max">
                        ${esc(axisMaxText)}
                    </span>
                </div>
            </section>`;
        }).join('');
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
