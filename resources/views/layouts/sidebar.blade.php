<div class="main-sidebar">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="{{ url('/home') }}"><img src="{{ asset('stisla/assets/img/logo_mmmangueras.jpg') }}" alt="logo" width="70%"></a>
    </div>
    <div class="sidebar-brand sidebar-brand-sm">
      <a href="{{ url('/home') }}"></a>
    </div>
    <br><br>
    <ul class="sidebar-menu">
      <li class="menu-header">&nbsp;</li>
      @if (Auth::check() && Auth::user()->role && auth()->user()->esAdministrador())
        <li class="{{ request()->is('admin/users*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> <span>Usuarios</span></a>
        </li>
      @endif
      @if (Auth::check() && Auth::user()->role && auth()->user()->esAdministrador() || auth()->user()->esConsultor())
        <li class="{{ request()->is('bodegas*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('bodegas.index') }}"><i class="fas fa-warehouse"></i> <span>Bodegas</span></a>
        </li>
        <li class="{{ request()->is('productos*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('productos.index') }}"><i class="fas fa-boxes"></i> <span>Productos</span></a>
        </li>
        <li class="{{ request()->is('clientes*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('clientes.index') }}"><i class="fas fa-user-friends"></i> <span>Clientes</span></a>
        </li>
        <li class="{{ request()->is('facturas*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('facturas.index') }}"><i class="fas fa-file-invoice"></i> <span>Facturas</span></a>
        </li>
        <li class="{{ request()->is('inventarios*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('inventarios.index') }}"><i class="fas fa-clipboard-list"></i> <span>Inventario</span></a>
        </li>
        <li class="{{ request()->is('traslados*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('traslados.index') }}"><i class="fas fa-exchange-alt"></i> <span>Traslados</span></a>
        </li>
        <li class="{{ request()->is('ventas*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('ventas.index') }}"><i class="fas fa-shopping-cart"></i> <span>Notas de Venta</span></a>
        </li>
        <li class="{{ request()->is('devoluciones*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('devoluciones.index') }}"><i class="fas fa-undo"></i> <span>Devoluciones</span></a>
        </li>
        <li class="{{ request()->is('desechos*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('desechos.index') }}"><i class="fas fa-trash"></i> <span>Desechos</span></a>
        </li>
        <!-- <li class="{{ request()->is('importar-productos*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('productos.import.view') }}"><i class="fas fa-file-import"></i> <span>Importar Productos</span></a>
        </li> -->
      @endif
    </ul>
  </aside>
</div>
