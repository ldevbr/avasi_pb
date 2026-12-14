<div class="relative overflow-hidden overflow-x-clip">
  <div class="pb-container relative">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-24 lg:mb-0">
        <div class="max-w-lg">
          <h2 class="pb-title mb-10 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead max-w-xs mb-18">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn w-full sm:w-auto'])
        </div>
      </div>
      @if ($elements['items'] && filled($data['items']))
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-lg mx-auto">
          @foreach ($data['items'] as $item)
          <div class="pb-card flex sm:max-w-max mx-auto px-6 sm:pl-12 sm:pr-24 pt-6 pb-8 mb-4 items-center bg-(--b-background)">
            <div class="ml-6 sm:ml-10">
              <span class="pb-heading text-(--b-text)">{{ $item['title'] }}</span>
              <h4 class="text-(--b-heading)">{{ $item['text'] }}</h4>
            </div>
          </div>
          @endforeach
          </div>
      </div>
      @endif
    </div>
  </div>
</div>
