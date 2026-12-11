<div class="relative overflow-y-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'hidden lg:block absolute top-0 left-0 w-2/5 h-full object-cover', 'placeholderClass' => 'hidden lg:block absolute top-0 left-0 w-2/5 h-full object-cover'])
  @endif
  <div class="relative container px-4 mx-auto pb-20">
    <div class="w-full lg:w-3/5 lg:pl-16 ml-auto">
      <div class="mt-10 lg:mt-20 max-w-2xl lg:pr-10">
        <div class="max-w-xl">
          <h2 class="mb-6 lg:mb-12 text-4xl lg:text-5xl font-semibold font-heading text-(--b-heading)">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="max-w-md mb-6 lg:mb-14 text-(--b-text) leading-relaxed">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="flex flex-wrap mb-16 lg:mb-20">@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn block w-full md:w-auto text-center mb-2 py-4 px-8 md:mr-4 text-sm font-medium leading-normal'])
        @if ($elements['secondary_button'])
        @include('page-builder.partials.button', ['button' => $data['secondary_button'], 'class' => 'pb-btn-secondary block w-full md:w-auto text-center mb-2 py-4 px-8 text-sm font-medium border'])
        @endif
      </div>
      @if ($elements['logos'] && filled($data['logos']))
      <div class="flex flex-wrap items-center justify-center -mx-2 -mb-12">
        @foreach ($data['logos'] as $item)
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'mx-auto lg:mx-0 h-5', 'placeholderClass' => 'mx-auto lg:mx-0 h-5 h-8 w-28'])
        </div>
        @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
