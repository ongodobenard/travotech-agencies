<?php
get_header();
$all  = th_lab_pages();
$slug = get_post_field( 'post_name', get_queried_object_id() );
$img  = get_template_directory_uri() . '/assets/js/images/' . $all[ $slug ][2];
while ( have_posts() ) : the_post(); ?>
<main>
    <section class="th-lab-banner" style="background-image:linear-gradient(rgba(7,47,47,.7),rgba(7,47,47,.7)),url('<?php echo esc_url( $img ); ?>');">
        <h1><?php the_title(); ?></h1>
    </section>
    <div class="th-lab-body">
        <?php the_content(); ?>
        <h2>Related supplies</h2>
        <ul>
            <?php foreach ( $all as $s => $p ) : if ( $s === $slug ) { continue; } ?>
                <li><a href="<?php echo esc_url( th_lab_url( $s ) ); ?>"><?php echo $p[1]; ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>
</main>
<?php endwhile;
get_footer();