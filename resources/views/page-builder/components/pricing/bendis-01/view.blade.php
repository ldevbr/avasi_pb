<div class="relative overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-16 text-center">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="text-(--b-accent) uppercase font-semibold tracking-widest">{{ $data['badge'] }}</span>
      @endif
      <h2 class="mt-8 mb-6 text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="mb-8 text-xl text-(--b-heading)">{{ $data['subtitle'] }}</p>
      @endif
      <div class="max-w-max mx-auto flex flex-row">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary px-8 py-2 leading-8 font-semibold'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn px-8 py-2 leading-8'])
        @endif
      </div>
    </div>
    <div class="flex flex-wrap items-center -mx-3">
      @foreach ($data['plans'] as $item)
      <div class="w-full lg:w-1/3 px-3 mb-6 lg:mb-0">
        <div class="relative pt-12 pb-10 px-10 bg-(--b-accent) lg:text-center">
          <span class="absolute top-0 left-0 w-1/2 py-2 bg-(--b-accent) clip-path-right-badge text-center text-sm leading-8 font-medium uppercase text-(--b-button-text) tracking-widest">{{ $item['name'] }}</span>
          <div class="flex lg:justify-center mt-8 mb-8">
            <span class="self-end inline-block text-6xl font-semibold text-(--b-button-text)">{{ $item['price'] }}</span>
            <p class="self-start text-4xl font-semibold font-heading text-(--b-button-text)">{{ $item['text'] }}</p>
            <span class="self-end inline-block ml-6 text-sm text-(--b-button-text)">{{ $item['period'] }}</span>
          </div>
          <ul class="mb-6 text-left">
            @foreach ($pb->lines($item['features']) as $line)
            <li class="flex items-center mb-4">
              <svg class="mr-4 h-5 w-5 text-(--b-button-text)" viewbox="0 0 20 15" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.775 10.9984L17.975 0L20 1.98854L6.775 15L0 8.37152L2.05 6.35843L6.775 10.9984Z"></path>
              </svg>
              <p class="text-(--b-button-text)">{{ $line }}</p>
            </li>
            @endforeach
            </ul>
          @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary block py-5 text-sm text-center uppercase font-bold leading-normal border-2'])
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
