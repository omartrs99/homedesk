<?php
/**
 * Classe pour gérer l'affichage du formulaire de commande
 */

if (!defined('ABSPATH')) {
    exit;
}

class OPC_Form {
    
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // Ajouter le formulaire sur les pages produits
        add_action('woocommerce_after_add_to_cart_form', array($this, 'display_form'));
        
        // AJAX pour soumettre la commande
        add_action('wp_ajax_opc_submit_order', array($this, 'handle_ajax_submit'));
        add_action('wp_ajax_nopriv_opc_submit_order', array($this, 'handle_ajax_submit'));
        
        // AJAX pour obtenir les variations
        add_action('wp_ajax_opc_get_variation_data', array($this, 'get_variation_data'));
        add_action('wp_ajax_nopriv_opc_get_variation_data', array($this, 'get_variation_data'));

        // AJAX pour vérifier un code promo (bouton « Appliquer »)
        add_action('wp_ajax_opc_apply_coupon', array($this, 'handle_apply_coupon'));
        add_action('wp_ajax_nopriv_opc_apply_coupon', array($this, 'handle_apply_coupon'));
    }
    
    public function display_form() {
        global $product;
        
        if (!$product) {
            return;
        }
        
        $settings = get_option('opc_settings', array());
        
        // Vérifier si l'auto-détection est activée
        if (!isset($settings['enable_auto_detection']) || $settings['enable_auto_detection'] !== 'yes') {
            return;
        }
        
        $product_id = $product->get_id();
        $product_type = $product->get_type();
        
        // Vérifier si c'est un produit variable et si le support est activé
        if ($product_type === 'variable' && (!isset($settings['enable_variations']) || $settings['enable_variations'] !== 'yes')) {
            return;
        }
        
        $this->render_form($product);
    }
    
    public function render_form($product, $extra_class = '') {
        $settings = get_option('opc_settings', array());
        $required_fields = isset($settings['required_fields']) ? $settings['required_fields'] : array();
        $button_text = isset($settings['button_text']) ? $settings['button_text'] : __('Commander maintenant', 'one-page-cod');

        $product_id = $product->get_id();
        $product_type = $product->get_type();
        $wrapper_class = 'opc-form-container' . ($extra_class ? ' ' . esc_attr($extra_class) : '');

        // Pour un produit variable, afficher le prix de la première variation (pas la plage de prix)
        if ($product_type === 'variable') {
            $variations = $product->get_available_variations();
            if (!empty($variations)) {
                // Sélectionner par défaut la variation "medium" si elle existe
                $default_var_data = $variations[0];
                foreach ($variations as $vd) {
                    foreach ($vd['attributes'] as $av) {
                        if ($av !== '' && stripos($av, 'med') !== false) {
                            $default_var_data = $vd;
                            break 2;
                        }
                    }
                }
                $first_var = wc_get_product($default_var_data['variation_id']);
                $initial_unit_price    = wc_get_price_to_display($first_var);
                $initial_regular_price = wc_get_price_to_display($first_var, array('price' => $first_var->get_regular_price()));
                $initial_price_html    = $first_var->get_price_html();
            } else {
                $initial_unit_price    = wc_get_price_to_display($product);
                $initial_regular_price = wc_get_price_to_display($product, array('price' => $product->get_regular_price()));
                $initial_price_html    = $product->get_price_html();
            }
        } else {
            $initial_unit_price    = wc_get_price_to_display($product);
            $initial_regular_price = wc_get_price_to_display($product, array('price' => $product->get_regular_price()));
            $initial_price_html    = $product->get_price_html();
        }

        ?>
        <div class="<?php echo $wrapper_class; ?>" id="opc-form-container">
            <h3 class="opc-form-title"><?php echo apply_filters('opc_form_title', __('Commandez directement', 'one-page-cod')); ?></h3>
            <p class="opc-form-subtitle">
                <span class="opc-form-subtitle__icon">📏</span>
                Vous mesurez plus de <strong>1,87&nbsp;m</strong>? <br> La version <strong>Large</strong> est faite pour vous
            </p>

            <form id="opc-order-form" class="opc-order-form" data-product-id="<?php echo esc_attr($product_id); ?>" data-product-type="<?php echo esc_attr($product_type); ?>">

                <?php wp_nonce_field('opc_submit_order', 'opc_nonce'); ?>

                <input type="hidden" name="product_id" value="<?php echo esc_attr($product_id); ?>">
                <input type="hidden" name="product_type" value="<?php echo esc_attr($product_type); ?>">
                <input type="hidden" name="session_id" id="opc_session_id" value=""><?php // rempli par opc-leads.js (capture des abandons) ?>

                <?php if ($product_type === 'variable') :
                    // Pré-charger toutes les variations pour un lookup instantané côté JS (pas d'AJAX au switch)
                    $variations_cache = array();
                    foreach ($product->get_available_variations() as $var_data) {
                        $var = wc_get_product($var_data['variation_id']);
                        if (!$var) continue;
                        $normalized_attrs = array();
                        foreach ($var->get_attributes() as $k => $v) {
                            $normalized_attrs[preg_replace('/^attribute_/', '', $k)] = $v;
                        }
                        $variations_cache[] = array(
                            'variation_id'   => $var_data['variation_id'],
                            'attributes'     => $normalized_attrs,
                            'price'          => $var->get_price(),
                            'regular_price'  => $var->get_regular_price(),
                            'price_html'     => $var->get_price_html(),
                            'is_in_stock'    => $var->is_in_stock(),
                            'description'    => wp_kses_post($var->get_description()),
                        );
                    }
                ?>
                    <div class="opc-variations-section" data-opc-variations="<?php echo esc_attr(wp_json_encode($variations_cache)); ?>">
                        <?php $this->render_variations($product); ?>
                    </div>
                <?php endif; ?>

                <?php $this->render_bag_choice(); ?>

                <div class="opc-form-row opc-form-row-2cols">
                    <div class="opc-form-field">
                        <label for="opc_quantity"><?php _e('Quantité', 'one-page-cod'); ?> <span class="required">*</span></label>
                        <div class="opc-qty-wrap">
                            <button type="button" class="opc-qty-btn opc-qty-minus" aria-label="Diminuer la quantité">−</button>
                            <input type="number"
                                   id="opc_quantity"
                                   name="quantity"
                                   value="1"
                                   min="1"
                                   step="1"
                                   required
                                   class="opc-input">
                            <button type="button" class="opc-qty-btn opc-qty-plus" aria-label="Augmenter la quantité">+</button>
                        </div>
                    </div>

                    <div class="opc-form-field">
                        <label><?php _e('Total', 'one-page-cod'); ?></label>
                        <div class="opc-product-price"
                             data-unit-price="<?php echo esc_attr($initial_unit_price); ?>"
                             data-regular-price="<?php echo esc_attr($initial_regular_price); ?>">
                            <?php echo $initial_price_html; ?>
                        </div>
                    </div>
                </div>
                
                <div class="opc-customer-info">
                    <h4><?php _e('Informations de livraison', 'one-page-cod'); ?></h4>
                    
                    <div class="opc-form-row">
                        <div class="opc-form-field">
                            <label for="opc_name"><?php _e('Nom complet', 'one-page-cod'); ?> <span class="required">*</span></label>
                            <input type="text" 
                                   id="opc_name" 
                                   name="name" 
                                   required 
                                   class="opc-input" 
                                   placeholder="<?php esc_attr_e('Prénom et Nom', 'one-page-cod'); ?>">
                        </div>
                    </div>
                    
                    <div class="opc-form-row opc-form-row-2cols">
                        <div class="opc-form-field">
                            <label for="opc_phone"><?php _e('Téléphone', 'one-page-cod'); ?> <span class="required">*</span></label>
                            <input type="tel" 
                                   id="opc_phone" 
                                   name="phone" 
                                   required 
                                   class="opc-input" 
                                   placeholder="<?php esc_attr_e('55 11 22 33 44', 'one-page-cod'); ?>">
                        </div>
                        
                        <div class="opc-form-field">
                            <label for="opc_email"><?php _e('Email', 'one-page-cod'); ?> <?php echo in_array('email', $required_fields) ? '<span class="required">*</span>' : ''; ?></label>
                            <input type="email" 
                                   id="opc_email" 
                                   name="email" 
                                   <?php echo in_array('email', $required_fields) ? 'required' : ''; ?> 
                                   class="opc-input" 
                                   placeholder="<?php esc_attr_e('email@exemple.com', 'one-page-cod'); ?>">
                        </div>
                    </div>
                    
                    <?php $profil_options = function_exists('opc_get_profil_options') ? opc_get_profil_options() : array(); ?>
                    <?php if (!empty($profil_options)) : ?>
                    <div class="opc-form-row">
                        <div class="opc-form-field">
                            <label for="opc_profil"><?php _e('Profil', 'one-page-cod'); ?></label>
                            <select id="opc_profil" name="profil" class="opc-input">
                                <option value=""><?php esc_html_e('Sélectionnez votre profil', 'one-page-cod'); ?></option>
                                <?php foreach ($profil_options as $profil_option) : ?>
                                    <option value="<?php echo esc_attr($profil_option); ?>"><?php echo esc_html($profil_option); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="opc-form-row">
                        <div class="opc-form-field">
                            <label for="opc_address"><?php _e('Adresse', 'one-page-cod'); ?> <span class="required">*</span></label>
                            <input type="text"
                                   id="opc_address"
                                   name="address"
                                   required
                                   class="opc-input"
                                   placeholder="<?php esc_attr_e('Rue, numéro, etc.', 'one-page-cod'); ?>">
                        </div>
                    </div>

                </div>

                <?php $this->render_promo_field(); ?>

                <div class="opc-form-row opc-submit-row">
                    <button type="submit" class="opc-submit-btn">
                        <?php echo esc_html($button_text); ?>
                    </button>
                </div>
                <div class="team-offer">
                    <a href="<?php echo esc_url(home_url('/offre-entreprise')); ?>" class="team-offer__link">
                        <span class="team-offer__text" style="text-align:center">
                           <span class="text-big"> Vos équipes souffrent-elles de maux de dos ?</span> Obtenez une offre entreprise sur mesure
                        </span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="team-offer__icon" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </a>
                </div>
                <div class="opc-form-messages"></div>
            </form>
        </div>
        <?php
    }
    
    public function render_variations($product) {
        $attributes = $product->get_variation_attributes();

        if (empty($attributes)) {
            return;
        }

        foreach ($attributes as $attribute_name => $options) {
            $attribute_label = apply_filters('opc_variation_label', wc_attribute_label($attribute_name), $attribute_name, $product);
            $options = array_values($options);
            // Placer la variation "medium" en premier pour qu'elle soit sélectionnée par défaut
            usort($options, function ($a, $b) {
                $a_med = (stripos($a, 'med') !== false) ? 0 : 1;
                $b_med = (stripos($b, 'med') !== false) ? 0 : 1;
                return $a_med - $b_med;
            });
            ?>
            <div class="opc-variation-field">
                <span class="opc-variation-label">
                    <?php echo esc_html($attribute_label); ?> <span class="required">*</span>
                </span>
                <div class="opc-variation-radios opc-seg" data-attribute="<?php echo esc_attr($attribute_name); ?>">
                    <?php foreach ($options as $index => $option) :
                        $name = $option;
                        if (taxonomy_exists($attribute_name)) {
                            $term = get_term_by('slug', $option, $attribute_name);
                            if ($term && !is_wp_error($term)) {
                                $name = $term->name;
                            }
                        }
                        $name = apply_filters('woocommerce_variation_option_name', $name);
                        $hint = apply_filters('opc_variation_option_hint', '', $option, $attribute_name, $product);
                        ?>
                        <label class="opc-radio-option<?php echo $index === 0 ? ' is-checked' : ''; ?>">
                            <input type="radio"
                                   class="opc-variation-radio"
                                   name="variation[<?php echo esc_attr($attribute_name); ?>]"
                                   value="<?php echo esc_attr($option); ?>"
                                   <?php echo $index === 0 ? 'checked' : ''; ?>>
                            <span><?php echo esc_html(function_exists('mb_convert_case') ? mb_convert_case($name, MB_CASE_TITLE, 'UTF-8') : ucfirst($name)); ?><?php if ($hint) : ?><small><?php echo esc_html($hint); ?></small><?php endif; ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php
        }

        echo '<input type="hidden" name="variation_id" id="opc_variation_id" value="">';
    }

    /**
     * Choix « Version » : avec le sac / sans le sac (remise opc_get_nobag_discount()).
     * Même structure que les tailles. La valeur envoyée reste le champ caché no_bag (0/1).
     */
    public function render_bag_choice() {
        $nobag_discount = opc_get_nobag_discount();
        if ($nobag_discount <= 0) {
            return;
        }
        $amount = wp_strip_all_tags(wc_price($nobag_discount));
        $with_bag_hint = apply_filters('opc_bag_option_hint', __('sac de transport inclus', 'one-page-cod'));
        /* translators: %s: montant de la remise */
        $no_bag_hint = sprintf(__('sans sac · −%s', 'one-page-cod'), $amount);
        ?>
        <input type="hidden" name="no_bag" id="opc_no_bag" value="0">
        <div class="opc-variation-field opc-bag-field" data-nobag-discount="<?php echo esc_attr($nobag_discount); ?>">
            <span class="opc-variation-label"><?php echo esc_html(apply_filters('opc_bag_choice_label', __('Version', 'one-page-cod'))); ?></span>
            <div class="opc-bag-radios opc-seg">
                <label class="opc-radio-option is-checked">
                    <input type="radio" class="opc-bag-radio" name="opc_bag" value="0" checked>
                    <span><?php esc_html_e('Avec sac', 'one-page-cod'); ?><small><?php echo esc_html($with_bag_hint); ?></small></span>
                </label>
                <label class="opc-radio-option">
                    <input type="radio" class="opc-bag-radio" name="opc_bag" value="1">
                    <span><?php echo esc_html(apply_filters('opc_nobag_short_label', __('Sans sac', 'one-page-cod'))); ?><small><?php echo esc_html($no_bag_hint); ?></small></span>
                </label>
            </div>
        </div>
        <?php
    }

    /**
     * Code promo : lien « Vous avez un code promo ? » + champ et bouton « Appliquer ».
     * Lien masqué dans les réglages → le bloc reste présent (caché) pour qu'un code
     * passé dans l'URL (?promo=CODE) soit appliqué ; seul le statut s'affiche alors.
     */
    public function render_promo_field() {
        $show_field = opc_is_promo_field_enabled();
        ?>
        <div class="opc-promo" data-promo-field="<?php echo $show_field ? '1' : '0'; ?>">
            <?php if ($show_field) : ?>
                <button type="button" class="opc-promo-toggle" aria-expanded="false" aria-controls="opc-promo-box">
                    <?php esc_html_e('Vous avez un code promo ?', 'one-page-cod'); ?>
                </button>
            <?php endif; ?>
            <div class="opc-promo-box" id="opc-promo-box" hidden>
                <input type="text"
                       id="opc_coupon"
                       aria-label="<?php esc_attr_e('Code promo', 'one-page-cod'); ?>"
                       name="coupon_code"
                       class="opc-input opc-promo-input"
                       maxlength="64"
                       autocomplete="off"
                       autocapitalize="characters"
                       spellcheck="false"
                       placeholder="<?php esc_attr_e('Code promo', 'one-page-cod'); ?>">
                <button type="button" class="opc-promo-apply"><?php esc_html_e('Appliquer', 'one-page-cod'); ?></button>
            </div>
            <div class="opc-promo-status" aria-live="polite"></div>
        </div>
        <?php
    }

    /**
     * AJAX « Appliquer » : vérifie le code pour le produit / la quantité / la version
     * choisis et renvoie la remise. N'enregistre rien.
     */
    public function handle_apply_coupon() {
        check_ajax_referer('opc_nonce', 'nonce');

        // Rate limiting par IP : 20 vérifications max par minute (anti force brute des codes)
        $ip_key   = 'opc_coupon_rate_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
        $attempts = (int) get_transient($ip_key);
        if ($attempts >= 20) {
            wp_send_json_error(array('message' => __('Trop de tentatives. Veuillez patienter quelques instants.', 'one-page-cod')));
        }
        set_transient($ip_key, $attempts + 1, 60);

        $product_id   = isset($_POST['product_id']) ? absint($_POST['product_id']) : 0;
        $variation_id = isset($_POST['variation_id']) ? absint($_POST['variation_id']) : 0;
        $quantity     = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        $quantity     = max(1, min($quantity, apply_filters('opc_max_quantity', 20)));
        $no_bag       = (isset($_POST['no_bag']) && $_POST['no_bag'] === '1');
        $email        = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
        $code         = isset($_POST['coupon_code']) ? sanitize_text_field(wp_unslash($_POST['coupon_code'])) : '';

        $product = wc_get_product($variation_id ? $variation_id : $product_id);
        if (!$product) {
            wp_send_json_error(array('message' => __('Produit invalide.', 'one-page-cod')));
        }

        $result = OPC_Order::get_instance()->preview_coupon($code, $product, $quantity, $no_bag, $email);
        if (is_wp_error($result)) {
            wp_send_json_error(array('message' => $this->plain_text($result->get_error_message())));
        }

        $discount_text = $this->plain_text(wc_price($result['discount']));
        wp_send_json_success(array(
            'code'     => $result['code'],
            'discount' => $result['discount'],
            'total'    => $result['total'],
            /* translators: 1: code promo, 2: montant de la remise */
            'message'  => sprintf(__('Code « %1$s » appliqué : −%2$s', 'one-page-cod'), wc_strtoupper($result['code']), $discount_text),
        ));
    }

    /**
     * Message WooCommerce (HTML, entités : &nbsp;, symbole de devise…) → texte brut.
     */
    private function plain_text($html) {
        return trim(html_entity_decode(wp_strip_all_tags($html), ENT_QUOTES, 'UTF-8'));
    }

    public function get_variation_data() {
        check_ajax_referer('opc_nonce', 'nonce');
        
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $attributes = isset($_POST['attributes']) && is_array($_POST['attributes'])
            ? array_map('sanitize_text_field', $_POST['attributes'])
            : array();
        
        if (!$product_id) {
            wp_send_json_error(array('message' => __('ID produit invalide', 'one-page-cod')));
        }
        
        $product = wc_get_product($product_id);
        
        if (!$product || $product->get_type() !== 'variable') {
            wp_send_json_error(array('message' => __('Produit invalide', 'one-page-cod')));
        }
        
        // find_matching_product_variation attend des clés préfixées "attribute_"
        // et des valeurs en slug (sanitize_title) pour les attributs globaux (pa_*)
        $normalized = array();
        foreach ($attributes as $key => $value) {
            $attr_key = strpos($key, 'attribute_') === 0 ? $key : 'attribute_' . sanitize_title($key);
            $normalized[$attr_key] = sanitize_title($value);
        }

        $data_store = WC_Data_Store::load('product');
        $variation_id = $data_store->find_matching_product_variation($product, $normalized);

        if ($variation_id) {
            $variation = wc_get_product($variation_id);

            wp_send_json_success(array(
                'variation_id'   => $variation_id,
                'price'          => $variation->get_price(),
                'regular_price'  => $variation->get_regular_price(),
                'price_html'     => $variation->get_price_html(),
                'is_in_stock'    => $variation->is_in_stock(),
                'stock_quantity' => $variation->get_stock_quantity(),
                'description'    => wp_kses_post($variation->get_description()),
            ));
        } else {
            wp_send_json_error(array('message' => __('Variation introuvable', 'one-page-cod')));
        }
    }
    
    public function handle_ajax_submit() {
        check_ajax_referer('opc_nonce', 'nonce');

        // Rate limiting par IP : 5 tentatives max par minute
        $ip_key   = 'opc_rate_' . md5($_SERVER['REMOTE_ADDR'] ?? '');
        $attempts = (int) get_transient($ip_key);
        if ($attempts >= 5) {
            wp_send_json_error(['message' => __('Trop de tentatives. Veuillez patienter quelques instants.', 'one-page-cod')]);
            return;
        }
        set_transient($ip_key, $attempts + 1, 60);

        // Récupérer et valider les données du formulaire
        $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
        $product_type = isset($_POST['product_type']) ? sanitize_text_field($_POST['product_type']) : '';
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        $quantity = max(1, min($quantity, apply_filters('opc_max_quantity', 20)));

        // Option "sans sac" (Basic HomeDesk) — remise appliquée côté serveur
        $no_bag = (isset($_POST['no_bag']) && $_POST['no_bag'] === '1');
        
        // Profil client (facultatif) — whitelist stricte contre la liste autorisée
        $profil = isset($_POST['profil']) ? sanitize_text_field(wp_unslash($_POST['profil'])) : '';
        if ($profil !== '' && function_exists('opc_get_profil_options') && !in_array($profil, opc_get_profil_options(), true)) {
            $profil = '';
        }

        // Données client
        $customer_data = array(
            'name' => isset($_POST['name']) ? sanitize_text_field($_POST['name']) : '',
            'phone' => isset($_POST['phone']) ? sanitize_text_field($_POST['phone']) : '',
            'email' => isset($_POST['email']) ? sanitize_email($_POST['email']) : '',
            'address' => isset($_POST['address']) ? sanitize_text_field($_POST['address']) : '',
            'city' => isset($_POST['city']) ? sanitize_text_field($_POST['city']) : '',
            'profil' => $profil,
            'landing' => isset($_POST['opc_landing']) ? sanitize_title(wp_unslash($_POST['opc_landing'])) : '',
            'utm' => $this->sanitize_utm(isset($_POST['opc_utm']) ? wp_unslash($_POST['opc_utm']) : ''),
            'postcode' => '',
            'notes' => '',
        );
        
        // Variation pour produits variables
        $variation_id = 0;
        $variation_data = array();
        
        if ($product_type === 'variable') {
            $variation_id = isset($_POST['variation_id']) ? intval($_POST['variation_id']) : 0;
            $variation_data = isset($_POST['variation']) && is_array($_POST['variation'])
                ? array_map('sanitize_text_field', $_POST['variation'])
                : array();
        }
        
        // Validation
        $errors = $this->validate_form_data($customer_data, $product_id, $product_type, $variation_id);
        
        if (!empty($errors)) {
            wp_send_json_error(array(
                'message' => implode('<br>', $errors)
            ));
        }

        $order_handler = OPC_Order::get_instance();

        // Code promo : vérifié avant de créer la commande — code refusé = commande bloquée
        $coupon_code = isset($_POST['coupon_code']) ? trim(sanitize_text_field(wp_unslash($_POST['coupon_code']))) : '';
        if ($coupon_code !== '') {
            $check = $order_handler->preview_coupon(
                $coupon_code,
                wc_get_product($variation_id ? $variation_id : $product_id),
                $quantity,
                $no_bag,
                $customer_data['email']
            );
            if (is_wp_error($check)) {
                wp_send_json_error(array(
                    // Échappé : le message contient la saisie du client et showMessage() l'insère en HTML
                    'message' => esc_html($this->plain_text($check->get_error_message())),
                    'coupon_error' => true,
                ));
            }
        }
        $customer_data['coupon'] = $coupon_code;

        // Créer la commande
        $order_id = $order_handler->create_order($product_id, $quantity, $customer_data, $variation_id, $variation_data, $no_bag, $coupon_code);
        
        if (is_wp_error($order_id)) {
            wp_send_json_error(array(
                'message' => $order_id->get_error_message()
            ));
        }

        // Marquer le lead correspondant comme converti (capture des abandons)
        $session_id = isset($_POST['session_id']) ? sanitize_text_field(wp_unslash($_POST['session_id'])) : '';
        if ($session_id && class_exists('OPC_Leads')) {
            OPC_Leads::mark_ordered_by_session($session_id, $order_id);
        }

        $settings = get_option('opc_settings', array());
        $success_message = isset($settings['success_message']) ? $settings['success_message'] : __('Votre commande a été enregistrée avec succès !', 'one-page-cod');
        $redirect_url = isset($settings['redirect_after_order']) ? $settings['redirect_after_order'] : '';

        // Données de tracking pour le Meta Pixel (value = total réel, remise incluse).
        // content_ids reste au niveau produit pour rester cohérent avec ViewContent.
        $order = wc_get_order($order_id);
        $tracking = array(
            'content_ids'  => array((string) $product_id),
            'content_type' => 'product',
            'value'        => $order ? round((float) $order->get_total(), 2) : 0,
            'currency'     => get_woocommerce_currency(),
            'num_items'    => $quantity,
            'order_id'     => $order_id,
        );

        // Envoi CAPI (serveur) du Purchase — même event_id 'opc_<order_id>' que le
        // navigateur → Meta déduplique. Ne fait rien si le token CAPI n'est pas défini.
        if (function_exists('homedesk_send_capi_event')) {
            $name_parts = preg_split('/\s+/', trim($customer_data['name']), 2);
            $capi_user = array(
                'email'      => $customer_data['email'],
                'phone'      => $customer_data['phone'],
                'first_name' => isset($name_parts[0]) ? $name_parts[0] : '',
                'last_name'  => isset($name_parts[1]) ? $name_parts[1] : '',
                'city'       => $customer_data['city'],
            );
            $capi_custom = array(
                'content_ids'  => array((string) $product_id),
                'content_type' => 'product',
                'value'        => $tracking['value'],
                'currency'     => $tracking['currency'],
                'num_items'    => $quantity,
            );
            $fbp = isset($_COOKIE['_fbp']) ? sanitize_text_field(wp_unslash($_COOKIE['_fbp'])) : '';
            $fbc = isset($_COOKIE['_fbc']) ? sanitize_text_field(wp_unslash($_COOKIE['_fbc'])) : '';
            // URL source = page d'où vient la commande (landing ou fiche produit), sinon la fiche produit
            $source_url = wp_get_referer();
            if (!$source_url || strpos($source_url, home_url()) !== 0) {
                $source_url = get_permalink($product_id);
            }
            homedesk_send_capi_event('Purchase', 'opc_' . $order_id, $capi_custom, $capi_user, $source_url, $fbp, $fbc);
        }

        wp_send_json_success(array(
            'message' => $success_message,
            'order_id' => $order_id,
            'redirect_url' => $redirect_url,
            'tracking' => $tracking,
        ));
    }
    
    /**
     * UTM transmis par le formulaire (JSON) → tableau limité aux 5 clés UTM.
     */
    private function sanitize_utm($raw) {
        $data = is_string($raw) && $raw !== '' ? json_decode($raw, true) : array();
        $utm  = array();
        if (!is_array($data)) {
            return $utm;
        }
        foreach (array('utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content') as $key) {
            if (!empty($data[$key]) && is_string($data[$key])) {
                $utm[$key] = substr(sanitize_text_field($data[$key]), 0, 150);
            }
        }
        return $utm;
    }

    private function validate_form_data($customer_data, $product_id, $product_type, $variation_id = 0) {
        $errors = array();
        
        // Vérifier le produit
        $product = wc_get_product($product_id);
        if (!$product) {
            $errors[] = __('Produit invalide.', 'one-page-cod');
            return $errors;
        }
        
        // Vérifier la variation pour les produits variables
        if ($product_type === 'variable' && !$variation_id) {
            $errors[] = __('Veuillez sélectionner toutes les options du produit.', 'one-page-cod');
        }
        
        // Champs requis
        if (empty($customer_data['name'])) {
            $errors[] = __('Le nom est requis.', 'one-page-cod');
        }
        
        if (empty($customer_data['phone'])) {
            $errors[] = __('Le téléphone est requis.', 'one-page-cod');
        }
        
        if (empty($customer_data['address'])) {
            $errors[] = __('L\'adresse est requise.', 'one-page-cod');
        }
        
        // Valider l'email si fourni
        if (!empty($customer_data['email']) && !is_email($customer_data['email'])) {
            $errors[] = __('Adresse email invalide.', 'one-page-cod');
        }
        
        return $errors;
    }
}
