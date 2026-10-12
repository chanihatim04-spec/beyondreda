@props(['name', 'label', 'description', 'prices', 'features', 'popular' => false])

<article class="pricing-card {{ $popular ? 'popular' : '' }}" data-pricing-card data-prices='@json($prices)'>
    @if($popular)<span class="popular-badge">Le plus choisi</span>@endif
    <span class="card-label">{{ $label }}</span>
    <h3>{{ $name }}</h3>
    <p>{{ $description }}</p>
    <strong class="device-label">Choisissez le nombre d’appareils :</strong>
    <div class="device-picker" role="group" aria-label="Nombre d’appareils">
        @foreach([1,2,3] as $device)
            <button class="{{ $device === 1 ? 'active' : '' }}" type="button" data-device="{{ $device }}"><b>{{ $device }}</b><small>{{ $device === 1 ? 'Appareil' : 'Appareils' }}</small></button>
        @endforeach
    </div>
    <div class="price"><span>DH</span><b data-price>{{ number_format($prices[1], 2, ',', '.') }}</b></div>
    <span class="one-time">Paiement unique</span>
    <div class="selected-device">✓ Sélectionné pour <b data-selected-device>1 appareil</b></div>
    <ul>@foreach($features as $feature)<li>{{ $feature }}</li>@endforeach</ul>
    <a class="btn {{ $popular ? 'btn-dark' : 'btn-primary' }} btn-block" href="{{ config('services.beyondreda.whatsapp') }}" target="_blank" rel="noopener">Commander maintenant →</a>
    <small class="safe">🔒 Commande sécurisée via WhatsApp</small>
</article>
