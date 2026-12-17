
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title')</title>

    <style>
        body {
            margin: 0;
            background: #080b18;
            color: #dceaff;
            font-family: 'Segoe UI', sans-serif;
        }

        /* NAVBAR SYSTEM */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            background: linear-gradient(90deg, #0b1429, #101e3c, #0b1429);
            border-bottom: 1px solid #3479d9;
            box-shadow: 0 0 20px rgba(0, 110, 255, 0.2);
        }

        .navbar-logo {
            font-size: 22px;
            font-weight: bold;
            color: #72c8ff;
            text-shadow: 0 0 12px #008cff;
            letter-spacing: 3px;
        }

        .navbar-menu {
            display: flex;
            gap: 15px;
        }

        .nav-btn {
            text-decoration: none;
            color: #8acbff;
            padding: 10px 20px;
            border: 1px solid #28558f;
            border-radius: 6px;
            background: #0c1930;
            transition: 0.3s;
            font-weight: bold;
        }

        .nav-btn:hover {
            background: #167cff;
            color: white;
            border-color: #75caff;
            box-shadow: 0 0 15px #168cff;
            transform: translateY(-2px);
        }

        .nav-home {
            border-color: #3479d9;
        }

        .nav-create {
            background: linear-gradient(90deg, #123c7d, #006cff);
            color: white;
        }

        .navbar-status {
            color: #426ba8;
            font-size: 12px;
            letter-spacing: 2px;
        }

        @media(max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }

            .navbar-menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .navbar-status {
                text-align: center;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">

        <div class="navbar-logo">
            ⚡ SYSTEM
        </div>

        <div class="navbar-menu">

            <a href="{{ route('products.index') }}"
               class="nav-btn nav-home">
                🏠 หน้าแรก
            </a>

            <a href="{{ route('products.create') }}"
               class="nav-btn nav-create">
                ✦ เพิ่มสินค้า
            </a>

        </div>

        <div class="navbar-status">
            HUNTER MANAGEMENT SYSTEM
        </div>

    </nav>

    @yield('content')

</body>
</html>
