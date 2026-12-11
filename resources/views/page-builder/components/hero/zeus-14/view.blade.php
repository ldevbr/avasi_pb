<div class="relative overflow-x-clip">
  <div class="relative container pt-12 px-4 mb-20 mx-auto text-center">
    @if ($elements['badge'] && filled($data['badge']))
    <span class="text-(--b-accent) font-semibold">{{ $data['badge'] }}</span>
    @endif
    <h2 class="mt-8 mb-8 lg:mb-12 text-(--b-heading) text-4xl lg:text-6xl font-semibold font-heading">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="max-w-3xl mx-auto mb-8 lg:mb-12 text-(--b-heading) text-xl opacity-50">{{ $data['subtitle'] }}</p>
    @endif
    @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn relative z-10 inline-block w-full md:w-auto mb-2 md:mb-0 px-8 py-4 mr-4 text-sm font-medium leading-normal'])
  </div>
  @if ($elements['items'] && filled($data['items']))
  <div class="max-w-6xl px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      @foreach ($data['items'] as $item)
      <div class="w-full md:w-1/3 px-4 mb-4 md:mb-0">
        <div class="p-8 border border-(--b-accent) rounded-lg">
          <span class="flex items-center justify-center mb-12 w-16 h-16 rounded-full bg-(--b-accent)">
            <svg width="20" height="17" viewbox="0 0 20 17" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M13.1614 8.05311C13.1614 9.79911 11.7454 11.2141 9.99938 11.2141C8.25338 11.2141 6.83838 9.79911 6.83838 8.05311C6.83838 6.30611 8.25338 4.89111 9.99938 4.89111C11.7454 4.89111 13.1614 6.30611 13.1614 8.05311Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.998 15.3549C13.806 15.3549 17.289 12.6169 19.25 8.05285C17.289 3.48885 13.806 0.750854 9.998 0.750854H10.002C6.194 0.750854 2.711 3.48885 0.75 8.05285C2.711 12.6169 6.194 15.3549 10.002 15.3549H9.998Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <h3 class="mb-6 text-2xl text-(--b-heading) font-semibold font-heading">{{ $item['title'] }}</h3>
          <p class="mb-8 text-(--b-text)">{{ $item['text'] }}</p>
          <span class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-(--b-accent) hover:bg-(--b-accent) text-(--b-button-text)">
            <svg width="19" height="13" viewbox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.7 6.74872L0.75 6.74872" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.7002 11.7497L17.6372 6.74869L9.7002 1.74769V11.7497Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
        </div>
      </div>
      @endforeach
      </div>
  </div>
  @endif
</div>
