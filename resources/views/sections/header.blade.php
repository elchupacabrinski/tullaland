<header class="site-header sticky top-0 z-50 bg-[#f3f4f4] border-b border-black/10">
  <div class="site-header-inner max-w-6xl mx-auto px-6 flex items-center gap-6 h-20 transition-all duration-300">

    {{-- Links: Menü links --}}
    <nav class="hidden md:flex flex-1 justify-start">
      @if (has_nav_menu('header_left'))
        {!! wp_nav_menu([
          'theme_location' => 'header_left',
          'container'      => false,
          'menu_class'     => 'flex gap-6 text-[13px] font-semibold tracking-[0.16em] uppercase text-[#4A38FF] list-none p-0 m-0',
          'fallback_cb'    => false,
          'echo'           => false,
        ]) !!}
      @endif
    </nav>

    {{-- Logo mittig, bleibt kleiner als Header --}}
    <a href="{{ home_url('/') }}" class="shrink-0 flex items-center justify-center h-full">
      <img
        src="@asset('images/logo.png')"
        alt="Tullaland Logo"
        class="site-logo block w-auto max-h-10 transition-all duration-300"
      >
    </a>

    {{-- Rechts: Menü rechts --}}
    <nav class="hidden md:flex flex-1 justify-end">
      @if (has_nav_menu('header_right'))
        {!! wp_nav_menu([
          'theme_location' => 'header_right',
          'container'      => false,
          'menu_class'     => 'flex gap-6 text-[13px] font-semibold tracking-[0.16em] uppercase text-[#4A38FF] list-none p-0 m-0',
          'fallback_cb'    => false,
          'echo'           => false,
        ]) !!}
      @endif
    </nav>

    {{-- Mobile Burger --}}
    <button
      class="md:hidden ml-auto text-2xl text-[#4A38FF]"
      data-nav-toggle
      aria-expanded="false"
      aria-label="Menü öffnen"
    >
      ☰
    </button>
  </div>

  {{-- Mobile Menü: beide Menüs untereinander --}}
  <div class="md:hidden border-t border-black/10 bg-[#f3f4f4]/95" data-mobile-nav hidden>
    <div class="max-w-6xl mx-auto px-6 py-4 flex flex-col space-y-4 text-base font-semibold tracking-[0.12em] uppercase text-[#4A38FF]">
      @if (has_nav_menu('header_left'))
        {!! wp_nav_menu([
          'theme_location' => 'header_left',
          'container'      => false,
          'menu_class'     => 'flex flex-col space-y-3 list-none p-0 m-0',
          'fallback_cb'    => false,
          'echo'           => false,
        ]) !!}
      @endif

      @if (has_nav_menu('header_right'))
        {!! wp_nav_menu([
          'theme_location' => 'header_right',
          'container'      => false,
          'menu_class'     => 'flex flex-col space-y-3 list-none p-0 m-0',
          'fallback_cb'    => false,
          'echo'           => false,
        ]) !!}
      @endif
    </div>
  </div>
</header>
