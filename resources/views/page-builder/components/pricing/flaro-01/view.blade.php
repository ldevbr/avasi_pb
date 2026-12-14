<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative z-10">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="pb-title mb-16 lg:mb-52 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <h3 class="pb-lead mb-6 text-(--b-heading)">{{ $data['subtitle'] }}</h3>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md mx-auto overflow-hidden rounded-3xl shadow-2xl">
          <div class="p-9">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <span class="text-sm mb-7 inline-block text-(--b-text) uppercase">{{ $data['extra_text_2'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <ul>
              @foreach ($data['items'] as $item)
              <li class="mb-4 flex items-center">
                <svg class="mr-2" width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.5 10L9.16667 11.6667L12.5 8.33333M17.5 10C17.5 14.1421 14.1421 17.5 10 17.5C5.85786 17.5 2.5 14.1421 2.5 10C2.5 5.85786 5.85786 2.5 10 2.5C14.1421 2.5 17.5 5.85786 17.5 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <p>{{ $item['text'] }}</p>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
          <div class="p-9 bg-(--b-background)">
            <div class="flex flex-wrap -m-8">
              <div class="w-full sm:w-1/2 p-8">
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <span class="text-sm mb-2 inline-block text-(--b-text) uppercase">{{ $data['extra_text_3'] }}</span>
                @endif
                @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
                <p class="text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
                @endif
              </div>
              <div class="w-full sm:w-1/2 p-8">
                <div class="sm:max-w-max ml-auto">
                  @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
                  <p>{{ $data['extra_text_5'] }}</p>
                  @endif
                  @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
                  <p class="text-(--b-text)">{{ $data['extra_text_6'] }}</p>
                  @endif
                </div>
              </div>
            </div>
            <div class="mt-9">
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full ease-in-out'])
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
