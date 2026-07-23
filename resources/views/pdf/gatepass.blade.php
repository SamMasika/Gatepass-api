<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 12mm;
        }

        body {
            /* font-family: "Times New Roman", Times, serif; */
            color: #111;
            font-size: 12px;
            line-height: 1.4;
        }

        .watermark {
            position: fixed;
            top: 35%;
            left: 10%;
            font-size: 120px;
            color: rgba(0, 0, 0, 0.03);
            transform: rotate(-30deg);
            font-weight: bold;
            z-index: -1;
        }

        .header {
            width: 100%;
            /* border-bottom: 2px solid #000; */
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
        }

        .logo-left {
            width: 15%;
            text-align: left;
        }

        .logo-right {
            width: 15%;
            text-align: right;
        }

        .logo {
            height: 70px;
            border-radius: 2px;
        }

        .header-center {
            width: 70%;
            text-align: center;
        }

        .ttcl {
            font-size: 17px;
            font-weight: bold;

        }

        .nidc {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 1px;
            color: teal;

        }

        .title {
            font-size: 16px;
            font-weight: bold;
            margin-top: 4px;
            text-transform: uppercase;
            color: rgb(6, 99, 161);

        }

        .subtitle {
            font-size: 16px;
            margin-top: 3px;
            text-transform: uppercase;
            font-weight: bold;
            color: #114575;

        }

        .permit-box {
            width: 660px;
            margin: 8px auto 10px auto;
            border: 1px solid #000;
            padding: 8px 20px;
            text-align: center;
        }

        .permit-no {
            font-size: 12pt;
            font-weight: bold;
            /* letter-spacing: 1px; */
            text-transform: uppercase;
        }


        .section-title {
            margin-top: 15px;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            border-bottom: 1px solid #999;
            padding-bottom: 4px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px;
        }

        .label {
            font-weight: bold;
            width: 180px;
        }

        .visit-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .visit-table th {
            /* background: #f2f2f2; */
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
            font-weight: bold;
        }

        .visit-table td {
            border: 1px solid #ddd;
            padding: 7px;
        }

        .datetime-table {
            width: 100%;
            border-collapse: collapse;
        }

        .datetime-table td {
            /* border: 1px solid #ddd; */
            padding: 8px;
        }

        .datetime-label {
            font-weight: bold;
        }

        .access-box {
            /* border: 1px solid #ccc; */
            padding: 10px;
            margin-top: 5px;
        }

        .access-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 3px; /* reduced spacing (key fix) */
        }

        .access-table td {
        padding: 3px 6px; /* tighter padding */
        vertical-align: middle;
        }


        .checkbox {
            font-size: 13px;
            font-weight: bold;
        }

        .notice {
            margin-top: 15px;
            padding: 10px;
            /* border: 1px solid #ddd; */
            font-size: 9px;
            text-align: justify;
        }

        .col-2 {
            display: flex;
            gap: 10px;
        }

        .bx {
            flex: 1;
            max-width: 50%;
            margin-top: 10px;
            padding: 6px 8px;
            /* smaller padding */
            border: 1px solid #ddd;
            font-size: 9px;
            line-height: 1.2;
            text-align: justify;

            height: auto;
            overflow: hidden;
            border-radius: 3px;
            /* optional premium touch */
            background: #fff;
        }

        .footer {
            margin-top: 30px;
        }

        .signature-table {
            width: 100%;
        }

        .signature-table td {
            vertical-align: top;
        }

        .sign-box {
            width: 220px;
        }

        .signature-line {
            border-top: 1px solid #000;
            margin-top: 45px;
            padding-top: 5px;
            text-align: center;
            font-weight: bold;
        }

        .qr-section {
            text-align: right;
        }

        .generated {
            margin-top: 8px;
            font-size: 9px;
        }

        .security-box {
            margin-top: 10px;
            padding: 10px;
            /* border: 1px solid #ddd; */
            font-size: 10px;
            background: #fff;
        }

        .security-table {
            width: 100%;
            border-collapse: collapse;
        }

        .security-table td {
            padding: 6px;
            vertical-align: top;
            font-size: 10.5px;
        }

        .block-title {
            font-weight: 800;
            font-size: 11px;
            text-transform: uppercase;
            padding: 6px 0;
            border-bottom: 1px solid #ccc;
            margin-bottom: 5px;
        }

        .organization-info {
            text-align: center;
            margin-top: 6px;
            /* margin-bottom: 12px; */
            padding-bottom: 8px;
            /* border-bottom:1px solid #cfcfcf; */
        }

        .org-name {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .org-address {
            margin-top: 3px;
            font-size: 10pt;
            color: #114575;


        }

        .org-contact {
            /* margin-top:2px; */
            font-size: 10pt;
            color: #114575;


        }

        .visit-summary {
            margin-top: 12px;
            font-size: 14px;
            line-height: 1.4;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table .label {
            width: 45%;
            font-weight: bold;
            padding: 4px 4px;
            vertical-align: top;
        }

        .summary-table .value {
            width: 55%;
            padding: 4px 4px;
        }
        .d-label {
            font-weight: bold;
        }

      .notice-table {
      width: 100%;
      margin-top: 12px;
      font-size: 9px;
      border-collapse: collapse;
      table-layout: fixed;
      }
      .separator{
        gap: 10px;
      }

      .notice-left {
      width: 1%; /* IMPORTANT trick: forces minimal width */
      white-space: nowrap;
      padding: 0;
      margin-right: 70px;
      }

      .nf-box {
      display: inline-block;
      width: 55px; /* HARD LIMIT */
      min-width: 55px;
      max-width: 55px;
      border: 1px solid #000;
      text-align: center;
      font-weight: bold;
      font-size: 9px;
      padding: 1px 2px;
      }

      .notice-right {
      padding-left: 8px;
      text-align: center;
      white-space: nowrap;
      overflow: hidden;
      font-style: italic;
      font-weight: bold;
      font-size: 14px;
      text-overflow: ellipsis;
      }




    </style>
</head>

<body>

    <div class="watermark">INTERNAL</div>

    <div class="header">

        <table class="header-table">

            <tr>

                <td class="logo-left">
                    <img src="{{ public_path('images/ttcl.png') }}" class="logo">
                </td>

                <td class="header-center">

                    <div class="ttcl">
                        TANZANIA TELECOMMUNICATIONS CORPORATION
                    </div>

                    <div class="nidc">
                        NATIONAL INTERNET DATA CENTER
                    </div>


                    <div class="subtitle">
                        General Operating Form <br> For Visitor Entry Permission
                    </div>

                </td>

                <td class="logo-right">
                    <img src="{{ public_path('images/nidc.png') }}" class="logo">
                </td>

            </tr>

        </table>


        <div class="organization-info">

            <div class="org-address">
                P.O. Box 31611, 1 Wizara Close, 14112 Mikocheni, <br> Dar es Salaam, Tanzania
            </div>

            <div class="org-contact">
                Email: commercial@nidc.co.tz , <br>
                Website: www.nidc.co.tz, <br>
                Tel: 022 292 6402
            </div>

        </div>


    </div>

    <div class="permit-box">
        <div class="permit-no">
            ACCESS PERMIT NO:
           {{ $gatePass->pass_number }}

        </div>

    </div>


    <div class="visit-summary">

        <table class="summary-table">
<tr>
    <td class="label">Name of Organization / Company / Individual</td>
    <td class="value">{{ optional($gatePass->company)->name ?? 'NIL' }}</td>
</tr>

<tr>
    <td class="label">Contact Person</td>
    <td class="value">{{ $gatePass->contact_person ?? 'NIL' }}</td>
</tr>

<tr>
    <td class="label">Mobile No</td>
    <td class="value">{{ $gatePass->contact_mobile ?? 'NIL' }}</td>
</tr>

<tr>
    <td class="label">Purpose of the Visit</td>
    <td class="value">{{ optional($gatePass->visitPurpose)->name ?? 'NIL' }}</td>
</tr>

        </table>


        <div class="visit-validity" style="margin-right: 25px; margin-top:3px;">
            <span class="label">Time:</span>
            <span class="value">
                (From) {{ date('h:i A', strtotime($gatePass->time_in)) }}
            </span>

            <span class="separator">|</span>

            <span class="value">
                (To) {{ date('h:i A', strtotime($gatePass->time_out)) }}
            </span>

            <span class="separator">•</span>

            <span class="label">Date:</span>

            <span class="value">
                (From) {{ date('d/m/Y', strtotime($gatePass->valid_from)) }}
            </span>

            <span class="separator">|</span>

            <span class="value">
                (To) {{ date('d/m/Y', strtotime($gatePass->valid_to)) }}
            </span>
        </div>
    </div>


    <br>




    <div class="section-title">
        Authorized Visitors
    </div>

    <table class="visit-table">

        <thead>
            <tr>
                <th width="8%">#</th>
                <th width="42%">Name of Officials</th>
                <th width="25%">ID</th>
                <th width="25%">Organization/Institution</th>
            </tr>
        </thead>

        <tbody>

            @foreach($gatePass->visitors as $index => $visitor)

            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $visitor->first_name }} {{ $visitor->last_name }}</td>
                <td>{{ $visitor->id_number }}</td>
                <td>{{ $visitor->company->name ?? '-' }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

    <div class="section-title">
        Access Authorization
    </div>

    <div class="access-box">

        <table class="access-table">

            @php
            // ALL available areas
            $areas = \App\Models\AccessArea::where('is_active', 1)->get();

            // SELECTED areas for this gate pass
            $selected = $gatePass->accessAreas->pluck('id')->toArray();
            @endphp

            @foreach($areas->chunk(3) as $row)

            <tr>

                @foreach($row as $area)

                <td>
                    <label class="checkbox">
                        <input type="checkbox" disabled {{ in_array($area->id, $selected) ? 'checked' : '' }}>
                        {{ $area->name }}
                    </label>
                </td>

                @endforeach

                {{-- fill empty columns for alignment --}}
                @for($i = count($row); $i < 3; $i++) <td>
                    </td>
                    @endfor

            </tr>

            @endforeach

        </table>

    </div>

    <div class="section-title">Security & Authorization</div>

    <div class="security-box">

        <table class="security-table">

            <!-- HOST / ISSUED BY -->


            <tr>
                <td><strong>NIDC Host:</strong> ABUBAKARI MPEPO</td>
                <td><strong>Section:</strong> TECHNICAL</td>
                <td><strong>Phone:</strong> 0673-422-582</td>
            </tr>

            <tr>
                <td>
                    <strong>Issued By:</strong>
                    {{ strtoupper(trim(($gatePass->createdBy->first_name ?? '') . ' ' . ($gatePass->createdBy->last_name ?? ''))) }}
                </td>
                <td><strong>Date:</strong> {{ $gatePass->created_at->format('d/m/Y') }}</td>
                {{-- <td><strong>Signature:</strong> _______________________</td> --}}
            </tr>


        </table>

        <br>

        <!-- SECURITY GATES -->
        <table class="security-table">

            {{-- <tr>
                <td colspan="4" class="block-title">SECURITY GATE CLEARANCE</td>
            </tr> --}}

           <tr>
               <td width="25%"><strong>Gate 1:</strong> ALLOWED / NOT ALLOWED</td>
               <td width="25%"><strong>Name:</strong> {{ strtoupper(trim(($transaction->checkinUser->first_name ?? '') . ' ' . ($transaction->checkinUser->last_name ?? ''))) }}</td>
               <td width="25%"><strong>Date:</strong> {{ $transaction->checkin_at ?? '—' }}</td>
           </tr>

           <tr>
               <td width="25%"><strong>Gate 2:</strong> ALLOWED / NOT ALLOWED</td>
               <td width="25%"><strong>Name:</strong> {{ strtoupper(trim(($transaction->checkoutUser->first_name ?? '') . ' ' . ($transaction->checkoutUser->last_name ?? ''))) }}</td>
               <td width="25%"><strong>Date:</strong> {{ $transaction->checkout_at ?? '—' }}</td>
           </tr>


        </table>

    </div>


  <table class="notice-table">
      <tr>
          <td class="notice-left">
              <span class="nf-box">NF003</span>
          </td>

          <td class="notice-right">
              Controlled Copy: Distribution controlled by Risks & Compliance Manager
          </td>
      </tr>
  </table>




</body>
</html>
