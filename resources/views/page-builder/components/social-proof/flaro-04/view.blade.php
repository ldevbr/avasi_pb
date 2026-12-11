<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <h2 class="mb-5 text-6xl md:text-7xl font-bold font-heading text-center tracking-px-n leading-tight text-(--b-heading)">{{ $data['title'] }}</h2>
    @if ($elements['subtitle'] && filled($data['subtitle']))
    <p class="mb-20 text-lg text-(--b-text) text-center font-medium leading-normal md:max-w-xl mx-auto">{{ $data['subtitle'] }}</p>
    @endif
    @foreach ($data['logos'] as $item)
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -m-6 lg:-m-14">
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
        <div class="w-full sm:w-1/2 lg:w-1/4 p-6 lg:p-14">
          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'mx-auto', 'placeholderClass' => 'mx-auto h-8 w-28'])
        </div>
      </div>
    </div>
    @endforeach
    <div class="max-w-max mx-auto">
      <x-pb::button :pb="$pb" :button="$data['button']" class="inline-flex items-center text-(--b-accent) hover:text-(--b-accent)"><x-slot:after><svg width="18" height="18" viewbox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.75L15.75 9M15.75 9L10.5 14.25M15.75 9L2.25 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></x-slot:after></x-pb::button>
    </div>
  </div>
</div>
