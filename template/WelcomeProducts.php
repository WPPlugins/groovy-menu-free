<?php defined( 'ABSPATH' ) || die( 'This script cannot be accessed directly.' ); ?>

<section class="gm-welcome-products" id="more-from-grooni" aria-labelledby="gm-bookmark-title">
	<div class="gm-welcome-products__content">
		<div class="gm-welcome-products__brand">
			<img src="<?php echo esc_url( GROOVY_MENU_URL . 'assets/images/groovy-bookmark-manager-logo-192.png' ); ?>" width="192" height="219" alt="" aria-hidden="true">
			<div class="gm-welcome-products__brand-name">
				<span><?php esc_html_e( 'Groovy', 'groovy-menu' ); ?></span>
				<h2 id="gm-bookmark-title"><?php esc_html_e( 'Bookmark Manager', 'groovy-menu' ); ?></h2>
			</div>
		</div>
		<p class="gm-welcome-products__access"><?php esc_html_e( 'Early access for Groovy Club members only', 'groovy-menu' ); ?></p>
		<div class="gm-welcome-products__features">
			<div class="gm-welcome-products__feature-group gm-welcome-products__feature-group--free">
				<strong class="gm-welcome-products__feature-tier"><?php esc_html_e( 'Free', 'groovy-menu' ); ?></strong>
				<ul>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><rect x="3.5" y="4" width="7" height="6"></rect><rect x="13.5" y="4" width="7" height="6"></rect><rect x="3.5" y="14" width="7" height="6"></rect><rect x="13.5" y="14" width="7" height="6"></rect></svg>
						</span>
						<span><?php esc_html_e( 'Smart tiles', 'groovy-menu' ); ?></span>
					</li>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M3.5 7.5h6l2 2h9v9h-17z"></path><path d="M8 14h8m-2.5-2.5L16 14l-2.5 2.5"></path></svg>
						</span>
						<span><?php esc_html_e( 'Folder drag & drop', 'groovy-menu' ); ?></span>
					</li>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M5 5.5h14v10H9l-4 3z"></path><circle cx="12" cy="10.5" r="2.4"></circle><path d="M16.5 8v5"></path></svg>
						</span>
						<span><?php esc_html_e( 'Sticky notes & Pomodoro', 'groovy-menu' ); ?></span>
					</li>
				</ul>
				<a class="gm-welcome-products__link gm-welcome-products__feature-action gm-welcome-big-button gm-welcome-big-button--blue" href="https://grooni.com/groovy-bookmark-manager/?utm_source=groovy_menu&amp;utm_medium=plugin_admin&amp;utm_campaign=gm_admin_crosspromo&amp;utm_content=welcome_cta#download-free" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Try it free', 'groovy-menu' ); ?>
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
				</a>
			</div>
			<div class="gm-welcome-products__feature-group gm-welcome-products__feature-group--pro">
				<strong class="gm-welcome-products__feature-tier"><?php esc_html_e( 'Pro', 'groovy-menu' ); ?></strong>
				<ul>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M3.5 7.5h6l2 2h9v9h-17z"></path><path d="m16 3 .7 2.1 2.1.7-2.1.7L16 8.6l-.7-2.1-2.1-.7 2.1-.7L16 3z"></path></svg>
						</span>
						<span><?php esc_html_e( 'AI-assisted organization', 'groovy-menu' ); ?></span>
					</li>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><circle cx="10" cy="11" r="5.5"></circle><path d="m14 15 4.5 4.5"></path><path d="m18 3 .6 1.8 1.9.7-1.9.6L18 9l-.7-1.9-1.8-.6 1.8-.7L18 3z"></path></svg>
						</span>
						<span><?php esc_html_e( 'Semantic search', 'groovy-menu' ); ?></span>
					</li>
					<li>
						<span class="gm-welcome-products__feature-icon" aria-hidden="true">
							<svg viewBox="0 0 24 24" focusable="false"><path d="M12 3.5 19 6v5.5c0 4.2-2.8 7.3-7 9-4.2-1.7-7-4.8-7-9V6z"></path><rect x="9" y="10" width="6" height="5" rx="1.2"></rect><path d="M10.5 10V8.8a1.5 1.5 0 0 1 3 0V10"></path></svg>
						</span>
						<span><?php esc_html_e( 'Folder Lock & Private Vault', 'groovy-menu' ); ?></span>
					</li>
				</ul>
				<p class="gm-welcome-products__discount"><?php esc_html_e( '25% off Pro', 'groovy-menu' ); ?></p>
				<button class="gm-welcome-products__coupon gm-welcome-products__feature-action" type="button"
					data-coupon-code="GROOVYCLUB"
					data-copy-label="<?php esc_attr_e( 'Copy code', 'groovy-menu' ); ?>"
					data-copied-label="<?php esc_attr_e( 'Copied', 'groovy-menu' ); ?>"
					aria-label="<?php esc_attr_e( 'Reveal coupon code', 'groovy-menu' ); ?>">
					<span class="gm-welcome-products__coupon-label"><?php esc_html_e( '25% coupon', 'groovy-menu' ); ?></span>
					<span class="gm-welcome-products__coupon-value" aria-hidden="true">
						<span class="gm-welcome-products__coupon-code">GROOVYCLUB</span>
						<span class="gm-welcome-products__coupon-mask">**********</span>
					</span>
				</button>
			</div>
		</div>
	</div>
	<a class="gm-welcome-products__media" href="https://grooni.com/groovy-bookmark-manager/?utm_source=groovy_menu&amp;utm_medium=plugin_admin&amp;utm_campaign=gm_admin_crosspromo&amp;utm_content=welcome_visual" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Explore Groovy Bookmark Manager', 'groovy-menu' ); ?>">
		<span class="gm-welcome-products__note-callout" aria-hidden="true">
			<strong><?php esc_html_e( 'I AM A STICKY NOTE', 'groovy-menu' ); ?></strong>
			<svg viewBox="0 0 120 70" focusable="false"><path d="M112 7C82 10 68 21 51 37 38 49 27 56 10 58"></path><path d="m22 49-12 9 15 4"></path></svg>
		</span>
		<img class="gm-welcome-products__screen" src="<?php echo esc_url( GROOVY_MENU_URL . 'assets/images/groovy-bookmark-manager-workspace-clean.webp' ); ?>" width="1280" height="850" alt="<?php esc_attr_e( 'Groovy Bookmark Manager workspace with visual bookmarks', 'groovy-menu' ); ?>">
		<span class="gm-welcome-products__note" aria-hidden="true">
			<span class="gm-welcome-products__note-head"><i>&bull;&bull;&bull;&bull;</i><strong><?php esc_html_e( 'Sticky note', 'groovy-menu' ); ?></strong><b><i></i><i></i><i></i></b></span>
			<span class="gm-welcome-products__note-body"><?php esc_html_e( 'Keep the useful links together.', 'groovy-menu' ); ?></span>
		</span>
		<span class="gm-welcome-products__timer-callout" aria-hidden="true">
			<strong><?php esc_html_e( 'I AM POMODORO', 'groovy-menu' ); ?></strong>
			<svg viewBox="0 0 112 66" focusable="false"><path d="M4 58c30-3 44-15 57-28 13-12 25-20 47-22"></path><path d="m95 4 13 4-7 13"></path></svg>
		</span>
		<span class="gm-welcome-products__timer" aria-hidden="true">
			<span class="gm-welcome-products__timer-head"><strong><?php esc_html_e( 'Focus timer', 'groovy-menu' ); ?></strong><i></i></span>
			<span class="gm-welcome-products__timer-dial"><strong>25:00</strong><small><?php esc_html_e( 'Ready', 'groovy-menu' ); ?></small></span>
			<span class="gm-welcome-products__timer-presets"><i>5</i><i>25</i><i>50</i></span>
			<span class="gm-welcome-products__timer-actions"><strong><?php esc_html_e( 'Start', 'groovy-menu' ); ?></strong><i><?php esc_html_e( 'Reset', 'groovy-menu' ); ?></i></span>
		</span>
	</a>
</section>
