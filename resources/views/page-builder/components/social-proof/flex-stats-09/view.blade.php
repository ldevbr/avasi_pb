<div class="overflow-x-clip">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-3">
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          <div class="flex flex-wrap items-center justify-between -m-1">
            <div class="w-auto p-1">
              <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['title'] }}</h2>
            </div>
            <div class="w-auto p-1">
              <div class="flex items-center px-2 py-1 text-(--b-accent) font-medium text-xs bg-(--b-accent)/10 rounded-full shadow-xs">
                <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.855 5.64501L6.355 3.14501C6.30745 3.09949 6.25138 3.06381 6.19 3.04001C6.06827 2.99 5.93173 2.99 5.81 3.04001C5.74863 3.06381 5.69255 3.09949 5.645 3.14501L3.145 5.64501C3.09838 5.69163 3.0614 5.74697 3.03617 5.80788C3.01094 5.8688 2.99796 5.93408 2.99796 6.00001C2.99796 6.13316 3.05085 6.26086 3.145 6.35501C3.23915 6.44916 3.36685 6.50206 3.5 6.50206C3.63315 6.50206 3.76085 6.44916 3.855 6.35501L5.5 4.70501V8.50001C5.5 8.63262 5.55268 8.7598 5.64645 8.85356C5.74022 8.94733 5.86739 9.00001 6 9.00001C6.13261 9.00001 6.25979 8.94733 6.35355 8.85356C6.44732 8.7598 6.5 8.63262 6.5 8.50001V4.70501L8.145 6.35501C8.19148 6.40187 8.24678 6.43907 8.30771 6.46446C8.36864 6.48984 8.434 6.50291 8.5 6.50291C8.56601 6.50291 8.63136 6.48984 8.69229 6.46446C8.75322 6.43907 8.80852 6.40187 8.855 6.35501C8.90186 6.30853 8.93906 6.25323 8.96445 6.1923C8.98983 6.13137 9.0029 6.06602 9.0029 6.00001C9.0029 5.934 8.98983 5.86865 8.96445 5.80772C8.93906 5.74679 8.90186 5.69149 8.855 5.64501Z" fill="currentColor"></path>
                </svg>
                @if ($elements['subtitle'] && filled($data['subtitle']))
                <p>{{ $data['subtitle'] }}</p>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['extra_text'] && filled($data['extra_text']))
          <p class="text-xs font-medium text-(--b-text)">{{ $data['extra_text'] }}</p>
          @endif
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          <div class="flex flex-wrap items-center justify-between -m-1">
            @if ($elements['extra_text_2'] && filled($data['extra_text_2']))
            <div class="w-auto p-1">
              <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $data['extra_text_2'] }}</h2>
            </div>
            @endif
            <div class="w-auto p-1">
              <div class="flex items-center px-2 py-1 text-(--b-accent) font-medium text-xs bg-(--b-accent)/10 rounded-full shadow-xs">
                <svg width="12" height="12" viewbox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M8.855 5.64501L6.355 3.14501C6.30745 3.09949 6.25138 3.06381 6.19 3.04001C6.06827 2.99 5.93173 2.99 5.81 3.04001C5.74863 3.06381 5.69255 3.09949 5.645 3.14501L3.145 5.64501C3.09838 5.69163 3.0614 5.74697 3.03617 5.80788C3.01094 5.8688 2.99796 5.93408 2.99796 6.00001C2.99796 6.13316 3.05085 6.26086 3.145 6.35501C3.23915 6.44916 3.36685 6.50206 3.5 6.50206C3.63315 6.50206 3.76085 6.44916 3.855 6.35501L5.5 4.70501V8.50001C5.5 8.63262 5.55268 8.7598 5.64645 8.85356C5.74022 8.94733 5.86739 9.00001 6 9.00001C6.13261 9.00001 6.25979 8.94733 6.35355 8.85356C6.44732 8.7598 6.5 8.63262 6.5 8.50001V4.70501L8.145 6.35501C8.19148 6.40187 8.24678 6.43907 8.30771 6.46446C8.36864 6.48984 8.434 6.50291 8.5 6.50291C8.56601 6.50291 8.63136 6.48984 8.69229 6.46446C8.75322 6.43907 8.80852 6.40187 8.855 6.35501C8.90186 6.30853 8.93906 6.25323 8.96445 6.1923C8.98983 6.13137 9.0029 6.06602 9.0029 6.00001C9.0029 5.934 8.98983 5.86865 8.96445 5.80772C8.93906 5.74679 8.90186 5.69149 8.855 5.64501Z" fill="currentColor"></path>
                </svg>
                @if ($elements['extra_text_3'] && filled($data['extra_text_3']))
                <p>{{ $data['extra_text_3'] }}</p>
                @endif
              </div>
            </div>
          </div>
          @if ($elements['extra_text_4'] && filled($data['extra_text_4']))
          <p class="text-xs font-medium text-(--b-text)">{{ $data['extra_text_4'] }}</p>
          @endif
        </div>
      </div>
      @if ($elements['stats'] && filled($data['stats']))
      @foreach ($data['stats'] as $item)
      <div class="w-full md:w-1/2 xl:w-1/4 p-3">
        <div class="p-8 bg-(--b-background) border border-(--b-text)/20 rounded-md">
          <div class="flex flex-wrap items-center justify-between -m-1">
            <div class="w-auto p-1">
              <h2 class="font-semibold text-2xl text-(--b-heading) tracking-tighter">{{ $item['value'] }}</h2>
            </div>
            <div class="w-auto p-1">
              <div class="flex items-center px-2 py-1 text-(--b-accent) font-medium text-xs bg-(--b-accent)/10 rounded-full shadow-xs">
                <p>{{ $item['label'] }}</p>
              </div>
            </div>
          </div>
          <p class="text-xs font-medium text-(--b-text)">{{ $item['extra_text'] }}</p>
        </div>
      </div>
      @endforeach
      @endif
      </div>
  </div>
</div>
