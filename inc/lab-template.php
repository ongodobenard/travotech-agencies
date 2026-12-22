<?php
get_header();
$all  = th_lab_pages();
$slug = get_post_field( 'post_name', get_queried_object_id() );
$d    = $all[ $slug ];
require_once __DIR__ . '/lab-faq-extra.php';
$d['faq'] += th_lab_more_faq( $slug );
$img  = get_template_directory_uri() . '/assets/js/images/' . $d['img'];
$wa   = 'https://wa.me/254720737151?text=';

$items = array(); $cat = '';
if ( function_exists( 'wc_get_products' ) ) {
    foreach ( $d['cats'] as $c ) {
        $items = wc_get_products( array( 'status' => 'publish', 'limit' => 12, 'category' => array( $c ) ) );
        if ( $items ) { $cat = $c; break; }
    }
}
$cat_url = $cat ? get_term_link( $cat, 'product_cat' ) : home_url( '/shop/' );
if ( is_wp_error( $cat_url ) ) { $cat_url = home_url( '/shop/' ); }

$schema = array();
foreach ( $d['faq'] as $q => $a ) { $schema[] = array( '@type' => 'Question', 'name' => $q, 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ) ); }
?>
<style>
.lp{color:#183332;line-height:1.7;font-family:var(--th-fb)}
.lp *{box-sizing:border-box}
.lp-wrap{max-width:1280px;margin:0 auto;padding:0 clamp(16px,4vw,48px)}
.lp-sec{padding:clamp(34px,5vw,64px) 0}
.lp-sec.alt{background:var(--th-lt)}
.lp h1,.lp h2,.lp h3{font-family:var(--th-fh);color:var(--th-dk);line-height:1.25}
.lp h2{font-size:clamp(1.35rem,2.8vw,2rem);margin:0 0 14px}
.lp-banner{background-size:cover;background-position:center;padding:clamp(60px,10vw,120px) 0}
.lp .lp-banner h1{color:#fff;font-size:clamp(1.8rem,4vw,2.9rem);max-width:760px;margin:0 0 22px}
.lp-btn{display:inline-block;padding:11px 22px;border-radius:6px;background:var(--th-g);color:#fff!important;font:600 13px var(--th-fh);text-transform:uppercase;text-decoration:none;margin:0 8px 8px 0}
.lp-btn.red{background:var(--th-red)}
.lp-btn.wa{background:#25d366}
.lp-answer{background:var(--th-lt);border:1px solid #cfeeee;border-radius:14px;padding:22px 26px;margin-top:28px}
.lp-answer p{margin:0;font-size:1.08rem}
.lp .tt-hero + .lp-wrap .lp-answer{margin-top:16px}
.lp-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin:22px 0}
.lp-card{background:#fff;border:1px solid #d7f0f0;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:8px;box-shadow:0 4px 16px rgba(9,60,60,.07)}
.lp-card img{width:100%;height:200px;object-fit:contain;background:#f1fafa;border-radius:8px}
.lp-card h3{font-size:.98rem;margin:0}
.lp-card h3 a{color:var(--th-dk);text-decoration:none}
.lp-card strong{margin-top:auto;color:var(--th-g)}
.lp-card .lp-btn{margin:0;text-align:center;padding:9px 6px;font-size:12px}
.lp-text{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0 40px}
.lp-text>p:first-child{grid-column:1/-1;font-size:1.08rem}
.lp-text>h2{grid-column:1/-1;margin-top:20px}
.lp-text>h2+*{grid-column:1/-1;background:#fff;border:1px solid #d7f0f0;border-radius:12px;padding:20px 24px;margin:0}
.lp-text ul{padding-left:40px!important}
.lp details{background:#fff;border:1px solid #d7f0f0;border-radius:10px;padding:14px 18px;margin-bottom:10px}
.lp summary{cursor:pointer;font-weight:700;color:var(--th-dk)}
@media(max-width:1000px){.lp-grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:700px){.lp-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.lp-card img{height:130px}.lp-card h3{font-size:.85rem}}
.lp-faq{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;align-items:start}
.lp .lp-faq details{margin:0;box-shadow:0 3px 12px rgba(9,60,60,.06)}
.lp-faq details[open]{border-color:var(--th-g);background:#f7fdfd}
.lp-faq summary{display:flex;justify-content:space-between;align-items:center;gap:12px;list-style:none}
.lp-faq summary::-webkit-details-marker{display:none}
.lp-faq summary::after{content:'+';font-size:22px;line-height:1;color:var(--th-g)}
.lp-faq details[open] summary::after{content:'\2212'}
.lp-faq details p{margin:10px 0 0}
@media(max-width:800px){.lp-faq{grid-template-columns:1fr;gap:10px}.lp-answer{padding:16px 18px;margin-top:18px}}
/* lab-layout-v1 */
.lp-text>h2:has(+.lp-two){text-align:center}
.lp-text>h2+.lp-two{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;background:none;border:0;padding:0}
.lp-two>div{background:#fff;border:1.5px solid #9fd8d9;border-radius:12px;padding:20px 24px}
.lp-two p{margin:0}
@media(max-width:800px){.lp-text>h2+.lp-two{grid-template-columns:1fr;gap:10px}}
@media(min-width:981px){html body .tt-hero.tt-hero.tt-hero--static .tt-title{font-size:clamp(1.5rem,2.4vw,2.1rem)}.lp h2{font-size:1.55rem}}
/* lab-related-pills */
.lp .lp-faq+h2~.lp-btn{font-size:12px;padding:8px 14px}
@media(max-width:700px){.lp .lp-faq+h2~.lp-btn{display:inline-flex;align-items:center;justify-content:center;text-align:center;vertical-align:top;width:calc(50% - 4px);min-height:46px;margin:0 0 8px;padding:6px;font-size:11px;line-height:1.3}.lp .lp-faq+h2~.lp-btn:nth-of-type(odd){margin-right:4px}}
/* lab-pill-grid */
@media(max-width:700px){
.lp .lp-wrap:has(>.lp-faq){display:grid;grid-template-columns:repeat(2,minmax(0,1fr));column-gap:8px;row-gap:8px}
.lp .lp-wrap:has(>.lp-faq)>h2,.lp .lp-wrap>.lp-faq{grid-column:1/-1}
.lp .lp-wrap:has(>.lp-faq)>a.lp-btn{display:flex;align-items:center;justify-content:center;text-align:center;width:100%!important;min-width:0;min-height:46px;margin:0!important;padding:6px;font-size:11px;line-height:1.3}
}
</style>
<?php while ( have_posts() ) : the_post(); ?>
<main class="lp">
    <?php
    $tt_eyebrow = trim( wp_strip_all_tags( html_entity_decode( $d['menu'], ENT_QUOTES, 'UTF-8' ) ) );
    $tt_parts   = preg_split( '/(?<=[.!?])\s+/', (string) $d['answer'], 2 );
    $tt_text    = trim( (string) $tt_parts[0] ) . ' Quality assured products, expert advice and delivery across Kenya.';
    ?>
    <section class="tt-hero tt-hero--static" aria-label="<?php echo esc_attr( get_the_title() ); ?>">
        <div class="tt-track">
            <div class="tt-slide is-active">
                <img class="tt-bg" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $tt_eyebrow . ' supplied by Travotech Agencies in Kenya' ); ?>" width="1600" height="700" decoding="async" fetchpriority="high">
                <div class="hp-wrap">
                    <div class="tt-copy">
                        <span class="tt-eyebrow"><?php echo esc_html( $tt_eyebrow ); ?></span>
                        <h1 class="tt-title"><?php the_title(); ?></h1>
                        <p class="tt-text"><?php echo esc_html( $tt_text ); ?></p>
                        <div class="tt-btns">
                            <a class="hp-btn hp-btn-red" href="<?php echo esc_url( $cat_url ); ?>"><i class="fa-solid fa-flask-vial" aria-hidden="true"></i> Shop products</a>
                            <a class="hp-btn hp-btn-ghost" href="<?php echo esc_url( $wa . rawurlencode( 'Hello, I need a quote for ' . get_the_title() ) ); ?>" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i> Request a quote</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="lp-wrap"><div class="lp-answer"><p><?php echo esc_html( $d['answer'] ); ?></p></div></div>

    <?php if ( $items ) : ?>
    <section class="lp-sec"><div class="lp-wrap">
        <h2>Products and prices in our shop</h2>
        <div class="lp-grid">
            <?php foreach ( $items as $it ) : $u = get_permalink( $it->get_id() ); ?>
            <article class="lp-card">
                <a href="<?php echo esc_url( $u ); ?>"><?php echo $it->get_image( 'woocommerce_thumbnail', array( 'alt' => $it->get_name() . ' in Kenya', 'loading' => 'lazy' ) ); ?></a>
                <h3><a href="<?php echo esc_url( $u ); ?>"><?php echo esc_html( $it->get_name() ); ?></a></h3>
                <strong><?php echo wp_kses_post( $it->get_price_html() ); ?></strong>
                <a class="lp-btn" href="<?php echo esc_url( $u ); ?>">View product</a>
                <a class="lp-btn wa" href="<?php echo esc_url( $wa . rawurlencode( 'I would like to order: ' . $it->get_name() . ' ' . $u ) ); ?>">WhatsApp</a>
            </article>
            <?php endforeach; ?>
        </div>
        <a class="lp-btn" href="<?php echo esc_url( $cat_url ); ?>">View all products</a>
    </div></section>
    <?php endif; ?>

    <section class="lp-sec alt"><div class="lp-wrap lp-text"><?php the_content(); ?></div></section>

    <section class="lp-sec"><div class="lp-wrap">
        <h2>Frequently asked questions</h2><div class="lp-faq">
        <?php foreach ( $d['faq'] as $q => $a ) : ?>
        <details name="lpfaq"><summary><?php echo esc_html( $q ); ?></summary><p><?php echo esc_html( $a ); ?></p></details>
        <?php endforeach; ?>
        </div><h2 style="margin-top:36px">Related supplies</h2>
        <?php foreach ( $all as $s => $p ) : if ( $s === $slug ) { continue; } ?>
        <a class="lp-btn" href="<?php echo esc_url( th_lab_url( $s ) ); ?>"><?php echo $p['menu']; ?></a>
        <?php endforeach; ?>
    </div></section>
</main>
<script type="application/ld+json"><?php echo wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $schema ) ); ?></script>
<script>document.addEventListener('toggle',function(e){var d=e.target;if(d.open&&d.closest&&d.closest('.lp-faq')){d.closest('.lp-faq').querySelectorAll('details[open]').forEach(function(o){if(o!==d)o.open=false;});}},true);</script>
<?php endwhile;
get_footer();