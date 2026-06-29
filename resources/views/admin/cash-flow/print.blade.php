<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $cashFlow->direction === 'receipt' ? 'Phiếu thu' : 'Phiếu chi' }} {{ $cashFlow->code }}</title>
    <style>
        body{font-family:Arial,sans-serif;color:#111;margin:0;background:#f3f4f6}
        .paper{width:760px;min-height:520px;margin:24px auto;background:#fff;padding:42px 54px;box-sizing:border-box}
        h1{text-align:center;font-size:24px;margin:0 0 6px}
        .code{text-align:center;color:#475569;margin-bottom:30px}
        .row{display:flex;gap:20px;margin:12px 0}
        .label{width:180px;color:#475569}
        .value{flex:1;font-weight:600}
        .amount{font-size:22px}
        .signatures{display:grid;grid-template-columns:repeat(3,1fr);gap:30px;margin-top:70px;text-align:center}
        .signatures strong{display:block;margin-bottom:70px}
        @media print{body{background:#fff}.paper{margin:0;width:auto;min-height:auto}}
    </style>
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
<script>
    window.addEventListener('load', () => window.print());
</script>
</body>
</html>
