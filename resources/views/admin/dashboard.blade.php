@extends('layouts.admin')

@section('title', 'Tổng quan | Apple Admin')
@section('page-title', 'Tổng quan')

@section('content')
<style>
.kvdb{max-width:1460px;margin:auto;padding:24px 24px 44px;color:#1f2937;font-family:Arial,sans-serif}.kvdb *{box-sizing:border-box}.kvdb-grid{display:grid;grid-template-columns:minmax(0,1fr) 350px;gap:18px;align-items:stretch}.kvdb-card{background:#fff;border:1px solid #e4eaf1;border-radius:11px}.kvdb-pad{padding:20px 22px}.kvdb-title{font-size:16px;font-weight:700;margin:0;color:#172033}.kvdb-summary{display:grid;grid-template-columns:repeat(3,1fr);margin-top:20px}.kvdb-stat{padding:8px 30px;border-right:1px solid #e8edf3}.kvdb-stat:first-child{padding-left:0}.kvdb-stat:last-child{border-right:0}.kvdb-label{font-size:13px;color:#607084;margin-bottom:7px}.kvdb-value{font-size:25px;font-weight:700;color:#111827}.kvdb-note{font-size:12px;color:#8795a6;margin-top:6px}.kvdb-note.pos{color:#0f9f4f}.kvdb-note.neg{color:#e5484d}.kvdb-head{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}.kvdb-number{background:#eef5ff;color:#0d75ed;padding:5px 10px;border-radius:7px;font-weight:700;font-size:15px}.kvdb-select{height:34px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;padding:0 32px 0 11px;font-size:13px}.kvdb-tabs{display:flex;gap:25px}.kvdb-tab{border:0;background:transparent;padding:10px 2px;color:#667587;border-bottom:2px solid transparent;cursor:pointer;font-size:13px}.kvdb-tab.active{color:#0d75ed;border-bottom-color:#0d75ed;font-weight:600}.kvdb-main-chart{height:360px;border-top:1px solid #edf1f5;position:relative}.kvdb-main-chart canvas,.kvdb-mini canvas{width:100%;height:100%;display:block}.kvdb-two{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.kvdb-mini{height:360px;position:relative}.kvdb-empty{position:absolute;inset:0;display:none;align-items:center;justify-content:center;text-align:center;color:#8996a7;font-size:13px;padding:24px}.kvdb-store{display:grid;grid-template-columns:repeat(4,1fr);margin-top:16px}.kvdb-store>div{padding:8px 24px;border-right:1px solid #e8edf3}.kvdb-store>div:first-child{padding-left:0}.kvdb-store>div:last-child{border:0}.kvdb-store strong{display:block;font-size:22px;margin-top:7px}.kvdb-side{position:relative;top:auto;overflow:hidden;height:100%;min-height:100%;align-self:stretch;display:flex;flex-direction:column}.kvdb-side-head{padding:20px 18px;border-bottom:1px solid #e8edf3}.kvdb-activity{flex:1;min-height:0;max-height:none;overflow-y:auto;overflow-x:hidden}.kvdb-act{display:grid;grid-template-columns:32px 1fr;gap:12px;padding:13px 17px}.kvdb-act:hover{background:#f8fbff}.kvdb-dot{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;background:#f3f6f9;border:1px solid #dce4ed}.kvdb-dot svg{width:16px}.kvdb-act-main{font-size:13px;line-height:1.5;color:#48576a}.kvdb-user,.kvdb-action{color:#0d75ed;font-weight:600}.kvdb-time{font-size:12px;color:#98a4b2;margin-top:4px}.kvdb-load{position:fixed;inset:0;z-index:10050;display:none;align-items:center;justify-content:center;background:rgba(255,255,255,.58)}.kvdb-load.show{display:flex}.kvdb-spin{width:46px;height:46px;border:4px solid #dcecff;border-top-color:#0d75ed;border-radius:50%;animation:spin .7s linear infinite}@keyframes spin{to{transform:rotate(360deg)}}@media(max-width:1250px){.kvdb-grid{grid-template-columns:1fr}.kvdb-side{position:static;height:auto;min-height:0;display:block}}@media(max-width:900px){.kvdb-summary,.kvdb-store,.kvdb-two{grid-template-columns:1fr}.kvdb-stat,.kvdb-store>div{border-right:0;border-bottom:1px solid #e8edf3;padding:12px 0}.kvdb-head{align-items:flex-start;flex-direction:column}}

/* DASHBOARD_ACTIVITY_SCROLL_FIX */
.kvdb-side {
    position: sticky !important;
    top: 14px !important;
    align-self: start !important;
    display: flex !important;
    flex-direction: column !important;
    height: var(--kvdb-activity-height, 650px) !important;
    min-height: 420px !important;
    max-height: var(--kvdb-activity-height, 650px) !important;
    overflow: hidden !important;
}

.kvdb-activity {
    flex: 1 1 auto !important;
    min-height: 0 !important;
    max-height: none !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    scrollbar-gutter: stable;
}

.kvdb-activity::-webkit-scrollbar {
    width: 8px;
}

.kvdb-activity::-webkit-scrollbar-track {
    background: #f1f4f8;
    border-radius: 8px;
}

.kvdb-activity::-webkit-scrollbar-thumb {
    background: #aeb8c5;
    border-radius: 8px;
    border: 2px solid #f1f4f8;
}

.kvdb-activity::-webkit-scrollbar-thumb:hover {
    background: #8794a5;
}

@media (max-width: 1250px) {
    .kvdb-side {
        position: static !important;
        height: auto !important;
        min-height: 0 !important;
        max-height: none !important;
    }

    .kvdb-activity {
        max-height: 520px !important;
    }
}


/* KVDB_CHART_TOOLTIP */
.kvdb-tooltip {
    position: fixed;
    z-index: 12000;
    display: none;
    min-width: 175px;
    max-width: 290px;
    padding: 10px 12px;
    color: #ffffff;
    background: #24364b;
    border-radius: 7px;
    box-shadow: 0 7px 22px rgba(15, 23, 42, .28);
    font-size: 12px;
    line-height: 1.5;
    pointer-events: none;
}

.kvdb-tooltip.show {
    display: block;
}

.kvdb-tooltip-title {
    display: block;
    margin-bottom: 4px;
    font-size: 13px;
    font-weight: 700;
    color: #ffffff;
}

.kvdb-tooltip-row {
    display: flex;
    justify-content: space-between;
    gap: 18px;
    white-space: nowrap;
}

.kvdb-tooltip-label {
    color: #cbd7e5;
}

.kvdb-tooltip-value {
    color: #ffffff;
    font-weight: 700;
}

</style>

<div class="kvdb">
    <div class="kvdb-grid">
        <main>
            <section class="kvdb-card kvdb-pad" style="margin-bottom:14px">
                <h2 class="kvdb-title">Kết quả bán hàng hôm nay</h2>
                <div class="kvdb-summary">
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Doanh thu</div>
                        <div class="kvdb-value" id="sumRevenue">0</div>
                    </div>
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Đơn hoàn thành</div>
                        <div class="kvdb-value" id="sumOrders">0</div>
                        <div class="kvdb-note">Hôm nay</div>
                    </div>
                    <div class="kvdb-stat">
                        <div class="kvdb-label">Doanh thu thuần</div>
                        <div class="kvdb-value" id="sumNet">0</div>
                        <div class="kvdb-note" id="sumCompare">0% so với hôm qua</div>
                    </div>
                </div>
            </section>

            <section class="kvdb-card kvdb-pad" style="margin-bottom:14px">
                <div class="kvdb-head">
                    <div style="display:flex;align-items:center;gap:9px">
                        <h2 class="kvdb-title">Doanh thu thuần</h2>
                        <span class="kvdb-number" id="chartTotal">0</span>
                    </div>
                    <select class="kvdb-select" id="mainPeriod">
                        <option value="today">Hôm nay</option>
                        <option value="yesterday">Hôm qua</option>
                        <option value="7days">7 ngày qua</option>
                        <option value="this_month" selected>Tháng này</option>
                        <option value="last_month">Tháng trước</option>
                    </select>
                </div>
                <div class="kvdb-tabs">
                    <button class="kvdb-tab active" data-group="day">Theo ngày</button>
                    <button class="kvdb-tab" data-group="hour">Theo giờ</button>
                    <button class="kvdb-tab" data-group="weekday">Theo thứ</button>
                </div>
                <div class="kvdb-main-chart">
                    <canvas id="salesChart"></canvas>
                    <div class="kvdb-empty" id="salesEmpty">Chưa có dữ liệu bán hàng trong thời gian đã chọn</div>
                </div>
            </section>

            <div class="kvdb-two">
                <section class="kvdb-card kvdb-pad">
                    <div class="kvdb-head">
                        <h2 class="kvdb-title">Top 10 hàng bán chạy</h2>
                        <div style="display:flex;gap:7px;flex-wrap:wrap">
                            <select class="kvdb-select" id="productMetric">
                                <option value="revenue">Theo doanh thu thuần</option>
                                <option value="quantity">Theo số lượng</option>
                            </select>
                            <select class="kvdb-select" id="productPeriod">
                                <option value="today">Hôm nay</option>
                                <option value="yesterday">Hôm qua</option>
                                <option value="7days">7 ngày qua</option>
                                <option value="this_month" selected>Tháng này</option>
                                <option value="last_month">Tháng trước</option>
                            </select>
                        </div>
                    </div>
                    <div class="kvdb-mini">
                        <canvas id="productChart"></canvas>
                        <div class="kvdb-empty" id="productEmpty">Chưa có dữ liệu bán hàng trong thời gian đã chọn</div>
                    </div>
                </section>

                <section class="kvdb-card kvdb-pad">
                    <div class="kvdb-head">
                        <h2 class="kvdb-title">Top 10 khách mua nhiều nhất</h2>
                        <select class="kvdb-select" id="customerPeriod">
                            <option value="today">Hôm nay</option>
                            <option value="yesterday">Hôm qua</option>
                            <option value="7days">7 ngày qua</option>
                            <option value="this_month" selected>Tháng này</option>
                            <option value="last_month">Tháng trước</option>
                        </select>
                    </div>
                    <div class="kvdb-mini">
                        <canvas id="customerChart"></canvas>
                        <div class="kvdb-empty" id="customerEmpty">Chưa có dữ liệu khách hàng trong thời gian đã chọn</div>
                    </div>
                </section>
            </div>

            <section class="kvdb-card kvdb-pad" style="margin-top:14px">
                <h2 class="kvdb-title">Tình hình cửa hàng</h2>
                <div class="kvdb-store">
                    <div><span class="kvdb-label">Sản phẩm đang bán</span><strong id="storeProducts">0</strong></div>
                    <div><span class="kvdb-label">Sản phẩm tồn kho</span><strong id="storeStock">0</strong></div>
                    <div><span class="kvdb-label">Sản phẩm sắp hết</span><strong id="storeLow">0</strong></div>
                    <div><span class="kvdb-label">Tổng khách hàng</span><strong id="storeCustomers">0</strong></div>
                </div>
            </section>
        </main>

        <aside class="kvdb-card kvdb-side">
            <div class="kvdb-side-head"><h2 class="kvdb-title">Hoạt động gần đây</h2></div>
            <div class="kvdb-activity" id="activityList"></div>
        </aside>
    </div>
</div>


<div class="kvdb-tooltip" id="dashboardChartTooltip"></div>

<div class="kvdb-load" id="dashboardLoading"><div class="kvdb-spin"></div></div>

<script>
(() => {
'use strict';

const API = @json(route('admin.dashboard.data'));
const S = {mainPeriod:'this_month',group:'day',productPeriod:'this_month',metric:'revenue',customerPeriod:'this_month',chart:null,products:[],customers:[],activities:[],loading:0,salesHits:[],productHits:[],customerHits:[]};
const $ = s => document.querySelector(s);
const D = {
 load:$('#dashboardLoading'), sumRevenue:$('#sumRevenue'), sumOrders:$('#sumOrders'), sumNet:$('#sumNet'), sumCompare:$('#sumCompare'),
 chartTotal:$('#chartTotal'), sales:$('#salesChart'), salesEmpty:$('#salesEmpty'), product:$('#productChart'), productEmpty:$('#productEmpty'),
 customer:$('#customerChart'), customerEmpty:$('#customerEmpty'), activity:$('#activityList'), storeProducts:$('#storeProducts'),
 storeStock:$('#storeStock'), storeLow:$('#storeLow'), storeCustomers:$('#storeCustomers'),
 mainPeriod:$('#mainPeriod'), productPeriod:$('#productPeriod'), productMetric:$('#productMetric'), customerPeriod:$('#customerPeriod')
};

const lang = () => window.AppI18n?.locale === 'en' ? 'en' : 'vi';
const locale = () => lang()==='en' ? 'en-US' : 'vi-VN';
const num = v => new Intl.NumberFormat(locale(),{maximumFractionDigits:0}).format(Number(v||0));
const compact = v => {
 const n=Number(v||0),a=Math.abs(n),e=lang()==='en';
 if(a>=1e9)return `${(n/1e9).toFixed(a>=1e10?0:1)} ${e?'B':'tỷ'}`;
 if(a>=1e6)return `${(n/1e6).toFixed(a>=1e7?0:1)} ${e?'M':'tr'}`;
 if(a>=1e3)return `${(n/1e3).toFixed(a>=1e4?0:1)} ${e?'K':'nghìn'}`;
 return new Intl.NumberFormat(locale(),{maximumFractionDigits:1}).format(n);
};
const esc = v => String(v??'').replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;').replaceAll("'",'&#039;');

function loading(on){S.loading=Math.max(0,S.loading+(on?1:-1));D.load.classList.toggle('show',S.loading>0)}
async function get(params){
 const u=new URL(API,location.origin);Object.entries(params).forEach(([k,v])=>u.searchParams.set(k,v));
 loading(true);
 try{
  const r=await fetch(u,{headers:{Accept:'application/json','X-Requested-With':'XMLHttpRequest'}});
  const j=await r.json();if(!r.ok||j.ok===false)throw new Error(j.message||'Load failed');return j;
 }finally{loading(false)}
}

function summary(a,m){
 D.sumRevenue.textContent=num(a?.revenue);D.sumOrders.textContent=num(a?.completed_orders);D.sumNet.textContent=num(a?.net_revenue);
 const p=Number(a?.comparison_percent||0);
 D.sumCompare.textContent=lang()==='en'?`${p>0?'+':''}${p}% compared with yesterday`:`${p>0?'+':''}${p}% so với hôm qua`;
 D.sumCompare.classList.toggle('pos',p>=0);D.sumCompare.classList.toggle('neg',p<0);
 D.storeProducts.textContent=num(m?.products);D.storeStock.textContent=num(m?.stock_quantity);D.storeLow.textContent=num(m?.low_stock);D.storeCustomers.textContent=num(m?.customers);
}

function canvas(c,h){const r=Math.max(1,devicePixelRatio||1),w=Math.max(300,c.getBoundingClientRect().width);c.width=w*r;c.height=h*r;const x=c.getContext('2d');x.setTransform(r,0,0,r,0,0);return{x,w,h}}
function vertical(data){
 S.chart=data;S.salesHits=[];const pts=data?.points||[],has=pts.some(p=>Number(p.value)>0);D.salesEmpty.style.display=has?'none':'flex';D.chartTotal.textContent=num(data?.total||0);
 const {x,w,h}=canvas(D.sales,315);x.clearRect(0,0,w,h);if(!pts.length)return;
 const p={t:16,r:10,b:44,l:54},pw=w-p.l-p.r,ph=h-p.t-p.b,max=Math.max(...pts.map(i=>Number(i.value||0)),1);
 x.font='11px Arial';x.textBaseline='middle';
 for(let i=0;i<=5;i++){const y=p.t+ph/5*i,v=max-max/5*i;x.strokeStyle='#e7edf4';x.beginPath();x.moveTo(p.l,y);x.lineTo(w-p.r,y);x.stroke();x.fillStyle='#78879a';x.textAlign='right';x.fillText(compact(v),p.l-8,y)}
 const slot=pw/pts.length,bw=Math.max(5,Math.min(24,slot*.58));
 pts.forEach((q,i)=>{const label=lang()==='en'?q.label_en:q.label_vi,v=Number(q.value||0),bh=v/max*ph,xx=p.l+slot*i+(slot-bw)/2,yy=p.t+ph-bh;x.fillStyle='#0d75ed';x.fillRect(xx,yy,bw,bh);if(v>0){S.salesHits.push({x:xx,y:yy,w:bw,h:Math.max(bh,5),label:label,value:v,point:q})}if(i%(pts.length>20?Math.ceil(pts.length/15):1)===0||i===pts.length-1){x.fillStyle='#64748b';x.textAlign='center';x.textBaseline='top';x.fillText(label,xx+bw/2,p.t+ph+8);x.textBaseline='middle'}});
}

function cut(x,s,m){let v=String(s||'');while(v.length>3&&x.measureText(v+'…').width>m)v=v.slice(0,-1);return v+(v===String(s||'')?'':'…')}
function horizontal(c,rows,empty,fmt,hitKey){S[hitKey]=[];
 empty.style.display=rows.some(r=>Number(r.value)>0)?'none':'flex';const {x,w,h}=canvas(c,326);x.clearRect(0,0,w,h);if(!rows.length)return;
 const p={t:10,r:48,b:22,l:Math.min(178,Math.max(118,w*.34))},pw=w-p.l-p.r,rh=(h-p.t-p.b)/rows.length,max=Math.max(...rows.map(r=>Number(r.value||0)),1);x.font='11px Arial';
 rows.forEach((r,i)=>{const cy=p.t+rh*i+rh/2,bh=Math.min(25,rh*.58),bw=Number(r.value||0)/max*pw;x.fillStyle='#64748b';x.textAlign='left';x.textBaseline='middle';x.fillText(cut(x,r.name,p.l-18),5,cy);x.fillStyle='#0d75ed';x.fillRect(p.l,cy-bh/2,bw,bh);if(Number(r.value||0)>0){S[hitKey].push({x:p.l,y:cy-bh/2,w:Math.max(bw,5),h:bh,row:r})}x.fillStyle='#526175';x.fillText(fmt(r.value),Math.min(w-p.r+5,p.l+bw+6),cy)});
}

function products(rows){S.products=rows||[];horizontal(D.product,S.products,D.productEmpty,S.metric==='quantity'?v=>new Intl.NumberFormat(locale(),{maximumFractionDigits:2}).format(Number(v||0)):compact,'productHits')}
function customers(rows){S.customers=rows||[];horizontal(D.customer,S.customers,D.customerEmpty,compact,'customerHits')}
function icon(t){return t==='purchase'?'<svg viewBox="0 0 24 24" fill="none"><path d="M7 4h10v3H7zM5 9h14v10H5z" stroke="currentColor" stroke-width="1.7"/></svg>':t==='purchase_return'?'<svg viewBox="0 0 24 24" fill="none"><path d="M5 8h12a3 3 0 0 1 3 3v5M8 5 5 8l3 3" stroke="currentColor" stroke-width="1.8"/></svg>':'<svg viewBox="0 0 24 24" fill="none"><path d="M6 8h12l-1 11H7L6 8ZM9 9V6a3 3 0 0 1 6 0v3" stroke="currentColor" stroke-width="1.7"/></svg>'}
function activities(rows){
 S.activities=rows||[];if(!S.activities.length){D.activity.innerHTML=`<div style="padding:34px 20px;text-align:center;color:#8a97a7;font-size:13px">${lang()==='en'?'No recent activity':'Không có hoạt động gần đây'}</div>`;return}
 D.activity.innerHTML=S.activities.map(a=>`<div class="kvdb-act"><div class="kvdb-dot">${icon(a.type)}</div><div class="kvdb-act-main"><span class="kvdb-user">${esc(a.user_name)}</span> <span class="kvdb-action">${esc(lang()==='en'?a.action_en:a.action_vi)}</span> ${lang()==='en'?'with a value of':'với giá trị'} <strong>${num(a.amount)}</strong><div class="kvdb-time">${esc(lang()==='en'?a.time_en:a.time_vi)}</div></div></div>`).join('');
}

async function all(){const d=await get({section:'all',period:S.mainPeriod,group_by:S.group,metric:S.metric});summary(d.summary,d.store_metrics);vertical(d.chart);products(d.top_products);customers(d.top_customers);activities(d.recent_activities)}
async function chart(){const d=await get({section:'chart',period:S.mainPeriod,group_by:S.group});vertical(d.chart)}
async function prod(){const d=await get({section:'products',period:S.productPeriod,metric:S.metric});products(d.top_products)}
async function cust(){const d=await get({section:'customers',period:S.customerPeriod});customers(d.top_customers)}
const fail=e=>{console.error(e);alert(lang()==='en'?'Unable to load dashboard data.':'Không tải được dữ liệu tổng quan.')};

D.mainPeriod.onchange=()=>{S.mainPeriod=D.mainPeriod.value;chart().catch(fail)};
D.productPeriod.onchange=()=>{S.productPeriod=D.productPeriod.value;prod().catch(fail)};
D.productMetric.onchange=()=>{S.metric=D.productMetric.value;prod().catch(fail)};
D.customerPeriod.onchange=()=>{S.customerPeriod=D.customerPeriod.value;cust().catch(fail)};
document.querySelectorAll('.kvdb-tab').forEach(b=>b.onclick=()=>{document.querySelectorAll('.kvdb-tab').forEach(x=>x.classList.toggle('active',x===b));S.group=b.dataset.group;chart().catch(fail)});
let rt;addEventListener('resize',()=>{clearTimeout(rt);rt=setTimeout(()=>{if(S.chart)vertical(S.chart);products(S.products);customers(S.customers)},120)});
addEventListener('apple:locale-changed',()=>{if(S.chart)vertical(S.chart);products(S.products);customers(S.customers);activities(S.activities)});

/* KVDB_CANVAS_HOVER_TOOLTIPS */
const dashboardTooltip = $('#dashboardChartTooltip');

function hideDashboardTooltip() {
    dashboardTooltip.classList.remove('show');
}

function positionDashboardTooltip(event) {
    const margin = 14;
    const rect = dashboardTooltip.getBoundingClientRect();

    let left = event.clientX + margin;
    let top = event.clientY + margin;

    if (left + rect.width > window.innerWidth - 10) {
        left = event.clientX - rect.width - margin;
    }

    if (top + rect.height > window.innerHeight - 10) {
        top = event.clientY - rect.height - margin;
    }

    dashboardTooltip.style.left = `${Math.max(8, left)}px`;
    dashboardTooltip.style.top = `${Math.max(8, top)}px`;
}

function dashboardTooltipRow(label, value) {
    return `
        <div class="kvdb-tooltip-row">
            <span class="kvdb-tooltip-label">${esc(label)}</span>
            <span class="kvdb-tooltip-value">${esc(value)}</span>
        </div>
    `;
}

function bindDashboardTooltip(canvasElement, hitKey, chartType) {
    canvasElement.addEventListener('mousemove', event => {
        const rect = canvasElement.getBoundingClientRect();
        const mouseX = event.clientX - rect.left;
        const mouseY = event.clientY - rect.top;

        const hit = (S[hitKey] || []).find(item =>
            mouseX >= item.x &&
            mouseX <= item.x + item.w &&
            mouseY >= item.y &&
            mouseY <= item.y + item.h
        );

        if (!hit) {
            canvasElement.style.cursor = 'default';
            hideDashboardTooltip();
            return;
        }

        canvasElement.style.cursor = 'pointer';

        if (chartType === 'sales') {
            const periodName = S.group === 'hour'
                ? (lang() === 'en' ? 'Hour' : 'Giờ')
                : S.group === 'weekday'
                    ? (lang() === 'en' ? 'Weekday' : 'Thứ')
                    : (lang() === 'en' ? 'Date' : 'Ngày');

            dashboardTooltip.innerHTML = `
                <span class="kvdb-tooltip-title">${esc(hit.label)}</span>
                ${dashboardTooltipRow(
                    periodName,
                    hit.label
                )}
                ${dashboardTooltipRow(
                    lang() === 'en' ? 'Net revenue' : 'Doanh thu thuần',
                    num(hit.value)
                )}
            `;
        }

        if (chartType === 'product') {
            const row = hit.row || {};

            dashboardTooltip.innerHTML = `
                <span class="kvdb-tooltip-title">${esc(row.name || '')}</span>
                ${dashboardTooltipRow(
                    lang() === 'en' ? 'Quantity sold' : 'Số lượng bán',
                    new Intl.NumberFormat(locale(), {
                        maximumFractionDigits: 2
                    }).format(Number(row.quantity || 0))
                )}
                ${dashboardTooltipRow(
                    lang() === 'en' ? 'Net revenue' : 'Doanh thu thuần',
                    num(row.revenue || 0)
                )}
            `;
        }

        if (chartType === 'customer') {
            const row = hit.row || {};

            dashboardTooltip.innerHTML = `
                <span class="kvdb-tooltip-title">${esc(row.name || '')}</span>
                ${dashboardTooltipRow(
                    lang() === 'en' ? 'Orders' : 'Số đơn hàng',
                    num(row.orders || 0)
                )}
                ${dashboardTooltipRow(
                    lang() === 'en' ? 'Purchase value' : 'Giá trị mua hàng',
                    num(row.value || 0)
                )}
            `;
        }

        dashboardTooltip.classList.add('show');
        positionDashboardTooltip(event);
    });

    canvasElement.addEventListener('mouseleave', () => {
        canvasElement.style.cursor = 'default';
        hideDashboardTooltip();
    });
}

bindDashboardTooltip(D.sales, 'salesHits', 'sales');
bindDashboardTooltip(D.product, 'productHits', 'product');
bindDashboardTooltip(D.customer, 'customerHits', 'customer');

all().catch(fail);
})();
</script>

<script>
/* DASHBOARD_ACTIVITY_HEIGHT_FIX */
(() => {
    const resizeActivityPanel = () => {
        const panel = document.querySelector('.kvdb-side');

        if (!panel) {
            return;
        }

        if (window.innerWidth <= 1250) {
            panel.style.removeProperty('--kvdb-activity-height');
            return;
        }

        const panelTop = panel.getBoundingClientRect().top;
        const availableHeight = Math.max(
            440,
            window.innerHeight - panelTop - 18
        );

        panel.style.setProperty(
            '--kvdb-activity-height',
            `${availableHeight}px`
        );
    };

    window.addEventListener('load', resizeActivityPanel);
    window.addEventListener('resize', resizeActivityPanel);

    requestAnimationFrame(resizeActivityPanel);
})();
</script>

@endsection
