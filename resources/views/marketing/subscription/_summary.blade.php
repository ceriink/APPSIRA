<aside class="order-summary">
    <div class="summary-label"><i data-lucide="receipt-text"></i> Ringkasan pesanan</div>
    @if (isset($order['transaction_id']))
        @php
            $demoStatuses = [
                'PENDING' => 'Menunggu pembayaran',
                'PAID' => 'Berhasil · Demo',
                'FAILED' => 'Gagal · Demo',
                'CANCELLED' => 'Dibatalkan · Demo',
                'ACTIVE_DEMO' => 'Aktif · Demo',
            ];
            $demoMethods = [
                'qris' => 'QRIS',
                'virtual_account' => 'Virtual Account',
                'ewallet' => 'E-Wallet',
                'bank_transfer' => 'Transfer Bank',
            ];
        @endphp
        <div class="summary-demo-label"><i data-lucide="flask-conical"></i> SIMULASI PEMBAYARAN · DEMO</div>
    @endif
    <div class="summary-plan">
        <span class="summary-plan-icon"><i data-lucide="package-check"></i></span>
        <span><small>Paket pilihan</small><strong>Paket {{ $plan['name'] }}</strong></span>
    </div>
    <dl class="summary-details">
        <div><dt>Periode langganan</dt><dd>{{ $periodLabel }}</dd></div>
        <div><dt>Harga paket</dt><dd>{{ $formattedPrice }}{{ is_null($price) ? '' : ($period === 'monthly' ? ' / bulan' : ' / tahun') }}</dd></div>
        <div class="summary-total"><dt>Total pembayaran</dt><dd>{{ $formattedPrice }}</dd></div>
    </dl>
    @if (isset($order['transaction_id']))
        <dl class="summary-demo-details">
            <div><dt>Nama pelanggan</dt><dd>{{ $order['customer_name'] }}</dd></div>
            <div><dt>Nama wilayah</dt><dd>{{ $order['area_name'] }}</dd></div>
            @if ($order['payment_method'])
                <div><dt>Metode</dt><dd>{{ $demoMethods[$order['payment_method']] }}</dd></div>
            @endif
            <div><dt>ID transaksi demo</dt><dd class="demo-transaction-id">{{ $order['transaction_id'] }}</dd></div>
            <div><dt>Status demo</dt><dd><span class="demo-status-chip">{{ $demoStatuses[$order['status']] }}</span></dd></div>
        </dl>
    @endif
    <p class="summary-note"><i data-lucide="info"></i> Harga ditampilkan sebagai pratinjau; pembayaran masih berupa simulasi dan tidak ditagihkan.</p>
    <ul class="summary-features">
        @foreach (array_slice($plan['features'], 0, 4) as $feature)
            <li><i data-lucide="check"></i>{{ $feature }}</li>
        @endforeach
    </ul>
</aside>
