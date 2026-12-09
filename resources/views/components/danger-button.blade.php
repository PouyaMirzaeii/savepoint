<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn bg-hot text-white hover:brightness-110 active:brightness-95']) }}>
    {{ $slot }}
</button>
