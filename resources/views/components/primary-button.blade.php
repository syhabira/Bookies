<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center gap-2 rounded-full bg-forest px-5 py-2.5 text-sm font-semibold text-eggshell transition hover:bg-dusk focus:outline-none focus:ring-2 focus:ring-mint-300 focus:ring-offset-2 focus:ring-offset-eggshell disabled:cursor-not-allowed disabled:bg-sand disabled:text-dusk/60']) }}>
    {{ $slot }}
</button>
