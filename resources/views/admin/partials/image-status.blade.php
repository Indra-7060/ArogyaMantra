{{--
    Image source badge: "Demo image" (temporary royalty-free stock photo, is_demo_image = true)
    or "Client photo" (provided by the clinic / uploaded by staff).
    Params: demo (bool), none (bool — show "No image" instead), class (extra classes).
--}}
@if (! empty($none))
    <span class="badge whitespace-nowrap bg-cream text-ink-muted ring-1 ring-beige {{ $class ?? '' }}" data-image-status="none"><i data-lucide="image" class="h-3 w-3"></i> No image</span>
@elseif (! empty($demo))
    <span class="badge whitespace-nowrap bg-amber-100 text-amber-800 ring-1 ring-amber-300 {{ $class ?? '' }}" data-image-status="demo" title="Temporary stock photo for the client demo. Replace it with a real photograph."><i data-lucide="image" class="h-3 w-3"></i> Demo image</span>
@else
    <span class="badge whitespace-nowrap bg-leaf-100 text-leaf-800 ring-1 ring-leaf-200 {{ $class ?? '' }}" data-image-status="client"><i data-lucide="check" class="h-3 w-3"></i> Client photo</span>
@endif
