<div class="overflow-x-clip">
  <div class="pb-container">
    <div class="max-w-2xl mx-auto mb-20 text-center">
      <h1 class="pb-title text-(--b-heading) mb-12">{{ $data['title'] }}</h1>
      <div class="flex flex-col sm:flex-row mb-10 items-center justify-center">
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <span class="pb-lead text-(--b-heading)">{{ $data['subtitle'] }}</span>
        @endif
        <div class="inline-flex p-0.5 my-4 sm:my-0 sm:mx-4 lg:mx-8 bg-(--b-accent) rounded-full">
          <span class="inline-block w-7 h-7 bg-(--b-heading) rounded-full text-(--b-background)"></span>
          <span class="inline-block w-7 h-7 rounded-full"></span>
        </div>
        <div class="inline-flex items-center">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <span class="inline-block mr-3 text-(--b-text)">{{ $data['extra_text'] }}</span>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="text-sm inline-block py-1.5 px-3 text-(--b-heading) border-(--b-text)/20 rounded-full">{{ $data['extra_text_2'] }}</span>
          @endif
        </div>
      </div>
    </div>
    <div class="pb-card pb-container max-w-lg lg:max-w-3xl bg-(--b-surface) overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full lg:w-1/2 border-b lg:border-b-0 lg:border-r border-(--b-text)/20">
          <div class="h-full pt-10 pb-12 lg:pb-24 px-8">
            <div class="max-w-sm mx-auto text-center">
              @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
              <span class="block mb-2 text-(--b-heading)">{{ $data['extra_text_3'] }}</span>
              @endif
              @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
              <h3 class="text-(--b-heading) mb-4">{{ $data['extra_text_4'] }}</h3>
              @endif
              @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
              <span class="text-sm block mb-4 text-(--b-text)">{{ $data['extra_text_5'] }}</span>
              @endif
              @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
              <p class="text-(--b-heading) mb-10">{{ $data['extra_text_6'] }}</p>
              @endif
              @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary mb-6'])
              @if ($elements['secondary_button'])
              @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link inline-block'])
              @endif
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2">
          <div class="h-full pt-12 lg:pt-10 pb-24 px-8">
            <div class="max-w-sm mx-auto text-center">
              @if ($elements['note'] && filled($data['note']))
              <span class="block mb-2 text-(--b-heading)">{{ $data['note'] }}</span>
              @endif
              @foreach ($data['plans'] as $item)
              <h3 class="pb-price text-(--b-heading) mb-4">{{ $item['price'] }}</h3>
              @endforeach
              @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
              <span class="text-sm block mb-4 text-(--b-text)">{{ $data['extra_text_7'] }}</span>
              @endif
              @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
              <p class="text-(--b-heading) mb-10">{{ $data['extra_text_8'] }}</p>
              @endif
              @if ($elements['link'])
              @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn-secondary mb-6'])
              @endif
              @if ($elements['link_2'])
              @include('page-builder.partials.button', ['button' => $data['link_2'], 'class' => 'pb-link inline-block'])
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
