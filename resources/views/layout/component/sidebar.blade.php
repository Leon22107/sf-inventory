@php
    $menu = [
        (object)[
            "title" => "Dashboard",
            "path" => "dashboard",
            "icon" => "M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z",
        ],
        (object)[
            "title" => "Material Stocks",
            "path" => "materials",
            "icon" => "M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z",
        ],
        (object)[
            "title" => "Products",
            "path" => "products",
            "icon" => "M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z",
        ],
        (object)[
            "title" => "Partners",
            "path" => "partner",
            "icon" => "M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z",
        ],
        (object)[
            "title" => "Transaction",
            "path" => "transactions",
            "icon" => "M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z",
        ],
        (object)[
            "title" => "New Item",
            "path" => "newitem",
            "icon" => "M12 4.5v15m7.5-7.5h-15",
        ],
        (object)[
            "title" => "New Partner",
            "path" => "newpartner",
            "icon" => "M12 4.5v15m7.5-7.5h-15",
        ],
        (object)[
            "title" => "Add Stock",
            "path" => "input",
            "icon" => "m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" ,
        ],
        (object)[
            "title" => "Production",
            "path" => "production",
            "icon" => "M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z",
        ]
    ]
@endphp

<aside class="main-sidebar">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <a href="landing.html" class="sidebar-header" style="text-decoration : none;">
                <svg class="icon-lg" viewBox="0 0 24 24">
                    <path d="M3 3v18h18v-18h-18zm16 16h-14v-14h14v14zm-10-8h8v2h-8v-2zm0 4h8v2h-8v-2z"/>
                </svg>
                <h1>Inventory</h1>
            </a>
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav-menu" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            @foreach ( $menu as $menu )
            <li class="nav-item">
            <a href="{{ $menu->path[0] !== '/' ? '/' . $menu->path : $menu->path}}" class="nav-link {{ Request::is(ltrim($menu->path, '/').'*') ? 'active' : '' }}">>
              <svg viewBox="0 0 24 24" class="icon">
                <path d="{{ $menu->icon }}"/>
              </svg>
              <p>
                {{ $menu->title }}
              </p>
            </a>
            </li>
            @endforeach

          {{-- <li class="nav-item">
            <a href="calendar.html" class="nav-link">
              <i class="nav-icon far fa-calendar-alt"></i>
              <p>
                Calendar
                <span class="badge badge-info right">2</span>
              </p>
            </a>
          </li> --}}
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
