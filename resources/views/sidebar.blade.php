@auth
        <ul class="metismenu" id="menu">
            @if (auth()->user()->role == 'Administrator')
                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-book"></i>
                        <span class="nav-text">Data Utama</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('data-merek') }}">Merek Mobil</a></li>
                        <li><a href="{{ route('data-tipe') }}">Tipe Mobil</a></li>
                        <li><a href="{{ route('data-kategori') }}">Kategori Produk</a></li>
                        <li><a href="{{ route('data-produk') }}">Produk</a></li>
                        <li><a href="{{ route('data-m_warranty') }}">Master Garansi</a></li>
                        <li><a href="{{ route('data-m_roll') }}">Master Roll</a></li>
                        <li><a href="{{ route('data-sub_roll') }}">Sub Roll</a></li>
                        <li><a href="{{ route('data-hist_sub_roll') }}">Histori Sub Roll</a></li>
                        <li><a href="{{ route('dealer-accounts.index') }}">Akun Dealer</a></li>

                    </ul>
                </li>
                <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-database"></i>
                        <span class="nav-text">Histori Data</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('data-pendaftaran') }}">Histori Pendaftaran</a></li>
                    </ul>
                </li>
                
            @elseif (auth()->user()->role == 'Dealer')
            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-database"></i>
                        <span class="nav-text">Warranty</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('dealer') }}">Code Warranty</a></li>
                    </ul>
            </li>
            @else
            @endif

            <li><a class="has-arrow" href="javascript:void()" aria-expanded="false">
                        <i class="fa fa-folder-open"></i>
                        <span class="nav-text">Application</span>
                    </a>
                    <ul aria-expanded="false">
                        <li><a href="{{ route('calculator.index') }}">Kalkulasi</a></li>
                    </ul>
                </li>
        </ul>
    @endauth