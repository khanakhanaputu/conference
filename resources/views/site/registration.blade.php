@extends('layouts.site')

@section('title', $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    @include('site.partials.banner', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->image])

    <section class="bg-white py-14 sm:py-20">
        <div class="container-x">
            <div class="mb-14 grid gap-8 lg:grid-cols-12 lg:items-end">
                @if (filled($page->content))
                    <div class="prose-site lg:col-span-7">{!! $page->content !!}</div>
                @endif
                <div class="lg:col-span-5 lg:justify-self-end">
                    @include('site.partials.cta', ['class' => 'flex flex-wrap gap-3'])
                </div>
            </div>

            @forelse ($periods as $period => $fees)
                <section class="mb-14">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-ink pb-4">
                        <h2 class="section-title flex items-center gap-3">
                            @include('site.partials.spark', ['class' => 'h-7 w-7'])
                            {{ $period }}
                        </h2>
                        @if ($fees->first()->period_dates)
                            <p class="text-base font-medium text-accent">{{ $fees->first()->period_dates }}</p>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[36rem] text-left">
                            <thead class="text-xs font-medium uppercase tracking-[0.14em] text-muted">
                                <tr class="border-b border-line">
                                    <th scope="col" class="py-3 pr-6 font-medium">Category</th>
                                    <th scope="col" class="py-3 pr-6 font-medium">Fee</th>
                                    <th scope="col" class="py-3 font-medium">Includes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($fees as $fee)
                                    <tr class="border-b border-line align-top">
                                        <th scope="row" class="py-5 pr-6 text-lg font-normal text-ink">{{ $fee->category }}</th>
                                        <td class="whitespace-nowrap py-5 pr-6">
                                            <span class="block text-2xl font-extrabold tracking-tight text-ink">{{ $fee->price_idr_label }}</span>
                                            @if ($fee->price_usd_label)
                                                <span class="text-sm font-light text-muted">{{ $fee->price_usd_label }}</span>
                                            @endif
                                        </td>
                                        <td class="py-5 text-sm font-light text-muted">
                                            @if ($fee->inclusion_list)
                                                <ul class="list-[square] space-y-0.5 pl-4 marker:text-accent">
                                                    @foreach ($fee->inclusion_list as $inc)
                                                        <li>{{ $inc }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <p class="border-y border-line py-10 text-muted">Registration fees will be announced soon.</p>
            @endforelse

            @if (filled(setting('registration_note')))
                <p class="mb-16 border-l-2 border-accent pl-4 text-sm font-light text-muted">{{ setting('registration_note') }}</p>
            @endif

            @if ($dates->isNotEmpty())
                @include('site.partials.section-head', ['title' => 'Important Dates'])
                @include('site.partials.dates-list', ['dates' => $dates, 'class' => '!border-t-0'])
            @endif
        </div>
    </section>
@endsection
