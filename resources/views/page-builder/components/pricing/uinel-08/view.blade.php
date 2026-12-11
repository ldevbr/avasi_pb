<div class="font-medium overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="font-heading text-(--b-heading) text-9xl md:text-9xl xl:text-9xl leading-tight mb-14 xl:mb-32">{{ $data['title'] }}</h2>
    <div class="border-b border-(--b-text)/20 mb-20 xl:mb-24">
      <div class="relative grid md:grid-cols-3 max-w-3xl">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 text-(--b-text) hover:text-(--b-heading)'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 text-(--b-text) hover:text-(--b-heading)'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 text-(--b-text) hover:text-(--b-heading)'])
        @endif
      </div>
    </div>
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-5 text-(--b-heading)">
      @foreach ($data['plans'] as $item)
      <div class="rounded-4xl overflow-hidden">
        <div class="pt-20 pb-9 px-14 bg-(--b-accent)">
          <h3 class="font-heading text-7xl leading-10 tracking-tight mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
          <div class="font-heading text-3xl flex items-center mb-14">{{ $item['price'] }}</div>
        </div>
        <div class="bg-(--b-heading) px-3 text-(--b-background)">
          <div class="relative -top-12 bg-(--b-heading) pt-12 px-5 pb-5 rounded-4xl shadow-2xl text-(--b-background)">
            <div class="px-6">
              <h3 class="font-heading text-base tracking-tighter leading-5 mb-6 text-(--b-heading)">{{ $item['text'] }}</h3>
              <ul class="mb-14">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="flex items-start leading-6 font-normal text-(--b-background)/70 mb-3">
                  <span>{{ $line }}</span>
                </li>
                @endforeach
                </ul>
            </div>
            @include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-3 px-10 w-full text-xl leading-7 font-medium tracking-tighter font-heading text-center'])
          </div>
          <p class="md:w-56 mx-auto pb-14 font-normal font-heading text-sm text-center text-(--b-background)/70 leading-6">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      </div>
  </div>
</div>
