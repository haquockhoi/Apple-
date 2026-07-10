@extends('layouts.admin')

@section('title', 'Tổng quan | Apple Admin')
@section('page-title', 'Tổng quan')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/admin/dashboard/index-style-1.css') }}?v=1">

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

<script src="{{ asset('assets/admin/dashboard/index-script-1.js') }}?v=1"></script>

@endsection
