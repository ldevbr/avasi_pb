<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4 xl:-mx-7">
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 xl:px-7 mb-8 xl:mb-0">
        <div class="pt-10 pb-14 px-8 bg-(--b-background) rounded-3xl">
          @if ($elements['badge'] && filled($data['badge']))
          <span class="text-6xl font-heading font-medium">{{ $data['badge'] }}</span>
          @endif
          <h3 class="mt-4 text-sm text-(--b-text) font-heading font-medium">{{ $data['title'] }}</h3>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 xl:px-7 mb-8 xl:mb-0">
        <div class="pt-10 pb-14 px-8 bg-(--b-background) rounded-3xl">
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <span class="text-6xl font-heading font-medium">{{ $data['subtitle'] }}</span>
          @endif
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h3 class="mt-4 text-sm text-(--b-text) font-heading font-medium">{{ $data['extra_text'] }}</h3>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 xl:px-7 mb-8 xl:mb-0">
        <div class="pt-10 pb-14 px-8 bg-(--b-background) rounded-3xl">
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <span class="text-6xl font-heading font-medium">{{ $data['extra_text_2'] }}</span>
          @endif
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h3 class="mt-4 text-sm text-(--b-text) font-heading font-medium">{{ $data['extra_text_3'] }}</h3>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 px-4 xl:px-7">
        <div class="pt-10 pb-14 px-8 bg-(--b-background) rounded-3xl">
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <span class="text-6xl font-heading font-medium">{{ $data['extra_text_4'] }}</span>
          @endif
          @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
          <h3 class="mt-4 text-sm text-(--b-text) font-heading font-medium">{{ $data['extra_text_5'] }}</h3>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
