<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div>
      <div class="flex flex-wrap -mx-6 lg:-mx-14">
        <div class="w-full md:w-1/2 lg:w-1/4 px-6 lg:px-14 mb-16 lg:mb-0">
          @if ($elements['badge'] && filled($data['badge']))
          <div class="relative flex items-center justify-center mb-10 w-20 h-20">
            <p class="text-2xl font-bold text-(--b-heading)">{{ $data['badge'] }}</p>
          </div>
          @endif
          <div class="py-px mb-12 bg-(--b-surface)"></div>
          <h3 class="mt-12 mb-8 text-lg font-bold font-heading text-(--b-heading)">{{ $data['title'] }}</h3>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
          @endif
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 px-6 lg:px-14 mb-16 lg:mb-0">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <div class="relative flex items-center justify-center mb-10 w-20 h-20">
            <p class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text'] }}</p>
          </div>
          @endif
          <div class="py-px mb-12 bg-(--b-surface)"></div>
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <h3 class="mt-12 mb-8 text-lg font-bold font-heading text-(--b-heading)">{{ $data['extra_text_2'] }}</h3>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <p class="text-lg text-(--b-heading)">{{ $data['extra_text_3'] }}</p>
          @endif
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 px-6 lg:px-14 mb-16 md:mb-0">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <div class="relative flex items-center justify-center mb-10 w-20 h-20">
            <p class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
          </div>
          @endif
          <div class="py-px mb-12 bg-(--b-surface)"></div>
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h3 class="mt-12 mb-8 text-lg font-bold font-heading text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
          @endif
          @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
          <p class="text-lg text-(--b-heading)">{{ $data['extra_text_6'] }}</p>
          @endif
        </div>
        <div class="w-full md:w-1/2 lg:w-1/4 px-6 lg:px-14">
          @if ($elements['extra_text_7'] && filled($data['extra_text_7']))
          <div class="relative flex items-center justify-center mb-10 w-20 h-20">
            <p class="text-2xl font-bold text-(--b-heading)">{{ $data['extra_text_7'] }}</p>
          </div>
          @endif
          <div class="py-px mb-12 bg-(--b-surface)"></div>
          @if ($elements['extra_text_8'] && filled($data['extra_text_8']))
          <h3 class="mt-12 mb-8 text-lg font-bold font-heading text-(--b-heading)">{{ $data['extra_text_8'] }}</h3>
          @endif
          @if ($elements['extra_text_9'] && filled($data['extra_text_9']))
          <p class="text-lg text-(--b-heading)">{{ $data['extra_text_9'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
