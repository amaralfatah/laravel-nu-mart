<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="#!" class="app-brand-link">

            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/images/logo-koperasi.svg') }}" alt="logo koperasi nahdatul ulama">

            </span>
            <span class="app-brand-text demo menu-text fw-bolder ms-2">NU Mart</span>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large d-xl-none ms-auto">
                <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
            </a>

        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        @if (Auth::user()->role == 'admingudang')
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('admingudang/dashboard*') ? 'active' : '' }} }}">
                <a href="{{ route('admingudang.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- Manajemen Produk -->
            <li
                class="menu-item {{ Request::is('admingudang/management-produk/*') || Request::is('admingudang/koleksi*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="layers" class="menu-icon"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul class="menu-sub">
                    <li class="menu-item @yield('produk-active')">
                        <a href="{{ route('admingudang.produk') }}" class="menu-link">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li
                        class="menu-item {{ Request::is('admingudang/management-produk/produk/tambah') ? 'active' : '' }}">
                        <a href="{{ route('admingudang.produk.tambah') }}" class="menu-link">
                            <div data-i18n="Tambah Produk">Tambah Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/management-produk/koleksi') ? 'active' : '' }}">
                        <a href="{{ route('admingudang.koleksi') }}" class="menu-link">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Produk -->

            <!-- Manajemen Inventori -->
            <li
                class="menu-item {{ Request::is('admingudang/pembelian-pemasok*') || Request::is('admingudang/laporan-stok*') || Request::is('admingudang/penyesuaian-stok') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="box" class="menu-icon"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul
                    class="menu-sub {{ Request::is('admingudang/pembelian-pemasok*') || Request::is('admingudang/laporan-stok*') || Request::is('admingudang/penyesuaian-stok*') ? 'open' : '' }}">
                    <li class="menu-item {{ Request::is('admingudang/pembelian-pemasok*') ? 'active' : '' }}">
                        <a href="{{ route('pembelian-pemasok.index') }}" class="menu-link">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/penyesuaian-stok') ? 'active' : '' }}">
                        <a href="{{ route('penyesuaian-stok.index') }}" class="menu-link">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/laporan-stok*') ? 'active' : '' }}">
                        <a href="{{ route('laporan-stok.index') }}" class="menu-link">
                            <div data-i18n="Laporan stok">Laporan Stok</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Inventori -->

            <!--  Pengaturan -->
            <li class="menu-item {{ Request::is('admingudang/pengaturan*') ? 'active open' : '' }} ">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="settings" class="menu-icon"></i>
                    <div data-i18n="Pengaturan">Pengaturan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('admin/discounts*') ? 'active' : '' }}">
                        <a href="" class="menu-link">
                            <div data-i18n="Diskon">Diskon</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/pengaturan/konten*') ? 'active' : '' }}">
                        <a href="{{ route('admingudang.pengaturan.konten') }}" class="menu-link">
                            <div data-i18n="Konten">Konten</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/banners*') ? 'active' : '' }}">
                        <a href="" class="menu-link">
                            <div data-i18n="Banner Promosi">Banner Promosi</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admingudang/pengaturan/toko*') ? 'active' : '' }}">
                        <a href="{{ route('admingudang.pengaturan.toko') }}" class="menu-link">
                            <div data-i18n="Toko">Toko</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        <!--  Pengaturan -->

        @if (Auth::user()->role == 'kasir')
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('kasir/dashboard') ? 'active' : false }}">
                <a href="{{ route('kasir.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- Manajemen Pesanan -->
            <li class="menu-item {{ Request::is('kasir/management-pesanan*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="monitor" class="menu-icon"></i>
                    <div data-i18n="Manajemen Pesanan">Manajemen Pesanan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('kasir/management-pesanan/pesanan-masuk*') ? 'active' : '' }}">
                        <a href="{{ route('kasir.management-pesanan.pesanan-masuk.get') }}" class="menu-link">
                            <div data-i18n="Pesanan Masuk">Pesanan Masuk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('kasir/management-pesanan/pos*') ? 'active' : '' }}">
                        <a href="{{ route('kasir.management-pesanan.pos.get') }}" class="menu-link">
                            <div data-i18n="POS">POS</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Pesanan -->

            <!-- laporan penjualan -->
            <li class="menu-item {{ Request::is('kasir/laporan-keuangan') ? 'active' : false }}">
                <a href="{{ route('kasir.laporan-keuangan.get') }}" class="menu-link">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Analytics">Laporan Penjualan</div>
                </a>
            </li>
        @endif
        <!-- laporan penjualan -->

        @if (Request::is('finance*'))
            <!-- Dashboard -->
            <li class="menu-item {{ Request::is('finance/dashboard') ? 'active' : false }}">
                <a href="" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
            <!-- Dashboard -->

            <!-- transaksi -->
            <li class="menu-item {{ Request::is('finance/transactions') ? 'active' : false }}">
                <a href="" class="menu-link">
                    <i data-feather="shuffle" class="menu-icon"></i>
                    <div data-i18n="Analytics"></i> Transaksi</div>
                </a>
            </li>
            <!-- transaksi -->

            <!-- Laporan penjualan -->
            <li class="menu-item {{ Request::is('finance/transactions/*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('finance/transactions/sales') ? 'active' : '' }}">
                        <a href="" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('finance/transactions/incomes') ? 'active' : '' }}">
                        <a href="" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Pemasukan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('finance/transactions/expense') ? 'active' : '' }}">
                        <a href="{{ route('transactions.expense-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Pengeluaran">Transaksi Pengeluaran</div>
                        </a>
                    </li>

                </ul>
            </li>
            <!-- laporan penjualan -->

            <!-- akun keuangan -->
            <li class="menu-item {{ Request::is('finance/financial-account') ? 'active' : false }}">
                <a href="{{ route('financial-account.index') }}" class="menu-link">
                    <i data-feather="credit-card" class="menu-icon"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
            <!-- akun keuangan -->

            <!-- laba rugi -->
            <li class="menu-item {{ Request::is('finance/profit-loss') ? 'active' : false }}">
                <a href="{{ route('profit-loss.index') }}" class="menu-link">
                    <i data-feather="trending-down" class="menu-icon"></i>
                    <div data-i18n="Laba Rugi"></i> Laba Rugi</div>
                </a>
            </li>
            <!-- laba rugi -->
        @endif


        @if (Request::is('supplier*'))
            <!-- dashboard pemasok -->
            <li class="menu-item {{ Request::is('supplier/dashboard') ? 'active' : false }}">
                <a href="{{ route('supplier.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard pemasok -->

            <!-- produk -->
            <li class="menu-item {{ Request::is('supplier/products') ? 'active' : false }}">
                <a href="{{ route('supplier.products') }}" class="menu-link">
                    <i data-feather="codesandbox" class="menu-icon"></i>
                    <div data-i18n="Produk"></i> Produk</div>
                </a>
            </li>
        @endif
        <!-- produk -->

        @if (Request::is('investor*'))
            <!-- dashboard investor -->
            <li class="menu-item {{ Request::is('investor/dashboard') ? 'active' : false }}">
                <a href="{{ route('investor.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard investor -->

            <!-- laporan penjualan investor -->
            <li class="menu-item {{ Request::is('investor/sales-report') ? 'active' : false }}">
                <a href="{{ route('investor.sales-report') }}" class="menu-link">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Analytics">Laporan Penjualan</div>
                </a>
            </li>
        @endif
        <!-- laporan penjualan investor -->

        @if (Request::is('manager*'))
            <!-- dashboard manajer -->
            <li class="menu-item {{ Request::is('manager/dashboard') ? 'active' : false }}">
                <a href="{{ route('manager.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
            <!-- dashboard manajer -->


            <!-- Manajemen Pengguna -->
            <li class="menu-item {{ Request::is('manager/users*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="users" class="menu-icon"></i>
                    <div data-i18n="Manajemen Pengguna">Manajemen Pengguna</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('manager/users') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}" class="menu-link">
                            <div data-i18n="Daftar Pengguna">Daftar Pengguna</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/users/create') ? 'active' : '' }}">
                        <a href="{{ route('users.create') }}" class="menu-link">
                            <div data-i18n="Tambah Pengguna">Tambah Pengguna</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Pengguna -->

            <!-- Manajemen Produk -->
            <li
                class="menu-item {{ Request::is('manager/management-products*') || Request::is('manager/management-collections*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="layers" class="menu-icon"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul
                    class="menu-sub {{ Request::is('manager/management-products*') || Request::is('manager/management-collections*') ? 'open' : '' }}">

                    <li
                        class="menu-item {{ Request::is('manager/management-products*') || Request::is('manager/management-products/edit') ? 'active' : '' }}">
                        <a href="{{ route('management-products.index') }}" class="menu-link">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-collections') ? 'active' : '' }}">
                        <a href="{{ route('management-collections.index') }}" class="menu-link">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Produk -->

            <!-- Manajemen Inventori -->
            <li
                class="menu-item {{ Request::is('manager/management-buying-supplies*') || Request::is('manager/management-stock-report*') || Request::is('manager/management-stock-changes') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="box" class="menu-icon"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul
                    class="menu-sub {{ Request::is('manager/management-buying-supplies*') || Request::is('manager/management-stock-report*') ? 'open' : '' }}">
                    <li class="menu-item {{ Request::is('manager/management-buying-supplies*') ? 'active' : '' }}">
                        <a href="{{ route('management-buying-supplies.index') }}" class="menu-link">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-stock-changes') ? 'active' : '' }}">
                        <a href="{{ route('management-stock-changes.index') }}" class="menu-link">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/management-stock-report*') ? 'active' : '' }}">
                        <a href="{{ route('management-stock-report.index') }}" class="menu-link">
                            <div data-i18n="Laporan stok">Laporan Stok</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Inventori -->

            <!-- Laporan penjualan, pemasukan dan pengeluaran -->
            <li class="menu-item {{ Request::is('manager/transactions/*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('manager/transactions/sales') ? 'active' : '' }}">
                        <a href="{{ route('management-transactions.sales-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/incomes') ? 'active' : '' }}">
                        <a href="{{ route('management-transactions.income-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Pemasukan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/expense') ? 'active' : '' }}">
                        <a href="{{ route('management-transactions.expense-transaction-report') }}"
                            class="menu-link">
                            <div data-i18n="Transaksi Pengeluaran">Transaksi Pengeluaran</div>
                        </a>
                    </li>

                </ul>
            </li>

            <!-- akun keuangan -->
            <li class="menu-item {{ Request::is('manager/financial-account') ? 'active' : false }}">
                <a href="{{ route('management-financial-account.index') }}" class="menu-link">
                    <i data-feather="credit-card" class="menu-icon"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
            <!-- akun keuangan -->

            <!-- laba rugi -->
            <li class="menu-item {{ Request::is('manager/profit-loss') ? 'active' : false }}">
                <a href="{{ route('management-profit-loss.index') }}" class="menu-link">
                    <i data-feather="trending-down" class="menu-icon"></i>
                    <div data-i18n="Laba Rugi"></i> Laba Rugi</div>
                </a>
            </li>
            <!-- laba rugi -->
        @endif

    </ul>

    <hr>
    <div class="d-flex align-items-center dropdown p-2">
        <a href="#" class="d-flex align-items-center link-dark text-decoration-none dropdown-toggle"
            id="dropdownUser2" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="profile picture" width="32" height="32"
                class="rounded-circle me-2">
            <div class="d-flex flex-column">
                <span class="fw-bold">{{ Auth::user()->username }}</span>
                <span class="text-muted fs-6">Role - {{ Auth::user()->role }}</span>
            </div>
        </a>
        <a href="#!" class="text-decoration-none link-secondary ms-auto">
            <i data-feather="log-out"></i>
        </a>
        <ul class="dropdown-menu text-small shadow m-0" aria-labelledby="dropdownUser2" style="">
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
