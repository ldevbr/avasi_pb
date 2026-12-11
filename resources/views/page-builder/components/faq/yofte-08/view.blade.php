<div class="overflow-x-hidden overflow-x-clip">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 md:px-8 mb-12 lg:mb-0">
        <h2 class="mb-16 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
        <div class="pt-12 pb-16 pr-8 md:pr-20 w-full bg-(--b-surface)">
          <div class="pl-8 md:pl-16 lg:pl-28 border-l-2 border-(--b-accent)">
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h3 class="mb-5 text-xl font-bold font-heading text-(--b-heading)">{{ $data['subtitle'] }}</h3>
            @endif
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <p class="text-(--b-text)">{{ $data['extra_text'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 md:px-8">
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <h2 class="mb-16 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_2'] }}</h2>
        @endif
        <div class="pt-12 pb-16 pr-8 md:pr-20 w-full bg-(--b-surface)">
          <div class="pl-8 md:pl-16 lg:pl-28 border-l-2 border-(--b-accent)">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="mb-5 text-xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <p class="text-(--b-text)">{{ $data['extra_text_4'] }}</p>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 md:px-8 hidden">
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h2 class="mb-16 text-5xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h2>
        @endif
        <div class="pt-12 pb-16 pr-8 md:pr-20 w-full bg-(--b-surface)">
          <div class="pl-8 md:pl-16 lg:pl-28 border-l-2 border-(--b-accent)">
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h3 class="mb-5 text-xl font-bold font-heading text-(--b-heading)">{{ $data['extra_text_6'] }}</h3>
            @endif
            @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
            <p class="text-(--b-text)">{{ $data['extra_text_7'] }}</p>
            @endif
          </div>
        </div>
      </div>
    </div>
    <div class="mt-20 text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-5 px-8 uppercase'])</div>
  </div>
</div>
