<header>
    <h1 style="text-align: center;">My Personal Website</h1>
    <nav>
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : ''}}">
                <a href="{{ route('beranda') }}">Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : ''}}">
                <a href="{{ route('datadiri') }}">Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas') ? 'active' : ''}}">
                <a href="{{ route('aktivitas') }}">Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : ''}}">
                <a href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </nav>
</header>

<style>
    nav ul {
        list-style-type: none;
        padding: 0;
        margin: 10px 0 0 0; /* hilangkan margin kiri */
        display: flex;
        justify-content: flex-start; /* rata kiri */
        gap: 20px; /* jarak antar menu */
    }

    nav ul li a {
        text-decoration: none;
        color: black;
        font-size: 18px;
    }

    nav ul li.active a {
        font-weight: bold;
        color: blue;
        border-bottom: 2px solid blue;
    }

    header {
        margin-bottom: 25px; /* jarak ke bawah */
        border-bottom: 1px solid #ddd; /* biar rapi */
        padding-bottom: 10px;
    }
</style>
