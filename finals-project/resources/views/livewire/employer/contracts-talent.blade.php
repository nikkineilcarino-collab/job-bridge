<div class="glass" style="padding:1.25rem;">
    <div class="section" style="margin:0;padding:0;">
        <h1>Contracts & talent</h1>
        <p class="muted">Manage ongoing engagements.</p>
    </div>

    <table style="width:100%;border-collapse:collapse;font-size:0.95rem;">
        <thead>
            <tr style="text-align:left;color:#94a3b8;">
                <th style="padding-bottom:0.5rem;">Candidate</th>
                <th>Role</th>
                <th>Dates</th>
                <th>Rate</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($contracts as $contract)
                <tr>
                    <td style="padding:0.65rem 0;">{{ $contract['name'] }}</td>
                    <td>{{ $contract['job'] }}</td>
                    <td>{{ $contract['dates'] }}</td>
                    <td>{{ $contract['rate'] }}</td>
                    <td style="display:flex;gap:0.35rem;">
                        <button class="chip">View</button>
                        <button class="chip">Extend</button>
                        <button class="chip" style="background:rgba(248,113,113,0.2);">End</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
