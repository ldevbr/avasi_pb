<div class="relative overflow-hidden overflow-x-clip">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 -mb-8">
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          <div>
            <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $data['title'] }}</h3>
            @if ($elements['subtitle'] && filled($data['subtitle']))
            <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['subtitle'] }}</h4>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          <div>
            @if ($elements['extra_text'] && filled($data['extra_text']))
            <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $data['extra_text'] }}</h3>
            @endif
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_2'] }}</h4>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          <div>
            @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
            <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $data['extra_text_3'] }}</h3>
            @endif
            @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
            <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_4'] }}</h4>
            @endif
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-4 mb-8">
        <div class="flex items-center justify-center h-44 p-6 bg-(--b-background) border-3 border-(--b-accent) rounded-2xl shadow-md text-center">
          <div>
            @if ($elements['extra_text_5'] && filled($data['extra_text_5']))
            <h3 class="text-3xl sm:text-4xl font-extrabold mb-3 text-(--b-heading)">{{ $data['extra_text_5'] }}</h3>
            @endif
            @if ($elements['extra_text_6'] && filled($data['extra_text_6']))
            <h4 class="text-xl font-extrabold text-(--b-heading)">{{ $data['extra_text_6'] }}</h4>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
