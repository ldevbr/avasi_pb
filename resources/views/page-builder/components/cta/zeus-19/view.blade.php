<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
  <img src="{{ $backgroundUrl }}" alt="" class="absolute top-0 left-0 w-full h-full object-cover" aria-hidden="true">
  <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
  @endif
  <div class="relative container px-4 mx-auto z-10">
    <div class="max-w-md mx-auto lg:mx-0 p-8 bg-(--b-background) rounded-lg">
      <span class="flex items-center justify-center w-16 h-16 mb-12 bg-(--b-accent)/30 rounded-full">
        <svg width="22" height="20" viewbox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M16.9033 6.85114L12.46 10.4642C11.6205 11.1302 10.4394 11.1302 9.59992 10.4642L5.11914 6.85114" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M15.9089 19C18.9502 19.0084 21 16.5095 21 13.4384V6.57001C21 3.49883 18.9502 1 15.9089 1H6.09114C3.04979 1 1 3.49883 1 6.57001V13.4384C1 16.5095 3.04979 19.0084 6.09114 19H15.9089Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </span>
      <h3 class="mb-4 text-2xl font-semibold text-(--b-heading)">{{ $data['title'] }}</h3>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-6 text-(--b-text) leading-loose">{{ $data['subtitle'] }}</p>
      @endif
      @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'text-(--b-accent) font-medium underline hover:no-underline'])
    </div>
  </div>
</div>
