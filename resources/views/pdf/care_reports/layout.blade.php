<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title ?? 'Monthly Child Progress Report - LAZ GSC' }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm 15mm 15mm;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.45;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        .page-break {
            page-break-after: always;
            clear: both;
        }

        /* Utility classes */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        .w-full { width: 100%; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .text-xs { font-size: 10px; }
        .text-sm { font-size: 12px; }
        .text-base { font-size: 14px; }
        .text-lg { font-size: 16px; }
        .text-xl { font-size: 18px; }
        .font-bold { font-weight: bold; }
        .font-semibold { font-weight: 600; }
        .uppercase { text-transform: uppercase; }
        .tracking-wide { letter-spacing: 0.5px; }

        /* Brand Colors (Official #077A97) */
        .text-teal { color: #077A97; }
        .text-teal-dark { color: #095E70; }
        .text-slate-muted { color: #64748b; }
        .text-slate-dark { color: #0f172a; }
        .bg-teal-light { background-color: #EDF6F8; }
        .bg-slate-light { background-color: #F1F6F7; }

        /* Card container */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            background-color: #ffffff;
            margin-bottom: 12px;
            padding: 10px 12px;
        }

        .card-header {
            border-bottom: 1px solid #F1F6F7;
            padding-bottom: 6px;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #077A97;
        }

        /* Header Table */
        .header-table td {
            vertical-align: middle;
        }

        .logo-box {
            width: 48px;
            height: 48px;
            background-color: #077A97;
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            line-height: 48px;
            border-radius: 5px;
            font-size: 14px;
        }

        .highlight-badge {
            background-color: #EDF6F8;
            color: #077A97;
            border: 1px solid #D4EAEF;
            padding: 2px 8px;
            border-radius: 5px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
        }

        .tag-pill {
            background-color: #F1F6F7;
            color: #334155;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 10px;
            font-weight: 600;
        }

        /* Highlight Boxes */
        .highlight-col {
            padding: 8px 10px;
            background-color: #F8FAFC;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            text-align: center;
        }

        /* Photo Grid */
        .photo-frame {
            width: 100%;
            height: 140px;
            background-color: #F1F6F7;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            text-align: center;
            overflow: hidden;
            margin-bottom: 4px;
        }

        .photo-caption {
            font-size: 9px;
            color: #475569;
            text-align: center;
            line-height: 1.3;
        }

        /* Footer */
        .doc-footer {
            margin-top: 15px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    @yield('content')

</body>
</html>

