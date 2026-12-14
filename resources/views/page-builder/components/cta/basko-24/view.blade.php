<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-xl">
          <h2 class="pb-title mb-5 text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="pb-lead mb-9 text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
          @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-xl md:ml-auto">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mb-7 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
          @endif
          @if ($elements['note'] && filled($data['note']))
          <h4 class="mb-1 text-(--b-heading)">{{ $data['note'] }}</h4>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="text-sm text-(--b-text)">{{ $data['extra_text_2'] }}</span>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
