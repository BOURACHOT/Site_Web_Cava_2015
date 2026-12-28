<?php
// Traitement du formulaire Aurore, puis affichage responsive du résultat.
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim((string)($_POST['realname'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $titre = trim((string)($_POST['title'] ?? ''));
    $message = trim((string)($_POST['comments'] ?? ''));
    if ($nom !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $titre !== '' && $message !== '') {
        $destinataire = 'redon.aurore@wanadoo.fr';
        $sujet = 'Formulaire de contact';
        $contenu = "Nom: $nom\r\nEmail du formulaire: $email\r\nSujet du formulaire: $titre\r\nMessage: $message\r\n";
        $entetes = "From: $destinataire\r\nContent-Type: text/plain; charset=UTF-8\r\n";
        $sent = mail($destinataire, $sujet, $contenu, $entetes);
    }
}
?>
<!DOCTYPE html>

<html lang="fr">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>Envoi du message | CAVA</title>
<link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" rel="stylesheet"/>
<style>
    body { background:#f4f5f6; color:#252525; }
    .site-shell { max-width: 1100px; }
    .site-banner { display:block; width:100%; height:auto; }
    .nav-image { display:block; width:150px; max-width:100%; height:auto; }
    .nav-link-image { display:inline-block; border-radius:.35rem; }
    .nav-link-image:focus-visible { outline:3px solid #0d6efd; outline-offset:3px; }
    .partner-image { width:200px; max-width:100%; height:auto; }
    .partner-card { border:1px solid #dedede; border-radius:.6rem; background:#fff; }
    .partner-card h2 { font-size:1.35rem; }
    @media (min-width:992px) { .sidebar { width:175px; flex:0 0 175px; } }
  </style>
</head>
<body>
<div class="container site-shell bg-white shadow-sm px-3 px-md-4 py-3 my-md-4">
<header>
<a href="../index.html"><img alt="Bannière du CAVA" class="site-banner" height="120" src="../images/Banniere/banniere-cava-010.jpg" width="901"/></a>
<p class="small text-secondary border-top pt-2 mt-3 mb-3">Association titulaire de la médaille de la ville de Cébazat (Puy de Dôme)</p>
</header>
<div class="d-lg-flex gap-lg-4 align-items-start">
<nav aria-label="Navigation principale" class="sidebar navbar navbar-expand-lg d-lg-block bg-light rounded p-2 mb-4 mb-lg-0">
<div class="container-fluid d-lg-block px-2">
<span class="navbar-brand d-lg-none">Menu</span>
<button aria-controls="menuCava" aria-expanded="false" aria-label="Afficher ou masquer le menu de navigation" class="navbar-toggler" data-bs-target="#menuCava" data-bs-toggle="collapse" type="button"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="menuCava">
<div class="d-flex flex-column align-items-start gap-2 py-3 py-lg-0">
<a class="nav-link-image" href="../index.html"><img alt="Accueil" class="nav-image" src="../images/navigation_2015/accueil.png"/></a>
<a class="nav-link-image" href="membres.html"><img alt="Les membres du CAVA" class="nav-image" src="../images/navigation_2015/membres.png"/></a>
<a class="nav-link-image" href="le_cava.html"><img alt="Historique du CAVA" class="nav-image" src="../images/navigation_2015/le_cava.png"/></a>
<a class="nav-link-image" href="presse.html"><img alt="Revue de presse" class="nav-image" src="../images/navigation_2015/presse.png"/></a>
<a class="nav-link-image" href="reportage.html"><img alt="Reportages" class="nav-image" src="../images/navigation_2015/reportage.png"/></a>
<a class="nav-link-image" href="pretdivers.html"><img alt="Les prêts du CAVA" class="nav-image" src="../images/navigation_2015/prets.png"/></a>
<a class="nav-link-image" href="bons_plans_accueil.html"><img alt="Les bons plans du CAVA" class="nav-image" src="../images/navigation_2015/bon_plan.png"/></a>
<a class="mt-3" href="formail2.html"><img alt="Nous contacter" height="67" src="../images/generique/logo_email_002.gif" width="96"/></a>
<a href="plan_du_site.html">Plan du site</a>
</div>
</div>
</div>
</nav>
<main class="flex-grow-1 min-w-0" style="min-width:0"><h1 class="h2 mb-4">Résultat de votre message</h1><section class="partner-card p-3 p-md-4 mb-4" role="status">
<?php if ($sent): ?>
<p class="lead text-success">Merci pour votre message, nous allons vous répondre au plus vite.</p>
<?php else: ?>
<p class="lead text-danger" role="alert">Le message n’a pas pu être envoyé. Vérifiez les champs et réessayez.</p>
<?php endif; ?>
<a href="formail2_aurore.html" class="btn btn-primary">Retour au formulaire</a>
</section></main>
</div>
<footer class="border-top text-center small text-secondary pt-3 mt-3">
<p><a href="formail2.html">Contact</a> | <a href="mentions-legales.html">Mentions légales</a> | <a href="plan_du_site.html">Plan du site</a></p>
<p class="mb-0">© 2009 Comité d'Animation des Vergers d'Aubeterre</p>
</footer>
</div>
<script crossorigin="anonymous" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
