@component('mail::message')

{{-- Logo --}}
<div style="text-align: center;">
    <img src="{{ asset('images/LOGO.png') }}" alt="Mon Projet CEE" style="display:block; margin: 0 auto; width:210px;">
</div>

{{-- SECTION 1 --}}
<h2 style="font-size: 20px; color: darkslategrey; text-align: center; margin-top: 28px; margin-bottom: 32px;">
    📞 Récapitulatif de notre échange
</h2>

<p style="margin: 0 0 20px 0;">
    Bonjour {{ $data->nom }},
</p>

<p style="margin: 0 0 30px 0;">
    Comme convenu, vous êtes éligible à notre programme d’aide à la rénovation énergétique grâce au dispositif des Certificats d’Économies d’Énergie (CEE).
</p>

{{-- SECTION 2 --}}
<h2 style="font-size: 20px; color: darkslategrey; margin-top: 0; margin-bottom: 10px;">
    <span style="font-size: 29px!important">🏡</span> Votre projet en bref
</h2>

<ul style="margin: 0 0 30px 0; padding-left: 20px;">
    <li style="padding: 2px 0">Installation d’une pompe à chaleur air/eau + ballon d’eau chaud sanitaire</li>
    <li style="padding: 2px 0">Financement à 100 %</li>
    <li style="padding: 2px 0">Offre encadrée, sans avance de frais</li>
    <li style="padding: 2px 0">Artisan certifié RGE – Travaux conformes au programme CEE</li>
</ul>

{{-- SECTION 3 --}}
<h2 style="font-size: 20px; color: darkslategrey; margin-top: 0; margin-bottom: 10px;">
    <span style="font-size: 22px!important">📝</span> Étape suivante : constitution de dossier
</h2>

<p style="margin: 0 0 30px 0;">
    Pour valider votre demande, nous avons besoin de votre dernier avis d’imposition, votre pièce d’identité et votre taxe foncière (au format PDF).
</p>

<div style="padding:12px; background-color:#E0FFF2; border-radius:5px; margin-bottom: 30px;">
    <span style="font-size: 20px!important">🔒</span> Vos données sont traitées de manière confidentielle et ne sont jamais partagées. Le document sert uniquement à vérifier votre éligibilité.
</div>

<p style="margin: 0 0 30px 0;">
    Une fois votre document reçu, nous reviendrons vers vous rapidement pour la suite du processus (prise de rendez-vous, vérification technique, planification des travaux).
</p>

<table align="center" cellpadding="0" cellspacing="0" border="0">
  <tr>
    <td align="center" valign="middle" >
      <img src="{{ asset('images/cee.png') }}" style="height:50px; vertical-align: middle; margin-right:8px" alt="CEE">
    </td>
    <td align="center" valign="middle" >
      <img src="{{ asset('images/fr.PNG') }}" style="height:40px; vertical-align: middle; margin-right:15px" alt="France">
    </td>
    <td align="center" valign="middle" >
      <img src="{{ asset('images/rge.PNG') }}" style="height:30px; vertical-align: middle; margin-right:15px" alt="RGE">
    </td>
    <td align="center" valign="middle" >
      <img src="{{ asset('images/ge.PNG') }}" style="height:30px; vertical-align: middle;" alt="ADEME">
    </td>
  </tr>
</table>

<div style="text-align: center; font-size:15px; margin: 20px 0 10px 0;">
    Besoin d’aide ? Contactez-nous à <a href="mailto:contact@monprojet-cee.fr" style="color:#ef4444; font-weight:500;">contact@monprojet-cee.fr</a>
</div>

<div style="text-align:center; font-size:15px;">Mon Projet CEE © {!! now()->year !!}</div>

@endcomponent