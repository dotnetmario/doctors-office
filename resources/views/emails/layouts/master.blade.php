<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

</head>

<body style="
    margin:0;
    padding:30px 15px;
    background:#F4F8FA;
    font-family:Arial,Helvetica,sans-serif;
    color:#334155;
">

    <div style="
        max-width:600px;
        margin:auto;
        background:#ffffff;
        border-radius:12px;
        overflow:hidden;
        box-shadow:0 4px 15px rgba(0,0,0,.06);
    ">

        <div style="
            background:#0D9488;
            padding:25px 0;
            text-align:center;
        ">
            <div style="
                display:inline-block;
                vertical-align:middle;
                color:#fff;
            ">
                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 16 16" style="
                    width:32px;
                    height:32px;
                    vertical-align:middle;
                    margin-right:8px;
                ">
                    <path
                        d="M1.475 9C2.702 10.84 4.779 12.871 8 15c3.221-2.129 5.298-4.16 6.525-6H12a.5.5 0 0 1-.464-.314l-1.457-3.642-1.598 5.593a.5.5 0 0 1-.945.049L5.889 6.568l-1.473 2.21A.5.5 0 0 1 4 9z" />
                    <path
                        d="M.88 8C-2.427 1.68 4.41-2 7.823 1.143q.09.083.176.171a3 3 0 0 1 .176-.17C11.59-2 18.426 1.68 15.12 8h-2.783l-1.874-4.686a.5.5 0 0 0-.945.049L7.921 8.956 6.464 5.314a.5.5 0 0 0-.88-.091L3.732 8z" />
                </svg>
                <span style="
                    vertical-align:middle;
                    font-size:18px;
                    font-weight:600;
                    color:#fff;
                ">
                    {{ config('app.name') }}</span>
            </div>
        </div>

        <div style="
            padding:35px 30px;
            line-height:1.7;
            font-size:15px;
        ">
            @yield('content')
        </div>

        <div style="
            background:#F8FAFC;
            padding:20px;
            text-align:center;
            font-size:12px;
            color:#64748B;
        ">
            <p>
                {{ __('app.automated-email') }} {{ config('app.name') }}.
            </p>

            <p>
                &copy; {{ date('Y') }}
                {{ config('app.name') }}.
                {{ __('app.all-rights-reserved') }}
            </p>
        </div>

    </div>

</body>

</html>