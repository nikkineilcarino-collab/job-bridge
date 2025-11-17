<div class="glass" style="padding:1.25rem;">
    <div class="section" style="margin:0;padding:0;">
        <h1>Billing & payments</h1>
        <p class="muted">Stay current on invoices and spend.</p>
    </div>

    <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
        <thead>
            <tr style="text-align:left;color:#94a3b8;">
                <th style="padding-bottom:0.5rem;">Invoice</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($invoices as $invoice)
                <tr>
                    <td style="padding:0.65rem 0;">{{ $invoice['number'] }}</td>
                    <td>{{ $invoice['date'] }}</td>
                    <td>{{ $invoice['amount'] }}</td>
                    <td><span class="chip">{{ $invoice['status'] }}</span></td>
                    <td><button class="chip">Download</button></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
