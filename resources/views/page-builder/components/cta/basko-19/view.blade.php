<div class="overflow-hidden overflow-x-clip">
  <div class="pb-container">
    <div class="flex flex-wrap -m-5">
      <div class="w-full md:w-7/12 p-5">
        <div class="pb-card p-12 bg-(--b-heading)/10 h-full">
          <div class="md:max-w-lg h-full">
            <div class="flex flex-col justify-between h-full">
              <div class="mb-12">
                <h2 class="pb-title text-(--b-heading)">{{ $data['title'] }}</h2>
              </div>
              <div class="inline-block">
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p class="pb-lead mb-8 text-(--b-heading)">{{ $data['subtitle'] }}</p>
                @endif
                @include('page-builder.partials.button', ['button' => $data['button'], 'class' => 'pb-btn-secondary'])
              </div>
            </div>
          </div>
        </div>
      </div>
      @if ($elements['image'])
      <div class="w-full md:w-5/12 p-5">
        <div class="h-full mx-auto overflow-hidden rounded-2xl">
          @include('page-builder.partials.image', ['image' => $data['image'], 'role' => 'photo', 'frame' => 'h-full transform hover:scale-105 transition duration-500 w-full'])
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
