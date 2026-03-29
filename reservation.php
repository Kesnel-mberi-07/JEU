$whatsapp = "https://wa.me/242065690111?text="
. urlencode("Nouvelle réservation 🎮
Nom: $nom
Téléphone: $tel
Jeu: $jeu
Durée: $duree
Date: $date à $heure");

header("Location: $whatsapp");
