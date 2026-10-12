@props(['name', 'label', 'description', 'prices', 'features', 'popular' => false])

@php
    $formatPrice = fn ($price) => number_format($price, floor($price) == $price ? 0 : 2, ',', '.');
    $hasDevices = count($prices) > 1;
    $firstDevice = array_key_first($prices);
    $orderLink = \App\Support\WhatsApp::link(
        \App\Support\WhatsApp::orderMessage($name, $formatPrice($prices[$firstDevice]), $hasDevices ? $firstDevice : null)
    );
@endphp

<article class="pricing-card {{ $popular ? 'popular' : '' }}" data-pricing-card data-prices='@json($prices)'>
    @if($popular)<span class="popular-badge">Le plus choisi</span>@endif
    <span class="card-label">{{ $label }}</span>
    <h3>{{ $name }}</h3>
    <p>{{ $description }}</p>
    @if($hasDevices)
        <strong class="device-label">Choisissez le nombre d’appareils :</strong>
        <div class="device-picker" role="group" aria-label="Nombre d’appareils">
            @foreach(array_keys($prices) as $device)
                <button class="{{ $loop->first ? 'active' : '' }}" type="button" data-device="{{ $device }}"><b>{{ $device }}</b><small>{{ $device === 1 ? 'Appareil' : 'Appareils' }}</small></button>
            @endforeach
        </div>
    @endif
    <div class="price"><span>DH</span><b data-price>{{ $formatPrice(reset($prices)) }}</b></div>
    <span class="one-time">Paiement unique</span>
    @if($hasDevices)
        <div class="selected-device">✓ Sélectionné pour <b data-selected-device>1 appareil</b></div>
    @endif
    <ul>@foreach($features as $feature)<li>{{ $feature }}</li>@endforeach</ul>
    <a class="btn {{ $popular ? 'btn-dark' : 'btn-primary' }} btn-block" href="{{ $orderLink }}" target="_blank" rel="noopener" data-order-link data-plan="{{ $name }}">Commander maintenant →</a>
    <small class="safe">🔒 Commande sécurisée via WhatsApp</small>
</article>
