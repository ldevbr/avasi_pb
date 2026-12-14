<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-lg mb-24 text-center mx-auto">
      @if ($elements['badge'] && filled($data['badge']))
      <span class="pb-eyebrow inline-flex items-center h-6 mb-4 px-2 text-(--b-background)/50 bg-(--b-heading) rounded-full">{{ $data['badge'] }}</span>
      @endif
      <h1 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h1>
    </div>
    <div class="pb-container max-w-md">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['plans'] as $item)
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="pb-card pt-4 pb-8 px-4 bg-(--b-heading)/10 border border-(--b-background)/20">
            <div class="pb-card p-6 mb-8 bg-(--b-heading)/10">
              <h5 class="pb-heading uppercase text-(--b-heading) mb-4">{{ $item['name'] }}</h5>
              <div class="flex mb-4 items-end">
                <span class="pb-price mr-1 text-(--b-heading)">{{ $item['price'] }}</span>
                <span class="inline-block pb-2 text-(--b-heading)/70">{{ $item['period'] }}</span>
              </div>
              <span class="block text-(--b-heading)/70">{{ $item['text'] }}</span>
            </div>
            <div class="px-4">
              <span class="text-sm block mb-4 text-(--b-heading)">{{ $item['extra_text'] }}</span>
              <ul class="mb-8">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading) rounded-full text-(--b-background)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00828C15.5142 5.93017 15.4221 5.86818 15.3205 5.82587C15.219 5.78356 15.11 5.76178 15 5.76178C14.89 5.76178 14.7811 5.78356 14.6796 5.82587C14.578 5.86818 14.4858 5.93017 14.4084 6.00828L8.20004 12.2249L5.59171 9.60828C5.51127 9.53058 5.41632 9.46948 5.31227 9.42848C5.20823 9.38748 5.09713 9.36737 4.98531 9.3693C4.87349 9.37124 4.76315 9.39518 4.66058 9.43976C4.55802 9.48433 4.46524 9.54868 4.38754 9.62911C4.30984 9.70955 4.24875 9.8045 4.20774 9.90854C4.16674 10.0126 4.14663 10.1237 4.14856 10.2355C4.1505 10.3473 4.17444 10.4577 4.21902 10.5602C4.2636 10.6628 4.32794 10.7556 4.40837 10.8333L7.60837 14.0333C7.68584 14.1114 7.77801 14.1734 7.87956 14.2157C7.98111 14.258 8.09003 14.2798 8.20004 14.2798C8.31005 14.2798 8.41897 14.258 8.52052 14.2157C8.62207 14.1734 8.71424 14.1114 8.79171 14.0333L15.5917 7.23328C15.6763 7.15524 15.7438 7.06053 15.79 6.95512C15.8361 6.8497 15.86 6.73586 15.86 6.62078C15.86 6.50569 15.8361 6.39186 15.79 6.28644C15.7438 6.18102 15.6763 6.08631 15.5917 6.00828V6.00828Z" fill="black"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-heading)">{{ $line }}</span>
                </li>
                @endforeach
                </ul>
              @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn-secondary w-full'])
            </div>
          </div>
        </div>
        @endforeach
        <div class="w-full lg:w-1/3 px-4">
          <div class="pb-card pt-4 pb-8 px-4 bg-(--b-heading)/10 border border-(--b-background)/20">
            <div class="pb-card p-6 mb-8 bg-(--b-heading)/10">
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <h5 class="pb-lead uppercase text-(--b-heading) mb-4">{{ $data['subtitle'] }}</h5>
              @endif
              @if ($elements['extra_text'] && filled($data['extra_text']))
              <span class="block text-(--b-heading) mb-4">{{ $data['extra_text'] }}</span>
              @endif
              @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
              <span class="block text-(--b-heading)/70">{{ $data['extra_text_2'] }}</span>
              @endif
            </div>
            <div class="px-4">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="text-sm block mb-4 text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['items'] && filled($data['items']))
              <ul class="mb-8">
                @foreach ($data['items'] as $item)
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-5 h-5 mr-3 bg-(--b-heading) rounded-full text-(--b-background)">
                    <svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M15.5917 6.00828C15.5142 5.93017 15.4221 5.86818 15.3205 5.82587C15.219 5.78356 15.11 5.76178 15 5.76178C14.89 5.76178 14.7811 5.78356 14.6796 5.82587C14.578 5.86818 14.4858 5.93017 14.4084 6.00828L8.20004 12.2249L5.59171 9.60828C5.51127 9.53058 5.41632 9.46948 5.31227 9.42848C5.20823 9.38748 5.09713 9.36737 4.98531 9.3693C4.87349 9.37124 4.76315 9.39518 4.66058 9.43976C4.55802 9.48433 4.46524 9.54868 4.38754 9.62911C4.30984 9.70955 4.24875 9.8045 4.20774 9.90854C4.16674 10.0126 4.14663 10.1237 4.14856 10.2355C4.1505 10.3473 4.17444 10.4577 4.21902 10.5602C4.2636 10.6628 4.32794 10.7556 4.40837 10.8333L7.60837 14.0333C7.68584 14.1114 7.77801 14.1734 7.87956 14.2157C7.98111 14.258 8.09003 14.2798 8.20004 14.2798C8.31005 14.2798 8.41897 14.258 8.52052 14.2157C8.62207 14.1734 8.71424 14.1114 8.79171 14.0333L15.5917 7.23328C15.6763 7.15524 15.7438 7.06053 15.79 6.95512C15.8361 6.8497 15.86 6.73586 15.86 6.62078C15.86 6.50569 15.8361 6.39186 15.79 6.28644C15.7438 6.18102 15.6763 6.08631 15.5917 6.00828V6.00828Z" fill="black"></path>
                    </svg>
                  </div>
                  <span class="text-(--b-heading)">{{ $item['text'] }}</span>
                </li>
                @endforeach
                </ul>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary w-full border-transparent'])
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
