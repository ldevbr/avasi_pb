<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card p-10 bg-(--b-background) transform hover:-translate-y-2 transition duration-500">
          <div class="text-center">
            @if ($elements['badge'] && filled($data['badge']))
            <h4 class="pb-eyebrow mb-8 text-(--b-heading)">{{ $data['badge'] }}</h4>
            @endif
            <h3 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <span class="pb-lead inline-block mb-7">{{ $data['subtitle'] }}</span>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="py-8 border-t border-b border-(--b-text)/60">
              <p class="max-w-xs mx-auto">{{ $data['extra_text'] }}</p>
            </div>
            @endif
            <ul class="py-8">
              @if ($elements['items'] && filled($data['items']))
              @foreach ($data['items'] as $item)
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
                <span class="mr-2">{{ $data['extra_text_2'] }}</span>
                @endif
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.75 10.9951H8V7.99512H7.25M8 4.99512H8.0075M14.75 7.99512C14.75 11.723 11.7279 14.7451 8 14.7451C4.27208 14.7451 1.25 11.723 1.25 7.99512C1.25 4.26719 4.27208 1.24512 8 1.24512C11.7279 1.24512 14.75 4.26719 14.75 7.99512Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </li>
              </ul>
            @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full'])
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card relative p-10 bg-(--b-background) transform hover:-translate-y-2 transition duration-500">
          @if ($elements['note'] && filled($data['note']))
          <div class="absolute -top-10 left-0 w-full rounded-t-xl">
            @if ($elements['background'] && ($backgroundUrl = $pb->image($data['background'])))
            <img src="{{ $backgroundUrl }}" alt="" class="absolute inset-0 size-full object-cover" aria-hidden="true">
            <div class="absolute inset-0 bg-(--b-background)/70" aria-hidden="true"></div>
            @endif
            <p class="py-2 text-(--b-heading) text-center relative">{{ $data['note'] }}</p>
          </div>
          @endif
          <div class="text-center">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h4 class="mb-8 text-(--b-heading)">{{ $data['extra_text_3'] }}</h4>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h3 class="text-(--b-heading)">{{ $data['extra_text_4'] }}</h3>
            @endif
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <span class="inline-block mb-7">{{ $data['extra_text_5'] }}</span>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <div class="py-8 border-t border-b border-(--b-text)/60">
              <p class="max-w-xs mx-auto">{{ $data['extra_text_6'] }}</p>
            </div>
            @endif
            <ul class="py-8">
              @if ($elements['items_2'] && filled($data['items_2']))
              @foreach ($data['items_2'] as $item)
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
                <span class="mr-1.5">{{ $data['extra_text_7'] }}</span>
                @endif
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.75 10.9951H8V7.99512H7.25M8 4.99512H8.0075M14.75 7.99512C14.75 11.723 11.7279 14.7451 8 14.7451C4.27208 14.7451 1.25 11.723 1.25 7.99512C1.25 4.26719 4.27208 1.24512 8 1.24512C11.7279 1.24512 14.75 4.26719 14.75 7.99512Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </li>
              </ul>
            @if ($elements['secondary_button'])
            @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn w-full'])
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-3">
        <div class="pb-card p-10 bg-(--b-background) transform hover:-translate-y-2 transition duration-500">
          <div class="text-center">
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <h4 class="mb-8 text-(--b-heading)">{{ $data['extra_text_8'] }}</h4>
            @endif
            @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
            <h3 class="text-(--b-heading)">{{ $data['extra_text_9'] }}</h3>
            @endif
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <span class="inline-block mb-7">{{ $data['extra_text_10'] }}</span>
            @endif
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <div class="py-8 border-t border-b border-(--b-text)/60">
              <p class="max-w-xs mx-auto">{{ $data['extra_text_11'] }}</p>
            </div>
            @endif
            <ul class="py-8">
              @if ($elements['items_3'] && filled($data['items_3']))
              @foreach ($data['items_3'] as $item)
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                <span>{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              <li class="flex flex-wrap items-center mb-2.5">
                <svg class="mr-4" width="14" height="12" viewbox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1.16797 6.82813L4.5013 10.1615L12.8346 1.82812" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
                <span class="mr-2">{{ $data['extra_text_12'] }}</span>
                @endif
                <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.75 10.9951H8V7.99512H7.25M8 4.99512H8.0075M14.75 7.99512C14.75 11.723 11.7279 14.7451 8 14.7451C4.27208 14.7451 1.25 11.723 1.25 7.99512C1.25 4.26719 4.27208 1.24512 8 1.24512C11.7279 1.24512 14.75 4.26719 14.75 7.99512Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </li>
              </ul>
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary w-full'])
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
