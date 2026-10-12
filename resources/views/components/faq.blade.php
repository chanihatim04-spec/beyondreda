@props(['limit' => null])
@php
$items = [
['Beyond Reda fonctionne-t-il sur ma Smart TV ?', 'Oui, Beyond Reda fonctionne sur Samsung, LG, Sony, Android TV, Fire Stick, Apple TV, MAG, Formuler, PC, Mac, iPhone et Android.'],
['En combien de temps vais-je recevoir mes identifiants d’activation ?', 'Vous recevez généralement vos identifiants dans les 5 à 15 minutes suivant la confirmation, directement via WhatsApp.'],
['Quelle application puis-je utiliser ?', 'Nous travaillons avec HOT Player et IBO Player Pro (et Smarters Player Lite sur iPhone et iPad). Sur TV et box, installez l’une des deux applications, envoyez-nous l’adresse MAC et la Device Key affichées, et nous activons votre abonnement.'],
['Bénéficiez-vous d’une assistance pour l’installation ?', 'Oui. Notre équipe d’assistance vous accompagne étape par étape via WhatsApp sur chaque appareil compatible.'],
['Puis-je utiliser plusieurs appareils ?', 'Cela dépend du forfait choisi. Lors de votre commande, vous pouvez choisir un, deux ou trois appareils.'],
['Que comprend l’abonnement ?', 'Vous bénéficiez d’un accès à la TV en direct, aux films, séries, sports, chaînes internationales, à la qualité HD/4K ainsi qu’à l’assistance.'],
['Comment puis-je commander ?', 'Choisissez votre forfait et cliquez sur le bouton WhatsApp. Notre équipe vous accompagne ensuite pour la commande et l’activation.'],
];
if($limit) $items = array_slice($items, 0, $limit);
@endphp

<div class="faq-list" data-accordion>
    @foreach($items as [$question, $answer])
        <article class="faq-item">
            <button type="button" aria-expanded="false"><span>{{ $question }}</span><b>+</b></button>
            <div><p>{{ $answer }}</p></div>
        </article>
    @endforeach
</div>
