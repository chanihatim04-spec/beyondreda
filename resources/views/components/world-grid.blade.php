@php
$countries = [['🇳🇱','Chaînes néerlandaises','NPO, RTL, SBS & plus'],['🇧🇪','Chaînes belges','Néerlandophones & francophones'],['🇩🇪','Chaînes allemandes','Sport, films et actualités'],['🇬🇧','Chaînes anglaises','Divertissement britannique en direct'],['🇲🇦','Chaînes marocaines','Chaînes populaires en direct'],['🇫🇷','Chaînes françaises','Films, séries et sport'],['🇪🇸','Chaînes espagnoles','Divertissement et football'],['🇹🇷','Chaînes turques','TV turque populaire en direct'],['🇮🇹','Chaînes italiennes','Chaînes en direct et sport'],['🇵🇹','Chaînes portugaises','Football et divertissement'],['🇵🇱','Chaînes polonaises','Actualités, films et TV en direct'],['🌍','Bien plus de pays','120+ pays disponibles']];
@endphp

<div class="world-grid">
    @foreach($countries as [$flag,$name,$text])<article><span>{{ $flag }}</span><div><h3>{{ $name }}</h3><p>{{ $text }}</p></div></article>@endforeach
</div>
