@php $bannerImage = upload_url($image ?? null); @endphp
<section class="border-b border-line bg-surface">
    <div class="container-x py-14 sm:py-20">
        <nav aria-label="Breadcrumb" class="mb-6 flex items-center gap-2 text-sm text-muted">
            <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
            <span aria-hidden="true">/</span>
            <span class="text-ink">{{ $title }}</span>
        </nav>
        <h1 class="flex items-start gap-4 text-4xl font-extrabold uppercase leading-[0.95] tracking-tight text-ink sm:text-6xl">
            @include('site.partials.spark', ['class' => 'mt-1 h-8 w-8 sm:h-12 sm:w-12'])
            <span>{{ $title }}</span>
        </h1>
        @if (!empty($subtitle))
            <p class="mt-5 max-w-2xl text-lg font-light text-muted sm:text-xl">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($bannerImage)
        <div class="container-x pb-14">
            <img src="{{ $bannerImage }}" alt="" class="aspect-[3/1] w-full rounded-lg object-cover">
        </div>
    @endif
</section>
