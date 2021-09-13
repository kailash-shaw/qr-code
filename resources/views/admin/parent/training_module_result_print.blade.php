<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />

</head>

<body>
    <title>{{  $user->first_name }} {{  $user->last_name }} Reports</title>
    <table width="100%" cellspacing="0" cellpadding="0" border="0">
        <thead>
            <tr role="row" class="heading" style="background-color: turquoise;">

                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> First Name
                </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Last Name
                </th>
                <!--<th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Department</th>-->
                <!--<th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Entity</th>-->
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Phone </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Address </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> District </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> State </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Pincode </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Vehicle Code </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> License No </th>

            </tr>
        </thead>
        <tbody>

            @if(!empty($user))

            <tr>


                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12ch;">
                    {{ $user->first_name }}</td>

                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->last_name }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->phone }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->address }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->district }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->state }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->pincode }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->vehicle_code }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">
                    {{ $user->license }}</td>
            </tr>


            @else
            <tr>
                <td colspan="5" align="center" style="text-align: center;">No user found.</td>
            </tr>
            @endif
        </tbody>
    </table>





    <title>{{  $user->first_name }} {{  $user->last_name }} Reports</title>
    <table width="100%" cellspacing="0" cellpadding="0" border="0">
        <thead>
            <tr role="row" class="heading" style="background-color: turquoise;">
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> SL No.</th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Rider IP Address
                </th>
                <!--<th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Department</th>-->
                <!--<th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Entity</th>-->
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Vehicle Type </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Driving Score </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Behavior Score </th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Total</th>
                <th align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;"> Feedback date</th>

            </tr>
        </thead>
        <tbody>
            @php
            $i=1;
            $sum=0;
            @endphp
            @if(!empty($feedback))
            @foreach($feedback as $key => $val)
            <tr>


                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{{ $i }}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;"> {!! $val['ip'] !!}
                </td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{!!
                    $val['vehicle_type'] !!}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{!!
                    $val['driving_status'] !!}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{!!
                    $val['happy_status'] !!}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{!!
                    $val['driving_status']+$val['happy_status']!!}</td>
                <td align="left" style="font-family: Arial,Helvetica,sans-serif; font-size:12px;">{!!
                    date('d/m/Y h:iA', strtotime($val['created_at'] ))!!}</td>
            </tr>
            @php
            $i++;
            $sum+=$val['driving_status']+$val['happy_status'];
            @endphp
            @endforeach
            @else
            <tr>
                <td colspan="5" align="center" style="text-align: center;">No records found.</td>
            </tr>
            @endif

            @if ($sum>0)
            <tr>
                <td colspan="5" align="right" style="font-family: Arial,Helvetica,sans-serif; font-size:13px;">Total
                    Score</td>
                <td align="center" style="text-align: center;">{{ $sum }}</td>
            </tr>
            @endif
        </tbody>
    </table>

</body>

</html>
