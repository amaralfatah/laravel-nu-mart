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
        <!-- Dashboard -->
        @if (Request::is('admin*'))
            <li class="menu-item {{ Request::is('admin/dashboard') ? 'active' : false }}">
                <a href="{{ route('admin.index') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
        @endif
        <!-- Dashboard -->

        <!-- Manajemen Produk -->
        @if (Request::is('admin*'))
            <li
                class="menu-item {{ Request::is('admin/products*') || Request::is('admin/collections*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="layers" class="menu-icon"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul
                    class="menu-sub {{ Request::is('admin/products*') || Request::is('admin/collections*') ? 'open' : '' }}">

                    <li
                        class="menu-item {{ Request::is('admin/products') || Request::is('admin/products/edit') ? 'active' : '' }}">
                        <a href="{{ route('products.index') }}" class="menu-link">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li class="menu-item  {{ Request::is('admin/products/create') ? 'active' : '' }}">
                        <a href="{{ route('products.create') }}" class="menu-link">
                            <div data-i18n="Tambah Produk">Tambah Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/collections') ? 'active' : '' }}">
                        <a href="{{ route('collections.index') }}" class="menu-link">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        <!-- Manajemen Produk -->

        <!-- Manajemen Inventori -->
        @if (Request::is('admin*'))
            <li
                class="menu-item {{ Request::is('admin/buying-supplies*') || Request::is('admin/stock-report*') || Request::is('admin/stock-changes') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="box" class="menu-icon"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul
                    class="menu-sub {{ Request::is('admin/buying-supplies*') || Request::is('admin/stock-report*') ? 'open' : '' }}">
                    <li class="menu-item {{ Request::is('admin/buying-supplies*') ? 'active' : '' }}">
                        <a href="{{ route('buying-supplies.index') }}" class="menu-link">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/stock-changes') ? 'active' : '' }}">
                        <a href="{{ route('stock-changes.index') }}" class="menu-link">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/stock-report*') ? 'active' : '' }}">
                        <a href="{{ route('stock-report.index') }}" class="menu-link">
                            <div data-i18n="Laporan stok">Laporan Stok</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        <!-- Manajemen Inventori -->

        <!--  Pengaturan -->
        @if (Request::is('admin*'))
            <li
                class="menu-item {{ Request::is('admin/discounts*') || Request::is('admin/articles*') || Request::is('admin/banners*') || Request::is('admin/setting-store*') ? 'active open' : '' }} ">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="settings" class="menu-icon"></i>
                    <div data-i18n="Pengaturan">Pengaturan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('admin/discounts*') ? 'active' : '' }}">
                        <a href="{{ route('discounts.index') }}" class="menu-link">
                            <div data-i18n="Diskon">Diskon</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/articles*') ? 'active' : '' }}">
                        <a href="{{ route('articles.index') }}" class="menu-link">
                            <div data-i18n="Konten">Konten</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/banners*') ? 'active' : '' }}">
                        <a href="{{ route('banners.index') }}" class="menu-link">
                            <div data-i18n="Banner Promosi">Banner Promosi</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('admin/setting-store*') ? 'active' : '' }}">
                        <a href="{{ route('setting-store.edit') }}" class="menu-link">
                            <div data-i18n="Toko">Toko</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        <!--  Pengaturan -->

        <!-- Dashboard -->
        @if (Request::is('cashier*'))
            <li class="menu-item {{ Request::is('cashier/dashboard') ? 'active' : false }}">
                <a href="{{ route('cashier.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
        @endif
        <!-- Dashboard -->

        <!-- Manajemen Pesanan -->
        @if (Request::is('cashier*'))
            <li
                class="menu-item {{ Request::is('cashier/orders*') || Request::is('cashier/cashier*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="monitor" class="menu-icon"></i>
                    <div data-i18n="Manajemen Pesanan">Manajemen Pesanan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('cashier/orders*') ? 'active' : '' }}">
                        <a href="{{ route('orders.index') }}" class="menu-link">
                            <div data-i18n="Pesanan Masuk">Pesanan Masuk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('cashier/cashier*') ? 'active' : '' }}">
                        <a href="{{ route('cashier.index') }}" class="menu-link">
                            <div data-i18n="Kasir">Kasir</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        <!-- Manajemen Pesanan -->

        <!-- laporan penjualan -->
        @if (Request::is('cashier*'))
            <li class="menu-item {{ Request::is('cashier/sales-report') ? 'active' : false }}">
                <a href="{{ route('sales-report.index') }}" class="menu-link">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Analytics">Laporan Penjualan</div>
                </a>
            </li>
        @endif
        <!-- laporan penjualan -->

        <!-- Dashboard -->
        @if (Request::is('finance*'))
            <li class="menu-item {{ Request::is('finance/dashboard') ? 'active' : false }}">
                <a href="{{ route('finance.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Analytics">Dashboard</div>
                </a>
            </li>
        @endif
        <!-- Dashboard -->

        <!-- transaksi -->
        @if (Request::is('finance*'))
            <li class="menu-item {{ Request::is('finance/transactions') ? 'active' : false }}">
                <a href="{{ route('transactions.create') }}" class="menu-link">
                    <i data-feather="shuffle" class="menu-icon"></i>
                    <div data-i18n="Analytics"></i> Transaksi</div>
                </a>
            </li>
        @endif
        <!-- transaksi -->

        <!-- Laporan penjualan -->
        @if (Request::is('finance*'))
            <li class="menu-item {{ Request::is('finance/transactions/*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="file-text" class="menu-icon"></i>
                    <div data-i18n="Laporan">Laporan</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ Request::is('finance/transactions/sales') ? 'active' : '' }}">
                        <a href="{{ route('transactions.sales-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('finance/transactions/incomes') ? 'active' : '' }}">
                        <a href="{{ route('transactions.income-transaction-report') }}" class="menu-link">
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
        @endif
        <!-- laporan penjualan -->

        <!-- akun keuangan -->
        @if (Request::is('finance*'))
            <li class="menu-item {{ Request::is('finance/financial-account') ? 'active' : false }}">
                <a href="{{ route('financial-account.index') }}" class="menu-link">
                    <i data-feather="credit-card" class="menu-icon"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
        @endif
        <!-- akun keuangan -->

        <!-- laba rugi -->
        @if (Request::is('finance*'))
            <li class="menu-item {{ Request::is('finance/profit-loss') ? 'active' : false }}">
                <a href="{{ route('profit-loss.index') }}" class="menu-link">
                    <i data-feather="trending-down" class="menu-icon"></i>
                    <div data-i18n="Laba Rugi"></i> Laba Rugi</div>
                </a>
            </li>
        @endif
        <!-- laba rugi -->


        <!-- dashboard pemasok -->
        @if (Request::is('supplier*'))
            <li class="menu-item {{ Request::is('supplier/dashboard') ? 'active' : false }}">
                <a href="{{ route('supplier.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
        @endif
        <!-- dashboard pemasok -->

        <!-- produk -->
        @if (Request::is('supplier*'))
            <li class="menu-item {{ Request::is('supplier/products') ? 'active' : false }}">
                <a href="{{ route('supplier.products') }}" class="menu-link">
                    <i data-feather="codesandbox" class="menu-icon"></i>
                    <div data-i18n="Produk"></i> Produk</div>
                </a>
            </li>
        @endif
        <!-- produk -->

        <!-- dashboard investor -->
        @if (Request::is('investor*'))
            <li class="menu-item {{ Request::is('investor/dashboard') ? 'active' : false }}">
                <a href="{{ route('investor.dashboard') }}" class="menu-link">
                    <i data-feather="bar-chart-2" class="menu-icon"></i>
                    <div data-i18n="Dashboard"></i> Dashboard</div>
                </a>
            </li>
        @endif
        <!-- dashboard investor -->

        <!-- laporan penjualan investor -->
        @if (Request::is('investor*'))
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
                class="menu-item {{ Request::is('manager/products*') || Request::is('manager/collections*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="layers" class="menu-icon"></i>
                    <div data-i18n="Manajemen Produk">Manajemen Produk</div>
                </a>
                <!-- Tambahkan kelas 'open' ke <ul> ketika route aktif -->
                <ul
                    class="menu-sub {{ Request::is('manager/products*') || Request::is('manager/collections*') ? 'open' : '' }}">

                    <li
                        class="menu-item {{ Request::is('manager/products*') || Request::is('manager/products/edit') ? 'active' : '' }}">
                        <a href="{{ route('products.index') }}" class="menu-link">
                            <div data-i18n="Produk">Produk</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/collections') ? 'active' : '' }}">
                        <a href="{{ route('collections.index') }}" class="menu-link">
                            <div data-i18n="Koleksi">Koleksi</div>
                        </a>
                    </li>
                </ul>
            </li>
            <!-- Manajemen Produk -->

            <!-- Manajemen Inventori -->
            <li
                class="menu-item {{ Request::is('manager/buying-supplies*') || Request::is('manager/stock-report*') || Request::is('manager/stock-changes') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i data-feather="box" class="menu-icon"></i>
                    <div data-i18n="Manajemen Inventori">Manajemen Inventori</div>
                </a>
                <ul
                    class="menu-sub {{ Request::is('manager/buying-supplies*') || Request::is('manager/stock-report*') ? 'open' : '' }}">
                    <li class="menu-item {{ Request::is('manager/buying-supplies*') ? 'active' : '' }}">
                        <a href="{{ route('buying-supplies.index') }}" class="menu-link">
                            <div data-i18n="Pembelian">Pembelian</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/stock-changes') ? 'active' : '' }}">
                        <a href="{{ route('stock-changes.index') }}" class="menu-link">
                            <div data-i18n="Histori Perubahan stok">Histori Perubahan stok</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/stock-report*') ? 'active' : '' }}">
                        <a href="{{ route('stock-report.index') }}" class="menu-link">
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
                        <a href="{{ route('transactions.sales-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Penjualan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/incomes') ? 'active' : '' }}">
                        <a href="{{ route('transactions.income-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Penjualan">Transaksi Pemasukan</div>
                        </a>
                    </li>
                    <li class="menu-item {{ Request::is('manager/transactions/expense') ? 'active' : '' }}">
                        <a href="{{ route('transactions.expense-transaction-report') }}" class="menu-link">
                            <div data-i18n="Transaksi Pengeluaran">Transaksi Pengeluaran</div>
                        </a>
                    </li>

                </ul>
            </li>

            <!-- akun keuangan -->
            <li class="menu-item {{ Request::is('manager/financial-account') ? 'active' : false }}">
                <a href="{{ route('financial-account.index') }}" class="menu-link">
                    <i data-feather="credit-card" class="menu-icon"></i>
                    <div data-i18n="Akun Keuangan"></i> Akun Keuangan</div>
                </a>
            </li>
            <!-- akun keuangan -->

            <!-- laba rugi -->
            <li class="menu-item {{ Request::is('manager/profit-loss') ? 'active' : false }}">
                <a href="{{ route('profit-loss.index') }}" class="menu-link">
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
                <span class="fw-bold">Fahmy</span>
                <span class="text-muted fs-6">fahmy@example.com</span>
            </div>
        </a>
        <a href="#!" class="text-decoration-none link-secondary ms-auto">
            <i data-feather="log-out"></i>
        </a>
        <ul class="dropdown-menu text-small shadow m-0" aria-labelledby="dropdownUser2" style="">

            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">My Profile</a></li>
            <li>
                <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item" href="{{ route('login.index') }}">Logout</a></li>
        </ul>
    </div>
</aside>
