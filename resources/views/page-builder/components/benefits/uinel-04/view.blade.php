<div class="font-medium rounded-b-full overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="grid md:grid-cols-2 lg:grid-cols-4 justify-center gap-16 xl:gap-40">
      <div class="max-w-sm mx-auto text-center">
        <h3 class="mb-10 font-heading text-5xl leading-loose text-(--b-heading)">{{ $data['title'] }}</h3>
        @if ($elements['subtitle'] && filled($data['subtitle']))
        <p class="font-normal leading-loose text-(--b-text)">{{ $data['subtitle'] }}</p>
        @endif
      </div>
      <div class="max-w-sm mx-auto text-center">
        @if ($elements['extra_text'] && filled($data['extra_text']))
        <h3 class="mb-10 font-heading text-5xl leading-loose text-(--b-heading)">{{ $data['extra_text'] }}</h3>
        @endif
        @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
        <p class="font-normal leading-loose text-(--b-text)">{{ $data['extra_text_2'] }}</p>
        @endif
      </div>
      <div class="max-w-sm mx-auto text-center">
        @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
        <h3 class="mb-10 font-heading text-5xl leading-loose text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
        @endif
        @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
        <p class="font-normal leading-loose text-(--b-text)">{{ $data['extra_text_4'] }}</p>
        @endif
      </div>
      <div class="max-w-sm mx-auto text-center">
        @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
        <h3 class="mb-10 font-heading text-5xl leading-loose text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
        @endif
        @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
        <p class="font-normal leading-loose text-(--b-text)">{{ $data['extra_text_6'] }}</p>
        @endif
      </div>
    </div>
  </div>
</div>
