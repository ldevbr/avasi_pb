  @if ($elements['items'] && filled($data['items']))
  <div class="overflow-x-clip">
    <div class="pb-container">
        <div class="flex flex-wrap -m-4">
            @foreach ($data['items'] as $item)
            <div class="w-full md:w-1/2 lg:w-1/4 p-4">
                <div class="pb-card bg-(--b-background) p-8 border border-(--b-text)/20">
                    <div class="flex items-start justify-between mb-6">
                        <div class="pb-card w-10 h-10 bg-(--b-accent)/10 flex items-center justify-center">
                            <svg width="16" height="16" viewbox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.1946 11.4494C1.35561 10.0351 1.06179 8.36309 1.36831 6.74744C1.67483 5.1318 2.56061 3.68362 3.85932 2.67485C5.15803 1.66607 6.78032 1.1661 8.42158 1.2688C10.0628 1.37151 11.6101 2.06983 12.773 3.23264C13.9358 4.39545 14.6341 5.94275 14.7368 7.58401C14.8395 9.22526 14.3396 10.8476 13.3308 12.1463C12.322 13.445 10.8738 14.3308 9.25821 14.6373C7.64256 14.9438 5.97059 14.65 4.55624 13.811L4.55626 13.811L2.22397 14.4773C2.12747 14.5049 2.02536 14.5062 1.92821 14.481C1.83106 14.4558 1.74242 14.4051 1.67145 14.3342C1.60049 14.2632 1.5498 14.1745 1.52462 14.0774C1.49945 13.9803 1.50071 13.8781 1.52829 13.7816L2.19466 11.4494L2.1946 11.4494Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 6.59375H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M5.75 9.40625H10.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <span class="pb-heading pb-card px-3 py-1 bg-(--b-accent)/10 text-(--b-accent) uppercase">{{ $item['title'] }}</span>
                    </div>
                    <h1 class="text-(--b-accent) mb-4">{{ $item['text'] }}</h1>
                    <div class="flex items-center gap-1">
                        <p class="text-sm text-(--b-text)">{{ $item['extra_text'] }}</p>
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="6" viewbox="0 0 8 6" fill="none">
                                <path d="M3.7252 5.86379C3.75743 5.90613 3.79898 5.94045 3.84662 5.96408C3.89427 5.98771 3.94671 6 3.99988 6C4.05304 6 4.10549 5.98771 4.15313 5.96408C4.20078 5.94045 4.24233 5.90613 4.27455 5.86379L7.94134 0.522754C7.97571 0.472634 7.99575 0.414068 7.99931 0.353377C8.00286 0.292686 7.9898 0.232175 7.96153 0.178373C7.93326 0.124571 7.89086 0.0795221 7.83889 0.0480871C7.78693 0.0166521 7.72738 2.47717e-05 7.66667 -2.91301e-08L0.333088 -6.70252e-07C0.272378 2.412e-05 0.212828 0.0166514 0.160863 0.0480864C0.108899 0.0795214 0.066494 0.124571 0.0382243 0.178373C0.00995448 0.232175 -0.00310657 0.292686 0.000451105 0.353377C0.00400878 0.414068 0.0240502 0.472633 0.0584121 0.522753L3.7252 5.86379Z" fill="currentColor"></path>
                            </svg>
                        </span>
                        <p class="text-sm text-(--b-accent)">{{ $item['extra_text_2'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
            </div>
    </div>
</div>
  @endif
