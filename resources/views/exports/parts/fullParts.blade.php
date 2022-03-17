<table>
    <thead>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    <tr></tr>
    </thead>
    <tbody>
        <tr>
            <td></td>
            <td><p style="font-size: 24px;"><b>CLIENTE: </b></p></td>
            <td><b>{{ ($construction->client && $construction->client->razon_social) ? $construction->client->razon_social : '' }}</b></td>
        </tr>
        <tr></tr>
        <tr style="font-size: 12px;">
            <td></td>
            <td><b>OBRA: </b></td>
            <td><b>{{ $construction->descripcion }}</b></td>
        </tr>
        <tr></tr>
        <tr style="font-size: 12px;">
            <td></td>
            <th><b>FECHA </b></th>
            <th><b>NOMBRE Y APELLIDO </b></th>
            <th><b>HORAS </b></th>
            <th><b>DESCRIPCION DEL TRABAJO </b></th>
        </tr>

        @php
            $lastdate = null;
            $dailyTotal = 0;
            $periodTotal = 0;
        @endphp
        @foreach($partDetails as $part)
        @php
            $isParte = $part instanceof App\Models\DetalleParte;
            $parte = $isParte ? $part->parte : $part->temp_part;
            $construction = $parte ? $parte->construction : null;
            $employee = $part->employee;

            $date = $isParte ? (new Carbon\Carbon($parte->fecha))->format('d/m/Y') : (new Carbon\Carbon($parte->date))->format('d/m/Y');
            $hours = $isParte ? (double) ($part->hr_trabajador ?? 0) : $part->floatHours;
            $comment = $isParte ? $part->concepto : $part->comment;
            $tr = ($lastdate == null || $lastdate == $date) ? false : true;
        @endphp

        @if($tr)
            <tr>
                <td></td>
                <td></td>
                <td><b>TOTAL DIARIO:</b></td>
                <td><b>{{ $dailyTotal }}</b></td>
            </tr>
            <tr></tr>
        @endif

        <tr>
            <td></td>
            <th>{{ $date }}</th>
            <th>{{ $employee ? $employee->fullName : '' }}</th>
            <th>{{ $hours }}</th>
            <th>{{ $comment }}</th>
        </tr>

        @php
            if ($tr) {
                $periodTotal += $dailyTotal;
                $dailyTotal = 0;
            }
            $dailyTotal += $hours;
            $lastdate = $date;
        @endphp
        @endforeach

        <tr>
            <td></td>
            <td></td>
            <td><b>TOTAL DIARIO:</b></td>
            <td><b>{{ $dailyTotal }}</b></td>
        </tr>
        <tr></tr>

        <tr>
            <td></td>
            <td></td>
            <td><b>TOTAL PERIODO:</b></td>
            <td><b>{{ $periodTotal + $dailyTotal }}</b></td>
        </tr>

    </tbody>
</table>
