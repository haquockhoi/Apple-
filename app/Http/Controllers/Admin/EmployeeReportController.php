<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.employees');
    }

    public function data(Request $request)
    {
        return response()->json($this->makeReport($request));
    }

    public function export(Request $request)
    {
        $report = $this->makeReport($request);
        return $this->exportExcel($report);
    }

    private function makeReport(Request $request): array
    {
        [$from, $to, $rangeLabel] = $this->resolveRange($request);
        $interest = in_array($request->interest, ['sales', 'profit', 'products'], true)
            ? $request->interest : 'sales';
        $sellerId = (int) $request->get('seller_id', 0);
        $channel = in_array($request->channel, ['direct', 'other'], true)
            ? $request->channel : '';

        $report = $interest === 'products'
            ? $this->productReport($from, $to, $rangeLabel, $sellerId, $channel)
            : $this->sellerReport($from, $to, $rangeLabel, $sellerId, $channel, $interest);

        $report['sellers'] = $this->sellerOptions();
        return $report;
    }

    private function sellerReport(Carbon $from, Carbon $to, string $rangeLabel, int $sellerId, string $channel, string $interest): array
    {
        $rows = [];

        $orders = DB::table('orders as o')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->select('o.*', 'u.name as seller_name', 'u.username as seller_username')
            ->whereBetween('o.order_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

        $this->filterOrders($orders, $sellerId, $channel, 'o');

        foreach ($orders->get() as $order) {
            $key = (string) ((int) ($order->user_id ?? 0));
            $rows[$key] ??= $this->emptySeller($order);
            $rows[$key]['revenue'] += $order->customer_need_pay !== null
                ? (float) $order->customer_need_pay
                : max(0, (float) $order->total_amount - (float) $order->discount_amount);
        }

        if (Schema::hasTable('order_returns')) {
            $returns = DB::table('order_returns as r')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->select('r.*', 'o.sale_type', 'u.name as seller_name', 'u.username as seller_username')
                ->whereBetween('r.return_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

            if ($sellerId > 0) $returns->where('r.user_id', $sellerId);
            $this->filterChannel($returns, $channel, 'o');

            foreach ($returns->get() as $return) {
                $key = (string) ((int) ($return->user_id ?? 0));
                $rows[$key] ??= $this->emptySeller($return);
                $rows[$key]['return_value'] += $return->refund_amount !== null
                    ? (float) $return->refund_amount
                    : (float) $return->total_amount;
            }
        }

        $costs = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
            ->select('o.user_id', 'oi.quantity', 'p.import_price')
            ->whereBetween('o.order_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

        $this->filterOrders($costs, $sellerId, $channel, 'o');

        foreach ($costs->get() as $item) {
            $key = (string) ((int) ($item->user_id ?? 0));
            $rows[$key] ??= [
                'seller_id' => (int) ($item->user_id ?? 0),
                'seller_name' => 'Không xác định',
                'revenue' => 0.0,
                'return_value' => 0.0,
                'cost' => 0.0,
                'return_cost' => 0.0,
            ];
            $rows[$key]['cost'] += (float) $item->quantity * (float) ($item->import_price ?? 0);
        }

        if (Schema::hasTable('order_return_items') && Schema::hasTable('order_returns')) {
            $returnCosts = DB::table('order_return_items as ri')
                ->join('order_returns as r', 'r.id', '=', 'ri.order_return_id')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->leftJoin('products as p', 'p.id', '=', 'ri.product_id')
                ->select('r.user_id', 'ri.quantity', 'p.import_price')
                ->whereBetween('r.return_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

            if ($sellerId > 0) $returnCosts->where('r.user_id', $sellerId);
            $this->filterChannel($returnCosts, $channel, 'o');

            foreach ($returnCosts->get() as $item) {
                $key = (string) ((int) ($item->user_id ?? 0));
                if (!isset($rows[$key])) continue;
                $rows[$key]['return_cost'] += (float) $item->quantity * (float) ($item->import_price ?? 0);
            }
        }

        $rows = array_values($rows);
        foreach ($rows as &$row) {
            $row['net_revenue'] = $row['revenue'] - $row['return_value'];
            $row['net_cost'] = $row['cost'] - $row['return_cost'];
            $row['gross_profit'] = $row['net_revenue'] - $row['net_cost'];
        }
        unset($row);

        $sortKey = $interest === 'profit' ? 'gross_profit' : 'net_revenue';
        usort($rows, fn($a, $b) => $b[$sortKey] <=> $a[$sortKey]);

        if ($interest === 'profit') {
            $title = 'Báo cáo lợi nhuận theo nhân viên';
            $chartTitle = 'Top 10 người bán có lợi nhuận cao nhất';
            $columns = [
                ['key'=>'seller_name','label'=>'Người bán','type'=>'text'],
                ['key'=>'net_revenue','label'=>'Doanh thu thuần','type'=>'money'],
                ['key'=>'net_cost','label'=>'Giá vốn','type'=>'money'],
                ['key'=>'gross_profit','label'=>'Lợi nhuận','type'=>'money'],
            ];
        } else {
            $title = 'Báo cáo bán hàng theo nhân viên';
            $chartTitle = 'Top 10 người bán nhiều nhất (đã trừ trả hàng)';
            $columns = [
                ['key'=>'seller_name','label'=>'Người bán','type'=>'text'],
                ['key'=>'revenue','label'=>'Doanh thu','type'=>'money'],
                ['key'=>'return_value','label'=>'Giá trị trả','type'=>'money'],
                ['key'=>'net_revenue','label'=>'Doanh thu thuần','type'=>'money'],
            ];
        }

        return [
            'ok'=>true,
            'interest'=>$interest,
            'title'=>$title,
            'chart_title'=>$chartTitle,
            'range_label'=>$rangeLabel,
            'created_at'=>now()->format('d/m/Y H:i'),
            'columns'=>$columns,
            'rows'=>$rows,
            'summary'=>[
                'seller_count'=>count($rows),
                'revenue'=>array_sum(array_column($rows,'revenue')),
                'return_value'=>array_sum(array_column($rows,'return_value')),
                'net_revenue'=>array_sum(array_column($rows,'net_revenue')),
                'net_cost'=>array_sum(array_column($rows,'net_cost')),
                'gross_profit'=>array_sum(array_column($rows,'gross_profit')),
            ],
            'chart'=>array_map(fn($row)=>[
                'label'=>$row['seller_name'],
                'value'=>(float) $row[$sortKey],
            ], array_slice($rows,0,10)),
        ];
    }

    private function productReport(Carbon $from, Carbon $to, string $rangeLabel, int $sellerId, string $channel): array
    {
        $rows = [];
        $query = DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->leftJoin('products as p', 'p.id', '=', 'oi.product_id')
            ->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->select(
                'o.user_id','oi.product_id','oi.quantity','oi.total_price','oi.selling_price',
                'p.code as product_code','p.name as product_name','p.import_price',
                'u.name as seller_name','u.username as seller_username'
            )
            ->whereBetween('o.order_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

        $this->filterOrders($query, $sellerId, $channel, 'o');

        foreach ($query->get() as $item) {
            $key = ((int)$item->user_id).':'.((int)$item->product_id);
            $rows[$key] ??= [
                'seller_name'=>$this->sellerName($item),
                'product_code'=>$item->product_code ?: 'SP-'.$item->product_id,
                'product_name'=>$item->product_name ?: 'Sản phẩm #'.$item->product_id,
                'quantity'=>0.0,'return_quantity'=>0.0,'revenue'=>0.0,'return_value'=>0.0,
                'cost'=>0.0,'return_cost'=>0.0,
            ];
            $qty = (float) $item->quantity;
            $value = (float) $item->total_price ?: $qty * (float) $item->selling_price;
            $rows[$key]['quantity'] += $qty;
            $rows[$key]['revenue'] += $value;
            $rows[$key]['cost'] += $qty * (float) ($item->import_price ?? 0);
        }

        if (Schema::hasTable('order_return_items') && Schema::hasTable('order_returns')) {
            $rq = DB::table('order_return_items as ri')
                ->join('order_returns as r', 'r.id', '=', 'ri.order_return_id')
                ->leftJoin('orders as o', 'o.id', '=', 'r.order_id')
                ->leftJoin('products as p', 'p.id', '=', 'ri.product_id')
                ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
                ->select(
                    'r.user_id','ri.product_id','ri.quantity','ri.total_price','ri.price',
                    'ri.product_name as returned_name','p.code as product_code','p.name as product_name',
                    'p.import_price','u.name as seller_name','u.username as seller_username'
                )
                ->whereBetween('r.return_date', [$from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);

            if ($sellerId > 0) $rq->where('r.user_id', $sellerId);
            $this->filterChannel($rq, $channel, 'o');

            foreach ($rq->get() as $item) {
                $key = ((int)$item->user_id).':'.((int)$item->product_id);
                $rows[$key] ??= [
                    'seller_name'=>$this->sellerName($item),
                    'product_code'=>$item->product_code ?: 'SP-'.$item->product_id,
                    'product_name'=>$item->product_name ?: ($item->returned_name ?: 'Sản phẩm #'.$item->product_id),
                    'quantity'=>0.0,'return_quantity'=>0.0,'revenue'=>0.0,'return_value'=>0.0,
                    'cost'=>0.0,'return_cost'=>0.0,
                ];
                $qty = (float) $item->quantity;
                $value = (float) $item->total_price ?: $qty * (float) $item->price;
                $rows[$key]['return_quantity'] += $qty;
                $rows[$key]['return_value'] += $value;
                $rows[$key]['return_cost'] += $qty * (float) ($item->import_price ?? 0);
            }
        }

        $rows = array_values($rows);
        foreach ($rows as &$row) {
            $row['net_quantity'] = $row['quantity'] - $row['return_quantity'];
            $row['net_revenue'] = $row['revenue'] - $row['return_value'];
            $row['gross_profit'] = $row['net_revenue'] - ($row['cost'] - $row['return_cost']);
        }
        unset($row);
        usort($rows, fn($a,$b)=>$b['net_revenue']<=>$a['net_revenue']);

        return [
            'ok'=>true,
            'interest'=>'products',
            'title'=>'Báo cáo hàng bán theo nhân viên',
            'chart_title'=>'Top 10 hàng bán theo nhân viên (đã trừ trả hàng)',
            'range_label'=>$rangeLabel,
            'created_at'=>now()->format('d/m/Y H:i'),
            'columns'=>[
                ['key'=>'seller_name','label'=>'Người bán','type'=>'text'],
                ['key'=>'product_code','label'=>'Mã hàng','type'=>'text'],
                ['key'=>'product_name','label'=>'Tên hàng','type'=>'text'],
                ['key'=>'net_quantity','label'=>'SL bán','type'=>'number'],
                ['key'=>'revenue','label'=>'Doanh thu','type'=>'money'],
                ['key'=>'return_value','label'=>'Giá trị trả','type'=>'money'],
                ['key'=>'net_revenue','label'=>'Doanh thu thuần','type'=>'money'],
                ['key'=>'gross_profit','label'=>'Lợi nhuận','type'=>'money'],
            ],
            'rows'=>$rows,
            'summary'=>[
                'item_count'=>count($rows),
                'net_quantity'=>array_sum(array_column($rows,'net_quantity')),
                'revenue'=>array_sum(array_column($rows,'revenue')),
                'return_value'=>array_sum(array_column($rows,'return_value')),
                'net_revenue'=>array_sum(array_column($rows,'net_revenue')),
                'gross_profit'=>array_sum(array_column($rows,'gross_profit')),
            ],
            'chart'=>array_map(fn($row)=>[
                'label'=>$row['seller_name'].' - '.$row['product_name'],
                'value'=>(float)$row['net_revenue'],
            ], array_slice($rows,0,10)),
        ];
    }

    private function filterOrders($query, int $sellerId, string $channel, string $alias): void
    {
        $query->where(function($q) use ($alias) {
            $q->whereNull($alias.'.status')->orWhereNotIn($alias.'.status',['cancelled','canceled','draft']);
        });
        if ($sellerId > 0) $query->where($alias.'.user_id',$sellerId);
        $this->filterChannel($query,$channel,$alias);
    }

    private function filterChannel($query, string $channel, string $alias): void
    {
        if ($channel === 'direct') {
            $query->whereIn($alias.'.sale_type',['direct','offline','direct_sale']);
        } elseif ($channel === 'other') {
            $query->where(function($q) use ($alias) {
                $q->whereNull($alias.'.sale_type')->orWhereNotIn($alias.'.sale_type',['direct','offline','direct_sale']);
            });
        }
    }

    private function emptySeller(object $row): array
    {
        return [
            'seller_id'=>(int)($row->user_id ?? 0),
            'seller_name'=>$this->sellerName($row),
            'revenue'=>0.0,'return_value'=>0.0,'cost'=>0.0,'return_cost'=>0.0,
        ];
    }

    private function sellerName(object $row): string
    {
        return trim((string)($row->seller_name ?? ''))
            ?: trim((string)($row->seller_username ?? ''))
            ?: ((int)($row->user_id ?? 0) > 0 ? 'Nhân viên #'.$row->user_id : 'Không xác định');
    }

    private function sellerOptions(): array
    {
        return DB::table('users as u')
            ->select('u.id','u.name','u.username')
            ->where(function($q){
                $q->whereIn('u.role',['admin','staff'])
                  ->orWhereExists(function($sub){
                      $sub->select(DB::raw(1))->from('orders as o')->whereColumn('o.user_id','u.id');
                  });
            })
            ->orderBy('u.name')
            ->get()
            ->map(fn($u)=>[
                'id'=>(int)$u->id,
                'name'=>trim((string)($u->name ?: $u->username ?: 'Nhân viên #'.$u->id)),
            ])->values()->all();
    }

    private function resolveRange(Request $request): array
    {
        if ($request->time_mode === 'custom') {
            try {
                $from = Carbon::createFromFormat('Y-m-d',$request->from)->startOfDay();
                $to = Carbon::createFromFormat('Y-m-d',$request->to)->endOfDay();
                if ($from->greaterThan($to)) [$from,$to]=[$to->copy()->startOfDay(),$from->copy()->endOfDay()];
                return [$from,$to,'Từ ngày '.$from->format('d/m/Y').' đến ngày '.$to->format('d/m/Y')];
            } catch (\Throwable $e) {}
        }

        $now = now();
        switch ($request->get('preset','this_week')) {
            case 'today': $from=$now->copy()->startOfDay(); $to=$now->copy()->endOfDay(); break;
            case 'yesterday': $from=$now->copy()->subDay()->startOfDay(); $to=$now->copy()->subDay()->endOfDay(); break;
            case 'last_week': $from=$now->copy()->subWeek()->startOfWeek(Carbon::MONDAY); $to=$now->copy()->subWeek()->endOfWeek(Carbon::SUNDAY); break;
            case 'last_7_days': $from=$now->copy()->subDays(6)->startOfDay(); $to=$now->copy()->endOfDay(); break;
            case 'this_month': $from=$now->copy()->startOfMonth(); $to=$now->copy()->endOfMonth(); break;
            case 'last_month': $from=$now->copy()->subMonthNoOverflow()->startOfMonth(); $to=$now->copy()->subMonthNoOverflow()->endOfMonth(); break;
            case 'last_30_days': $from=$now->copy()->subDays(29)->startOfDay(); $to=$now->copy()->endOfDay(); break;
            case 'this_quarter': $from=$now->copy()->startOfQuarter(); $to=$now->copy()->endOfQuarter(); break;
            case 'last_quarter': $from=$now->copy()->subQuarter()->startOfQuarter(); $to=$now->copy()->subQuarter()->endOfQuarter(); break;
            case 'this_year': $from=$now->copy()->startOfYear(); $to=$now->copy()->endOfYear(); break;
            case 'last_year': $from=$now->copy()->subYear()->startOfYear(); $to=$now->copy()->subYear()->endOfYear(); break;
            default: $from=$now->copy()->startOfWeek(Carbon::MONDAY); $to=$now->copy()->endOfWeek(Carbon::SUNDAY);
        }
        return [$from,$to,'Từ ngày '.$from->format('d/m/Y').' đến ngày '.$to->format('d/m/Y')];
    }

    private function exportExcel(array $report): StreamedResponse
    {
        $filename = 'BaoCaoNhanVien_'.now()->format('Ymd_His').'.xls';
        return response()->streamDownload(function() use ($report) {
            echo "\xEF\xBB\xBF";
            echo '<html><head><meta charset="UTF-8"><style>body{font-family:Arial}h2{text-align:center}table{border-collapse:collapse;width:100%}th,td{border:1px solid #999;padding:7px}th{background:#aee3f8}.num{text-align:right}</style></head><body>';
            echo '<h2>'.e($report['title']).'</h2><p style="text-align:center">'.e($report['range_label']).'</p>';
            echo '<table><tr>';
            foreach($report['columns'] as $column) echo '<th>'.e($column['label']).'</th>';
            echo '</tr>';
            foreach($report['rows'] as $row){
                echo '<tr>';
                foreach($report['columns'] as $column){
                    $value=$row[$column['key']]??'';
                    if($column['type']==='money') $value=number_format((float)$value,0,',','.');
                    $class=in_array($column['type'],['money','number'],true)?' class="num"':'';
                    echo '<td'.$class.'>'.e((string)$value).'</td>';
                }
                echo '</tr>';
            }
            echo '</table></body></html>';
        },$filename,['Content-Type'=>'application/vnd.ms-excel; charset=UTF-8']);
    }
}
