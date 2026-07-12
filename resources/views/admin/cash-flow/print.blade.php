<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cashFlow->direction === 'receipt' ? 'Phiếu thu' : 'Phiếu chi' }} {{ $cashFlow->code }}</title>
    <link rel="stylesheet" href="{{ asset('assets/split-css/admin/cash-flow/print.blade-style-1-d61d6529.css') }}?v=1">
</head>
<body>
<div class="paper">
    <h1>{{ $cashFlow->direction === 'receipt' ? 'PHIẾU THU' : 'PHIẾU CHI' }}</h1>
    <div class="code">Mã phiếu: {{ $cashFlow->code }}</div>

    <div class="row"><div class="label">Thời gian</div><div class="value">{{ optional($cashFlow->occurred_at)->format('d/m/Y H:i') }}</div></div>
    <div class="row"><div class="label">Loại thu chi</div><div class="value">{{ $cashFlow->category_name }}</div></div>
    <div class="row"><div class="label">Người {{ $cashFlow->direction === 'receipt' ? 'nộp' : 'nhận' }}</div><div class="value">{{ $cashFlow->party_name ?: 'Khác' }}</div></div>
    <div class="row"><div class="label">Số điện thoại</div><div class="value">{{ $cashFlow->party_phone ?: '—' }}</div></div>
    <div class="row"><div class="label">Số tiền</div><div class="value amount">{{ number_format((float) $cashFlow->amount, 0, ',', '.') }} đ</div></div>
    <div class="row"><div class="label">Ghi chú</div><div class="value">{{ $cashFlow->note ?: '—' }}</div></div>
    <div class="row"><div class="label">Người lập phiếu</div><div class="value">{{ $creator ?: '—' }}</div></div>

    <div class="signatures">
        <div><strong>Người lập phiếu</strong><span>(Ký, ghi rõ họ tên)</span></div>
        <div><strong>Người {{ $cashFlow->direction === 'receipt' ? 'nộp' : 'nhận' }}</strong><span>(Ký, ghi rõ họ tên)</span></div>
        <div><strong>Chủ cửa hàng</strong><span>(Ký, ghi rõ họ tên)</span></div>
    </div>
</div>
<script src="{{ asset('assets/admin/cash-flow/print/manual-script-1.js') }}?v=1"></script>
</body>
</html>
