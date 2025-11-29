<section class="bg-pink-500 text-white  text-center  h-[90vh] flex items-center justify-center overflow-hidden">
  <div class="container mx-auto px-4">
    <h1 class="text-5xl md:text-7xl font-extrabold leading-tight drop-shadow-lg">
      {{ $fields['title'] ?? 'Hero Titel hier' }}
    </h1>

    @if(!empty($fields['subtitle']))
      <p class="mt-4 text-xl md:text-2xl opacity-90">
        {{ $fields['subtitle'] }}
      </p>
    @endif

    @if(!empty($fields['button_text']) && !empty($fields['button_url']))
      <a href="{{ $fields['button_url'] }}"
         class="mt-8 inline-block px-6 py-3 bg-white text-pink-600 font-bold rounded-full hover:bg-yellow-300 transition">
        {{ $fields['button_text'] }}
      </a>
    @endif
  </div>

  @if($is_preview)
    <span class="absolute bottom-2 right-4 text-xs text-white/50">Vorschau Hero Block</span>
  @endif
</section>
