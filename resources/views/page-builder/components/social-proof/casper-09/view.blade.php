<div class="relative overflow-hidden overflow-x-clip">
  <div class="relative container mx-auto px-4">
    <div class="max-w-md lg:max-w-xs xl:max-w-md 2xl:max-w-xl mx-auto text-center">
      <h2 class="font-heading text-4xl xl:text-5xl 2xl:text-6xl font-medium text-(--b-heading) tracking-tight mb-8">{{ $data['title'] }}</h2>
      @if ($elements['subtitle'] && filled($data['subtitle']))
      <p class="max-w-md mx-auto text-lg text-(--b-text) tracking-tight mb-8">{{ $data['subtitle'] }}</p>
      @endif
      <x-pb::button :pb="$pb" :button="$data['button']" class="pb-btn group inline-flex w-full sm:w-auto h-14 px-7 items-center justify-center text-base font-medium"><x-slot:after><svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M17.9199 6.62C17.8185 6.37565 17.6243 6.18147 17.3799 6.08C17.2597 6.02876 17.1306 6.00158 16.9999 6H6.99994C6.73472 6 6.48037 6.10536 6.29283 6.29289C6.1053 6.48043 5.99994 6.73478 5.99994 7C5.99994 7.26522 6.1053 7.51957 6.29283 7.70711C6.48037 7.89464 6.73472 8 6.99994 8H14.5899L6.28994 16.29C6.19621 16.383 6.12182 16.4936 6.07105 16.6154C6.02028 16.7373 5.99414 16.868 5.99414 17C5.99414 17.132 6.02028 17.2627 6.07105 17.3846C6.12182 17.5064 6.19621 17.617 6.28994 17.71C6.3829 17.8037 6.4935 17.8781 6.61536 17.9289C6.73722 17.9797 6.86793 18.0058 6.99994 18.0058C7.13195 18.0058 7.26266 17.9797 7.38452 17.9289C7.50638 17.8781 7.61698 17.8037 7.70994 17.71L15.9999 9.41V17C15.9999 17.2652 16.1053 17.5196 16.2928 17.7071C16.4804 17.8946 16.7347 18 16.9999 18C17.2652 18 17.5195 17.8946 17.707 17.7071C17.8946 17.5196 17.9999 17.2652 17.9999 17V7C17.9984 6.86932 17.9712 6.74022 17.9199 6.62Z" fill="currentColor"></path></svg></x-slot:after></x-pb::button>
    </div>
  </div>
  <div class="relative lg:hidden py-10 max-w-xl mx-auto mt-20">
    <div class="px-8">
      <div class="flex flex-wrap -mx-4">
        @foreach ($data['logos_2'] as $item)
        <div class="w-full sm:w-1/2 sm:-mb-5 px-4">
          <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
          <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image_2'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
          <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image_3'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
          <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image_4'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
          <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image_5'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
          <div class="px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
            @include('page-builder.partials.image', ['image' => $item['image_6'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto w-full'])
          </div>
        </div>
        @endforeach
        </div>
    </div>
  </div>
  @foreach ($data['logos'] as $item)
  <div class="hidden lg:block absolute top-0 left-0 h-full w-full lg:max-w-sm 2xl:max-w-md px-8">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full sm:w-1/2 -mb-5 px-4">
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_2'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_3'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_4'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_5'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_6'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
      </div>
      <div class="w-full sm:w-1/2 px-4 -mt-5">
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_7'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_8'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_9'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_10'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="mb-8 px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_11'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
        <div class="px-6 py-8 rounded-3xl shadow-box-violet overflow-hidden bg-(--b-heading)/10">
          @include('page-builder.partials.image', ['image' => $item['logo_12'], 'class' => 'block h-7 mx-auto', 'placeholderClass' => 'block h-7 mx-auto h-8 w-28'])
        </div>
      </div>
    </div>
  </div>
  @endforeach
  </div>
