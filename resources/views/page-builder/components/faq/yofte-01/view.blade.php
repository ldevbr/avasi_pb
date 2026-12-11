<div class="overflow-x-clip">
  <div class="container mx-auto px-4">
    <h2 class="mb-16 text-4xl font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['items'] && filled($data['items']))
    <ul class="space-y-4">
      @foreach ($data['items'] as $item)
      <li class="pr-8 md:pr-12 py-6 bg-(--b-surface)">
        <div class="border-l-2 border-(--b-accent)">
          <x-pb::button :pb="$pb" :button="$item['button']" class="pl-8 md:pl-16 lg:pl-28 w-full flex justify-between items-center text-left"><x-slot:after><span class="inline-block transform"><svg class="shrink-0" width="18" height="10" viewbox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16.0185 0.201172C16.2905 -0.0668276 16.7275 -0.0668276 16.9975 0.201172C17.2675 0.469172 17.2685 0.902172 16.9975 1.17017L9.0895 9.00017C8.8195 9.26817 8.3825 9.26817 8.1105 9.00017L0.2025 1.17017C-0.0674999 0.902172 -0.0674999 0.469172 0.2025 0.201172C0.4735 -0.0668278 0.9115 -0.0668278 1.1815 0.201172L8.6005 7.34217L16.0185 0.201172Z" fill="currentColor"></path></svg></span></x-slot:after></x-pb::button>
          <div class="overflow-hidden h-0 duration-500">
              <p class="pl-8 md:pl-16 lg:pl-28 pr-20 max-w-4xl mt-4 text-(--b-text)">{{ $item['text'] }}</p>
          </div>
        </div>
      </li>
      @endforeach
      </ul>
    @endif
    <div class="mt-20 text-center">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn inline-block font-bold font-heading py-5 px-8 uppercase'])</div>
  </div>
</div>
