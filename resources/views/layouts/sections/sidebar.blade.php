<aside class="layout-menu menu-vertical menu bg-menu-theme" id="layout-menu">
    <div class="app-brand demo">
        <a class="app-brand-link" href="#!">

            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/images/logo-koperasi.svg') }}" alt="logo koperasi nahdatul ulama">

            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">NU Mart</span>
            <a class="layout-menu-toggle menu-link text-large d-xl-none ms-auto" href="javascript:void(0);">
                <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
            </a>

        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @if (Auth::user()->role == 'admingudang')
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('admingudang/dashboard*') ? 'active' : '' }} }}">
                <a class="menu-link" href="{{ route('admingudang.dashboard') }}">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- Manajemen Produk -->
            <li
                class="menu-item {{ Request::is('admingudang/management-produk/*') || Request::is('admingudang/koleksi*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="layers"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul class="menu-sub">
                    <li class="menu-item @yield('produk-active')">
                        <a class="menu-link" href="{{ route('admingudang.produk') }}">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admingudang/management-produk/produk/tambah') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('admingudang.produk.tambah') }}">
                            <div data-i18n="Tambah Produk">Tambah Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/management-produk/koleksi') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('admingudang.koleksi') }}">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Produk -->

            <!-- Manajemen Inventori -->
            <li class="menu-item {{ Request::is('admingudang/manajemen-inventori*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="box"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul class="menu-sub">
                    <li
                        class="menu-item {{ Request::is('admingudang/manajemen-inventori/pembelian*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('pembelian-pemasok.index') }}">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admingudang/manajemen-inventori/penyesuaian-stok') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('penyesuaian-stok.index') }}">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admingudang/manajemen-inventori/laporan-stok*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('laporan-stok.index') }}">
                            <div data-i18n="Laporan stok">Laporan Stok</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Inventori -->

            <!--  Pengaturan -->
            <li
                class="menu-item {{ Request::is('admingudang/pengaturan*') || Request::is('admingudang/discounts*') || Request::is('admingudang/pengaturan/konten*') || Request::is('admingudang/banners*') || Request::is('admingudang/jasa-pengiriman*') || Request::is('admingudang/tanda-tangan*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="settings"></i>
                    <div data-i18n="Pengaturan">Pengaturan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('admin/discounts*') ? 'active' : '' }}">
                        <a class="menu-link" href="">
                            <div data-i18n="Diskon">Diskon</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/pengaturan/konten*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('admingudang.pengaturan.konten') }}">
                            <div data-i18n="Konten">Konten</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/banners*') ? 'active' : '' }}">
                        <a class="menu-link" href="">
                            <div data-i18n="Banner Promosi">Banner Promosi</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/pengaturan/toko*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('admingudang.pengaturan.toko') }}">
                            <div data-i18n="Toko">Toko</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/pengaturan/jasa-pengiriman') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('jasa-pengiriman.index') }}">
                            <div data-i18n="Jasa Pengiriman">Jasa Pengiriman</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/tanda-tangan') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('tanda-tangan.index') }}">
                            <div data-i18n="Jasa Pengiriman">Tanda Tangan</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        <!--  Pengaturan -->

        @if (Auth::user()->role == 'kasir')
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('kasir/dashboard') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('kasir.dashboard') }}">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- Manajemen Pesanan -->
            <li class="menu-item {{ Request::is('kasir/management-pesanan*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="monitor"></i>
                    <div data-i18n="Manajemen Pesanan">Manajemen Pesanan</div>
                </a>
                <ul class="menu-sub">
                    <li
                        class="menu-item {{ Request::is('kasir/management-pesanan/pesanan-masuk*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('kasir.management-pesanan.pesanan-masuk.get') }}">
                            <div data-i18n="Pesanan Masuk">Pesanan Masuk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('kasir/management-pesanan/pos*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('kasir.management-pesanan.pos.get') }}">
                            <div data-i18n="POS">POS</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Pesanan -->

            <!-- laporan penjualan -->
            <li class="menu-item {{ Request::is('kasir/laporan-keuangan') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('kasir.laporan-keuangan.get') }}">
                    <i class="menu-icon" data-feather="file-text"></i>
                    <div data-i18n="Analytics">Laporan Penjualan</div>
                </a>
            </li>
        @endif
        <!-- laporan penjualan -->

        @if (Request::is('finance*'))
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('finance/dashboard') ? 'active' : false }}">
                <a class="menu-link" href="">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- transaksi -->
            <li class="menu-item {{ Request::is('finance/transactions') ? 'active' : false }}">
                <a class="menu-link" href="">
                    <i class="menu-icon" data-feather="shuffle"></i>
                    <div data-i18n="Analytics"></i> Transaksi</div>
                </a>
            </li>
            <!-- transaksi -->

            <!-- Laporan penjualan -->
            <li class="menu-item {{ Request::is('finance/transactions/*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="file-text"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('finance/transactions/sales') ? 'active' : '' }}">
                        <a class="menu-link" href="">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('finance/transactions/incomes') ? 'active' : '' }}">
                        <a class="menu-link" href="">
                            <div data-i18n="Transaksi Penjualan">Transaksi Pemasukan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('finance/transactions/expense') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('transactions.expense-transaction-report') }}">
                            <div data-i18n="Transaksi Pengeluaran">Transaksi Pengeluaran</div>
                        </a>
                    </li>

                </ul>
            </li>
            <!-- laporan penjualan -->

            <!-- akun keuangan -->
            <li class="menu-item {{ Request::is('finance/financial-account') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('financial-account.index') }}">
                    <i class="menu-icon" data-feather="credit-card"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
            <!-- akun keuangan -->

            <!-- laba rugi -->
            <li class="menu-item {{ Request::is('finance/profit-loss') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('profit-loss.index') }}">
                    <i class="menu-icon" data-feather="trending-down"></i>
                    <div data-i18n="Laba Rugi"></i> Laba Rugi</div>
                </a>
            </li>
            <!-- laba rugi -->
        @endif

        @if (Request::is('supplier*'))
            <!-- dashboard pemasok -->
            <li class="menu-item {{ Request::is('supplier/dashboard') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('supplier.dashboard') }}">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard pemasok -->

            <!-- produk -->
            <li class="menu-item {{ Request::is('supplier/products') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('supplier.products') }}">
                    <i class="menu-icon" data-feather="codesandbox"></i>
                    <div data-i18n="Produk"></i> Produk</div>
                </a>
            </li>
        @endif
        <!-- produk -->

        @if (Request::is('investor*'))
            <!-- dashboard investor -->
            <li class="menu-item {{ Request::is('investor/dashboard') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('investor.dashboard') }}">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard investor -->

            <!-- laporan penjualan investor -->
            <li class="menu-item {{ Request::is('investor/sales-report') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('investor.sales-report') }}">
                    <i class="menu-icon" data-feather="file-text"></i>
                    <div data-i18n="Analytics">Laporan Penjualan</div>
                </a>
            </li>
        @endif
        <!-- laporan penjualan investor -->

        @if (Request::is('manager*'))
            <!-- dashboard manajer -->
            <li class="menu-item {{ Request::is('manager/dashboard') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('manager.dashboard') }}">
                    <i class="menu-icon" data-feather="bar-chart-2"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard manajer -->

            <!-- Manajemen Pengguna -->
            <li class="menu-item {{ Request::is('manager/users*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="users"></i>
                    <div data-i18n="Manajemen Pengguna">Manajemen Pengguna</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('manager/users') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('users.index') }}">
                            <div data-i18n="Daftar Pengguna">Daftar Pengguna</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/users/create') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('users.create') }}">
                            <div data-i18n="Tambah Pengguna">Tambah Pengguna</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Pengguna -->

            <!-- Manajemen Produk -->
            <li
                class="menu-item {{ Request::is('manager/management-products*') || Request::is('manager/management-collections*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="layers"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul
                    class="menu-sub {{ Request::is('manager/management-products*') || Request::is('manager/management-collections*') ? 'open' : '' }}">

                    <li
                        class="menu-item {{ Request::is('manager/management-products*') || Request::is('manager/management-products/edit') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-products.index') }}">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-collections') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-collections.index') }}">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Produk -->

            <!-- Manajemen Inventori -->
            <li
                class="menu-item {{ Request::is('manager/management-buying-supplies*') || Request::is('manager/management-stock-report*') || Request::is('manager/management-stock-changes') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="box"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul
                    class="menu-sub {{ Request::is('manager/management-buying-supplies*') || Request::is('manager/management-stock-report*') ? 'open' : '' }}">
                    <li class="menu-item {{ Request::is('manager/management-buying-supplies*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-buying-supplies.index') }}">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-stock-changes') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-stock-changes.index') }}">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-stock-report*') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-stock-report.index') }}">
                            <div data-i18n="Laporan stok">Laporan Stok</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Inventori -->

            <!-- Laporan penjualan, pemasukan dan pengeluaran -->
            <li class="menu-item {{ Request::is('manager/transactions/*') ? 'active open' : '' }}">
                <a class="menu-link menu-toggle" href="javascript:void(0);">
                    <i class="menu-icon" data-feather="file-text"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('manager/transactions/sales') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-transactions.sales-transaction-report') }}">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/incomes') ? 'active' : '' }}">
                        <a class="menu-link" href="{{ route('management-transactions.income-transaction-report') }}">
                            <div data-i18n="Transaksi Penjualan">Transaksi Pemasukan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/expense') ? 'active' : '' }}">
                        <a class="menu-link"
                            href="{{ route('management-transactions.expense-transaction-report') }}">
                            <div data-i18n="Transaksi Pengeluaran">Transaksi Pengeluaran</div>
                        </a>
                    </li>

                </ul>
            </li>

            <!-- akun keuangan -->
            <li class="menu-item {{ Request::is('manager/financial-account') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('management-financial-account.index') }}">
                    <i class="menu-icon" data-feather="credit-card"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
            <!-- akun keuangan -->

            <!-- laba rugi -->
            <li class="menu-item {{ Request::is('manager/profit-loss') ? 'active' : false }}">
                <a class="menu-link" href="{{ route('management-profit-loss.index') }}">
                    <i class="menu-icon" data-feather="trending-down"></i>
                    <div data-i18n="Laba Rugi"></i> Laba Rugi</div>
                </a>
            </li>
            <!-- laba rugi -->
        @endif

    </ul>

    <hr>
    <div class="d-flex align-items-center dropdown p-2">
        <a class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle" id="dropdownUser2"
            data-bs-toggle="dropdown" href="#" aria-expanded="false">
            <img class="rounded-circle me-2" src="https://github.com/mdo.png" alt="profile picture" width="32"
                height="32">
            <div class="d-flex flex-column">
                <span class="fw-bold">{{ Auth::user()->username }}</span>
                <span class="text-muted fs-6">Role - {{ Auth::user()->role }}</span>
            </div>
        </a>
        <a class="text-decoration-none link-secondary ms-auto" href="#!">
            <i data-feather="log-out"></i>
        </a>
        <ul class="dropdown-menu text-small m-0 shadow" aria-labelledby="dropdownUser2" style="">
            <li>
                <a class="dropdown-item" href="{{ url(Auth::user()->role . '/profile/' . Auth::user()->id) }}">
                    My Profile
                </a>
            </li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="{{ url('/logout') }}">Logout</a></li>
        </ul>
    </div>
</aside>
