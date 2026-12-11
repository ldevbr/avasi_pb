<div class="overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap max-w-5xl mx-auto -m-3">
      <div class="w-full md:w-1/3 p-3">
        <div class="py-8 px-12 h-full text-center bg-(--b-background) rounded-xl">
          <h2 class="mb-3 text-6xl md:text-8xl xl:text-9xl text-(--b-accent) text-center font-bold font-heading tracking-px-n leading-none">{{ $data['title'] }}</h2>
          @if ($elements['subtitle'] && filled($data['subtitle']))
          <p class="text-(--b-text) font-medium leading-relaxed">{{ $data['subtitle'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-3">
        <div class="py-8 px-12 h-full text-center bg-(--b-background) rounded-xl">
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <h2 class="mb-3 text-6xl md:text-8xl xl:text-9xl text-(--b-accent) text-center font-bold font-heading tracking-px-n leading-none">{{ $data['extra_text'] }}</h2>
          @endif
          @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
          <p class="text-(--b-text) font-medium leading-relaxed">{{ $data['extra_text_2'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/3 p-3">
        <div class="py-8 px-12 h-full text-center bg-(--b-background) rounded-xl">
          @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
          <h2 class="mb-3 text-6xl md:text-8xl xl:text-9xl text-(--b-accent) text-center font-bold font-heading tracking-px-n leading-none">{{ $data['extra_text_3'] }}</h2>
          @endif
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-(--b-text) font-medium leading-relaxed">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
