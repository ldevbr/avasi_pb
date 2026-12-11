<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full xl:w-1/3 px-4 mb-12 xl:mb-0">
        <div class="max-w-sm mx-auto">
          <div class="flex flex-wrap">
            <div class="w-full sm:w-2/5 mb-6 sm:mb-0">
              <span class="text-9xl font-heading text-(--b-accent)">{{ $data['title'] }}</span>
            </div>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <div class="w-full sm:w-3/5 sm:pl-12 sm:border-l border-(--b-text)/20">
              <p class="text-lg text-(--b-heading)">{{ $data['subtitle'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full xl:w-1/3 px-4 mb-12 xl:mb-0">
        <div class="max-w-sm mx-auto">
          <div class="flex flex-wrap">
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <div class="w-full sm:w-2/5 mb-6 sm:mb-0">
              <span class="text-9xl font-heading text-(--b-accent)">{{ $data['extra_text'] }}</span>
            </div>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-full sm:w-3/5 sm:pl-12 sm:border-l border-(--b-text)/20">
              <p class="text-lg text-(--b-heading)">{{ $data['extra_text_2'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full xl:w-1/3 px-4">
        <div class="max-w-sm mx-auto">
          <div class="flex flex-wrap">
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <div class="w-full sm:w-2/5 mb-6 sm:mb-0">
              <div>{{ $data['extra_text_3'] }}</div>
            </div>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <div class="w-full sm:w-3/5 sm:pl-12 sm:border-l border-(--b-text)/20">
              <p class="text-lg text-(--b-heading)">{{ $data['extra_text_4'] }}</p>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
