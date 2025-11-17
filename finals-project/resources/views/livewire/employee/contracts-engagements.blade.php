<div>
    <div class="section" style="margin:0;padding:0;">
        <h1>Contracts & engagements</h1>
        <p class="muted">Keep track of ongoing and previous engagements.</p>
    </div>

    <div class="glass" style="padding:1.25rem;">
        <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
            <thead>
                <tr style="text-align:left;color:#94a3b8;">
                    <th style="padding-bottom:0.5rem;">Role</th>
                    <th>Company</th>
                    <th>Start</th>
                    <th>End</th>
                    <th>Rate</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($contracts as $contract)
                    <tr>
                        <td style="padding:0.6rem 0;">{{ $contract['job'] }}</td>
                        <td>{{ $contract['company'] }}</td>
                        <td>{{ $contract['start'] }}</td>
                        <td>{{ $contract['end'] }}</td>
                        <td>{{ $contract['rate'] }}</td>
                        <td>
                            <button class="chip" style="border:none;background:rgba(148,163,184,0.2);">View contract</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
