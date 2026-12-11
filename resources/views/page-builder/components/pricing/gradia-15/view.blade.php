<div class="overflow-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto mb-16">
      <h2 class="font-heading font-bold text-6xl sm:text-7xl text-(--b-heading) text-center">{{ $data['title'] }}</h2>
    </div>
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/3 p-3">
        <div class="mb-9 p-9 text-center border border-(--b-text)/20 rounded-sm">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <div class="mb-11 p-px bg-gradient-cyan max-w-max mx-auto rounded-full">
            <p class="font-heading font-semibold px-5 py-1.5 text-xs text-(--b-heading) tracking-px uppercase bg-(--b-background) rounded-full">{{ $data['subtitle'] }}</p>
          </div>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="font-heading font-bold sm:text-6xl text-7xl text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="mb-12 text-(--b-text)">{{ $data['extra_text_2'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn font-heading px-12 py-4 text-base font-bold'])
        </div>
        @if ($elements['items'] && filled($data['items']))
        <div class="px-7">
          <ul>
            @foreach ($data['items'] as $item)
            <li class="mb-5 flex items-center font-heading font-semibold text-lg">
              <svg class="mr-2.5" width="23" height="23" viewbox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.2134 6.08683C19.6625 6.53593 19.6625 7.26407 19.2134 7.71317L10.0134 16.9132C9.56426 17.3623 8.83613 17.3623 8.38702 16.9132L3.78702 12.3132C3.33792 11.8641 3.33792 11.1359 3.78702 10.6868C4.23613 10.2377 4.96427 10.2377 5.41337 10.6868L9.20019 14.4737L17.587 6.08683C18.0361 5.63772 18.7643 5.63772 19.2134 6.08683Z" fill="currentColor"></path>
              </svg>
              <p class="text-(--b-heading)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
        </div>
        @endif
      </div>
      <div class="w-full md:w-1/3 p-3">
        <div class="mb-9 p-9 text-center border border-(--b-text)/20 rounded-sm">
          @if ($elements['note'] && filled($data['note']))
          <div class="mb-11 p-px bg-gradient-cyan max-w-max mx-auto rounded-full">
            <p class="font-heading font-semibold px-5 py-1.5 text-xs text-(--b-heading) tracking-px uppercase bg-(--b-background) rounded-full">{{ $data['note'] }}</p>
          </div>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="font-heading font-bold sm:text-6xl text-7xl text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="mb-12 text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary font-heading px-12 py-4 text-base font-bold border'])
          @endif
        </div>
        <div class="px-7">
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <p class="mb-6 font-heading font-semibold text-(--b-text)">{{ $data['extra_text_5'] }}</p>
          @endif
          @if ($elements['items_2'] && filled($data['items_2']))
          <ul>
            @foreach ($data['items_2'] as $item)
            <li class="mb-5 flex items-center font-heading font-semibold text-lg">
              <svg class="mr-2.5" width="23" height="23" viewbox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.2134 6.08683C19.6625 6.53593 19.6625 7.26407 19.2134 7.71317L10.0134 16.9132C9.56426 17.3623 8.83613 17.3623 8.38702 16.9132L3.78702 12.3132C3.33792 11.8641 3.33792 11.1359 3.78702 10.6868C4.23613 10.2377 4.96427 10.2377 5.41337 10.6868L9.20019 14.4737L17.587 6.08683C18.0361 5.63772 18.7643 5.63772 19.2134 6.08683Z" fill="currentColor"></path>
              </svg>
              <p class="text-(--b-heading)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-3">
        <div class="mb-9 p-9 text-center border border-(--b-text)/20 rounded-sm">
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <div class="mb-11 p-px bg-gradient-cyan max-w-max mx-auto rounded-full">
            <p class="font-heading font-semibold px-5 py-1.5 text-xs text-(--b-heading) tracking-px uppercase bg-(--b-background) rounded-full">{{ $data['extra_text_6'] }}</p>
          </div>
          @endif
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <h3 class="font-heading font-bold sm:text-6xl text-7xl text-(--b-heading)">{{ $data['extra_text_7'] }}</h3>
          @endif
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <p class="mb-12 text-(--b-text)">{{ $data['extra_text_8'] }}</p>
          @endif
          @if ($elements['link'])
          @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn font-heading px-12 py-4 text-base font-bold'])
          @endif
        </div>
        <div class="px-7">
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <p class="mb-6 font-heading font-semibold text-(--b-text)">{{ $data['extra_text_9'] }}</p>
          @endif
          @if ($elements['items_3'] && filled($data['items_3']))
          <ul>
            @foreach ($data['items_3'] as $item)
            <li class="mb-5 flex items-center font-heading font-semibold text-lg">
              <svg class="mr-2.5" width="23" height="23" viewbox="0 0 23 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.2134 6.08683C19.6625 6.53593 19.6625 7.26407 19.2134 7.71317L10.0134 16.9132C9.56426 17.3623 8.83613 17.3623 8.38702 16.9132L3.78702 12.3132C3.33792 11.8641 3.33792 11.1359 3.78702 10.6868C4.23613 10.2377 4.96427 10.2377 5.41337 10.6868L9.20019 14.4737L17.587 6.08683C18.0361 5.63772 18.7643 5.63772 19.2134 6.08683Z" fill="currentColor"></path>
              </svg>
              <p class="text-(--b-heading)">{{ $item['text'] }}</p>
            </li>
            @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
