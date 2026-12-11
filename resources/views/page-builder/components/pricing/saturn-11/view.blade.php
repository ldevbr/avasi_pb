<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto mb-18 text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl font-bold text-(--b-heading) mb-10">{{ $data['title'] }}</h1>
      @if ($elements['items'] && filled($data['items']))
      <div class="flex flex-col sm:flex-row mb-10 items-center justify-center">
        @foreach ($data['items'] as $item)
        <div class="flex mb-3 sm:mb-0 sm:mr-12 items-center">
          <svg width="20" height="14" viewbox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.6996 0.613392C18.5757 0.488421 18.4282 0.389228 18.2657 0.321536C18.1032 0.253845 17.929 0.218994 17.7529 0.218994C17.5769 0.218994 17.4027 0.253845 17.2402 0.321536C17.0777 0.389228 16.9302 0.488421 16.8063 0.613392L6.87294 10.5601L2.69961 6.37339C2.57092 6.24907 2.41899 6.15132 2.25252 6.08572C2.08605 6.02011 1.90828 5.98794 1.72937 5.99103C1.55047 5.99413 1.37392 6.03243 1.20982 6.10376C1.04571 6.17508 0.897262 6.27803 0.772944 6.40673C0.648626 6.53542 0.550874 6.68734 0.485269 6.85382C0.419663 7.02029 0.387489 7.19805 0.390585 7.37696C0.39368 7.55587 0.431984 7.73242 0.503308 7.89652C0.574633 8.06062 0.677582 8.20907 0.806277 8.33339L5.92628 13.4534C6.05023 13.5784 6.1977 13.6776 6.36018 13.7452C6.52265 13.8129 6.69693 13.8478 6.87294 13.8478C7.04896 13.8478 7.22323 13.8129 7.38571 13.7452C7.54819 13.6776 7.69566 13.5784 7.81961 13.4534L18.6996 2.57339C18.8349 2.44854 18.943 2.297 19.0168 2.12833C19.0907 1.95967 19.1289 1.77753 19.1289 1.59339C19.1289 1.40926 19.0907 1.22712 19.0168 1.05845C18.943 0.889784 18.8349 0.738248 18.6996 0.613392V0.613392Z" fill="currentColor"></path>
          </svg>
          <span class="ml-2 text-lg font-semibold">{{ $item['text'] }}</span>
        </div>
        @endforeach
        </div>
      @endif
      <div class="flex items-center justify-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="text-sm sm:text-xl text-(--b-heading)">{{ $data['subtitle'] }}</span>
        @endif
        <div class="relative inline-flex mx-3 p-1 w-12 h-7 items-center justify-end bg-(--b-surface) rounded-full">
        </div>
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <span class="text-sm sm:text-xl text-(--b-heading)">{{ $data['extra_text'] }}</span>
        @endif
      </div>
    </div>
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
            <div class="text-center mb-6">
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <h5 class="text-2xl font-semibold text-(--b-heading) mb-3">{{ $data['extra_text_2'] }}</h5>
              @endif
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="block text-5xl font-bold text-(--b-heading) mb-3">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <span class="visibility-item block text-5xl font-bold text-(--b-heading) mb-3">{{ $data['extra_text_4'] }}</span>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="block text-(--b-text) font-medium mb-6">{{ $data['extra_text_5'] }}</span>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="visibility-item block text-(--b-text) font-medium mb-6">{{ $data['extra_text_6'] }}</span>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full py-4 px-6 text-center border font-semibold'])
            </div>
            <ul>
              @if ($elements['items_2'] && filled($data['items_2']))
              @foreach ($data['items_2'] as $item)
              <li class="flex mb-4 items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                <span class="ml-2 text-(--b-heading) font-medium">{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              @if ($elements['items_3'] && filled($data['items_3']))
              @foreach ($data['items_3'] as $item)
              <li class="flex mb-4 items-center">
                <span class="ml-2 text-(--b-text) font-medium line-through">{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              </ul>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-(--b-heading) rounded-3xl text-(--b-background)">
            <div class="text-center mb-6">
              @if ($elements['note'] && filled($data['note']))
              <h5 class="text-2xl font-semibold text-(--b-background) mb-3">{{ $data['note'] }}</h5>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span class="block text-5xl font-bold text-(--b-background) mb-3">{{ $data['extra_text_7'] }}</span>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <span class="visibility-item block text-5xl font-bold text-(--b-background) mb-3">{{ $data['extra_text_8'] }}</span>
              @endif
              @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
              <span class="block text-(--b-background) font-medium mb-6">{{ $data['extra_text_9'] }}</span>
              @endif
              @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
              <span class="visibility-item block text-(--b-background) font-medium mb-6">{{ $data['extra_text_10'] }}</span>
              @endif
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn relative group inline-block w-full py-4 px-6 text-center font-semibold overflow-hidden'])
              @endif
            </div>
            <ul>
              @if ($elements['items_4'] && filled($data['items_4']))
              @foreach ($data['items_4'] as $item)
              <li class="flex mb-4 items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                <span class="ml-2 text-(--b-background)">{{ $item['text'] }}</span>
              </li>
              @endforeach
              @endif
              @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
              <li class="flex mb-4 items-center">
                <span class="ml-2 text-(--b-background)/70 line-through">{{ $data['extra_text_11'] }}</span>
              </li>
              @endif
              </ul>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-(--b-background) border border-(--b-text)/20 rounded-3xl">
            <div class="text-center mb-6">
              @if ($elements['extra_text_12'] && filled($data['extra_text_12']))
              <h5 class="text-2xl font-semibold text-(--b-heading) mb-3">{{ $data['extra_text_12'] }}</h5>
              @endif
              @if ($elements['extra_text_13'] && filled($data['extra_text_13']))
              <span class="block text-5xl font-bold text-(--b-heading) mb-3">{{ $data['extra_text_13'] }}</span>
              @endif
              @if ($elements['extra_text_14'] && filled($data['extra_text_14']))
              <span class="visibility-item block text-5xl font-bold text-(--b-heading) mb-3">{{ $data['extra_text_14'] }}</span>
              @endif
              @if ($elements['extra_text_15'] && filled($data['extra_text_15']))
              <span class="block text-(--b-text) font-medium mb-6">{{ $data['extra_text_15'] }}</span>
              @endif
              @if ($elements['extra_text_16'] && filled($data['extra_text_16']))
              <span class="visibility-item block text-(--b-text) font-medium mb-6">{{ $data['extra_text_16'] }}</span>
              @endif
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary inline-block w-full py-4 px-6 text-center border font-semibold'])
              @endif
            </div>
            @if ($elements['items_5'] && filled($data['items_5']))
            <ul>
              @foreach ($data['items_5'] as $item)
              <li class="flex mb-4 items-center">
                @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'w-full', 'placeholderClass' => 'w-full aspect-[4/3]'])
                <span class="ml-2 text-(--b-heading) font-medium">{{ $item['text'] }}</span>
              </li>
              @endforeach
              </ul>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
