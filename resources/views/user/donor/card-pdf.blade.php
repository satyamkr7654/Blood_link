<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>BloodLink Donor Certificate</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            background: #f8fafc;
            margin: 0;
            padding: 24px;
        }
        .certificate {
            max-width: 760px;
            margin: 0 auto;
            background: #ffffff;
            border: 3px solid #dc2626;
            border-radius: 20px;
            padding: 28px 34px;
            box-sizing: border-box;
        }
        .header {
            border-bottom: 2px solid #fee2e2;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .brand {
            color: #dc2626;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }
        .title {
            font-size: 34px;
            font-weight: 800;
            color: #991b1b;
            margin: 0;
            line-height: 1.1;
        }
        .subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-top: 8px;
        }
        .recipient {
            text-align: center;
            margin: 20px 0 22px;
            padding: 14px;
            border: 1px dashed #fca5a5;
            border-radius: 12px;
            background: #fff5f5;
        }
        .recipient .small {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .recipient .name {
            margin-top: 6px;
            font-size: 28px;
            font-weight: 800;
            color: #111827;
        }
        .grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        .grid td {
            padding: 8px 4px;
            font-size: 14px;
            border-bottom: 1px solid #f3f4f6;
            vertical-align: top;
        }
        .label {
            width: 200px;
            color: #6b7280;
            font-weight: 600;
        }
        .value {
            color: #111827;
            font-weight: 700;
        }
        .status {
            margin-top: 16px;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
        }
        .eligible { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .cooldown { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .footer {
            margin-top: 26px;
            border-top: 2px solid #fee2e2;
            padding-top: 16px;
        }
        .verify {
            margin-top: 18px;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            background: #f9fafb;
        }
        .verify-title {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 8px;
        }
        .verify-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .verify-grid td {
            vertical-align: top;
        }
        .verify-code {
            font-size: 13px;
            font-weight: 800;
            color: #111827;
        }
        .verify-note {
            font-size: 11px;
            color: #6b7280;
            margin-top: 6px;
            line-height: 1.4;
        }
        .qr-box {
            width: 170px;
            text-align: right;
        }
        .qr-image {
            width: 95px;
            height: 95px;
            display: inline-block;
            border: 1px solid #e5e7eb;
            background: #fff;
            padding: 4px;
            border-radius: 8px;
        }
        .qr-label {
            font-size: 10px;
            color: #6b7280;
            margin-top: 4px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            width: 50%;
            vertical-align: bottom;
            font-size: 12px;
            color: #6b7280;
        }
        .signature-line {
            margin-top: 24px;
            border-top: 1px solid #9ca3af;
            width: 240px;
            padding-top: 6px;
            font-size: 12px;
            color: #374151;
        }
        .signature-image {
            width: 170px;
            height: auto;
            margin-bottom: 4px;
        }
        .seal {
            text-align: right;
        }
        .seal-badge {
            display: inline-block;
            border: 2px solid #dc2626;
            color: #dc2626;
            font-weight: 800;
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 12px;
            letter-spacing: 0.6px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <div class="brand">BloodLink Management System</div>
            <h1 class="title">Donor Certification</h1>
            <div class="subtitle">This certificate verifies the registered donor profile and donation eligibility status.</div>
        </div>

        <div class="recipient">
            <div class="small">This is proudly awarded to</div>
            <div class="name">{{ $user->name }}</div>
        </div>

        <table class="grid">
            <tr>
                <td class="label">Email</td>
                <td class="value">{{ $user->email }}</td>
            </tr>
            <tr>
                <td class="label">Blood Group</td>
                <td class="value">{{ $user->blood_group ?? 'Not Set' }}</td>
            </tr>
            <tr>
                <td class="label">Donor Registered On</td>
                <td class="value">{{ optional($user->donor_registered_at)->format('d M Y') ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Last Donation Date</td>
                <td class="value">{{ optional($user->last_donation_at)->format('d M Y') ?? 'Not Recorded' }}</td>
            </tr>
            <tr>
                <td class="label">Total Donations</td>
                <td class="value">{{ $user->total_donations }}</td>
            </tr>
            <tr>
                <td class="label">Donor Points</td>
                <td class="value">{{ $user->donor_points }}</td>
            </tr>
        </table>

        @if($isEligible)
            <div class="status eligible">Eligibility Status: Eligible to Donate</div>
        @else
            <div class="status cooldown">
                Eligibility Status: Eligible on {{ optional($nextEligibleDate)->format('d M Y') ?? 'N/A' }}
            </div>
        @endif

        <div class="verify">
            <div class="verify-title">Certificate Verification</div>
            <table class="verify-grid">
                <tr>
                    <td>
                        <div class="verify-code">Certificate ID: {{ $certificateId }}</div>
                        <div class="verify-note">
                            Scan the QR code to access encoded certificate verification details.
                            This ID is unique for every donor certificate.
                        </div>
                    </td>
                    <td class="qr-box">
                        <img src="{{ $qrDataUri }}" alt="Certificate QR" class="qr-image">
                        <div class="qr-label">Scan to verify</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            <table class="footer-table">
                <tr>
                    <td>
                        @if(!empty($signatureDataUri))
                            <img src="{{ $signatureDataUri }}" alt="Authorized Signature" class="signature-image">
                        @endif
                        <div class="signature-line">Authorized Signature</div>
                    </td>
                    <td class="seal">
                        <span class="seal-badge">VERIFIED DONOR</span>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
