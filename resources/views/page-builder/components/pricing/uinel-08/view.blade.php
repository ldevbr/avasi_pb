<div class="font-medium overflow-x-clip">
  <div class="pb-container">
    <h2 class="pb-title text-(--b-heading) mb-14 xl:mb-32">{{ $data['title'] }}</h2>
    <div class="border-b border-(--b-text)/20 mb-20 xl:mb-24">
      <div class="relative grid md:grid-cols-3 max-w-3xl">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-link pb-7 xl:pb-12'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-link pb-7 xl:pb-12'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'pb-link pb-7 xl:pb-12'])
        @endif
      </div>
    </div>
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5 text-(--b-heading)">
      @foreach ($data['plans'] as $item)
      <div class="rounded-4xl overflow-hidden">
        <div class="pt-20 pb-9 px-14 bg-(--b-accent)">
          <h3 class="pb-heading mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
          <div class="pb-price flex items-center mb-14">{{ $item['price'] }}</div>
        </div>
        <div class="bg-(--b-heading) px-3 text-(--b-background)">
          <div class="pb-card relative -top-12 bg-(--b-heading) pt-12 px-5 pb-5 shadow-2xl text-(--b-background)">
            <div class="px-6">
              <h3 class="mb-6 text-(--b-background)">{{ $item['text'] }}</h3>
              <ul class="mb-14">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="flex items-start leading-6 font-normal text-(--b-background)/70 mb-3">
                  <span>{{ $line }}</span>
                </li>
                @endforeach
                </ul>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn w-full'])
          </div>
          <p class="text-sm md:w-56 mx-auto pb-14 text-center text-(--b-background)/70">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
