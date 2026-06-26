@extends('layouts.admin')

@section('title', 'Hóa đơn | Apple Admin')

@section('page-title', 'Hóa đơn')

@section('content')
    <div class="space-y-6">

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Danh sách hóa đơn</h3>
                    <p class="text-sm text-slate-500 mt-1">
                        Quản lý hóa đơn được xuất từ các đơn hàng đã bán.
                    </p>
                </div>

                <a href="{{ route('admin.invoices.create') }}"
                   class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                    + Tạo hóa đơn
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h4 class="font-semibold text-slate-800">Tất cả hóa đơn</h4>
                <span class="text-sm text-slate-500">
                    Tổng: {{ $invoices->total() }} hóa đơn
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr class="text-slate-600">
                            <th class="px-6 py-4 text-left font-semibold">Mã hóa đơn</th>
                            <th class="px-6 py-4 text-left font-semibold">Đơn hàng</th>
                            <th class="px-6 py-4 text-left font-semibold">Khách hàng</th>
                            <th class="px-6 py-4 text-left font-semibold">Ngày xuất</th>
                            <th class="px-6 py-4 text-right font-semibold">Tổng tiền</th>
                            <th class="px-6 py-4 text-center font-semibold">Thanh toán</th>
                            <th class="px-6 py-4 text-right font-semibold">Thao tác</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap font-semibold text-slate-800">
                                    {{ $invoice->code }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-medium text-slate-700">
                                        {{ $invoice->order->code ?? 'Không có đơn' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-slate-800">
                                            {{ $invoice->customer->name ?? 'Khách lẻ' }}
                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            {{ $invoice->customer->phone ?? '' }}
                                        </p>
                                    </div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-slate-700">
                                    {{ $invoice->invoice_date ? \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') : 'Chưa có' }}
                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-slate-800 whitespace-nowrap">
                                    {{ number_format($invoice->total_amount, 0, ',', '.') }} đ
                                </td>

                                <td class="px-6 py-4 text-center">
                                    @if ($invoice->payment_status === 'paid')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700">
                                            Đã thanh toán
                                        </span>
                                    @elseif ($invoice->payment_status === 'unpaid')
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-50 text-yellow-700">
                                            Chưa thanh toán
                                        </span>
                                    @else
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                            Đã hủy
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.invoices.show', $invoice) }}"
                                           class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                                            Xem
                                        </a>

                                        <form action="{{ route('admin.invoices.destroy', $invoice) }}"
                                              method="POST"
                                              onsubmit="return confirm('Xóa hóa đơn này?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition">
                                                Xóa
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16 text-center">
                                    <div class="text-5xl mb-3">📄</div>
                                    <h4 class="font-semibold text-slate-800">Chưa có hóa đơn nào</h4>
                                    <p class="text-sm text-slate-500 mt-1">
                                        Hãy tạo hóa đơn từ đơn hàng đã bán.
                                    </p>

                                    <a href="{{ route('admin.invoices.create') }}"
                                       class="inline-block mt-5 px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 transition">
                                        + Tạo hóa đơn
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($invoices->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $invoices->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection