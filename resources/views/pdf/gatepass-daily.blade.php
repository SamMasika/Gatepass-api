<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <style>
        @page {
            margin: 12mm;
        }

        body {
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
            padding-bottom: 10px;
            margin-bottom: 10px;
        }

        .header-table {
            width: 100%;
        }

        .logo-left,
        .logo-right {
            width: 15%;
        }

        .logo-left {
            text-align: left;
        }

        .logo-right {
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

        .visit-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .visit-table th {
            border: 1px solid #ccc;
            padding: 7px;
            text-align: left;
            font-weight: bold;
            background: #f2f2f2;
        }

        .visit-table td {
            border: 1px solid #ddd;
            padding: 7px;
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

        .organization-info {
            text-align: center;
            margin-top: 6px;
            padding-bottom: 8px;
        }

        .org-address,
        .org-contact {
            font-size: 10pt;
            color: #114575;
        }

        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
        }

        .notice-table {
            width: 100%;
            margin-top: 12px;
            font-size: 9px;
            border-collapse: collapse;
        }

        .notice-left {
            width: 1%;
            white-space: nowrap;
            padding: 0;
        }

        .nf-box {
            display: inline-block;
            width: 55px;
            border: 1px solid #000;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            padding: 1px 2px;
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
                    <div class="ttcl">TANZANIA TELECOMMUNICATIONS CORPORATION</div>
                    <div class="nidc">NATIONAL INTERNET DATA CENTER</div>
                    <div class="title">Daily Visitor Movement Report</div>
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
            ACCESS PERMIT NO: {{ $gatePass->pass_number }} <br>
            <strong>DATE:</strong> {{ $date->format('d/m/Y') }} &nbsp;&nbsp; | &nbsp;&nbsp;
            <strong>DAY:</strong> {{ $date->format('l') }}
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



    <br>

    <div class="section-title">Visitors Movement on {{ $date->format('d M Y') }}</div>

    <table class="visit-table">
        <thead>
            <tr>
                <th width="4%">#</th>
                <th width="30%">Visitor Name</th>
                <th width="15%">Phone</th>
                <th width="20%">Check In</th>
                <th width="20%">Check Out</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $index => $transaction)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $transaction->visitor->first_name ?? '' }} {{ $transaction->visitor->last_name ?? '' }}</td>
                <td>{{ $transaction->visitor->phone ?? '—' }}</td>
                <td>{{ $transaction->checkin_at ?? '—' }}</td>
                <td>{{ $transaction->checkout_at ?? '—' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; padding:30px;">No records found for this day.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
  <div class="section-title">Security & Authorization</div>

  <div class="security-box">

      <table class="security-table">

          <!-- HOST / ISSUED BY -->


          <tr>
              <td><strong>NIDC Host:</strong> {{$gatePass->user->first_name ?? '' }} {{$gatePass->user->last_name ?? '' }}</td>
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

        <!-- Gate 1 -->
        <tr>
            <td width="25%"><strong>Gate 1:</strong> ALLOWED / NOT ALLOWED</td>
            <td width="25%" style="text-transform: uppercase;">
                <strong>Name:</strong>
                {{ strtoupper(trim(($transaction->checkinUser->first_name ?? '') . ' ' . ($transaction->checkinUser->last_name ?? ''))) }}
            </td>
            <td width="25%"><strong>Date:</strong> {{ $transaction->checkin_at ?? '—' }}</td>
        </tr>

        <!-- Gate 2 -->
        <tr>
            <td width="25%"><strong>Gate 2:</strong> ALLOWED / NOT ALLOWED</td>
            <td width="25%" style="text-transform: uppercase;">
                <strong>Name:</strong>
                {{ strtoupper(trim(($transaction->checkoutUser->first_name ?? '') . ' ' . ($transaction->checkoutUser->last_name ?? ''))) }}
            </td>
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
