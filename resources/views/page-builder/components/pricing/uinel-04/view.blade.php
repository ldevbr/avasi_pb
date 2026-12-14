<div class="overflow-x-clip">
  <div class="pb-card font-medium pt-24 2xl:pt-52 bg-(--b-surface) pb-96">
    <div class="pb-container">
      <h2 class="pb-title mb-12 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="pb-lead text-(--b-text) mb-20 text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
  <div class="pb-container">
    <div class="pb-container -mt-96 grid md:grid-cols-2 lg:grid-cols-3 lg:items-center gap-9 pb-24 2xl:pb-52 font-medium">
      <div class="pb-card pt-14 pb-16 px-8 md:px-16 shadow-2xl bg-(--b-background)">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <div class="flex items-center mb-12">{{ $data['extra_text_2'] }}</div>
        @endif
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="text-(--b-text) mb-14 xl:mb-28">{{ $data['extra_text_3'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn md:mx-auto w-full md:max-w-max'])
      </div>
      <div class="pb-card pt-14 pb-16 px-8 md:px-16 shadow-2xl bg-(--b-background)">
        @if ($elements['note'] && filled($data['note']))
        <h3 class="mb-4 text-(--b-heading)">{{ $data['note'] }}</h3>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <div class="flex items-center mb-12">{{ $data['extra_text_4'] }}</div>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <p class="text-(--b-text) mb-6">{{ $data['extra_text_5'] }}</p>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <ul class="mb-14 xl:mb-32">
          <li class="flex items-start leading-6 font-normal text-(--b-text)">
            <span>{{ $data['extra_text_6'] }}</span>
          </li>
        </ul>
        @endif
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn md:mx-auto w-full md:max-w-max'])
        @endif
      </div>
      <div class="pb-card pt-6 pb-16 px-8 md:px-16 shadow-2xl bg-(--b-background)">
        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
        <div class="text-sm pb-card bg-(--b-surface) max-w-max ml-auto md:-mr-10 py-2 px-3 uppercase text-(--b-text)">{{ $data['extra_text_7'] }}</div>
        @endif
        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
        <h3 class="mb-4 text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
        @endif
        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
        <div class="flex items-center mb-12">{{ $data['extra_text_9'] }}</div>
        @endif
        @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
        <p class="text-(--b-text) mb-14 xl:mb-28">{{ $data['extra_text_10'] }}</p>
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn md:mx-auto w-full md:max-w-max'])
        @endif
      </div>
    </div>
  </div>
</div>
