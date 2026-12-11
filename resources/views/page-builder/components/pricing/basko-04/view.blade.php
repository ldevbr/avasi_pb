<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mb-16">
      <h2 class="font-heading text-6xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-6">
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="mb-8 p-10 bg-(--b-accent) rounded-lg transform hover:-translate-y-2 transition duration-500">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h4 class="mb-6 text-xl text-(--b-button-text) font-semibold tracking-tight">{{ $data['subtitle'] }}</h4>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-4 text-(--b-button-text)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-8 text-xl text-(--b-button-text) tracking-tight">{{ $data['extra_text_2'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
        </div>
        @if ($elements['items'] && filled($data['items']))
        <ul>
          @foreach ($data['items'] as $item)
          <li class="flex flex-wrap items-center mb-5">
            <div class="mr-2 inline-block">
              <svg width="14" height="10" viewbox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.16797 5.8335L4.5013 9.16683L12.8346 0.833496" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <span class="font-medium text-(--b-heading)">{{ $item['text'] }}</span>
          </li>
          @endforeach
          </ul>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="mb-8 p-10 bg-(--b-heading) rounded-lg transform hover:-translate-y-2 transition duration-500 text-(--b-background)">
          @if ($elements['note'] && filled($data['note']))
          <h4 class="mb-6 text-xl font-semibold tracking-tight text-(--b-heading)">{{ $data['note'] }}</h4>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-8 text-xl text-(--b-background)/50 tracking-tight">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight border'])
          @endif
        </div>
        @if ($elements['items_2'] && filled($data['items_2']))
        <ul>
          @foreach ($data['items_2'] as $item)
          <li class="flex flex-wrap items-center mb-5">
            <div class="mr-2 inline-block">
              <svg width="14" height="10" viewbox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.16797 5.8335L4.5013 9.16683L12.8346 0.833496" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <span class="font-medium text-(--b-heading)">{{ $item['text'] }}</span>
          </li>
          @endforeach
          </ul>
        @endif
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-6">
        <div class="mb-8 p-10 bg-(--b-accent) rounded-lg transform hover:-translate-y-2 transition duration-500">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h4 class="mb-6 text-xl text-(--b-button-text) font-semibold tracking-tight">{{ $data['extra_text_5'] }}</h4>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <h3 class="mb-4 text-(--b-button-text)">{{ $data['extra_text_6'] }}</h3>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <p class="mb-8 text-xl text-(--b-button-text) tracking-tight">{{ $data['extra_text_7'] }}</p>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block px-5 py-4 font-semibold tracking-tight'])
          @endif
        </div>
        @if ($elements['items_3'] && filled($data['items_3']))
        <ul>
          @foreach ($data['items_3'] as $item)
          <li class="flex flex-wrap items-center mb-5">
            <div class="mr-2 inline-block">
              <svg width="14" height="10" viewbox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.16797 5.8335L4.5013 9.16683L12.8346 0.833496" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
            <span class="font-medium text-(--b-heading)">{{ $item['text'] }}</span>
          </li>
          @endforeach
          </ul>
        @endif
      </div>
    </div>
  </div>
</div>
