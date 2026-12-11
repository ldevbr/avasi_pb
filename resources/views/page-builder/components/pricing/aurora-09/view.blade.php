<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="max-w-sm md:max-w-md lg:max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-(--b-heading) mb-4">{{ $data['title'] }}</h1>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="text-lg text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="flex mb-24 justify-center">
        <div class="inline-flex items-center p-1 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-lg">
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block px-4 mr-1 py-2.5 text-sm border'])
          @if ($elements['secondary_button'])
          @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary inline-block px-4 py-2.5 text-sm font-medium bg-transparent border border-transparent'])
          @endif
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <div class="p-8 mb-10 bg-(--b-heading)/10 border border-(--b-background)/20 rounded-xl shadow-xs">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 3.6V14.4C15 14.7314 14.7314 15 14.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 21H16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 13.5V16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 19.5V20.4C21 20.7314 20.7314 21 20.4 21H19.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M10.5 21H9.6C9.26863 21 9 20.7314 9 20.4V19.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M19.5 9H20.4C20.7314 9 21 9.26863 21 9.6V10.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M16.5 9H9.6C9.26863 9 9 9.26863 9 9.6V16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['note'] && filled($data['note']))
              <span class="text-base font-semibold text-(--b-background)/50 uppercase">{{ $data['note'] }}</span>
              @endif
            </div>
            <div class="flex items-end mb-4">
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="mr-2 text-5xl font-semibold text-(--b-background)/50 tracking-tighter">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="inline-block pb-2 text-lg text-(--b-background)/70">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <span class="block text-(--b-background)/70 mb-8">{{ $data['extra_text_3'] }}</span>
            @endif
            @if ($elements['items'] && filled($data['items']))
            <div class="p-4 mb-8 border border-(--b-background)/20 rounded-xl">
              @foreach ($data['items'] as $item)
              <div class="mb-4">{{ $item['text'] }}</div>
              @endforeach
              </div>
            @endif
            @if ($elements['link'])
            @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary flex justify-center items-center w-full h-12 p-1 text-center text-base border font-semibold'])
            @endif
          </div>
          @if ($elements['items_2'] && filled($data['items_2']))
          <div>
            @foreach ($data['items_2'] as $item)
            <div class="flex mb-10 items-start">
              <span class="shrink-0 inline-flex w-5 h-5 items-center justify-center bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
                <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <div class="ml-4">
                <p class="text-sm">{{ $item['text'] }}</p>
              </div>
            </div>
            @endforeach
            </div>
          @endif
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <div class="relative p-8 mb-10 bg-(--b-heading) border border-(--b-background)/20 rounded-xl shadow-xs text-(--b-background)">
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <span class="absolute top-0 right-0 m-8 inline-block px-2.5 leading-relaxed text-sm text-(--b-heading) bg-(--b-surface) uppercase rounded-full">{{ $data['extra_text_4'] }}</span>
            @endif
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.5 15H9.6C9.26863 15 9 15.2686 9 15.6V20.4C9 20.7314 9.26863 21 9.6 21H20.4C20.7314 21 21 20.7314 21 20.4V9.6C21 9.26863 20.7314 9 20.4 9H15.6C15.2686 9 15 9.26863 15 9.6V10.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 15H14.4C14.7314 15 15 14.7314 15 14.4V13.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 13.5V14.4C9 14.7314 8.73137 15 8.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6V8.4C15 8.73137 14.7314 9 14.4 9H13.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 10.5V9.6C9 9.26863 9.26863 9 9.6 9H10.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="text-base font-semibold uppercase">{{ $data['extra_text_5'] }}</span>
              @endif
            </div>
            <div class="flex items-end mb-4">
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <span class="mr-2 text-5xl font-semibold tracking-tighter">{{ $data['extra_text_6'] }}</span>
              @endif
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span class="inline-block pb-2 text-lg text-(--b-background)/70">{{ $data['extra_text_7'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
            <span class="block text-(--b-background)/70 mb-8">{{ $data['extra_text_8'] }}</span>
            @endif
            @if ($elements['items_4'] && filled($data['items_4']))
            <div class="p-4 mb-8 border border-(--b-background)/20 rounded-xl">
              @foreach ($data['items_4'] as $item)
              <div class="mb-4">{{ $item['text'] }}</div>
              @endforeach
              </div>
            @endif
            @if ($elements['link_2'])
            @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-btn group relative flex items-center justify-center px-5 h-12 font-bold'])
            @endif
          </div>
          @if ($elements['items_3'] && filled($data['items_3']))
          @foreach ($data['items_3'] as $item)
          <div class="flex mb-10 items-start">
            <span class="shrink-0 inline-flex w-5 h-5 items-center justify-center bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
              <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          @endif
          </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="p-8 mb-10 bg-(--b-accent) rounded-xl">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 9H20.4C20.7314 9 21 9.26863 21 9.6V20.4C21 20.7314 20.7314 21 20.4 21H9.6C9.26863 21 9 20.7314 9 20.4V15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M15 9V3.6C15 3.26863 14.7314 3 14.4 3H3.6C3.26863 3 3 3.26863 3 3.6V14.4C3 14.7314 3.26863 15 3.6 15H9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
              <span class="text-base font-semibold text-(--b-button-text) uppercase">{{ $data['extra_text_9'] }}</span>
              @endif
            </div>
            @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
            <div class="mb-4">
              <span class="text-5xl font-semibold text-(--b-button-text) tracking-tighter">{{ $data['extra_text_10'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text_11'] && filled($data['extra_text_11']))
            <span class="block text-(--b-button-text)/80 mb-8">{{ $data['extra_text_11'] }}</span>
            @endif
            @if ($elements['items_6'] && filled($data['items_6']))
            <div class="p-4 mb-8 border border-(--b-button-text)/20 rounded-xl">
              @foreach ($data['items_6'] as $item)
              <div class="mb-4">{{ $item['text'] }}</div>
              @endforeach
              </div>
            @endif
            @if ($elements['link_3'])
            @include('page-builder.partials.button', ['button' => $data['link_3'], 'class' => 'pb-btn-secondary flex items-center justify-center w-full h-12 px-4 text-center text-base font-bold'])
            @endif
          </div>
          @if ($elements['items_5'] && filled($data['items_5']))
          @foreach ($data['items_5'] as $item)
          <div class="flex mb-10 items-start">
            <span class="shrink-0 inline-flex w-5 h-5 items-center justify-center bg-(--b-heading)/10 border border-(--b-background)/20 rounded-full">
              <svg width="14" height="14" viewbox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">{{ $item['text'] }}</p>
            </div>
          </div>
          @endforeach
          @endif
          </div>
      </div>
    </div>
  </div>
</div>
