<div class="report-paper-inner">
    <div>Ngày lập: {{ now()->format('d/m/Y H:i') }}</div>

    <h2>Báo cáo cuối ngày về bán hàng</h2>

    <div style="text-align:center;margin-bottom:25px">
        Ngày bán: {{ $date }}<br>
        Ngày thanh toán: {{ $date }}<br>
        Chi nhánh: Chi nhánh trung tâm
    </div>

    <table class="report-table">
        <thead>
            <tr>
                <th>Mã chứng từ</th>
                <th>Khách hàng</th>
                <th>Nhân viên</th>
                <th>Thời gian</th>
                <th>SL</th>
                <th>Tổng tiền hàng</th>
                <th>Giảm giá</th>
                <th>Doanh thu</th>
                <th>Thu khác</th>
                <th>VAT</th>
                <th>Làm tròn</th>
                <th>Phí trả hàng</th>
                <th>Thực thu</th>
                <th>Ghi nợ</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>⊞ Hóa đơn: 1</td>
                <td></td>
                <td></td>
                <td></td>
                <td>33</td>
                <td>791,670,000</td>
                <td>0</td>
                <td>791,670,000</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>0</td>
                <td>791,670,000</td>
                <td>0</td>
            </tr>
        </tbody>
    </table>
</div>
