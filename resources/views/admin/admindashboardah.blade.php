<x-layout>
  <x-slot name="header">
    <h1 class="text-xl font-semibold leading-none text-heading text-center py-5">Welkom, {{ Auth::user()->name }}</h1>
   </x-slot>

<div class="mx-auto max-w-2xl space-y-6 p-6">
    @if (session('status'))
        <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($discount ?? false)
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200 bg-amber-50/70 px-5 py-4 text-sm text-gray-800">
        <div>
            <span class="text-xs font-semibold uppercase tracking-wide text-amber-800">Actieve actie</span>
            <p class="mt-0.5 font-medium text-gray-900">
                {{ $discount->store_name }}
                @if ($discount->promo_text)
                    <span class="font-normal text-gray-600">— {{ $discount->promo_text }}</span>
                @endif
            </p>
            <p class="mt-1 text-xs text-gray-600">
                @if ($discount->starts_at || $discount->ends_at)
                    Periode:
                    @if ($discount->starts_at)
                        vanaf <span class="font-medium text-gray-800">{{ $discount->starts_at->locale('nl')->isoFormat('D MMM YYYY HH:mm') }}</span>
                    @endif
                    @if ($discount->ends_at)
                        tot <span class="font-medium text-gray-800">{{ $discount->ends_at->locale('nl')->isoFormat('D MMM YYYY HH:mm') }}</span>
                    @endif
                @else
                    Geen einddatum ingesteld (doorlopend actief)
                @endif
            </p>
        </div>

        <span class="rounded-md border border-amber-300 bg-white px-3 py-1 font-mono text-sm font-semibold text-gray-900">
            {{ $discount->code }}
        </span>
    </div>
@endif

    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
        <div class="mb-5 border-b border-gray-100 pb-4">
            <h2 class="text-lg font-semibold text-gray-900">Kortingscode beheren</h2>
            <p class="mt-1 text-sm text-gray-500">
                Stel de kortingscode in die wordt getoond wanneer een rit matcht met deze winkel.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('winkel.korting.opslaan') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="store_name" class="block text-sm font-medium text-gray-700">
                    Winkelnaam <span class="text-gray-400">(matcht met bestemming)</span>
                </label>
                <input
                    type="text"
                    id="store_name"
                    name="store_name"
                    value="{{ old('store_name', $discount->store_name ?? 'Albert Heijn') }}"
                    required
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div>
                <label for="code" class="block text-sm font-medium text-gray-700">
                    Kortingscode
                </label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code', $discount->code ?? '') }}"
                    placeholder="Bijv. SAMEN10"
                    required
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 font-mono text-sm uppercase text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

            <div>
                <label for="promo_text" class="block text-sm font-medium text-gray-700">
                    Advertentietekst <span class="text-gray-400">(optioneel)</span>
                </label>
                <input
                    type="text"
                    id="promo_text"
                    name="promo_text"
                    value="{{ old('promo_text', $discount->promo_text ?? '') }}"
                    placeholder="Bijv. 10% korting op je boodschappen bij deze rit"
                    class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 placeholder-gray-400 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                >
            </div>

                <div>
        <label for="starts_at" class="block text-sm font-medium text-gray-700">
            Actie geldig vanaf <span class="text-gray-400">(optioneel)</span>
        </label>
        <input
            type="datetime-local"
            id="starts_at"
            name="starts_at"
            value="{{ old('starts_at', optional($discount?->starts_at)->format('Y-m-d\TH:i')) }}"
            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        >
    </div>

    <div>
        <label for="ends_at" class="block text-sm font-medium text-gray-700">
            Actie geldig tot <span class="text-gray-400">(optioneel)</span>
        </label>
        <input
            type="datetime-local"
            id="ends_at"
            name="ends_at"
            value="{{ old('ends_at', optional($discount?->ends_at)->format('Y-m-d\TH:i')) }}"
            class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm text-gray-900 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
        >
    </div>
</div>

            <div class="flex items-center justify-end pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
                >
                    Kortingscode opslaan
                </button>
            </div>
        </form>
    </div>
</div>
</x-layout>