<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-xl bg-[#234f49] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#183d39] focus:outline-none focus:ring-4 focus:ring-[#31675f]/25 active:translate-y-px disabled:opacity-50']) }}>
    {{ $slot }}
</button>
