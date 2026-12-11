<div class="overflow-x-clip">
  <div class="font-medium pt-24 2xl:pt-52 bg-(--b-surface) rounded-b-full pb-96">
    <div class="container px-4 mx-auto">
      <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-12 text-center text-(--b-heading)">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="text-lg leading-6 font-normal text-(--b-text) mb-20 text-center">{{ $data['subtitle'] }}</p>
      @endif
    </div>
  </div>
  <div class="container px-4 mx-auto">
    <div class="-mt-96 grid md:grid-cols-2 lg:grid-cols-3 lg:items-center gap-9 pb-24 2xl:pb-52 font-medium mx-auto max-w-7xl">
      <div class="pt-14 pb-16 px-8 md:px-16 shadow-2xl rounded-4xl bg-(--b-background)">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="font-heading text-7xl leading-10 tracking-tight mb-4 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <div class="font-heading text-3xl flex items-center mb-12 leading-5 tracking-tighter">{{ $data['extra_text_2'] }}</div>
        @endif
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <p class="font-normal font-heading text-base leading-loose text-(--b-text) mb-14 xl:mb-28">{{ $data['extra_text_3'] }}</p>
        @endif
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:max-w-max text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
      </div>
      <div class="pt-14 pb-16 px-8 md:px-16 shadow-2xl rounded-4xl bg-(--b-background)">
        @if ($elements['note'] && filled($data['note']))
        <h3 class="font-heading text-7xl leading-10 tracking-tight mb-4 text-(--b-heading)">{{ $data['note'] }}</h3>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <div class="font-heading text-3xl flex items-center mb-12 leading-5 tracking-tighter">{{ $data['extra_text_4'] }}</div>
        @endif
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <p class="font-normal font-heading text-base leading-loose text-(--b-text) mb-6">{{ $data['extra_text_5'] }}</p>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <ul class="mb-14 xl:mb-32">
          <li class="flex items-start leading-6 font-normal text-(--b-text)">
            <span>{{ $data['extra_text_6'] }}</span>
          </li>
        </ul>
        @endif
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:max-w-max text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
        @endif
      </div>
      <div class="pt-6 pb-16 px-8 md:px-16 shadow-2xl rounded-4xl bg-(--b-background)">
        @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
        <div class="bg-(--b-surface) max-w-max ml-auto md:-mr-10 rounded-4xl py-2 px-3 uppercase text-xs font-bold tracking-wider text-(--b-text)">{{ $data['extra_text_7'] }}</div>
        @endif
        @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
        <h3 class="font-heading text-7xl leading-10 tracking-tight mb-4 text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
        @endif
        @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
        <div class="font-heading text-3xl flex items-center mb-12 leading-5 tracking-tighter">{{ $data['extra_text_9'] }}</div>
        @endif
        @if ($elements['extra_text_10'] && filled($data['extra_text_10']))
        <p class="font-normal font-heading text-base leading-loose text-(--b-text) mb-14 xl:mb-28">{{ $data['extra_text_10'] }}</p>
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-btn block py-3 px-10 md:mx-auto w-full md:max-w-max text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
        @endif
      </div>
    </div>
  </div>
</div>
