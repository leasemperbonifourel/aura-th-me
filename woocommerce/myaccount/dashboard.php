<?php
/**
 * Tableau de bord de l'espace client Aura
 */
defined('ABSPATH') || exit;
$u = wp_get_current_user();
$prenom = $u->first_name ?: $u->display_name;
$cmd = wc_get_orders(['customer_id' => $u->ID, 'limit' => 1, 'return' => 'ids']);
?>
<div class="compte-accueil">
	<p class="sur">Bienvenue</p>
	<h2>Bonjour <?php echo esc_html($prenom); ?></h2>
	<p class="petit">Retrouvez ici vos commandes, vos adresses, votre fidélité et votre lien de parrainage. <a href="<?php echo esc_url(wc_logout_url()); ?>">Se déconnecter</a></p>
</div>
<div class="compte-raccourcis">
	<a href="<?php echo esc_url(wc_get_account_endpoint_url('orders')); ?>"><strong>Mes commandes</strong><span><?php echo $cmd ? 'Suivre mes achats' : 'Aucune commande pour l\'instant'; ?></span></a>
	<a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-address')); ?>"><strong>Mes adresses</strong><span>Livraison et facturation</span></a>
	<a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>"><strong>Mes informations</strong><span>Nom, e-mail, mot de passe</span></a>
</div>
<div class="compte-blocs">
	<?php do_action('woocommerce_account_dashboard'); ?>
</div>
<?php do_action('woocommerce_before_my_account'); do_action('woocommerce_after_my_account');
