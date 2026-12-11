<div class="font-medium overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="font-heading text-9xl md:text-9xl xl:text-9xl leading-tight mb-14 xl:mb-32 text-(--b-heading)">{{ $data['title'] }}</h2>
    <div class="border-b border-(--b-text)/20 mb-20 xl:mb-24">
      <div class="relative grid md:grid-cols-3 max-w-3xl">
        @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 hover:text-(--b-text)'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 hover:text-(--b-text)'])
        @endif
        @if ($elements['link'])
        @include('page-builder.partials.button', ['button' => $data['link'], 'class' => 'font-heading text-xl pb-7 xl:pb-12 hover:text-(--b-text)'])
        @endif
      </div>
    </div>
    @foreach ($data['plans'] as $item)
    <div class="mb-10">
      <div class="md:grid grid-cols-2 md:grid-cols-12 text-(--b-background) mb-9">
        <div class="md:col-start-1 md:col-end-6 lg:col-start-1 lg:col-end-4 py-16 pl-14 pr-8 md:px-10 bg-(--b-accent) relative rounded-t-32 md:rounded-bl-32 md:rounded-tr-none">
          <h3 class="break-words font-heading text-7xl leading-10 tracking-tight mb-4 text-(--b-heading)">{{ $item['name'] }}</h3>
          <div class="font-heading text-3xl flex items-center">{{ $item['price'] }}</div>
        </div>
        <div class="md:col-start-6 lg:col-start-4 md:col-end-13 bg-(--b-surface) py-14 px-6 md:px-10 rounded-b-32 md:rounded-bl-none md:rounded-tr-32 md:rounded-br-32">
          <h3 class="font-heading text-base text-(--b-text) tracking-tighter leading-5 mb-6">{{ $item['text'] }}</h3>
          <div class="xl:grid xl:grid-cols-2 xl:gap-8 xl:items-center xl:justify-between">
            <div class="xl:col-start-1 xl:col-end-8 2xl:col-end-7">
              <ul class="lg:grid lg:grid-cols-3 lg:gap-2 mb-8 xl:mb-0">
                @foreach ($pb->lines($item['features']) as $line)
                <li class="flex items-start leading-6 font-normal text-(--b-text) mb-4 lg:mb-0 bg-(--b-background) py-5 px-4 rounded-4xl shadow-2xl">
                  <span>{{ $line }}</span>
                </li>
                @endforeach
                </ul>
            </div>
            <div class="xl:col-start-8 xl:col-end-13">@include('page-builder.partials.button', ['button' => $item['button'], 'class' => 'pb-btn block py-5 px-10 md:ml-auto w-full lg:max-w-max text-xl leading-6 font-medium tracking-tighter font-heading text-center'])</div>
          </div>
        </div>
      </div>
      <p class="text-center text-sm leading-6 font-heading font-normal text-(--b-text)">{{ $item['extra_text'] }}</p>
    </div>
    @endforeach
    </div>
</div>
