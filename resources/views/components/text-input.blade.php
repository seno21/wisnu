@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-page border-border text-body focus:border-primary focus:ring-primary rounded-md shadow-sm']) }}>
