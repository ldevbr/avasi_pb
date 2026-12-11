<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="xl:max-w-4xl mb-18 md:mb-16 mx-auto text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-(--b-accent) bg-(--b-accent)/10 font-medium uppercase rounded-full shadow-xs">{{ $data['badge'] }}</span>
      @endif
      <h1 class="mb-4 text-3xl md:text-4xl leading-tight font-heading font-bold text-(--b-heading)">{{ $data['title'] }}</h1>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-lg md:text-xl text-(--b-text) font-heading">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-flex items-center justify-center px-7 py-3 h-14 w-full md:w-auto text-lg leading-7 font-medium border border-transparent shadow-xs'])
    </div>
    <div class="relative max-w-4xl mx-auto">
    </div>
  </div>
</div>
