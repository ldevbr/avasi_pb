<div class="relative overflow-hidden overflow-x-clip">
  @if ($elements['image'])
  @include('page-builder.partials.image', ['image' => $data['image'], 'class' => 'absolute top-0 right-0 w-4/12 xl:w-1/2 h-full hidden md:block object-cover', 'placeholderClass' => 'absolute top-0 right-0 w-4/12 xl:w-1/2 h-full hidden md:block object-cover'])
  @endif
  <div class="bg-(--b-background)">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4">
          <div class="bg-(--b-background) py-20 xl:py-24">
            <div class="max-w-md">
              <h1 class="text-5xl lg:text-6xl text-(--b-heading) font-heading mb-6">{{ $data['title'] }} <span class="text-(--b-accent)">{{ $data['title_highlight'] }}</span> {{ $data['title_end'] }}</h1>
              @if ($elements['subtitle'] && filled($data['subtitle']))
              <p class="text-(--b-heading) leading-8 mb-6">{{ $data['subtitle'] }}</p>
              @endif@include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary inline-block w-full md:w-auto text-center px-8 py-3 font-bold'])
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
